@extends('layouts.admin')
@section('title', 'Crawl Job #' . $crawlJob->id)

@section('styles')
<style>
.img-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(160px,1fr)); gap:12px; }
.img-grid-item { background:var(--bg-dark); border:1px solid var(--border-color); border-radius:6px; overflow:hidden; transition:border-color 0.2s; position:relative; }
.img-grid-item:hover { border-color:var(--primary); }
.img-grid-item img { width:100%; height:120px; object-fit:cover; display:block; }
.img-grid-item .img-info { padding:6px 8px; font-size:10px; color:var(--text-muted); }
.img-grid-item .img-info .img-name { overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
.img-grid-item .img-check { position:absolute; top:6px; left:6px; }
.img-grid-item.selected { border-color:#22c55e; box-shadow:0 0 0 1px #22c55e; }
.tab-nav { display:flex; gap:0; border-bottom:2px solid var(--border-color); margin-bottom:20px; }
.tab-nav a { padding:10px 20px; font-size:13px; font-weight:500; color:var(--text-muted); border-bottom:2px solid transparent; margin-bottom:-2px; text-decoration:none; transition:all 0.2s; }
.tab-nav a:hover { color:#fff; }
.tab-nav a.active { color:var(--primary); border-bottom-color:var(--primary); }
.tab-nav a i { margin-right:5px; }
.batch-bar { background:var(--bg-input); padding:10px 14px; border-radius:6px; margin-bottom:14px; display:flex; gap:8px; align-items:center; font-size:12px; }
.content-text { white-space:pre-wrap; word-break:break-word; font-family:monospace; font-size:11px; color:var(--text-muted); max-height:600px; overflow-y:auto; padding:12px; background:var(--bg-input); border-radius:4px; }
</style>
@endsection

@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
    <div>
        <h2 style="font-weight:600;color:#fff;"><i class="fa-solid fa-spider" style="color:var(--primary);"></i> Crawl Job #{{ $crawlJob->id }}</h2>
        <p style="color:var(--text-muted);font-size:13px;">
            Target: <code>{{ $crawlJob->target_url }}</code>
            @if($crawlJob->auth_username)
                <span style="margin-left:10px;color:#f97316;"><i class="fa-solid fa-lock"></i> Authenticated</span>
            @endif
        </p>
    </div>
    <div style="display:flex;gap:6px;">
        <a href="{{ route('admin.soc.crawler') }}" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Back</a>
        @if(count($allImages) > 0)
            <a href="{{ route('admin.soc.crawler.download-all', $crawlJob) }}" class="btn btn-primary"><i class="fa-solid fa-download"></i> Download All ZIP</a>
        @endif
        <button type="button" class="btn btn-info" onclick="showExportPanel()"><i class="fa-solid fa-file-export"></i> Export Data</button>
    </div>
</div>

<div style="display:flex;gap:15px;margin-bottom:20px;flex-wrap:wrap;">
    <div class="stat-item"><div class="stat-num">{{ $crawlJob->pages_crawled }}</div><div class="stat-label">Pages</div></div>
    <div class="stat-item"><div class="stat-num">{{ count($allImages) }}</div><div class="stat-label">Images</div></div>
    <div class="stat-item"><div class="stat-num">{{ $crawlJob->total_size ? number_format($crawlJob->total_size / 1024, 1) . ' KB' : '0 KB' }}</div><div class="stat-label">Size</div></div>
    <div class="stat-item"><div class="stat-num" style="color:{{ $crawlJob->status === 'completed' ? '#22c55e' : ($crawlJob->status === 'failed' ? '#ef4444' : '#f97316') }};">{{ $crawlJob->status }}</div><div class="stat-label">Status</div></div>
</div>

<div id="exportPanel" style="display:none;background:var(--bg-input);border:1px solid var(--border-color);border-radius:8px;padding:16px;margin-bottom:20px;">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
        <strong style="color:#fff;"><i class="fa-solid fa-file-export" style="color:var(--primary);"></i> Export Crawled Data</strong>
        <button type="button" class="btn btn-sm btn-secondary" onclick="hideExportPanel()" style="padding:2px 8px;"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <form method="POST" action="{{ route('admin.soc.crawler.export', $crawlJob) }}" target="_blank">
        @csrf
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
            <div>
                <label style="font-size:12px;color:var(--text-muted);display:block;margin-bottom:6px;">Export Format</label>
                <div style="display:flex;gap:8px;flex-wrap:wrap;">
                    <label class="btn btn-sm" style="cursor:pointer;background:var(--bg-dark);border:1px solid var(--border-color);padding:8px 14px;border-radius:6px;">
                        <input type="radio" name="format" value="csv" checked onchange="updateFormatLabel()"> <i class="fa-solid fa-file-csv"></i> CSV
                    </label>
                    <label class="btn btn-sm" style="cursor:pointer;background:var(--bg-dark);border:1px solid var(--border-color);padding:8px 14px;border-radius:6px;">
                        <input type="radio" name="format" value="xlsx" onchange="updateFormatLabel()"> <i class="fa-solid fa-file-excel"></i> Excel
                    </label>
                    <label class="btn btn-sm" style="cursor:pointer;background:var(--bg-dark);border:1px solid var(--border-color);padding:8px 14px;border-radius:6px;">
                        <input type="radio" name="format" value="txt" onchange="updateFormatLabel()"> <i class="fa-solid fa-file-lines"></i> TXT
                    </label>
                    <label class="btn btn-sm" style="cursor:pointer;background:var(--bg-dark);border:1px solid var(--border-color);padding:8px 14px;border-radius:6px;">
                        <input type="radio" name="format" value="doc" onchange="updateFormatLabel()"> <i class="fa-solid fa-file-word"></i> Word
                    </label>
                </div>
            </div>
            <div>
                <label style="font-size:12px;color:var(--text-muted);display:block;margin-bottom:6px;">Preprocessing</label>
                <div style="display:flex;flex-direction:column;gap:4px;font-size:12px;">
                    <label><input type="checkbox" name="preprocess[]" value="strip_html"> Strip HTML tags (plain text)</label>
                    <label><input type="checkbox" name="preprocess[]" value="extract_links"> Extract only links (URLs)</label>
                    <label><input type="checkbox" name="preprocess[]" value="extract_images"> Extract only image sources</label>
                    <label><input type="checkbox" name="preprocess[]" value="dedup_lines"> Remove duplicate lines</label>
                </div>
            </div>
        </div>
        <div style="font-size:11px;color:var(--text-muted);margin:8px 0;">{{ $crawlJob->pages->count() }} pages will be exported. Content limited to 32,000 chars per cell.</div>
        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-download"></i> <span id="exportBtnLabel">Download CSV</span></button>
    </form>
</div>

<div class="tab-nav">
    <a href="#" class="active" onclick="switchTab(event,'pages')"><i class="fa-solid fa-file-lines"></i> Pages ({{ $crawlJob->pages->count() }})</a>
    <a href="#" onclick="switchTab(event,'images')"><i class="fa-solid fa-image"></i> Images ({{ count($allImages) }})</a>
    <a href="#" onclick="switchTab(event,'content')"><i class="fa-solid fa-code"></i> Content</a>
</div>

<!-- PAGES TAB -->
<div id="tab-pages" class="tab-content">
    <div class="card">
        <div class="card-header">Crawled Pages</div>
        <div class="card-body" style="padding:0;">
            <table class="table" style="font-size:12px;">
                <thead><tr><th>URL</th><th>Title</th><th>Status</th><th>Images</th></tr></thead>
                <tbody>
                @foreach($crawlJob->pages as $page)
                    <tr>
                        <td style="max-width:250px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;" title="{{ $page->url }}"><code>{{ $page->url }}</code></td>
                        <td>{{ $page->title ?: '-' }}</td>
                        <td>{{ $page->http_status ?? '-' }}</td>
                        <td>{{ $page->downloaded_files ? count($page->downloaded_files) : 0 }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- IMAGES TAB -->
<div id="tab-images" class="tab-content" style="display:none;">
    <div class="batch-bar" id="batchBar">
        <label><input type="checkbox" id="selectAllImg" onchange="toggleSelectAll()"> Select All</label>
        <span style="color:var(--text-muted);" id="selectedCount">0 selected</span>
        <button type="button" class="btn btn-sm btn-primary" onclick="downloadSelected()" id="downloadSelectedBtn" disabled><i class="fa-solid fa-download"></i> Download Selected</button>
        <form method="POST" id="downloadSelectedForm" style="display:none;" action="{{ route('admin.soc.crawler.download-selected', $crawlJob) }}">
            @csrf
            <input type="hidden" name="files" id="downloadSelectedInput">
        </form>
        <button type="button" class="btn btn-sm btn-danger" onclick="deleteSelected()" id="deleteSelectedBtn" disabled><i class="fa-solid fa-trash"></i> Delete Selected</button>
        <form method="POST" id="deleteSelectedForm" style="display:none;" action="{{ route('admin.soc.crawler.delete-selected', $crawlJob) }}">
            @csrf @method('DELETE')
            <input type="hidden" name="files" id="deleteSelectedInput">
        </form>
    </div>

    @if(count($allImages))
        <div class="img-grid" id="imageGrid">
            @foreach($allImages as $img)
                <div class="img-grid-item" data-path="{{ $img['path'] }}" onclick="toggleImg(this)">
                    <input type="checkbox" class="img-check" value="{{ $img['path'] }}" onchange="updateCount()">
                    <img src="{{ $img['url'] }}" alt="{{ $img['name'] }}" loading="lazy" onerror="this.parentElement.style.display='none'">
                    <div class="img-info">
                        <div class="img-name" title="{{ $img['name'] }}">{{ $img['name'] }}</div>
                        <div>{{ $img['size'] ? number_format($img['size'] / 1024, 1) . ' KB' : '-' }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="card"><div class="card-body" style="text-align:center;padding:40px;color:var(--text-muted);">No images downloaded.</div></div>
    @endif
</div>

<!-- CONTENT TAB -->
<div id="tab-content" class="tab-content" style="display:none;">
    <div class="card">
        <div class="card-header">Page Content Preview</div>
        <div class="card-body" style="padding:0;">
            <table class="table" style="font-size:12px;">
                <thead><tr><th style="width:300px;">URL</th><th>Content Preview</th></tr></thead>
                <tbody>
                @foreach($crawlJob->pages as $page)
                    <tr>
                        <td style="max-width:280px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;" title="{{ $page->url }}"><code>{{ $page->url }}</code></td>
                        <td>
                            <div class="content-text">{{ strip_tags(mb_substr($page->content, 0, 2000)) }}</div>
                            @if(mb_strlen($page->content) > 2000)
                                <div style="margin-top:4px;font-size:11px;color:var(--text-muted);">Showing first 2000 of {{ mb_strlen($page->content) }} characters</div>
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function switchTab(e, tab) {
    e.preventDefault();
    document.querySelectorAll('.tab-nav a').forEach(a => a.classList.remove('active'));
    e.target.closest('a').classList.add('active');
    document.querySelectorAll('.tab-content').forEach(t => t.style.display = 'none');
    document.getElementById('tab-' + tab).style.display = 'block';
}

function toggleImg(el) {
    const cb = el.querySelector('.img-check');
    cb.checked = !cb.checked;
    el.classList.toggle('selected', cb.checked);
    updateCount();
}

function toggleSelectAll() {
    const checked = document.getElementById('selectAllImg').checked;
    document.querySelectorAll('.img-check').forEach(cb => {
        cb.checked = checked;
        cb.closest('.img-grid-item').classList.toggle('selected', checked);
    });
    updateCount();
}

function updateCount() {
    const selected = document.querySelectorAll('.img-check:checked').length;
    document.getElementById('selectedCount').textContent = selected + ' selected';
    document.getElementById('downloadSelectedBtn').disabled = selected === 0;
    document.getElementById('deleteSelectedBtn').disabled = selected === 0;
}

function showExportPanel() { document.getElementById('exportPanel').style.display = 'block'; }
function hideExportPanel() { document.getElementById('exportPanel').style.display = 'none'; }
function updateFormatLabel() {
    const fmt = document.querySelector('input[name="format"]:checked').value;
    const labels = {csv:'CSV',xlsx:'Excel',txt:'TXT',doc:'Word'};
    document.getElementById('exportBtnLabel').textContent = 'Download ' + (labels[fmt]||fmt);
}
function getSelectedFiles() {
    return Array.from(document.querySelectorAll('.img-check:checked')).map(cb => cb.value);
}

function downloadSelected() {
    const files = getSelectedFiles();
    if (!files.length) return;
    document.getElementById('downloadSelectedInput').value = JSON.stringify(files);
    document.getElementById('downloadSelectedForm').submit();
}

function deleteSelected() {
    const files = getSelectedFiles();
    if (!files.length || !confirm('Delete ' + files.length + ' selected image(s)?')) return;
    document.getElementById('deleteSelectedInput').value = JSON.stringify(files);
    document.getElementById('deleteSelectedForm').submit();
}
</script>
@endsection
