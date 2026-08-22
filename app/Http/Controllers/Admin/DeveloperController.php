<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Models\UserActivity;
use App\Services\DeploymentService;
use App\Services\SecurityService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class DeveloperController extends Controller
{
    protected SecurityService $security;

    public function __construct(SecurityService $security)
    {
        $this->security = $security;
    }

    /**
     * Show developer dashboard.
     */
    public function index(Request $request)
    {
        $tab = $request->get('tab', session('tab', 'database'));
        $settings = SiteSetting::all()->keyBy('key');

        // Database info
        $dbTables = [];
        $dbSize = 0;
        try {
            $tables = DB::select('SHOW TABLE STATUS');
            foreach ($tables as $table) {
                $dbTables[] = [
                    'name' => $table->Name,
                    'rows' => $table->Rows ?? 0,
                    'size' => round(($table->Data_length + $table->Index_length) / 1024, 1),
                    'engine' => $table->Engine ?? '?',
                    'collation' => $table->Collation ?? '?',
                ];
                $dbSize += ($table->Data_length + $table->Index_length);
            }
        } catch (\Exception $e) {
            $dbTables = [];
        }

        // Pending migrations
        $pendingMigrations = $this->getPendingMigrations();

        // Activity logs
        $activities = UserActivity::with('user')
            ->latest()
            ->take(100)
            ->get();

        // Request logs from file (paginated)
        $logPage = $request->get('log_page', 1);
        $requestLogs = $this->getRequestLogs((int) $logPage, 15);

        // Security settings
        $captchaEnabled = ($settings['security_captcha_enabled']->value ?? '0') === '1';
        $twoFactorEnabled = ($settings['security_2fa_enabled']->value ?? '0') === '1';
        $honeypotEnabled = ($settings['security_honeypot_enabled']->value ?? '0') === '1';
        $ipBlockingEnabled = ($settings['security_ip_blocking_enabled']->value ?? '0') === '1';
        $macBindingEnabled = ($settings['security_mac_binding_enabled']->value ?? '0') === '1';
        $requestLoggingEnabled = ($settings['request_logging_enabled']->value ?? '1') === '1';
        $securityHeadersEnabled = ($settings['security_headers_enabled']->value ?? '1') === '1';
        $cspEnabled = ($settings['security_csp_enabled']->value ?? '1') === '1';

        $blockedIps = $this->security->getBlockedIps();

        // Version info
        $appVersion = SiteSetting::get('app_version', '1.0.0');
        $siteMaintenance = app()->isDownForMaintenance();

        // Deployment info
        $deploymentService = app(DeploymentService::class);
        $changedFiles = $deploymentService->getChangedFiles('HEAD');

        // Seeders list
        $seeders = $this->getSeedersList();

        // MySQL status
        $mysqlStatus = $this->getMysqlStatus();
        $runningQueries = $this->getRunningQueries();

        return view('admin.developer.index', compact(
            'tab', 'settings',
            'dbTables', 'dbSize', 'pendingMigrations',
            'activities', 'requestLogs',
            'captchaEnabled', 'twoFactorEnabled', 'honeypotEnabled',
            'ipBlockingEnabled', 'macBindingEnabled', 'requestLoggingEnabled',
            'securityHeadersEnabled', 'cspEnabled',
            'blockedIps', 'appVersion', 'siteMaintenance', 'changedFiles',
            'seeders', 'mysqlStatus', 'runningQueries'
        ));
    }

    // ---- Database Actions ----

    public function runMigrations()
    {
        try {
            Artisan::call('migrate', ['--force' => true]);
            $output = Artisan::output();
            return back()->with('success', 'Migrations executed successfully. ' . $output);
        } catch (\Exception $e) {
            return back()->with('error', 'Migration failed: ' . $e->getMessage());
        }
    }

    public function runSeeders()
    {
        try {
            Artisan::call('db:seed', ['--force' => true]);
            $output = Artisan::output();
            return back()->with('success', 'Database seeders executed successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Seeding failed: ' . $e->getMessage());
        }
    }

    public function migrateFresh()
    {
        try {
            Artisan::call('migrate:fresh', ['--force' => true, '--seed' => true]);
            return back()->with('success', 'Database refreshed and reseeded successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Migration fresh failed: ' . $e->getMessage());
        }
    }

    public function backupDatabase()
    {
        $dbName = config('database.connections.mysql.database');
        $user = config('database.connections.mysql.username');
        $pass = config('database.connections.mysql.password');
        $host = config('database.connections.mysql.host');

        $filename = 'db-backup-' . date('Ymd_His') . '.sql';
        $backupDir = storage_path('app/private/backups/database');
        if (!is_dir($backupDir)) {
            mkdir($backupDir, 0755, true);
        }
        $backupPath = $backupDir . '/' . $filename;

        $cmd = sprintf(
            'mysqldump --host=%s --user=%s --password=%s %s > %s 2>&1',
            escapeshellarg($host),
            escapeshellarg($user),
            escapeshellarg($pass),
            escapeshellarg($dbName),
            escapeshellarg($backupPath)
        );

        $output = null;
        $resultCode = null;
        exec($cmd, $output, $resultCode);

        if ($resultCode === 0 && file_exists($backupPath)) {
            return back()->with('success', 'Database backup created: ' . $filename)
                ->with('backup_file', $filename);
        }

        // Fallback: use PHP-based export
        try {
            $this->phpDatabaseExport($backupPath);
            return back()->with('success', 'Database backup created (PHP): ' . $filename)
                ->with('backup_file', $filename);
        } catch (\Exception $e) {
            return back()->with('error', 'Backup failed: ' . $e->getMessage());
        }
    }

    public function downloadBackup($filename)
    {
        $path = storage_path('app/private/backups/database/' . $filename);
        if (!file_exists($path)) {
            return back()->with('error', 'Backup file not found.');
        }
        return response()->download($path);
    }

    public function listBackups()
    {
        $dir = storage_path('app/private/backups/database');
        if (!is_dir($dir)) {
            return [];
        }
        $files = File::files($dir);
        $backups = [];
        foreach ($files as $file) {
            if ($file->getExtension() === 'sql' || $file->getExtension() === 'zip') {
                $backups[] = [
                    'name' => $file->getFilename(),
                    'size' => round($file->getSize() / 1024, 1),
                    'modified' => date('Y-m-d H:i:s', $file->getMTime()),
                ];
            }
        }
        rsort($backups);
        return $backups;
    }

    // ---- Security Actions ----

    public function updateSecurity(Request $request)
    {
        $request->validate([
            'security_captcha_enabled' => 'in:0,1',
            'security_2fa_enabled' => 'in:0,1',
            'security_honeypot_enabled' => 'in:0,1',
            'security_ip_blocking_enabled' => 'in:0,1',
            'security_mac_binding_enabled' => 'in:0,1',
            'request_logging_enabled' => 'in:0,1',
            'security_blocked_ips' => 'nullable|string',
        ]);

        $toggles = [
            'security_captcha_enabled',
            'security_2fa_enabled',
            'security_honeypot_enabled',
            'security_ip_blocking_enabled',
            'security_mac_binding_enabled',
            'request_logging_enabled',
            'security_headers_enabled',
            'security_csp_enabled',
        ];

        foreach ($toggles as $key) {
            SiteSetting::set($key, $request->input($key, '0'), 'security', 'toggle');
        }

        // Update CSP enabled setting
        config(['csp.enabled' => $request->input('security_csp_enabled', '1') === '1']);

        SiteSetting::set('security_blocked_ips', $request->input('security_blocked_ips', ''), 'security', 'textarea');

        return back()->with('success', 'Security settings saved.');
    }

    public function updateMailSms(Request $request)
    {
        $keys = [
            'mail_mailer',
            'mail_host',
            'mail_port',
            'mail_username',
            'mail_password',
            'mail_encryption',
            'mail_from_address',
            'mail_from_name',
            'sms_gateway',
            'sms_twilio_sid',
            'sms_twilio_token',
            'sms_twilio_from',
            'sms_sslwireless_token',
            'sms_sslwireless_domain',
            'sms_sslwireless_sid',
            'sms_greenweb_token',
            'sms_greenweb_sender_id',
        ];

        foreach ($keys as $key) {
            \App\Models\SiteSetting::set($key, $request->input($key, ''), 'mail_sms', 'text');
        }

        return back()->with('success', 'Mail and SMS configuration settings saved.')->with('tab', 'mail_sms');
    }

    // ---- Version Actions ----

    public function updateVersion(Request $request)
    {
        $request->validate([
            'app_version' => 'required|string|max:20',
        ]);

        SiteSetting::set('app_version', $request->app_version, 'version', 'text');

        return back()->with('success', 'App version updated to ' . $request->app_version);
    }

    public function toggleMaintenance(Request $request)
    {
        if (app()->isDownForMaintenance()) {
            Artisan::call('up');
            $msg = 'Site is now live.';
        } else {
            $secret = substr(md5(rand()), 0, 16);
            Artisan::call('down', ['--secret' => $secret, '--render' => 'errors.503']);
            $msg = 'Site is now in maintenance mode. Secret: /' . $secret;
        }

        return back()->with('success', $msg);
    }

    // ---- Deployment Actions ----

    public function exportDeployment(DeploymentService $deploymentService)
    {
        try {
            $zipPath = $deploymentService->exportModifiedFilesZip();
            return response()->download($zipPath)->deleteFileAfterSend(true);
        } catch (\Exception $e) {
            return back()->with('error', 'Deployment export failed: ' . $e->getMessage());
        }
    }

    // ---- Database Table Data (Inline CRUD) ----

    public function showTable(Request $request, string $tableName)
    {
        // Validate table exists
        $tables = DB::select('SHOW TABLES');
        $dbName = config('database.connections.mysql.database');
        $key = 'Tables_in_' . $dbName;
        $validTables = array_map(fn($t) => $t->$key, $tables);

        if (!in_array($tableName, $validTables)) {
            return back()->with('error', 'Table not found.');
        }

        $columns = Schema::getColumnListing($tableName);
        $primaryKey = $this->getPrimaryKey($tableName);

        $page = $request->get('page', 1);
        $perPage = 20;
        $total = DB::table($tableName)->count();
        $rows = DB::table($tableName)->orderBy($primaryKey ?? $columns[0])->skip(($page - 1) * $perPage)->take($perPage)->get();
        $totalPages = ceil($total / $perPage);

        return view('admin.developer.table-data', compact(
            'tableName', 'columns', 'rows', 'primaryKey', 'total', 'perPage', 'page', 'totalPages', 'validTables'
        ));
    }

    public function updateRow(Request $request, string $tableName, $id)
    {
        $columns = Schema::getColumnListing($tableName);
        $primaryKey = $this->getPrimaryKey($tableName);

        $data = $request->only($columns);
        // Remove primary key from update data
        if ($primaryKey) {
            unset($data[$primaryKey]);
        }

        DB::table($tableName)->where($primaryKey, $id)->update($data);

        return back()->with('success', "Row #{$id} updated successfully.");
    }

    public function insertRow(Request $request, string $tableName)
    {
        $columns = Schema::getColumnListing($tableName);
        $data = $request->only($columns);

        // Remove empty values
        $data = array_filter($data, fn($v) => $v !== null && $v !== '');

        DB::table($tableName)->insert($data);

        return back()->with('success', 'Row inserted successfully.');
    }

    public function deleteRow(string $tableName, $id)
    {
        $primaryKey = $this->getPrimaryKey($tableName);
        DB::table($tableName)->where($primaryKey, $id)->delete();

        return back()->with('success', "Row #{$id} deleted successfully.");
    }

    // ---- Seeder Management ----

    public function runSpecificSeeder(Request $request)
    {
        $request->validate([
            'seeder_class' => 'required|string',
        ]);

        $seederClass = $request->input('seeder_class');
        $fullClass = "Database\\Seeders\\{$seederClass}";

        if (!class_exists($fullClass)) {
            return back()->with('error', "Seeder class {$seederClass} not found.");
        }

        try {
            Artisan::call('db:seed', ['--class' => $seederClass, '--force' => true]);
            $output = Artisan::output();
            return back()->with('success', "Seeder {$seederClass} executed successfully. " . $output);
        } catch (\Exception $e) {
            return back()->with('error', 'Seeding failed: ' . $e->getMessage());
        }
    }

    // ---- MySQL Status & Optimization ----

    public function mysqlStatusPage()
    {
        return view('admin.developer.mysql-status', [
            'mysqlStatus' => $this->getMysqlStatus(),
            'runningQueries' => $this->getRunningQueries(),
            'tableStatus' => $this->getTableStatus(),
        ]);
    }

    public function optimizeTable(Request $request)
    {
        $table = $request->input('table');
        $allowedTables = DB::select('SHOW TABLES');
        $dbName = config('database.connections.mysql.database');
        $key = 'Tables_in_' . $dbName;
        $tableNames = array_column($allowedTables, $key);

        if (!in_array($table, $tableNames)) {
            return back()->with('error', 'Invalid table name.');
        }

        try {
            DB::statement("OPTIMIZE TABLE `{$table}`");
            return back()->with('success', "Table {$table} optimized successfully.");
        } catch (\Exception $e) {
            return back()->with('error', 'Optimize failed: ' . $e->getMessage());
        }
    }

    public function optimizeAllTables()
    {
        $tables = DB::select('SHOW TABLES');
        $dbName = config('database.connections.mysql.database');
        $key = 'Tables_in_' . $dbName;
        $optimized = 0;

        foreach ($tables as $table) {
            try {
                DB::statement("OPTIMIZE TABLE `{$table->$key}`");
                $optimized++;
            } catch (\Exception $e) {
                continue;
            }
        }

        return back()->with('success', "{$optimized} tables optimized successfully.");
    }

    public function killQuery(Request $request)
    {
        $processId = $request->input('process_id');
        if (!ctype_digit((string) $processId)) {
            return back()->with('error', 'Invalid process ID.');
        }
        try {
            DB::statement("KILL {$processId}");
            return back()->with('success', "Query process #{$processId} killed.");
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to kill query: ' . $e->getMessage());
        }
    }

    // ---- Private helpers ----

    private function getPrimaryKey(string $tableName): ?string
    {
        try {
            $indexes = DB::select("SHOW INDEX FROM `{$tableName}` WHERE Key_name = 'PRIMARY'");
            return $indexes[0]->Column_name ?? null;
        } catch (\Exception $e) {
            return null;
        }
    }

    private function getSeedersList(): array
    {
        $seedersPath = database_path('seeders');
        $files = File::files($seedersPath);
        $seeders = [];

        foreach ($files as $file) {
            if ($file->getExtension() !== 'php') continue;
            $content = file_get_contents($file->getPathname());
            if (preg_match('/class\s+(\w+)\s+extends\s+Seeder/', $content, $matches)) {
                $className = $matches[1];
                $seeders[] = [
                    'class' => $className,
                    'file' => $file->getFilename(),
                    'name' => ucwords(str_replace(['Seeder', '_'], ['', ' '], $className)),
                ];
            }
        }

        return $seeders;
    }

    private function getMysqlStatus(): array
    {
        try {
            $status = [];
            $rows = DB::select('SHOW GLOBAL STATUS');
            foreach ($rows as $row) {
                $status[$row->Variable_name] = $row->Value;
            }

            $variables = [];
            $varRows = DB::select('SHOW GLOBAL VARIABLES');
            foreach ($varRows as $row) {
                $variables[$row->Variable_name] = $row->Value;
            }

            return [
                'status' => $status,
                'variables' => $variables,
                'uptime' => $status['Uptime'] ?? 0,
                'threads_connected' => $status['Threads_connected'] ?? 0,
                'threads_running' => $status['Threads_running'] ?? 0,
                'queries_per_second' => isset($status['Questions']) && isset($status['Uptime']) ? round($status['Questions'] / $status['Uptime'], 2) : 0,
                'total_queries' => $status['Questions'] ?? 0,
                'slow_queries' => $status['Slow_queries'] ?? 0,
                'bytes_received' => $status['Bytes_received'] ?? 0,
                'bytes_sent' => $status['Bytes_sent'] ?? 0,
                'innodb_buffer_pool_size' => $variables['innodb_buffer_pool_size'] ?? 0,
                'max_connections' => $variables['max_connections'] ?? 0,
                'open_tables' => $status['Open_tables'] ?? 0,
                'table_locks_waited' => $status['Table_locks_waited'] ?? 0,
            ];
        } catch (\Exception $e) {
            return [];
        }
    }

    private function getRunningQueries(): array
    {
        try {
            $queries = DB::select('SHOW PROCESSLIST');
            return array_map(fn($q) => [
                'id' => $q->Id,
                'user' => $q->User,
                'host' => $q->Host,
                'db' => $q->db ?? '—',
                'command' => $q->Command,
                'time' => $q->Time,
                'state' => $q->State ?? '—',
                'info' => $q->Info ?? '—',
            ], $queries);
        } catch (\Exception $e) {
            return [];
        }
    }

    private function getTableStatus(): array
    {
        try {
            $tables = DB::select('SHOW TABLE STATUS');
            $result = [];
            foreach ($tables as $table) {
                $result[] = [
                    'name' => $table->Name,
                    'engine' => $table->Engine ?? '?',
                    'rows' => $table->Rows ?? 0,
                    'data_size' => round(($table->Data_length) / 1024 / 1024, 2),
                    'index_size' => round(($table->Index_length) / 1024 / 1024, 2),
                    'total_size' => round(($table->Data_length + $table->Index_length) / 1024 / 1024, 2),
                    'fragmented' => $table->Data_free > 0 ? round($table->Data_free / 1024 / 1024, 2) : 0,
                    'auto_increment' => $table->Auto_increment ?? '—',
                    'collation' => $table->Collation ?? '?',
                ];
            }
            return $result;
        } catch (\Exception $e) {
            return [];
        }
    }

    private function getPendingMigrations(): array
    {
        $migrationsPath = database_path('migrations');
        $runMigrations = DB::table('migrations')->pluck('migration')->toArray();
        $files = File::files($migrationsPath);

        $pending = [];
        foreach ($files as $file) {
            $name = $file->getFilename();
            // Remove .php extension for comparison with DB records
            $base = pathinfo($name, PATHINFO_FILENAME);
            if (!in_array($base, $runMigrations) && !in_array($name, $runMigrations)) {
                $pending[] = $name;
            }
        }
        sort($pending);
        return $pending;
    }

    private function getRequestLogs(int $page = 1, int $perPage = 15): array
    {
        $logDir = storage_path('logs');
        $allLogs = [];

        // Find all request log files (request.log, request-*.log)
        $files = glob($logDir . '/request*.log');
        if (empty($files)) {
            return ['logs' => [], 'total' => 0, 'page' => 1, 'perPage' => $perPage, 'totalPages' => 0];
        }

        // Sort by modification time descending
        usort($files, fn($a, $b) => filemtime($b) - filemtime($a));

        // Read from the most recent file
        $logFile = $files[0];
        $lines = file($logFile);
        $lines = array_filter($lines, fn($l) => trim($l) !== '');

        foreach ($lines as $line) {
            $line = trim($line);
            if (empty($line)) continue;

            // Strip the Monolog timestamp prefix: [2026-07-07 09:43:08] local.INFO:
            $jsonStart = strpos($line, '{');
            if ($jsonStart !== false) {
                $jsonPart = substr($line, $jsonStart);
                $data = json_decode($jsonPart, true);
                if ($data) {
                    $allLogs[] = $data;
                    continue;
                }
            }

            $allLogs[] = ['raw' => $line];
        }

        $allLogs = array_reverse($allLogs);
        $total = count($allLogs);
        $totalPages = max(1, ceil($total / $perPage));
        $page = max(1, min($page, $totalPages));
        $logs = array_slice($allLogs, ($page - 1) * $perPage, $perPage);

        return [
            'logs' => $logs,
            'total' => $total,
            'page' => $page,
            'perPage' => $perPage,
            'totalPages' => $totalPages,
        ];
    }

    private function phpDatabaseExport(string $path): void
    {
        $tables = DB::select('SHOW TABLES');
        $dbName = config('database.connections.mysql.database');
        $key = 'Tables_in_' . $dbName;

        $sql = "-- PHP Database Export\n-- Generated: " . now() . "\n\n";
        $sql .= "SET FOREIGN_KEY_CHECKS=0;\n\n";

        foreach ($tables as $table) {
            $tableName = $table->$key;

            // Drop and create table
            $createTable = DB::select("SHOW CREATE TABLE `$tableName`");
            $createSql = $createTable[0]->{'Create Table'};
            $sql .= "DROP TABLE IF EXISTS `$tableName`;\n";
            $sql .= $createSql . ";\n\n";

            // Get data
            $rows = DB::table($tableName)->get();
            if ($rows->isEmpty()) continue;

            $columns = array_keys((array) $rows[0]);
            $colList = '`' . implode('`, `', $columns) . '`';

            $chunks = $rows->chunk(100);
            foreach ($chunks as $chunk) {
                $values = [];
                foreach ($chunk as $row) {
                    $row = (array) $row;
                    $escaped = array_map(function ($val) {
                        if ($val === null) return 'NULL';
                        return "'" . str_replace(["'", "\n"], ["\\'", "\\n"], $val) . "'";
                    }, $row);
                    $values[] = '(' . implode(', ', $escaped) . ')';
                }
                $sql .= "INSERT INTO `$tableName` ($colList) VALUES\n" . implode(",\n", $values) . ";\n";
            }
            $sql .= "\n";
        }

        $sql .= "SET FOREIGN_KEY_CHECKS=1;\n";

        file_put_contents($path, $sql);
    }
}
