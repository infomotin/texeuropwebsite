<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use ZipArchive;

class DeploymentService
{
    /**
     * Generate a deployment ZIP with only changed/new files vs the last git commit.
     * Falls back to comparing with the 'live' branch if it exists, otherwise HEAD.
     */
    public function generateDeploymentZip(string $compareBranch = 'HEAD'): string
    {
        $basePath = base_path();
        $zipPath = Storage::path('private/deployment-' . date('Ymd_His') . '.zip');

        if (!is_dir(dirname($zipPath))) {
            mkdir(dirname($zipPath), 0755, true);
        }

        $files = $this->getChangedFiles($compareBranch);

        $zip = new ZipArchive();
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new \RuntimeException('Could not create ZIP archive.');
        }

        $manifest = [
            'generated_at' => now()->toIso8601String(),
            'compare_branch' => $compareBranch,
            'app_version' => SiteSetting::get('app_version', '1.0.0'),
            'environment' => app()->environment(),
            'files' => [],
        ];

        $baseSkip = ['vendor/', 'node_modules/', '.git/', 'storage/', 'bootstrap/cache/'];

        foreach ($files as $file) {
            // Skip vendor, node_modules, etc.
            $skip = false;
            foreach ($baseSkip as $prefix) {
                if (str_starts_with($file, $prefix)) {
                    $skip = true;
                    break;
                }
            }
            if ($skip) continue;

            $fullPath = $basePath . '/' . $file;
            if (!file_exists($fullPath)) continue;

            $mime = mime_content_type($fullPath) ?: 'application/octet-stream';
            $manifest['files'][] = [
                'path' => $file,
                'size' => filesize($fullPath),
                'mime' => $mime,
                'modified' => date('Y-m-d H:i:s', filemtime($fullPath)),
            ];

            $zip->addFile($fullPath, $file);
        }

        // Add manifest
        $zip->addFromString('deployment.json', json_encode($manifest, JSON_PRETTY_PRINT));

        $zip->close();

        return $zipPath;
    }

    /**
     * Get changed files using git diff.
     */
    public function getChangedFiles(string $compare = 'HEAD'): array
    {
        $basePath = base_path();
        $files = [];

        // Changed files vs comparison (staged + unstaged + untracked)
        $commands = [
            "cd " . escapeshellarg($basePath) . " && git diff --name-only {$compare} 2>/dev/null",
            "cd " . escapeshellarg($basePath) . " && git diff --name-only --cached {$compare} 2>/dev/null",
            "cd " . escapeshellarg($basePath) . " && git ls-files --others --exclude-standard 2>/dev/null",
        ];

        foreach ($commands as $cmd) {
            $output = shell_exec($cmd);
            if ($output) {
                $lines = array_filter(explode("\n", trim($output)));
                foreach ($lines as $line) {
                    $line = trim($line);
                    if (!empty($line) && !in_array($line, $files, true)) {
                        $files[] = $line;
                    }
                }
            }
        }

        sort($files);
        return $files;
    }

    /**
     * Export only modified/added files (ignores deleted).
     */
    public function exportModifiedFilesZip(): string
    {
        return $this->generateDeploymentZip('HEAD');
    }
}
