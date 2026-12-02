<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureTrainingAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();
        
        if (!$user) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        $courseId = $request->route('course_id') ?? $request->route('course');
        $videoId = $request->route('video_id') ?? $request->route('video');

        if ($courseId) {
            $enrollment = $user->trainingEnrollments()
                ->where('course_id', $courseId)
                ->first();

            if (!$enrollment) {
                return response()->json([
                    'message' => 'Not enrolled in this course.',
                    'requires_enrollment' => true,
                ], 403);
            }

            if (!$enrollment->isPaid() && !$enrollment->course->is_free) {
                return response()->json([
                    'message' => 'Payment required to access this course.',
                    'requires_payment' => true,
                ], 402);
            }

            if ($videoId) {
                $video = \App\Models\TrainingVideo::find($videoId);
                if ($video && !$enrollment->canAccessVideo($video)) {
                    return response()->json([
                        'message' => 'This video requires course purchase.',
                        'requires_payment' => true,
                    ], 402);
                }
            }

            // Attach enrollment to request for controllers
            $request->merge(['training_enrollment' => $enrollment]);
        }

        return $next($request);
    }
}