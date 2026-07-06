@extends('layouts/admin')

@section('title', 'Developer Dashboard')

@section('styles')
<style>
.tab-btn{background:none;border:none;color:var(--text-muted);font-size:13px;font-weight:600;padding:10px 16px;cursor:pointer;border-bottom:2px solid transparent;transition:all .3s;font-family:inherit}
.tab-btn:hover{color:var(--primary)}
.tab-btn.active{color:var(--primary);border-bottom-color:var(--primary)}
.tab-content{display:none}
.tab-content.active{display:block}
.stat-box{background:var(--bg-card);border:1px solid var(--border-color);border-radius:8px;padding:16px;text-align:center}
.stat-value{font-size:22px;font-weight:700;color:#fff}
.stat-label{font-size:10px;color:var(--text-muted);margin-top:3px;text-transform:uppercase}
.toggle{position:relative;width:44px;height:24px;flex-shrink:0}
.toggle input{opacity:0;width:0;height:0}
.toggle-slider{position:absolute;cursor:pointer;top:0;left:0;right:0;bottom:0;background:#555;border-radius:24px;transition:.3s}
.toggle-slider::before{content:'';position:absolute;height:18px;width:18px;left:3px;bottom:3px;background:#fff;border-radius:50%;transition:.3s}
.toggle input:checked+.toggle-slider{background:var(--primary)}
.toggle input:checked+.toggle-slider::before{transform:translateX(20px)}
.toggle-wrapper{display:flex;align-items:center;gap:12px}
.log-line{font-size:11px;padding:6px 10px;border-bottom:1px solid var(--border-color);font-family:monospace;display:flex;gap:10px}
.log-line:nth-child(odd){background:rgba(255,255,255,.02)}
.log-method{font-weight:700;min-width:50px}
.log-method.get{color:var(--success)}
.log-method.post{color:var(--primary)}
.log-method.put{color:var(--warning)}
.log-method.delete{color:var(--danger)}
.log-status{min-width:30px;font-weight:700}
.log-ip{color:var(--text-muted);min-width:120px}
.log-url{flex:1;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.log-time{color:var(--text-muted);min-width:70px;text-align:right}
</style>
@endsection

@section('content')
<div style="margin-bottom:24px">
    <h2 style="font-weight:600;color:#fff">Developer Dashboard</h2>
    <p style="color:var(--text-muted);font-size:13px">Database, security, audit, and deployment tools.</p>
</div>

<!-- Tabs -->
<div class="card" style="margin-bottom:24px">
    <div style="display:flex;gap:0;border-bottom:1px solid var(--border-color);padding:0 16px;overflow-x:auto">
        <button type="button" class="tab-btn {{ $tab === 'database' ? 'active' : '' }}" onclick="switchTab('database',this)"><i class="fa-solid fa-database"></i> Database</button>
        <button type="button" class="tab-btn {{ $tab === 'backup' ? 'active' : '' }}" onclick="switchTab('backup',this)"><i class="fa-solid fa-hard-drive"></i> Backup</button>
        <button type="button" class="tab-btn {{ $tab === 'request' ? 'active' : '' }}" onclick="switchTab('request',this)"><i class="fa-solid fa-receipt"></i> Request Logs</button>
        <button type="button" class="tab-btn {{ $tab === 'audit' ? 'active' : '' }}" onclick="switchTab('audit',this)"><i class="fa-solid fa-clock-rotate-left"></i> Audit Trail</button>
        <button type="button" class="tab-btn {{ $tab === 'security' ? 'active' : '' }}" onclick="switchTab('security',this)"><i class="fa-solid fa-shield-halved"></i> Security</button>
        <button type="button" class="tab-btn {{ $tab === 'version' ? 'active' : '' }}" onclick="switchTab('version',this)"><i class="fa-solid fa-code-branch"></i> Version</button>
        <button type="button" class="tab-btn {{ $tab === 'deploy' ? 'active' : '' }}" onclick="switchTab('deploy',this)"><i class="fa-solid fa-upload"></i> Deployment</button>
    </div>

    <div style="padding:20px">

        <!-- ======== DATABASE TAB ======== -->
        <div class="tab-content {{ $tab === 'database' ? 'active' : '' }}" id="tab-database">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px">
                <h3 style="color:#fff;font-size:16px;font-weight:600"><i class="fa-solid fa-database"></i> Database Manager</h3>
                <div style="display:flex;gap:8px">
                    <form action="{{ route('admin.developer.migrate') }}" method="POST" style="display:inline" onsubmit="return confirm('Run pending migrations?')">
                        @csrf
                        <button class="btn btn-primary btn-sm"><i class="fa-solid fa-arrow-up"></i> Run Migrations</button>
                    </form>
                    <form action="{{ route('admin.developer.seed') }}" method="POST" style="display:inline" onsubmit="return confirm('Run database seeders?')">
                        @csrf
                        <button class="btn btn-warning btn-sm"><i class="fa-solid fa-seedling"></i> Run Seeders</button>
                    </form>
                    <form action="{{ route('admin.developer.migrate-fresh') }}" method="POST" style="display:inline" onsubmit="return confirm('WARNING: This will wipe all data and reseed. Are you sure?')">
                        @csrf
                        <button class="btn btn-danger btn-sm"><i class="fa-solid fa-rotate"></i> Migrate Fresh + Seed</button>
                    </form>
                </div>
            </div>

            <!-- Pending migrations -->
            @if(count($pendingMigrations) > 0)
            <div style="background:rgba(255,193,7,.1);border:1px solid var(--warning);border-radius:6px;padding:10px 14px;margin-bottom:16px;font-size:12px;color:var(--warning)">
                <strong><i class="fa-solid fa-clock"></i> {{ count($pendingMigrations) }} pending migration(s):</strong>
                @foreach($pendingMigrations as $m)
                    <code style="display:block;margin:2px 0 2px 16px;color:var(--text-muted)">{{ $m }}</code>
                @endforeach
            </div>
            @else
            <div style="background:rgba(36,202,161,.1);border:1px solid var(--success);border-radius:6px;padding:10px 14px;margin-bottom:16px;font-size:12px;color:var(--success)">
                <i class="fa-solid fa-check-circle"></i> All migrations are up to date.
            </div>
            @endif

            <!-- Table stats -->
            <div style="overflow-x:auto">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Table</th>
                            <th>Engine</th>
                            <th>Collation</th>
                            <th style="text-align:right">Rows</th>
                            <th style="text-align:right">Size (KB)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($dbTables as $tbl)
                        <tr>
                            <td><code>{{ $tbl['name'] }}</code></td>
                            <td>{{ $tbl['engine'] }}</td>
                            <td style="font-size:11px">{{ $tbl['collation'] }}</td>
                            <td style="text-align:right">{{ number_format($tbl['rows']) }}</td>
                            <td style="text-align:right">{{ number_format($tbl['size'], 1) }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="5" style="text-align:center;color:var(--text-muted)">Could not read table status.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div style="margin-top:8px;font-size:12px;color:var(--text-muted)">
                Total DB size: <strong>{{ round($dbSize / 1024 / 1024, 2) }} MB</strong>
                &middot; {{ count($dbTables) }} tables
            </div>
        </div>

        <!-- ======== BACKUP TAB ======== -->
        <div class="tab-content {{ $tab === 'backup' ? 'active' : '' }}" id="tab-backup">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px">
                <h3 style="color:#fff;font-size:16px;font-weight:600"><i class="fa-solid fa-hard-drive"></i> Database Backups</h3>
                <form action="{{ route('admin.developer.backup') }}" method="POST" style="display:inline">
                    @csrf
                    <button class="btn btn-primary btn-sm"><i class="fa-solid fa-plus"></i> Create Backup</button>
                </form>
            </div>
            @if(session('backup_file'))
            <div style="background:rgba(36,202,161,.1);border:1px solid var(--success);border-radius:6px;padding:10px 14px;margin-bottom:16px;font-size:12px;color:var(--success)">
                <i class="fa-solid fa-check-circle"></i> Backup created:
                <a href="{{ route('admin.developer.backup-download', session('backup_file')) }}" style="color:var(--primary);text-decoration:underline">{{ session('backup_file') }}</a>
            </div>
            @endif
            <p style="color:var(--text-muted);font-size:12px">Backups are stored in <code>storage/app/private/backups/database/</code>. Download and keep them in a safe place.</p>
        </div>

        <!-- ======== REQUEST LOGS TAB ======== -->
        <div class="tab-content {{ $tab === 'request' ? 'active' : '' }}" id="tab-request">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px">
                <h3 style="color:#fff;font-size:16px;font-weight:600"><i class="fa-solid fa-receipt"></i> Request Logs</h3>
                <span style="font-size:11px;color:var(--text-muted)">Last 100 requests</span>
            </div>
            @if(count($requestLogs) > 0)
                <div style="border:1px solid var(--border-color);border-radius:6px;overflow:hidden">
                    @foreach($requestLogs as $log)
                        <div class="log-line">
                            <span class="log-method {{ isset($log['method']) ? strtolower($log['method']) : '' }}">
                                {{ $log['method'] ?? '—' }}
                            </span>
                            <span class="log-status" style="color:{{ ($log['status'] ?? 500) >= 400 ? 'var(--danger)' : (($log['status'] ?? 200) >= 300 ? 'var(--warning)' : 'var(--success)') }}">
                                {{ $log['status'] ?? '—' }}
                            </span>
                            <span class="log-ip">{{ $log['ip'] ?? '—' }}</span>
                            <span class="log-url" title="{{ $log['url'] ?? '' }}">{{ $log['url'] ?? ($log['raw'] ?? '—') }}</span>
                            <span class="log-time">
                                @if(isset($log['duration_ms'])) {{ $log['duration_ms'] }}ms @endif
                            </span>
                        </div>
                    @endforeach
                </div>
            @else
                <p style="color:var(--text-muted);font-size:13px">No request logs yet. Enable request logging in the Security tab.</p>
            @endif
        </div>

        <!-- ======== AUDIT TRAIL TAB ======== -->
        <div class="tab-content {{ $tab === 'audit' ? 'active' : '' }}" id="tab-audit">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px">
                <h3 style="color:#fff;font-size:16px;font-weight:600"><i class="fa-solid fa-clock-rotate-left"></i> Audit Trail</h3>
            </div>
            @if(count($activities) > 0)
                <div style="overflow-x:auto">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>Action</th>
                                <th>Module</th>
                                <th>Description</th>
                                <th>IP</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($activities as $act)
                            <tr>
                                <td>{{ $act->user?->name ?? '—' }}</td>
                                <td><code>{{ $act->action }}</code></td>
                                <td>{{ $act->module ?? '—' }}</td>
                                <td style="max-width:200px;overflow:hidden;text-overflow:ellipsis;font-size:12px">{{ $act->description ?? '—' }}</td>
                                <td style="font-size:11px;color:var(--text-muted)">{{ $act->ip_address ?? '—' }}</td>
                                <td style="font-size:11px;color:var(--text-muted)">{{ $act->created_at->format('d M H:i') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p style="color:var(--text-muted);font-size:13px">No activity logs found.</p>
            @endif
        </div>

        <!-- ======== SECURITY TAB ======== -->
        <div class="tab-content {{ $tab === 'security' ? 'active' : '' }}" id="tab-security">
            <form action="{{ route('admin.developer.security') }}" method="POST">
                @csrf

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px">
                    <div>
                        <div class="form-group">
                            <div class="toggle-wrapper">
                                <label class="toggle">
                                    <input type="hidden" name="security_captcha_enabled" value="0">
                                    <input type="checkbox" name="security_captcha_enabled" value="1" {{ $captchaEnabled ? 'checked' : '' }}>
                                    <span class="toggle-slider"></span>
                                </label>
                                <div>
                                    <strong style="color:#fff">CAPTCHA on Login</strong>
                                    <div style="font-size:11px;color:var(--text-muted)">Math challenge question on the login form</div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="toggle-wrapper">
                                <label class="toggle">
                                    <input type="hidden" name="security_2fa_enabled" value="0">
                                    <input type="checkbox" name="security_2fa_enabled" value="1" {{ $twoFactorEnabled ? 'checked' : '' }}>
                                    <span class="toggle-slider"></span>
                                </label>
                                <div>
                                    <strong style="color:#fff">2FA (Email Code)</strong>
                                    <div style="font-size:11px;color:var(--text-muted)">Send a 6-digit verification code on login</div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div>
                        <div class="form-group">
                            <div class="toggle-wrapper">
                                <label class="toggle">
                                    <input type="hidden" name="security_ip_blocking_enabled" value="0">
                                    <input type="checkbox" name="security_ip_blocking_enabled" value="1" {{ $ipBlockingEnabled ? 'checked' : '' }}>
                                    <span class="toggle-slider"></span>
                                </label>
                                <div>
                                    <strong style="color:#fff">IP Blocking</strong>
                                    <div style="font-size:11px;color:var(--text-muted)">Block specific IP addresses</div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="toggle-wrapper">
                                <label class="toggle">
                                    <input type="hidden" name="security_mac_binding_enabled" value="0">
                                    <input type="checkbox" name="security_mac_binding_enabled" value="1" {{ $macBindingEnabled ? 'checked' : '' }}>
                                    <span class="toggle-slider"></span>
                                </label>
                                <div>
                                    <strong style="color:#fff">Device Binding</strong>
                                    <div style="font-size:11px;color:var(--text-muted)">Restrict access to known devices</div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="toggle-wrapper">
                                <label class="toggle">
                                    <input type="hidden" name="request_logging_enabled" value="0">
                                    <input type="checkbox" name="request_logging_enabled" value="1" {{ $requestLoggingEnabled ? 'checked' : '' }}>
                                    <span class="toggle-slider"></span>
                                </label>
                                <div>
                                    <strong style="color:#fff">Request Logging</strong>
                                    <div style="font-size:11px;color:var(--text-muted)">Log all admin API requests</div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="toggle-wrapper">
                                <label class="toggle">
                                    <input type="hidden" name="security_headers_enabled" value="0">
                                    <input type="checkbox" name="security_headers_enabled" value="1" {{ $securityHeadersEnabled ? 'checked' : '' }}>
                                    <span class="toggle-slider"></span>
                                </label>
                                <div>
                                    <strong style="color:#fff">Security Headers</strong>
                                    <div style="font-size:11px;color:var(--text-muted)">CSP, HSTS, X-Frame-Options, Permissions-Policy, etc.</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div>
                        <div class="form-group">
                            <div class="toggle-wrapper">
                                <label class="toggle">
                                    <input type="hidden" name="security_csp_enabled" value="0">
                                    <input type="checkbox" name="security_csp_enabled" value="1" {{ $cspEnabled ? 'checked' : '' }}>
                                    <span class="toggle-slider"></span>
                                </label>
                                <div>
                                    <strong style="color:#fff">Content Security Policy</strong>
                                    <div style="font-size:11px;color:var(--text-muted)">Prevent XSS and data injection attacks</div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="toggle-wrapper">
                                <label class="toggle">
                                    <input type="hidden" name="security_honeypot_enabled" value="0">
                                    <input type="checkbox" name="security_honeypot_enabled" value="1" {{ $honeypotEnabled ? 'checked' : '' }}>
                                    <span class="toggle-slider"></span>
                                </label>
                                <div>
                                    <strong style="color:#fff">Honeypot Protection</strong>
                                    <div style="font-size:11px;color:var(--text-muted)">Hidden form fields + time-based validation to block bots</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Blocked IPs (one per line)</label>
                    <textarea name="security_blocked_ips" class="form-control" rows="4" style="font-family:monospace;font-size:12px">{{ implode("\n", $blockedIps) }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Save Security Settings</button>
            </form>
        </div>

        <!-- ======== VERSION TAB ======== -->
        <div class="tab-content {{ $tab === 'version' ? 'active' : '' }}" id="tab-version">
            <div style="display:grid;grid-template-columns:1fr 2fr;gap:24px">
                <div>
                    <div class="card">
                        <div class="card-header"><span class="card-title">Current Version</span></div>
                        <div class="card-body" style="text-align:center;padding:30px">
                            <div style="font-size:36px;font-weight:700;color:var(--primary)">{{ $appVersion }}</div>
                            <div style="font-size:11px;color:var(--text-muted);margin-top:6px">App Version</div>
                            <div style="margin-top:12px;font-size:11px;color:var(--text-muted)">
                                <i class="fa-solid fa-laravel"></i> Laravel {{ app()->version() }}
                            </div>
                            <div style="font-size:10px;color:var(--text-muted);margin-top:4px">
                                PHP {{ phpversion() }} &middot; {{ config('app.env') }}
                            </div>
                        </div>
                    </div>

                    <div class="card" style="margin-top:16px">
                        <div class="card-header"><span class="card-title">Site Mode</span></div>
                        <div class="card-body">
                            <div style="display:flex;align-items:center;justify-content:space-between">
                                <div>
                                    <strong style="color:#fff">{{ $siteMaintenance ? 'Maintenance Mode' : 'Live' }}</strong>
                                    <div style="font-size:11px;color:var(--text-muted)">
                                        @if($siteMaintenance) Only users with the secret URL can access the site.
                                        @else Site is publicly accessible. @endif
                                    </div>
                                </div>
                                <form action="{{ route('admin.developer.maintenance') }}" method="POST">
                                    @csrf
                                    <button class="btn btn-{{ $siteMaintenance ? 'success' : 'warning' }} btn-sm">
                                        @if($siteMaintenance)
                                            <i class="fa-solid fa-play"></i> Bring Live
                                        @else
                                            <i class="fa-solid fa-pause"></i> Go Down
                                        @endif
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header"><span class="card-title">Update Version</span></div>
                    <div class="card-body">
                        <form action="{{ route('admin.developer.version') }}" method="POST">
                            @csrf
                            <div class="form-group">
                                <label class="form-label">Set App Version</label>
                                <input type="text" name="app_version" class="form-control" value="{{ $appVersion }}" placeholder="1.0.0">
                            </div>
                            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-tag"></i> Update Version</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- ======== DEPLOYMENT TAB ======== -->
        <div class="tab-content {{ $tab === 'deploy' ? 'active' : '' }}" id="tab-deploy">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px">
                <div class="card">
                    <div class="card-header"><span class="card-title">Changed Files</span></div>
                    <div class="card-body" style="padding:0;max-height:400px;overflow-y:auto">
                        @if(count($changedFiles) > 0)
                            <div style="padding:8px 14px;font-size:11px;color:var(--text-muted);border-bottom:1px solid var(--border-color)">
                                <strong>{{ count($changedFiles) }}</strong> file(s) modified/added since last commit
                            </div>
                            @foreach($changedFiles as $file)
                                <div style="padding:4px 14px;font-size:11px;border-bottom:1px solid var(--border-color);color:var(--text-muted);font-family:monospace">
                                    {{ $file }}
                                </div>
                            @endforeach
                        @else
                            <p style="color:var(--text-muted);font-size:13px;padding:20px;text-align:center">No uncommitted changes detected.</p>
                        @endif
                    </div>
                </div>

                <div class="card">
                    <div class="card-header"><span class="card-title">Export Deployment Package</span></div>
                    <div class="card-body">
                        <p style="color:var(--text-muted);font-size:12px;margin-bottom:16px">
                            Generate a ZIP archive containing only changed/added files since the last commit.
                            Excludes <code>vendor/</code>, <code>node_modules/</code>, <code>.git/</code>, <code>storage/</code>.
                            Includes a <code>deployment.json</code> manifest.
                        </p>
                        <form action="{{ route('admin.developer.deploy-export') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-primary" {{ count($changedFiles) === 0 ? 'disabled' : '' }}>
                                <i class="fa-solid fa-file-zipper"></i> Download Changed Files (.zip)
                            </button>
                        </form>
                        @if(count($changedFiles) > 0)
                            <div style="margin-top:12px;font-size:11px;color:var(--text-muted)">
                                Estimated ZIP size: <strong>{{ round(count($changedFiles) * 2.5) }} KB</strong> (approximate)
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

@section('scripts')
<script>
function switchTab(name, btn) {
    document.querySelectorAll('.tab-content').forEach(el => el.classList.remove('active'));
    document.querySelectorAll('.tab-btn').forEach(el => el.classList.remove('active'));
    document.getElementById('tab-' + name).classList.add('active');
    if (btn) btn.classList.add('active');
}
// Activate tab from URL hash
const hash = window.location.hash.replace('#', '');
if (hash && document.getElementById('tab-' + hash)) {
    document.querySelectorAll('.tab-content').forEach(el => el.classList.remove('active'));
    document.querySelectorAll('.tab-btn').forEach(el => el.classList.remove('active'));
    document.getElementById('tab-' + hash).classList.add('active');
    document.querySelector('.tab-btn[onclick*="' + hash + '"]')?.classList.add('active');
}
</script>
@endsection
