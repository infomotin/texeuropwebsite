@extends('layouts.admin')
@section('title', 'IP & Country Blocking')
@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
    <div>
        <h2 style="font-weight:600;color:#fff;"><i class="fa-solid fa-ban" style="color:var(--primary);"></i> IP & Country Blocking</h2>
        <p style="color:var(--text-muted);font-size:13px;">Block IP addresses or entire countries from accessing the site.</p>
    </div>
    <a href="{{ route('admin.soc.index') }}" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> SOC Dashboard</a>
</div>

<div class="card" style="margin-bottom:20px;">
    <div class="card-header">Add Block Rule</div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.soc.blocking.store') }}">
            @csrf
            <div style="display:grid;grid-template-columns:200px 1fr 1fr;gap:12px;align-items:end;">
                <div>
                    <label style="font-size:12px;color:var(--text-muted);display:block;margin-bottom:4px;">Type</label>
                    <select name="block_type" class="form-control" id="blockType" onchange="toggleBlockType()">
                        <option value="ip">IP Address</option>
                        <option value="country">Country</option>
                    </select>
                </div>
                <div id="ipField">
                    <label style="font-size:12px;color:var(--text-muted);display:block;margin-bottom:4px;">IP Address</label>
                    <input type="text" name="ip_address" class="form-control" placeholder="192.168.1.1">
                </div>
                <div id="countryField" style="display:none;">
                    <label style="font-size:12px;color:var(--text-muted);display:block;margin-bottom:4px;">Country Code</label>
                    <input type="text" name="country_code" class="form-control" placeholder="e.g., RU, CN, KP" maxlength="2" style="text-transform:uppercase;">
                </div>
                <div style="grid-column:span 2;">
                    <label style="font-size:12px;color:var(--text-muted);display:block;margin-bottom:4px;">Reason (optional)</label>
                    <input type="text" name="reason" class="form-control" placeholder="Why is this blocked?">
                </div>
            </div>
            <button type="submit" class="btn btn-danger" style="margin-top:12px;"><i class="fa-solid fa-ban"></i> Add Block Rule</button>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">Active Block Rules <span style="float:right;font-size:12px;">{{ \App\Models\BlockedIp::where('is_active', true)->count() }} active</span></div>
    <div class="card-body" style="padding:0;">
        <table class="table" style="font-size:12px;">
            <thead><tr><th>Type</th><th>Target</th><th>Reason</th><th>Hits</th><th>Status</th><th>Date</th><th>Action</th></tr></thead>
            <tbody>
            @forelse($blockedIps as $rule)
                <tr>
                    <td><span class="badge" style="background:{{ $rule->block_type === 'ip' ? '#3b82f6' : '#f97316' }};">{{ $rule->block_type }}</span></td>
                    <td><code>{{ $rule->ip_address ?? $rule->country_code }}</code></td>
                    <td>{{ $rule->reason ?? '-' }}</td>
                    <td>{{ $rule->hits }}</td>
                    <td><span style="color:{{ $rule->is_active ? '#22c55e' : '#ef4444' }};">{{ $rule->is_active ? 'Active' : 'Inactive' }}</span></td>
                    <td style="font-size:11px;">{{ $rule->created_at->diffForHumans() }}</td>
                    <td style="display:flex;gap:4px;">
                        <form method="POST" action="{{ route('admin.soc.blocking.toggle', $rule) }}" style="display:inline;">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-secondary" style="padding:3px 8px;font-size:11px;">
                                <i class="fa-solid {{ $rule->is_active ? 'fa-pause' : 'fa-play' }}"></i>
                            </button>
                        </form>
                        <form method="POST" action="{{ route('admin.soc.blocking.delete', $rule) }}" style="display:inline;" onsubmit="return confirm('Remove this block rule?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" style="padding:3px 8px;font-size:11px;"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" style="text-align:center;padding:30px;color:var(--text-muted);">No block rules yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
function toggleBlockType() {
    const type = document.getElementById('blockType').value;
    document.getElementById('ipField').style.display = type === 'ip' ? 'block' : 'none';
    document.getElementById('countryField').style.display = type === 'country' ? 'block' : 'none';
}
</script>
@endsection
