<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\RecognitionJob;
use App\Jobs\StartVastaiInstance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RecognitionController extends Controller
{
    /**
     * Upload an image for recognition.
     */
    public function upload(Request $request)
    {
        $request->validate([
            'images.*' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'company_id' => 'required|exists:companies,id',
            'weight' => 'nullable|numeric'
        ]);

        $jobs = [];
        if($request->hasFile('images')) {
            foreach($request->file('images') as $image) {
                $path = $image->store('recognitions', 's3');
                
                $job = RecognitionJob::create([
                    'company_id' => $request->company_id,
                    'image_path' => $path,
                    'weight' => $request->weight,
                    'status' => 'pending'
                ]);

                StartVastaiInstance::dispatch($job);
                $jobs[] = $job;
            }
        }

        return response()->json([
            'message' => 'Jobs created successfully',
            'jobs' => $jobs
        ]);
    }

    /**
     * Get pending jobs (for AI worker).
     */
    public function pending()
    {
        $jobs = RecognitionJob::where('status', 'pending')->get();
        
        foreach ($jobs as $job) {
            $job->update(['status' => 'processing']);
        }

        return response()->json($jobs);
    }

    /**
     * Mark job as completed (for AI worker).
     */
    public function complete(Request $request, RecognitionJob $job)
    {
        $request->validate([
            'result' => 'required|array',
        ]);

        $job->update([
            'status' => 'completed',
            'result' => $request->result,
        ]);

        return response()->json(['message' => 'Job completed successfully.']);
    }
}
