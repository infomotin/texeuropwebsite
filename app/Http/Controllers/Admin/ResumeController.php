<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Resume;
use App\Models\JobCircular;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ResumeController extends Controller
{
    /**
     * Display a listing of applicants' resumes.
     */
    public function index(Request $request)
    {
        $circularId = $request->query('job_circular_id');
        
        $query = Resume::with('jobCircular');

        if ($circularId) {
            $query->where('job_circular_id', $circularId);
        }

        $resumes = $query->latest()->paginate(10);
        $circulars = JobCircular::all();

        return view('admin.resumes.index', compact('resumes', 'circulars', 'circularId'));
    }

    /**
     * Download the resume file.
     */
    public function download($id)
    {
        $resume = Resume::findOrFail($id);

        if (!Storage::disk('public')->exists($resume->resume_file)) {
            return back()->with('error', 'File not found on storage.');
        }

        return Storage::disk('public')->download($resume->resume_file);
    }

    /**
     * Update status of applicant.
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,reviewed,rejected,hired',
        ]);

        $resume = Resume::findOrFail($id);
        $resume->update([
            'status' => $request->status,
        ]);

        return redirect()->route('admin.resumes.index')
            ->with('success', 'Applicant status updated successfully.');
    }

    /**
     * Remove the resume.
     */
    public function destroy($id)
    {
        $resume = Resume::findOrFail($id);

        // Delete file
        if (Storage::disk('public')->exists($resume->resume_file)) {
            Storage::disk('public')->delete($resume->resume_file);
        }

        $resume->delete();

        return redirect()->route('admin.resumes.index')
            ->with('success', 'Resume record deleted successfully.');
    }
}
