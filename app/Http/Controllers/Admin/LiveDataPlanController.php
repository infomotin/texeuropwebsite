<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LiveDataPlan;
use App\Traits\HandlesDynamicFields;
use Illuminate\Http\Request;

class LiveDataPlanController extends Controller
{
    use HandlesDynamicFields;

    /**
     * Display a listing of planned social media posts.
     */
    public function index()
    {
        $plans = LiveDataPlan::orderBy('scheduled_at', 'asc')->paginate(10);
        return view('admin.live_data.index', compact('plans'));
    }

    /**
     * Show form to create a scheduled post.
     */
    public function create()
    {
        return view('admin.live_data.create');
    }

    /**
     * Store new scheduled post.
     */
    public function store(Request $request)
    {
        $request->validate([
            'platform' => 'required|in:facebook,twitter,linkedin',
            'title' => 'required|string|max:255',
            'post_content' => 'required|string',
            'scheduled_at' => 'nullable|date|after:now',
            'media_url' => 'nullable|url',
        ]);

        $this->validateDynamicFields($request, 'live_data_plans');

        $data = $request->only(['platform', 'title', 'post_content', 'scheduled_at', 'media_url']);
        $data['status'] = 'planned';
        
        $data['custom_fields'] = $this->processDynamicFields($request, 'live_data_plans');

        LiveDataPlan::create($data);

        return redirect()->route('admin.live_data.index')
            ->with('success', 'Social post scheduled successfully.');
    }

    /**
     * Show form to edit scheduled post.
     */
    public function edit($id)
    {
        $plan = LiveDataPlan::findOrFail($id);
        return view('admin.live_data.edit', compact('plan'));
    }

    /**
     * Update scheduled post.
     */
    public function update(Request $request, $id)
    {
        $plan = LiveDataPlan::findOrFail($id);

        $request->validate([
            'platform' => 'required|in:facebook,twitter,linkedin',
            'title' => 'required|string|max:255',
            'post_content' => 'required|string',
            'scheduled_at' => 'nullable|date|after:now',
            'media_url' => 'nullable|url',
        ]);

        $this->validateDynamicFields($request, 'live_data_plans');

        $data = $request->only(['platform', 'title', 'post_content', 'scheduled_at', 'media_url']);
        $data['custom_fields'] = $this->processDynamicFields($request, 'live_data_plans', $plan->custom_fields);

        $plan->update($data);

        return redirect()->route('admin.live_data.index')
            ->with('success', 'Social post configuration updated.');
    }

    /**
     * Delete scheduled post.
     */
    public function destroy($id)
    {
        $plan = LiveDataPlan::findOrFail($id);
        $plan->delete();

        return redirect()->route('admin.live_data.index')
            ->with('success', 'Scheduled post deleted.');
    }

    /**
     * Mock execution: Triggers immediate simulation post publish to social API.
     */
    public function executePost($id)
    {
        $plan = LiveDataPlan::findOrFail($id);

        // 90% success rate mock simulation
        $isSuccess = rand(1, 10) <= 9;
        
        if ($isSuccess) {
            $postId = rand(100000000, 999999999);
            $plan->update([
                'status' => 'posted',
                'response_log' => json_encode([
                    'status' => 'success',
                    'social_post_id' => $postId,
                    'platform' => $plan->platform,
                    'timestamp' => now()->toISOString(),
                    'message' => 'Successfully pushed content to ' . ucfirst($plan->platform) . ' API.',
                ], JSON_PRETTY_PRINT)
            ]);

            return redirect()->route('admin.live_data.index')
                ->with('success', 'Mock publish SUCCESS: Post pushed to ' . ucfirst($plan->platform) . ' API! (Post ID: ' . $postId . ')');
        } else {
            $plan->update([
                'status' => 'failed',
                'response_log' => json_encode([
                    'status' => 'error',
                    'error_code' => 500,
                    'platform' => $plan->platform,
                    'timestamp' => now()->toISOString(),
                    'message' => 'OAuth token handshake failed. Connection timed out on ' . ucfirst($plan->platform) . ' gateway.',
                ], JSON_PRETTY_PRINT)
            ]);

            return redirect()->route('admin.live_data.index')
                ->with('error', 'Mock publish FAILED: API connection timed out. Check response logs.');
        }
    }
}
