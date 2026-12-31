@extends('layouts/admin')
@section('title', 'About Us Management')
@section('content')
    @php
        $latestAbout = $abouts->first();
        $latestStats = $latestAbout->stats ?? [];
        $statsCount =
            is_array($latestStats) && array_key_exists('items', $latestStats)
                ? count($latestStats['items'] ?? [])
                : count($latestStats);
        $commitmentCount = count($latestAbout->commitments['cards'] ?? []);
        $whyCount = count($latestAbout->why_choose_us['cards'] ?? []);
        $overviewImagesCount = count($latestAbout->overview['overview_images'] ?? []);
    @endphp
    <!-- Page Header -->
    <div
        style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; flex-wrap: wrap; gap: 12px;">
        <div>
            <h2 style="font-weight: 600; color: #ffffff; margin: 0;">
                About Us Management
            </h2>
            <p style="color: var(--text-muted); font-size: 14px; margin: 4px 0 0;">
                Manage dynamic About Us page records and sections.
            </p>
        </div>
        <div style="display: flex; gap: 10px;">
            <a href="{{ route('site.about-us') }}" target="_blank" class="btn btn-secondary">
                <i class="fa-solid fa-eye"></i> Preview Page
            </a>
            <a href="{{ route('admin.about.create') }}" class="btn btn-primary">
                <i class="fa-solid fa-plus"></i> Create New
            </a>
        </div>
    </div>
    <!-- About Records Table -->
    <div class="card">
        <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
            <span class="card-title">About Us Records</span>
            <span class="badge badge-success">Dynamic Content</span>
        </div>
        <div class="card-body" style="padding: 0;">
            @if ($abouts->isEmpty())
                <div style="text-align: center; padding: 50px 20px; color: var(--text-muted);">
                    <i class="fa-solid fa-file-lines"
                        style="font-size: 38px; opacity: 0.25; margin-bottom: 12px; display: block;"></i>
                    <p style="margin-bottom: 16px;">No About Us content has been created yet.</p>
                    <a href="{{ route('admin.about.create') }}" class="btn btn-primary">
                        <i class="fa-solid fa-plus"></i> Create About Page Content
                    </a>
                </div>
            @else
                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th style="width: 60px;">#</th>
                                <th>Overview Heading</th>
                                <th>Stats</th>
                                <th>Commitments</th>
                                <th>Why Cards</th>
                                <th>Status</th>
                                <th>Updated</th>
                                <th style="text-align: right;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($abouts as $index => $item)
                                <tr>
                                    <td>{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</td>
                                    <td>
                                        <strong
                                            style="color: #fff;">{{ $item->overview['who_heading'] ?? 'Untitled About Page' }}</strong>
                                        <div style="font-size: 12px; color: var(--text-muted);">
                                            {{ $item->overview['section_heading'] ?? 'Who We Are' }}
                                        </div>
                                    </td>
                                    <td>
                                        @php
                                            $itemStats = $item->stats ?? [];
                                            $itemStatsCount =
                                                is_array($itemStats) && array_key_exists('items', $itemStats)
                                                    ? count($itemStats['items'] ?? [])
                                                    : count($itemStats);
                                        @endphp
                                        {{ $itemStatsCount }} items
                                    </td>
                                    <td>{{ count($item->commitments['cards'] ?? []) }} cards</td>
                                    <td>{{ count($item->why_choose_us['cards'] ?? []) }} cards</td>
                                    <td>
                                        <form action="{{ route('admin.about.toggle', $item->id) }}" method="POST"
                                            style="display: inline-block;">
                                            @csrf
                                            <button type="submit" title="Click to toggle status"
                                                style="display: inline-flex; align-items: center; gap: 8px; background: transparent; border: none; cursor: pointer; padding: 0;">
                                                <span
                                                    style="position: relative; display: inline-block; width: 42px; height: 22px; border-radius: 999px; background: {{ $item->status === 'active' ? '#22c55e' : '#475569' }}; transition: background 0.2s;">
                                                    <span
                                                        style="position: absolute; top: 3px; {{ $item->status === 'active' ? 'left: 23px;' : 'left: 3px;' }} width: 16px; height: 16px; border-radius: 50%; background: #ffffff; transition: left 0.2s;"></span>
                                                </span>
                                                <span
                                                    class="badge {{ $item->status === 'active' ? 'badge-success' : 'badge-danger' }}">
                                                    {{ ucfirst($item->status) }}
                                                </span>
                                            </button>
                                        </form>
                                    </td>
                                    <td style="font-size: 12px; color: var(--text-muted);">
                                        {{ $item->updated_at ? $item->updated_at->format('d M Y') : '-' }}
                                    </td>
                                    <td style="text-align: right; white-space: nowrap;">
                                        <a href="{{ route('admin.about.edit', $item->id) }}" class="btn btn-secondary"
                                            style="padding: 6px 10px; font-size: 12px;" title="Edit">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>
                                        <form action="{{ route('admin.about.destroy', $item->id) }}" method="POST"
                                            style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger"
                                                style="padding: 6px 10px; font-size: 12px;"
                                                onclick="return confirm('Delete this About Us record?');" title="Delete">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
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
