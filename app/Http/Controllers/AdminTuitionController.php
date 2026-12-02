<?php

namespace App\Http\Controllers;

use App\Models\TuitionStudent;
use App\Models\TuitionSchedule;
use App\Models\TuitionAssessment;
use App\Models\TuitionAssignment;
use App\Models\TuitionAttendance;
use App\Models\TuitionAssignmentSubmission;
use App\Models\TuitionQuizQuestion;
use App\Models\TuitionLiveLesson;
use App\Models\TuitionQuizAttempt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminTuitionController extends Controller
{
    /**
     * Dashboard overview with analytics
     */
    public function dashboard()
    {
        // Get statistics
        $totalStudents = TuitionStudent::count();
        $activeStudents = TuitionStudent::where('status', 'active')->count();
        $pendingStudents = TuitionStudent::where('status', 'pending')->count();
        $pendingPayments = TuitionStudent::whereIn('payment_status', ['pending', 'partial'])->count();

         // Revenue statistics (including partial payments)
        $totalRevenue = TuitionStudent::whereIn('payment_status', ['paid', 'partial'])->sum('amount_paid');
        
        
        // Option breakdown
        $option1Count = TuitionStudent::where('payment_option', 'option1')->count();
        $option2Count = TuitionStudent::where('payment_option', 'option2')->count();

        // Class level distribution
        $classDistribution = TuitionStudent::select('class_level', DB::raw('count(*) as count'))
            ->groupBy('class_level')
            ->get();

        // Gender distribution
        $genderDistribution = TuitionStudent::select('gender', DB::raw('count(*) as count'))
            ->groupBy('gender')
            ->get();

        // Monthly enrollments
        $monthlyEnrollments = TuitionStudent::select(
            DB::raw('MONTH(created_at) as month'),
            DB::raw('YEAR(created_at) as year'),
            DB::raw('count(*) as count')
        )
            ->groupBy('month', 'year')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->limit(12)
            ->get();

        // Recent enrollments
        $recentEnrollments = TuitionStudent::orderBy('created_at', 'desc')->limit(10)->get();

        // Recent payments
        $recentPayments = TuitionStudent::where('payment_status', 'paid')
            ->orderBy('updated_at', 'desc')
            ->limit(10)
            ->get();

        // Upcoming assignments
        $upcomingAssignments = TuitionAssignment::active()
            ->where('due_date', '>=', now()->toDateString())
            ->orderBy('due_date', 'asc')
            ->limit(5)
            ->get();

        // Payment status counts - use DB queries instead of loading all
        $paidCount = TuitionStudent::where('payment_status', 'paid')->count();
        $pendingCount = TuitionStudent::where('payment_status', 'pending')->count();
        $partialCount = TuitionStudent::where('payment_status', 'partial')->count();

        return view('admin.tuition.dashboard', compact(
            'totalStudents',
            'activeStudents',
            'pendingStudents',
            'pendingPayments',
            'totalRevenue',
            'option1Count',
            'option2Count',
            'classDistribution',
            'genderDistribution',
            'monthlyEnrollments',
            'recentEnrollments',
            'recentPayments',
            'upcomingAssignments',
            'paidCount',
            'pendingCount',
            'partialCount'
        ));
    }

    /**
     * List all students
     */
    public function students(Request $request)
    {
        $query = TuitionStudent::query();

        // Filter by status
        if ($request->status) {
            $query->where('status', $request->status);
        }

        // Filter by payment status
        if ($request->payment_status) {
            $query->where('payment_status', $request->payment_status);
        }

        // Filter by payment option
        if ($request->payment_option) {
            $query->where('payment_option', $request->payment_option);
        }

        // Filter by class level
        if ($request->class_level) {
            $query->where('class_level', $request->class_level);
        }

        // Search
        if ($request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('child_name', 'like', "%{$search}%")
                    ->orWhere('parent_guardian', 'like', "%{$search}%")
                    ->orWhere('phone_number', 'like', "%{$search}%")
                    ->orWhere('payment_reference', 'like', "%{$search}%");
            });
        }

        $students = $query->orderBy('created_at', 'desc')->paginate(20);
        $classLevels = TuitionStudent::distinct()->pluck('class_level');

        return view('admin.tuition.students', compact('students', 'classLevels'));
    }

    /**
     * Show student details
     */
    public function showStudent($id)
    {
        $student = TuitionStudent::with('assessments')->findOrFail($id);
        
        $schedules = TuitionSchedule::active()
            ->where('tuition_option', $student->payment_option)
            ->get();

        $assignments = TuitionAssignment::active()
            ->byClass($student->class_level)
            ->byOption($student->payment_option)
            ->orderBy('due_date', 'desc')
            ->get();

        return view('admin.tuition.student-details', compact('student', 'schedules', 'assignments'));
    }
    
    public function notifyStudent($id)
    {
        $student = TuitionStudent::with('assessments')->findOrFail($id);
        
        $schedules = TuitionSchedule::active()
            ->where('tuition_option', $student->payment_option)
            ->get();

        $assignments = TuitionAssignment::active()
            ->byClass($student->class_level)
            ->byOption($student->payment_option)
            ->orderBy('due_date', 'desc')
            ->get();
        
        if($student->payment_option=='option1')
        {
            $amount = 1000;
        }
        else{
            $amount = 1500;
        }
            
        $studentAmt = $amount - $student->amount_paid;
        
        $message = "Hello, Please this a reminder on the pending payment of GHS" .$studentAmt. " for ".$student->child_name." on Focus Home Based Tuition";
        
        //  //sms alert
        $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_URL => 'https://sms.arkesel.com/api/v2/sms/send',
            CURLOPT_HTTPHEADER => ['api-key: ZFRDQVFUVlZyQ0t1c3NsRllNc1U'],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => http_build_query([
                'sender' => 'TUITION',
                'message' => $message,
                'recipients' => [$student->phone_number],
            ]),
        ]);

        $response = curl_exec($curl);
        curl_close($curl);

       return back()->with('success', 'Parent Notified successfully.');
    }

    /**
     * Update student status
     */
    public function updateStatus(Request $request, $id)
    {
        $student = TuitionStudent::findOrFail($id);
        
        $validated = $request->validate([
            'status' => 'required|in:pending,approved,active,suspended,completed',
            'notes' => 'nullable|string',
        ]);

        $student->update([
            'status' => $validated['status'],
            'notes' => $validated['notes'] ?? $student->notes,
        ]);

        return back()->with('success', 'Student status updated successfully.');
    }

    /**
     * Update payment status
     */
    public function updatePayment(Request $request, $id)
    {
        $student = TuitionStudent::findOrFail($id);
        
        $validated = $request->validate([
            'amount_paid' => 'required|numeric|min:0',
            'payment_status' => 'required|in:pending,partial,paid,failed',
        ]);

        $student->update([
            'amount_paid' => $validated['amount_paid'],
            'payment_status' => $validated['payment_status'],
        ]);

        // Auto-update student status if fully paid
        if ($validated['payment_status'] === 'paid') {
            $expectedAmount = $student->payment_option === 'option1' ? 1000.00 : 1500.00;
            if ($validated['amount_paid'] >= $expectedAmount) {
                $student->update(['status' => 'active']);
            }
        }

        return back()->with('success', 'Payment status updated successfully.');
    }
    
    /***Thank Parent After Receiving Payment**/
    public function thankPayment(Request $request,$id)
    {
        $student = TuitionStudent::where('id',$id)->first();
        //dd($student->child_name);
        $message = $request->msg;
        
        //  //sms alert
        $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_URL => 'https://sms.arkesel.com/api/v2/sms/send',
            CURLOPT_HTTPHEADER => ['api-key: ZFRDQVFUVlZyQ0t1c3NsRllNc1U'],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => http_build_query([
                'sender' => 'TUITION',
                'message' => $message,
                'recipients' => [$student->phone_number],
            ]),
        ]);

        $response = curl_exec($curl);
        curl_close($curl);
        
        return back()->with('success', 'Message sent successfully.');
    }
    
    /**
     * Delete student
     */
    public function deleteStudent($id)
    {
        $student = TuitionStudent::findOrFail($id);
        $student->delete();

        return back()->with('success', 'Student deleted successfully.');
    }

    /**
     * Manage schedules
     */
    public function schedules(Request $request)
    {
        $query = TuitionSchedule::query();

        if ($request->day_of_week) {
            $query->byDay($request->day_of_week);
        }

        if ($request->tuition_option) {
            $query->byOption($request->tuition_option);
        }

        if ($request->subject) {
            $query->where('subject', $request->subject);
        }

        $schedules = $query->orderBy('day_of_week')->orderBy('start_time')->get();
        
        return view('admin.tuition.schedules', compact('schedules'));
    }

    /**
     * Create schedule
     */
    public function createSchedule(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'subject' => 'required|in:English Language,Science,Mathematics,Social Studies',
            'day_of_week' => 'required|in:Saturday,Sunday,Monday,Tuesday,Wednesday,Thursday,Friday',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
            'tuition_option' => 'required|in:option1,option2',
            'description' => 'nullable|string',
        ]);

        TuitionSchedule::create($validated);

        return back()->with('success', 'Schedule created successfully.');
    }

    /**
     * Update schedule
     */
    public function updateSchedule(Request $request, $id)
    {
        $schedule = TuitionSchedule::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'subject' => 'required|in:English Language,Science,Mathematics,Social Studies',
            'day_of_week' => 'required|in:Saturday,Sunday,Monday,Tuesday,Wednesday,Thursday,Friday',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
            'tuition_option' => 'required|in:option1,option2',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $schedule->update($validated);

        return back()->with('success', 'Schedule updated successfully.');
    }

    /**
     * Delete schedule
     */
    public function deleteSchedule($id)
    {
        $schedule = TuitionSchedule::findOrFail($id);
        $schedule->delete();

        return back()->with('success', 'Schedule deleted successfully.');
    }

    /**
     * Manage assessments
     */
    public function assessments(Request $request)
    {
        $students = TuitionStudent::where('status', 'active')->get();
        
        $query = TuitionAssessment::with('student');
        
        if ($request->student_id) {
            $query->where('student_id', $request->student_id);
        }

        if ($request->subject) {
            $query->bySubject($request->subject);
        }

        if ($request->month) {
            $query->byMonth($request->month);
        }

        if ($request->year) {
            $query->byYear($request->year);
        }

        $assessments = $query->orderBy('created_at', 'desc')->paginate(20);

        // Get quiz scores for students
        $quizScores = TuitionQuizAttempt::getStudentQuizStats();

        return view('admin.tuition.assessments', compact('assessments', 'students', 'quizScores'));
    }
    
     /**
     * Delete assessment
     */
    public function deleteAssessment($id)
    {
        $assessment = TuitionAssessment::findOrFail($id);
        $assessment->delete();

        return back()->with('success', 'Assessment deleted successfully.');
    }
    
    
     /**
     * Get quiz sessions for a specific student (AJAX)
     */
    public function getStudentQuizSessions($studentId)
    {
        $sessions = TuitionQuizAttempt::getSessionScoresByStudent($studentId);
        $student = TuitionStudent::find($studentId);
        
        return response()->json([
            'student' => $student ? $student->child_name : 'Unknown',
            'sessions' => $sessions->map(function ($session) {
                $percentage = $session->total_questions > 0 
                    ? round(($session->correct_answers / $session->total_questions) * 100, 1) 
                    : 0;
                return [
                    'session_id' => $session->session_id,
                    'set_name' => $session->set_name ?? 'General',
                    'answered_at' => $session->created_at ? $session->created_at->format('M d, Y h:i A') : 'N/A',
                    'total_questions' => $session->total_questions,
                    'correct_answers' => $session->correct_answers,
                    'percentage' => $percentage,
                    'score_class' => $percentage >= 80 ? 'success' : ($percentage >= 60 ? 'primary' : ($percentage >= 40 ? 'warning' : 'danger'))
                ];
            })
        ]);
    }

    /**
     * Create assessment
     */
    public function createAssessment(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:tuition_students,id',
            'subject' => 'required|in:English Language,Science,Mathematics,Social Studies',
            'month' => 'required|in:January,February,March,April,May,June,July,August,September,October,November,December',
            'year' => 'required|integer|min:2020|max:2030',
            'score' => 'nullable|numeric|min:0|max:100',
            'comments' => 'nullable|string',
        ]);

        TuitionAssessment::create($validated);

        return back()->with('success', 'Assessment created successfully.');
    }

    /**
     * Manage assignments
     */
    public function assignments(Request $request)
    {
        $query = TuitionAssignment::query();

        if ($request->subject) {
            $query->where('subject', $request->subject);
        }

        if ($request->for_class) {
            $query->byClass($request->for_class);
        }

        if ($request->tuition_option) {
            $query->byOption($request->tuition_option);
        }

        $assignments = $query->orderBy('due_date', 'desc')->paginate(20);
        $classLevels = TuitionStudent::distinct()->pluck('class_level');

        return view('admin.tuition.assignments', compact('assignments', 'classLevels'));
    }

    /**
     * Create assignment
     */
    public function createAssignment(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'subject' => 'required|in:English Language,Science,Mathematics,Social Studies',
            'description' => 'nullable|string',
            'due_date' => 'required|date|after:today',
            'for_class' => 'required|string',
            'tuition_option' => 'nullable|in:option1,option2',
            'file' => 'nullable|file|max:10240', // 10MB max
        ]);

        $filePath = null;
        if ($request->hasFile('file')) {
            $filePath = $request->file('file')->store('assignments', 'public');
        }

        TuitionAssignment::create([
            'title' => $validated['title'],
            'subject' => $validated['subject'],
            'description' => $validated['description'],
            'file_path' => $filePath,
            'due_date' => $validated['due_date'],
            'for_class' => $validated['for_class'],
            'tuition_option' => $validated['tuition_option'] ?? null,
            'is_active' => true,
        ]);
        
        $students = TuitionStudent::where('class_level',$validated['for_class'])->get();
        
        if($students){
            foreach($students as $student)
            {
                $message = "Hello, ".$student->child_name. ", Focus Home Based Tuition has added a new assignment, Log into your student portal to complete";
                
                 //  //sms alert
                $curl = curl_init();
        
                curl_setopt_array($curl, [
                    CURLOPT_URL => 'https://sms.arkesel.com/api/v2/sms/send',
                    CURLOPT_HTTPHEADER => ['api-key: ZFRDQVFUVlZyQ0t1c3NsRllNc1U'],
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_ENCODING => '',
                    CURLOPT_MAXREDIRS => 10,
                    CURLOPT_TIMEOUT => 0,
                    CURLOPT_FOLLOWLOCATION => true,
                    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                    CURLOPT_CUSTOMREQUEST => 'POST',
                    CURLOPT_POSTFIELDS => http_build_query([
                        'sender' => 'TUITION',
                        'message' => $message,
                        'recipients' => [$student->phone_number],
                    ]),
                ]);
        
                $response = curl_exec($curl);
                curl_close($curl);

            }
        }

        return back()->with('success', 'Assignment created successfully.');
    }

    /**
     * Update assignment
     */
    public function updateAssignment(Request $request, $id)
    {
        $assignment = TuitionAssignment::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'subject' => 'required|in:English Language,Science,Mathematics,Social Studies',
            'description' => 'nullable|string',
            'due_date' => 'required|date',
            'for_class' => 'required|string',
            'tuition_option' => 'nullable|in:option1,option2',
            'is_active' => 'boolean',
        ]);

        $assignment->update($validated);

        return back()->with('success', 'Assignment updated successfully.');
    }

    /**
     * Delete assignment
     */
    public function deleteAssignment($id)
    {
        $assignment = TuitionAssignment::findOrFail($id);
        
        if ($assignment->file_path) {
            \Storage::disk('public')->delete($assignment->file_path);
        }
        
        $assignment->delete();

        return back()->with('success', 'Assignment deleted successfully.');
    }

    /**
     * Analytics view
     */
    public function analytics()
    {
        // Revenue by option (including partial payments)
        $revenueByOption = TuitionStudent::whereIn('payment_status', ['paid', 'partial'])
            ->select('payment_option', DB::raw('SUM(amount_paid) as total'))
            ->groupBy('payment_option')
            ->get();

        // Students by status
        $studentsByStatus = TuitionStudent::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get();

        // Average scores by subject
        $averageScores = TuitionAssessment::select('subject', DB::raw('AVG(score) as average'))
            ->groupBy('subject')
            ->get();

        // Monthly revenue (including partial payments)
        $monthlyRevenue = TuitionStudent::whereIn('payment_status', ['paid', 'partial'])
            ->select(
                DB::raw('MONTH(updated_at) as month'),
                DB::raw('YEAR(updated_at) as year'),
                DB::raw('SUM(amount_paid) as total')
            )
            ->groupBy('month', 'year')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->limit(12)
            ->get();

        // ATTENDANCE ANALYTICS
        $attendanceByStatus = TuitionAttendance::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get();

        $thisMonthAttendance = TuitionAttendance::whereMonth('attendance_date', now()->month)
            ->whereYear('attendance_date', now()->year)
            ->get();
        $totalThisMonth = $thisMonthAttendance->count();
        $presentThisMonth = $thisMonthAttendance->where('status', 'present')->count();
        $attendanceRate = $totalThisMonth > 0 ? round(($presentThisMonth / $totalThisMonth) * 100) : 0;

        $dailyAttendance = TuitionAttendance::where('attendance_date', '>=', now()->subDays(7))
            ->select('attendance_date', 'status', DB::raw('count(*) as count'))
            ->groupBy('attendance_date', 'status')
            ->orderBy('attendance_date')
            ->get();

        // PROGRESS REPORTS - Use more efficient query with limit
        $improvingStudents = [];
        $studentsWithAssessments = TuitionStudent::has('assessments')
            ->with(['assessments' => function($q) {
                $q->orderBy('created_at', 'asc');
            }])
            ->limit(100) // Limit to prevent memory issues
            ->get();

        foreach ($studentsWithAssessments as $student) {
            if ($student->assessments->count() >= 2) {
                $first = $student->assessments->first()->score ?? 0;
                $last = $student->assessments->last()->score ?? 0;
                if ($last > $first) {
                    $improvingStudents[] = [
                        'student' => $student,
                        'improvement' => $last - $first
                    ];
                }
            }
        }

        $scoreTrend = TuitionAssessment::selectRaw(
            'MONTH(created_at) as month, YEAR(created_at) as year, AVG(score) as average'
        )
            ->groupBy(DB::raw('MONTH(created_at)'))
            ->groupBy(DB::raw('YEAR(created_at)'))
            ->orderByDesc('year')
            ->orderByDesc('month')
            ->limit(6)
            ->get();

        // COMPARATIVE ANALYSIS
        $studentsByClass = TuitionStudent::select('class_level', DB::raw('count(*) as count'))
            ->groupBy('class_level')
            ->orderBy('class_level')
            ->get();

        $subjectPerformance = TuitionAssessment::select(
            'subject',
            DB::raw('COUNT(*) as total_assessments'),
            DB::raw('AVG(score) as average'),
            DB::raw('MAX(score) as highest'),
            DB::raw('MIN(score) as lowest')
        )
            ->groupBy('subject')
            ->get();

        $genderDistribution = TuitionStudent::select('gender', DB::raw('count(*) as count'))
            ->groupBy('gender')
            ->get();

        $enrollmentTrend = TuitionStudent::select(
            DB::raw('MONTH(created_at) as month'),
            DB::raw('YEAR(created_at) as year'),
            DB::raw('count(*) as count')
        )
            ->groupBy('month', 'year')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->limit(6)
            ->get();

        $topStudents = TuitionAssessment::select('student_id', 
            DB::raw('AVG(score) as average_score')
        )
            ->groupBy('student_id')
            ->orderBy('average_score', 'desc')
            ->limit(5)
            ->with('student')
            ->get();

        return view('admin.tuition.analytics', compact(
            'revenueByOption',
            'studentsByStatus',
            'averageScores',
            'monthlyRevenue',
            'attendanceByStatus',
            'attendanceRate',
            'dailyAttendance',
            'improvingStudents',
            'scoreTrend',
            'studentsByClass',
            'subjectPerformance',
            'genderDistribution',
            'enrollmentTrend',
            'topStudents'
        ));
    }

    /**
     * Pending payments list
     */
    public function pendingPayments()
    {
        $pendingStudents = TuitionStudent::whereIn('payment_status', ['pending', 'partial'])
            ->orderBy('created_at', 'desc')
            ->paginate(50); // Add pagination

        return view('admin.tuition.pending-payments', compact('pendingStudents'));
    }
    
     /**
     * Live Lessons management
     */
    public function liveLessons()
    {
        $liveLessons = TuitionLiveLesson::orderBy('scheduled_at', 'desc')->paginate(20);
        
        return view('admin.tuition.live-lessons', compact('liveLessons'));
    }
    
    /**
     * Create live lesson
     */
    public function createLiveLesson(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'subject' => 'required|string',
            'class_level' => 'required|string',
            'scheduled_at' => 'required|date',
            'meeting_link' => 'required|string',
            'duration' => 'nullable|integer|min:15|max:180',
        ]);

        TuitionLiveLesson::create([
            'title' => $validated['title'],
            'subject' => $validated['subject'],
            'class_level' => $validated['class_level'],
            'meeting_link' => $validated['meeting_link'],
            'scheduled_at' => $validated['scheduled_at'],
            'duration' => $validated['duration'] ?? 60,
            'status' => 'scheduled',
        ]);

        return back()->with('success', 'Live lesson scheduled successfully.');
    }
    
      /**
     * Edit live lesson - show form
     */
    public function editLiveLesson($id)
    {
        $lesson = TuitionLiveLesson::findOrFail($id);
        return response()->json([
            'success' => true,
            'lesson' => $lesson
        ]);
    }
    
    /**
     * Update live lesson
     */
    public function updateLiveLesson(Request $request, $id)
    {
        $lesson = TuitionLiveLesson::findOrFail($id);
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'subject' => 'required|string',
            'class_level' => 'required|string',
            'scheduled_at' => 'required|date',
            'meeting_link' => 'required|string',
            'duration' => 'nullable|integer|min:15|max:180',
            'status' => 'nullable|in:scheduled,live,completed',
        ]);

        $lesson->update([
            'title' => $validated['title'],
            'subject' => $validated['subject'],
            'class_level' => $validated['class_level'],
            'meeting_link' => $validated['meeting_link'],
            'scheduled_at' => $validated['scheduled_at'],
            'duration' => $validated['duration'] ?? 60,
            'status' => $validated['status'] ?? $lesson->status,
        ]);

        return back()->with('success', 'Live lesson updated successfully.');
    }
    
    /**
     * View detailed quiz results for a student session (Admin)
     */
    public function viewQuizResults($studentId, $sessionId)
    {
        $student = TuitionStudent::findOrFail($studentId);
        
        // Get all attempts for this session with question details
        $attempts = TuitionQuizAttempt::where('student_id', $studentId)
            ->where('session_id', $sessionId)
            ->with('question')
            ->orderBy('created_at')
            ->get();
        
        if ($attempts->isEmpty()) {
            return back()->with('error', 'Quiz attempt not found');
        }
        
        // Calculate score
        $total = $attempts->count();
        $correct = $attempts->where('is_correct', true)->count();
        $score = $total > 0 ? round(($correct / $total) * 100) : 0;
        
        // Get subject and set info from first question
        $firstAttempt = $attempts->first();
        $subject = $firstAttempt->question->subject ?? 'Unknown';
        $setName = $firstAttempt->question->set_name ?? null;
        $attemptDate = $firstAttempt->created_at;
        
        return view('admin.tuition.quiz-results', compact(
            'student', 
            'attempts', 
            'subject', 
            'setName', 
            'score', 
            'correct', 
            'total',
            'attemptDate',
            'sessionId'
        ));
    }
    
    /**
     * Quiz Questions management
     */
    public function quizQuestions(Request $request)
    {
        // Get grouped counts by subject, class_level, and set_name
        $questionGroups = TuitionQuizQuestion::select(
            'subject', 
            'class_level',
            'set_name',
            DB::raw('COUNT(*) as question_count'),
            DB::raw('SUM(CASE WHEN status = "active" THEN 1 ELSE 0 END) as active_count')
        )
        ->groupBy('subject', 'class_level', 'set_name')
        ->orderBy('subject')
        ->orderBy('class_level')
        ->orderBy('set_name')
        ->paginate(15);

        $totalQuestions = TuitionQuizQuestion::count();
        $activeQuestions = TuitionQuizQuestion::where('status', 'active')->count();

        return view('admin.tuition.quiz-questions', compact('questionGroups', 'totalQuestions', 'activeQuestions'));
    }
    
    /**
     * Get questions for a specific subject and class (AJAX)
     */
   public function getQuizQuestions(Request $request)
    {
        $query = TuitionQuizQuestion::where('subject', $request->subject)
            ->where('class_level', $request->class_level);
            
        if ($request->set_name) {
            $query->where('set_name', $request->set_name);
        }
        
        $questions = $query->orderBy('set_name')
            ->orderBy('set_order')
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        return response()->json([
            'subject' => $request->subject,
            'class_level' => $request->class_level,
            'set_name' => $request->set_name,
            'questions' => $questions->map(function($q) {
                return [
                    'id' => $q->id,
                    'question' => $q->question,
                    'option_a' => $q->option_a,
                    'option_b' => $q->option_b,
                    'option_c' => $q->option_c,
                    'option_d' => $q->option_d,
                    'correct_answer' => $q->correct_answer,
                    'difficulty' => $q->difficulty,
                    'time_limit' => $q->time_limit,
                   // 'is_active' => $q->is_active,
                    'set_name' => $q->set_name,
                    'created_at' => $q->created_at->format('M d, Y')
                ];
            }),
            'current_page' => $questions->currentPage(),
            'total_pages' => $questions->lastPage(),
            'total' => $questions->total()
        ]);
    }
    
    /**
     * Assign questions to a new or existing set
     */
    public function assignQuizToSet(Request $request)
    {
        $request->validate([
            'subject' => 'required|string',
            'class_level' => 'required|string',
            'current_set' => 'nullable|string',
            'new_set_name' => 'required|string',
        ]);
        
        // Get the questions to update
        $query = TuitionQuizQuestion::where('subject', $request->subject)
            ->where('class_level', $request->class_level);
            
        // If current_set is provided, only update questions in that set
        if ($request->current_set) {
            $query->where('set_name', $request->current_set);
        } else {
            // Otherwise update questions with no set
            $query->whereNull('set_name');
        }
        
        $questions = $query->get();
        
        if ($questions->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No questions found to assign'
            ]);
        }
        
        // Get max set_order for the new set
        $maxOrder = TuitionQuizQuestion::where('subject', $request->subject)
            ->where('class_level', $request->class_level)
            ->where('set_name', $request->new_set_name)
            ->max('set_order') ?? 0;
        
        // Update each question with incrementing set_order
        $order = $maxOrder + 1;
        foreach ($questions as $question) {
            $question->update([
                'set_name' => $request->new_set_name,
                'set_order' => $order
            ]);
            $order++;
        }
        
        return response()->json([
            'success' => true,
            'message' => "{$questions->count()} questions assigned to set '{$request->new_set_name}'"
        ]);
    }
    
    /**
     * Delete all questions for a subject/class combination
     */
    public function deleteQuizGroup(Request $request)
    {
        $request->validate([
            'subject' => 'required|string',
            'class_level' => 'required|string',
        ]);
        
        $count = TuitionQuizQuestion::where('subject', $request->subject)
            ->where('class_level', $request->class_level)
            ->delete();
        
        return back()->with('success', "Deleted {$count} questions for {$request->subject} - {$request->class_level}");
    }
    
   
    
    
    /**
     * Create quiz question
     */
    public function createQuizQuestion(Request $request)
    {
        $validated = $request->validate([
            'subject' => 'required|string',
            'class_level' => 'required|string',
            'set_name' => 'nullable|string|max:255',
            'question' => 'required|string',
            'option_a' => 'required|string',
            'option_b' => 'required|string',
            'option_c' => 'required|string',
            'option_d' => 'required|string',
            'correct_answer' => 'required|in:a,b,c,d',
            'difficulty' => 'nullable|in:easy,medium,hard',
            'explanation' => 'nullable|string',
            'time_limit' => 'nullable|integer|min:1|max:120',
        ]);

        // Get the next set_order for this set
        $maxOrder = TuitionQuizQuestion::where('subject', $validated['subject'])
            ->where('class_level', $validated['class_level'])
            ->where('set_name', $validated['set_name'] ?? null)
            ->max('set_order') ?? 0;

        TuitionQuizQuestion::create([
            'subject' => $validated['subject'],
            'class_level' => $validated['class_level'],
            'set_name' => $validated['set_name'] ?? null,
            'set_order' => $maxOrder + 1,
            'question' => $validated['question'],
            'option_a' => $validated['option_a'],
            'option_b' => $validated['option_b'],
            'option_c' => $validated['option_c'],
            'option_d' => $validated['option_d'],
            'correct_answer' => $validated['correct_answer'],
            'difficulty' => $validated['difficulty'] ?? 'easy',
            'explanation' => $validated['explanation'],
            'time_limit' => $validated['time_limit'] ?? 10,
        ]);

        // Check if request wants JSON (AJAX)
        if ($request->wantsJson() || $request->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Quiz question created successfully.']);
        }

        return back()->with('success', 'Quiz question created successfully.');
    }
    
    /**
     * Delete quiz question
     */
    public function deleteQuizQuestion($id)
    {
        $question = TuitionQuizQuestion::findOrFail($id);
        $question->delete();

        return back()->with('success', 'Quiz question deleted successfully.');
    }
    
    
    
    /**
     * Delete live lesson
     */
    public function deleteLiveLesson($id)
    {
        $lesson = TuitionLiveLesson::findOrFail($id);
        $lesson->delete();

        return back()->with('success', 'Live lesson deleted successfully.');
    }
    
    /**
     * Start live lesson (change status to live)
     */
    public function startLiveLesson($id)
    {
        $lesson = TuitionLiveLesson::findOrFail($id);
        $lesson->update(['status' => 'live']);

        return back()->with('success', 'Live lesson started! Click "Join Class" to begin.');
    }
    
    /**
     * End live lesson (change status to completed)
     */
    public function endLiveLesson($id)
    {
        $lesson = TuitionLiveLesson::findOrFail($id);
        $lesson->update(['status' => 'completed']);

        return back()->with('success', 'Live lesson ended successfully.');
    }
    
    /**
     * User Management - List all users
     */
    public function users(Request $request)
    {
        $query = \App\Models\User::query();

        // Search
        if ($request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filter by role
        if ($request->role) {
            $query->role($request->role);
        }

        $users = $query->orderBy('created_at', 'desc')->paginate(20);
        $roles = \Spatie\Permission\Models\Role::all();

        return view('admin.tuition.users', compact('users', 'roles'));
    }
    
    /**
     * Create new user
     */
    public function createUser(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|exists:roles,id',
        ]);

        $user = \App\Models\User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => bcrypt($validated['password']),
        ]);

        // Assign role
        $role = \Spatie\Permission\Models\Role::findById($validated['role']);
        $user->assignRole($role);

        return back()->with('success', 'User created successfully with ' . $role->name . ' role.');
    }
    
    /**
     * Update existing user
     */
    public function updateUser(Request $request, $id)
    {
        $user = \App\Models\User::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8|confirmed',
            'role' => 'required|exists:roles,id',
        ]);

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
        ]);

        // Update password if provided
        if ($validated['password']) {
            $user->update(['password' => bcrypt($validated['password'])]);
        }

        // Update role
        $role = \Spatie\Permission\Models\Role::findById($validated['role']);
        $user->syncRoles([$role]);

        return back()->with('success', 'User updated successfully.');
    }
    
    /**
     * Delete user
     */
    public function deleteUser($id)
    {
        $user = \App\Models\User::findOrFail($id);

        // Prevent deleting yourself
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        $user->delete();

        return back()->with('success', 'User deleted successfully.');
    }
    
     /**
     * Update current user's password
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8|confirmed',
        ]);

        $user = auth()->user();
        
        // Verify current password
        if (!password_verify($request->current_password, $user->password)) {
            return back()->with('error', 'Current password is incorrect.');
        }

        // Update password
        $user->update([
            'password' => bcrypt($request->new_password),
        ]);

        return back()->with('success', 'Password updated successfully!');
    }
    
    /**
     * Attendance management
     */
    public function attendance(Request $request)
    {
        $students = TuitionStudent::where('status', 'active')->get();
        
        $query = TuitionAttendance::with('student');
        
        if ($request->date) {
            $query->where('attendance_date', $request->date);
        }
        
        if ($request->student_id) {
            $query->where('student_id', $request->student_id);
        }
        
        if ($request->status) {
            $query->where('status', $request->status);
        }
        
        // Default to today if no date specified
        $selectedDate = $request->date ?? now()->toDateString();
        
        $attendanceRecords = $query->orderBy('attendance_date', 'desc')->paginate(30);
        
        // Get today's attendance summary
        $todayAttendance = TuitionAttendance::where('attendance_date', now()->toDateString())
            ->get();
        $presentToday = $todayAttendance->where('status', 'present')->count();
        $absentToday = $todayAttendance->where('status', 'absent')->count();
        $totalActiveStudents = TuitionStudent::where('status', 'active')->count();
        
        return view('admin.tuition.attendance', compact(
            'students', 
            'attendanceRecords', 
            'selectedDate',
            'presentToday',
            'absentToday',
            'totalActiveStudents'
        ));
    }
    
    /**
     * Record attendance for multiple students
     */
    public function recordAttendance(Request $request)
    {
        $request->validate([
            'attendance_date' => 'required|date',
            'attendance' => 'required|array',
        ]);
        
        $count = 0;
        foreach ($request->attendance as $record) {
            if (!empty($record['student_id']) && !empty($record['status'])) {
                TuitionAttendance::updateOrCreate(
                    [
                        'student_id' => $record['student_id'],
                        'attendance_date' => $request->attendance_date,
                    ],
                    [
                        'status' => $record['status'],
                        'notes' => $record['notes'] ?? null,
                    ]
                );
                $count++;
            }
        }
        
        return back()->with('success', 'Attendance recorded for ' . $count . ' students');
    }
    
    /**
     * Mark a single student attendance
     */
    public function markAttendance(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:tuition_students,id',
            'attendance_date' => 'required|date',
            'status' => 'required|in:present,absent',
            'notes' => 'nullable|string',
        ]);
        
        TuitionAttendance::updateOrCreate(
            [
                'student_id' => $validated['student_id'],
                'attendance_date' => $validated['attendance_date'],
            ],
            [
                'status' => $validated['status'],
                'notes' => $validated['notes'] ?? null,
            ]
        );
        
        return response()->json(['success' => true, 'message' => 'Attendance marked successfully']);
    }
    
      /**
     * View assignment submissions
     */
    public function assignmentSubmissions(Request $request, $assignmentId = null)
    {
        $query = TuitionAssignmentSubmission::with(['assignment', 'student']);

        if ($assignmentId) {
            $query->where('assignment_id', $assignmentId);
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $submissions = $query->orderBy('submitted_at', 'desc')->paginate(20);
        $assignments = TuitionAssignment::active()->orderBy('due_date', 'desc')->get();

        return view('admin.tuition.assignment-submissions', compact('submissions', 'assignments', 'assignmentId'));
    }
    
     /**
     * View single submission for grading
     */
    public function viewSubmission($id)
    {
        $submission = TuitionAssignmentSubmission::with(['assignment', 'student'])->findOrFail($id);
        return response()->json([
            'success' => true,
            'submission' => $submission
        ]);
    }

    /**
     * Grade submission
     */
    public function gradeSubmission(Request $request, $id)
    {
        $submission = TuitionAssignmentSubmission::findOrFail($id);

        $validated = $request->validate([
            'score' => 'required|integer|min:0|max:100',
            'teacher_comments' => 'nullable|string',
        ]);

        $submission->update([
            'score' => $validated['score'],
            'teacher_comments' => $validated['teacher_comments'],
            'status' => 'graded',
            'graded_at' => now(),
        ]);

        return back()->with('success', 'Submission graded successfully.');
    }

    /**
     * Return submission to student
     */
    public function returnSubmission($id)
    {
        $submission = TuitionAssignmentSubmission::findOrFail($id);
        $submission->update([
            'status' => 'returned',
        ]);

        return back()->with('success', 'Submission returned to student.');
    }
}
