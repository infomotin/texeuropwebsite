@extends('layouts/admin')

@section('title', 'Manage Resumes')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
    <div>
        <h2 style="font-weight: 600; color: #ffffff;">Job Applications</h2>
        <p style="color: var(--text-muted); font-size: 14px;">Review submitted resumes and CV files for open positions.</p>
    </div>
    
    <!-- Filter Bar -->
    <form action="{{ route('admin.resumes.index') }}" method="GET" style="display: flex; gap: 10px; align-items: center;">
        <select name="job_circular_id" class="form-control" style="width: 250px; margin-bottom: 0;" onchange="this.form.submit()">
            <option value="">-- All Circulars --</option>
            @foreach($circulars as $circ)
                <option value="{{ $circ->id }}" {{ $circularId == $circ->id ? 'selected' : '' }}>{{ $circ->title }}</option>
            @endforeach
        </select>
        @if($circularId)
            <a href="{{ route('admin.resumes.index') }}" class="btn btn-secondary" style="background-color: var(--border-color); padding: 9px 12px;"><i class="fa-solid fa-xmark"></i> Clear</a>
        @endif
    </form>
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title">Applicants List</span>
    </div>
    <div class="card-body" style="padding: 0;">
        @if($resumes->isEmpty())
            <p style="color: var(--text-muted); font-size: 14px; padding: 30px; text-align: center;">No job applications found matching filter parameters.</p>
        @else
            <div class="table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Applicant</th>
                            <th>Applied Position</th>
                            <th>Cover Letter</th>
                            <th>Status</th>
                            <th>Applied Date</th>
                            <th style="width: 280px; text-align: right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($resumes as $res)
                        <tr>
                            <td>
                                <strong>{{ $res->applicant_name }}</strong>
                                <div style="font-size: 11px; color: var(--text-muted);"><i class="fa-regular fa-envelope"></i> {{ $res->applicant_email }}</div>
                            </td>
                            <td>
                                @if($res->jobCircular)
                                    <span style="font-weight: 500; color: var(--secondary);">{{ $res->jobCircular->title }}</span>
                                @else
                                    <span style="color: var(--text-muted);">General application</span>
                                @endif
                            </td>
                            <td>
                                @if($res->cover_letter)
                                    {{ Str::limit($res->cover_letter, 50) }}
                                @else
                                    <span style="color: var(--text-muted); font-size: 11px;">No cover letter</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ $res->status == 'hired' ? 'badge-success' : ($res->status == 'pending' ? 'badge-warning' : ($res->status == 'rejected' ? 'badge-danger' : 'badge-info')) }}">
                                    {{ $res->status }}
                                </span>
                            </td>
                            <td>{{ $res->created_at->format('M d, Y') }}</td>
                            <td style="text-align: right;">
                                <div style="display: flex; justify-content: flex-end; align-items: center; gap: 8px;">
                                    <!-- Download resume -->
                                    @if(Auth::user()->hasPermission('download-resumes'))
                                        <a href="{{ route('admin.resumes.download', $res->id) }}" class="btn btn-primary btn-sm" title="Download CV File">
                                            <i class="fa-solid fa-file-arrow-down"></i> CV
                                        </a>
                                    @endif

                                    <!-- Update Status form -->
                                    @if(Auth::user()->hasPermission('manage-resumes'))
                                        <form action="{{ route('admin.resumes.status', $res->id) }}" method="POST" style="display: inline-flex; align-items: center; margin-bottom: 0;">
                                            @csrf
                                            @method('PUT')
                                            <select name="status" class="form-control" style="font-size: 11px; height: 28px; width: 100px; padding: 2px 5px; margin-bottom: 0; background: var(--bg-card);" onchange="this.form.submit()">
                                                <option value="pending" {{ $res->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                                <option value="reviewed" {{ $res->status == 'reviewed' ? 'selected' : '' }}>Reviewed</option>
                                                <option value="rejected" {{ $res->status == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                                <option value="hired" {{ $res->status == 'hired' ? 'selected' : '' }}>Hired</option>
                                            </select>
                                        </form>
                                    @endif

                                    <!-- Delete CV -->
                                    @if(Auth::user()->hasPermission('manage-resumes'))
                                        <form action="{{ route('admin.resumes.destroy', $res->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this applicant resume record?');" style="margin-bottom: 0;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" style="padding: 4px 8px;">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div style="padding: 20px; border-top: 1px solid var(--border-color);">
                <x-admin-pagination :paginator="$resumes" />
            </div>
        @endif
    </div>
</div>
@endsection
