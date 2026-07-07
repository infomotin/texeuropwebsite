<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Services\ImageOptimizer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class OptimizationController extends Controller
{
    public function index()
    {
        $settings = SiteSetting::all()->keyBy('key');

        // Walk storage to count images and calculate size
        $imageStats = $this->getImageStats();

        return view('admin.optimization.index', compact('settings', 'imageStats'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'optimization_enabled' => 'in:0,1',
            'optimization_max_width' => 'required|integer|min:100|max:4000',
            'optimization_max_height' => 'required|integer|min:100|max:4000',
            'optimization_quality' => 'required|integer|min:10|max:100',
            'optimization_convert_webp' => 'in:0,1',
            'optimization_keep_original' => 'in:0,1',
        ]);

        SiteSetting::set('optimization_enabled', $request->input('optimization_enabled', '0'), 'optimization', 'toggle');
        SiteSetting::set('optimization_max_width', $request->optimization_max_width, 'optimization', 'number');
        SiteSetting::set('optimization_max_height', $request->optimization_max_height, 'optimization', 'number');
        SiteSetting::set('optimization_quality', $request->optimization_quality, 'optimization', 'number');
        SiteSetting::set('optimization_convert_webp', $request->input('optimization_convert_webp', '0'), 'optimization', 'toggle');
        SiteSetting::set('optimization_keep_original', $request->input('optimization_keep_original', '0'), 'optimization', 'toggle');

        return back()->with('success', 'Optimization settings saved.');
    }

    public function scanAll(ImageOptimizer $optimizer)
    {
        $results = [
            'processed' => 0,
            'skipped' => 0,
            'errors' => 0,
            'saved_bytes' => 0,
            'webp_generated' => 0,
        ];

        $directories = [
            'uploads/posts',
            'uploads/albums',
            'uploads/page_builder',
            'uploads/dynamic',
            'uploads/sliders',
            'uploads/header_banners',
            'uploads/footer_contents',
            'uploads/product_categories',
            'uploads/products',
            'uploads/downloadable_documents',
            'uploads/clients',
            'uploads/award_certifications',
            'uploads/job_circulars',
        ];

        foreach ($directories as $dir) {
            if (!Storage::disk('public')->exists($dir)) {
                continue;
            }

            $files = Storage::disk('public')->files($dir);

            foreach ($files as $file) {
                $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
                    continue;
                }
                if (str_contains($file, '.original.')) {
                    continue;
                }

                $fullPath = Storage::disk('public')->path($file);
                $originalSize = @filesize($fullPath);

                if (!$originalSize) {
                    $results['skipped']++;
                    continue;
                }

                try {
                    $optimizer->optimize($fullPath);

                    if (file_exists($fullPath)) {
                        $newSize = filesize($fullPath);
                        $results['saved_bytes'] += max(0, $originalSize - $newSize);
                    }

                    // Count WebP generation
                    $webpPath = pathinfo($fullPath, PATHINFO_DIRNAME) . '/' .
                                pathinfo($fullPath, PATHINFO_FILENAME) . '.webp';
                    if (file_exists($webpPath)) {
                        $results['webp_generated']++;
                    }

                    $results['processed']++;
                } catch (\Exception $e) {
                    $results['errors']++;
                    Log::warning('Image optimization failed: ' . $file . ' - ' . $e->getMessage());
                }
            }
        }

        $savedKb = round($results['saved_bytes'] / 1024, 1);

        return back()->with('success', "Done. Processed {$results['processed']} images, skipped {$results['skipped']}, errors {$results['errors']}. Saved ~{$savedKb} KB. Generated {$results['webp_generated']} WebP files.");
    }

    public function reset()
    {
        SiteSetting::set('optimization_enabled', '1', 'optimization', 'toggle');
        SiteSetting::set('optimization_max_width', '1920', 'optimization', 'number');
        SiteSetting::set('optimization_max_height', '1920', 'optimization', 'number');
        SiteSetting::set('optimization_quality', '80', 'optimization', 'number');
        SiteSetting::set('optimization_convert_webp', '1', 'optimization', 'toggle');
        SiteSetting::set('optimization_keep_original', '0', 'optimization', 'toggle');

        return back()->with('success', 'Optimization settings reset to defaults.');
    }

    private function getImageStats(): array
    {
        $totalFiles = 0;
        $totalSize = 0;
        $webpFiles = 0;

        $dirs = ['uploads'];
        foreach ($dirs as $dir) {
            if (!Storage::disk('public')->exists($dir)) {
                continue;
            }
            $allFiles = Storage::disk('public')->allFiles($dir);
            foreach ($allFiles as $file) {
                $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg'], true)) {
                    $totalFiles++;
                    $size = Storage::disk('public')->size($file);
                    $totalSize += $size;
                    if ($ext === 'webp') {
                        $webpFiles++;
                    }
                }
            }
        }

        return [
            'total_files' => $totalFiles,
            'total_size_mb' => round($totalSize / 1024 / 1024, 2),
            'webp_files' => $webpFiles,
        ];
    }
}
