@extends('layouts/admin')

@section('title', 'Global Search Results')

@section('content')
<div style="margin-bottom: 30px;">
    <h2 style="font-weight: 600; color: #ffffff;">Search Results</h2>
    <p style="color: var(--text-muted); font-size: 14px;">Found {{ count($results) }} matches for query: <strong>"{{ $q }}"</strong></p>
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title"><i class="fa-solid fa-magnifying-glass"></i> Matched Items</span>
    </div>
    <div class="card-body">
        @if(empty($results))
            <div style="text-align: center; padding: 40px; color: var(--text-muted);">
                <i class="fa-solid fa-circle-info" style="font-size: 40px; margin-bottom: 15px; color: var(--primary);"></i>
                <p style="font-size: 16px;">No matches found for your search query. Try different keywords.</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th style="width: 50px;">Type</th>
                            <th>Title / Key</th>
                            <th>Description / Value</th>
                            <th style="width: 100px; text-align: right;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($results as $result)
                        <tr>
                            <td>
                                <div style="width: 32px; height: 32px; border-radius: 6px; background: rgba(255,255,255,0.05); display: flex; align-items: center; justify-content: center; color: var(--primary);">
                                    <i class="{{ $result['icon'] }}"></i>
                                </div>
                            </td>
                            <td>
                                <div style="font-weight: 600; color: #fff;">{{ $result['title'] }}</div>
                                <span class="badge badge-info" style="font-size: 10px; margin-top: 4px;">{{ $result['type'] }}</span>
                            </td>
                            <td style="color: var(--text-muted); font-size: 13px;">
                                {{ $result['desc'] }}
                            </td>
                            <td style="text-align: right;">
                                <a href="{{ $result['url'] }}" class="btn btn-primary btn-sm">
                                    <i class="fa-solid fa-pen-to-square"></i> Edit
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
