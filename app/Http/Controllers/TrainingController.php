<?php

namespace App\Http\Controllers;

use App\Models\TrainingCourse;
use App\Models\TrainingModule;
use App\Models\TrainingVideo;
use App\Models\TrainingEnrollment;
use App\Models\TrainingProgress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TrainingController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        $enrollments = $user->trainingEnrollments()
            ->with(['course.modules.videos', 'progress'])
            ->get();
        
        $availableCourses = TrainingCourse::published()
            ->whereDoesntHave('enrollments', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            })
            ->with('category')
            ->get();

        return view('training.student.dashboard', compact('enrollments', 'availableCourses'));
    }

    public function showCourse(TrainingCourse $course)
    {
        $user = Auth::user();
        
        $enrollment = $user->trainingEnrollments()
            ->where('course_id', $course->id)
            ->first();

        if (!$enrollment && !$course->is_free) {
            return redirect()->route('training.enroll', $course)
                ->with('error', 'Please enroll in this course first.');
        }

        $modules = $course->modules()
            ->with(['videos' => function ($q) use ($enrollment) {
                if ($enrollment && !$enrollment->isPaid()) {
                    $q->where('is_free_preview', true);
                }
            }])
            ->get();

        $progress = [];
        if ($enrollment) {
            $progress = $enrollment->progress()
                ->whereIn('video_id', $modules->flatMap->videos->pluck('id'))
                ->get()
                ->keyBy('video_id');
        }

        return view('training.student.course', compact('course', 'modules', 'enrollment', 'progress'));
    }

    public function showVideo(TrainingCourse $course, TrainingVideo $video)
    {
        $user = Auth::user();
        
        $enrollment = $user->trainingEnrollments()
            ->where('course_id', $course->id)
            ->first();

        if (!$enrollment && !$course->is_free) {
            abort(403, 'Not enrolled in this course.');
        }

        if (!$enrollment->canAccessVideo($video)) {
            abort(403, 'This video requires course purchase.');
        }

        $modules = $course->modules()->with('videos')->get();
        $allVideos = $modules->flatMap->videos;
        
        $currentIndex = $allVideos->search(fn($v) => $v->id === $video->id);
        $nextVideo = $allVideos->get($currentIndex + 1);
        $prevVideo = $allVideos->get($currentIndex - 1);

        $progress = $enrollment ? $enrollment->progress()
            ->where('video_id', $video->id)
            ->first() : null;

        return view('training.student.video', compact(
            'course', 'video', 'modules', 'enrollment', 
            'progress', 'nextVideo', 'prevVideo', 'allVideos'
        ));
    }

    public function updateProgress(Request $request, TrainingVideo $video)
    {
        $request->validate([
            'watched_seconds' => 'required|integer|min:0',
            'total_seconds' => 'required|integer|min:1',
            'watch_positions' => 'nullable|array',
        ]);

        $user = Auth::user();
        $enrollment = $user->trainingEnrollments()
            ->where('course_id', $video->module->course_id)
            ->first();

        if (!$enrollment) {
            return response()->json(['message' => 'Not enrolled.'], 403);
        }

        $progress = TrainingProgress::firstOrCreate(
            ['enrollment_id' => $enrollment->id, 'video_id' => $video->id],
            ['total_seconds' => $request->total_seconds]
        );

        $progress->updateProgress(
            $request->watched_seconds,
            $request->total_seconds
        );

        if ($request->watch_positions) {
            $progress->update(['watch_positions' => $request->watch_positions]);
        }

        return response()->json([
            'success' => true,
            'progress' => $progress->fresh(),
            'course_progress' => $enrollment->fresh()->progress_percentage,
        ]);
    }

    public function markCompleted(Request $request, TrainingVideo $video)
    {
        $user = Auth::user();
        $enrollment = $user->trainingEnrollments()
            ->where('course_id', $video->module->course_id)
            ->first();

        if (!$enrollment) {
            return response()->json(['message' => 'Not enrolled.'], 403);
        }

        $progress = TrainingProgress::firstOrCreate(
            ['enrollment_id' => $enrollment->id, 'video_id' => $video->id],
            ['total_seconds' => $video->duration_seconds]
        );

        $progress->markCompleted();

        return response()->json([
            'success' => true,
            'course_progress' => $enrollment->fresh()->progress_percentage,
        ]);
    }

    public function enroll(Request $request, TrainingCourse $course)
    {
        $user = Auth::user();
        
        $existing = $user->trainingEnrollments()
            ->where('course_id', $course->id)
            ->first();

        if ($existing) {
            return redirect()->route('training.course', $course);
        }

        if ($course->is_free) {
            $enrollment = TrainingEnrollment::create([
                'user_id' => $user->id,
                'course_id' => $course->id,
                'status' => 'active',
                'payment_status' => 'paid',
                'amount_paid' => 0,
                'enrolled_at' => now(),
            ]);
            
            return redirect()->route('training.course', $course)
                ->with('success', 'Enrolled successfully!');
        }

        // Redirect to payment page for paid courses
        return view('training.student.payment', compact('course'));
    }

    public function processPayment(Request $request, TrainingCourse $course)
    {
        $request->validate([
            'payment_method' => 'required|in:mobile_money,card,bank_transfer',
            'amount' => 'required|numeric|min:0',
        ]);

        $user = Auth::user();
        
        $enrollment = TrainingEnrollment::create([
            'user_id' => $user->id,
            'course_id' => $course->id,
            'status' => 'active',
            'payment_status' => 'paid',
            'amount_paid' => $request->amount,
            'payment_reference' => 'TRN-' . strtoupper(uniqid()),
            'enrolled_at' => now(),
        ]);

        return redirect()->route('training.course', $course)
            ->with('success', 'Payment successful! You now have access to the course.');
    }
}