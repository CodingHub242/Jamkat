<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\TuitionStudent;
use App\Models\TuitionSchedule;
use App\Models\TuitionAssignment;
use App\Models\TuitionAssignmentSubmission;
use App\Models\TuitionQuizQuestion;
use App\Models\TuitionLiveLesson;
use App\Models\TuitionQuizAttempt;
use App\Models\TuitionAssessment;

class StudentAuthController extends Controller
{
    public function showLoginForm()
    {
        return view('student.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'phone' => 'required',
            'password' => 'required'
        ]);

        // Find student by phone number
        $student = TuitionStudent::where('phone_number', $request->phone)->where('payment_reference',$request->password)->first();
        
      // dd($student->payment_reference);
        // For now, we'll use phone number as password or a default password
        // In production, you'd have a proper password field
        // if ($student && ($request->password === $student->payment_reference)) {
        //   // return $student;
        //     // Store student info in session
        //     session(['student_id' => $student->id]);
        //     session(['student_name' => $student->child_name]);
            
        //     return redirect()->route('student.dashboard');
        // }
         if ($student) {
           // return $student;
            // Store student info in session
            session(['student_id' => $student->id]);
            session(['student_name' => $student->child_name]);
            
            return redirect()->route('student.dashboard');
        }

        return back()->withErrors([
            'phone' => 'The provided credentials do not match our records.',
        ])->onlyInput('phone');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->forget(['student_id', 'student_name']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('student.login');
    }

     public function dashboard()
    {
        $studentId = session('student_id');
        
        if (!$studentId) {
            return redirect()->route('student.login');
        }

        $student = TuitionStudent::findOrFail($studentId);
        $subjects = json_decode($student->subjects);
        
        // Get upcoming live lessons - show both scheduled and live, include recent lessons
        // First try to get lessons for student's class, then fallback to all upcoming lessons
        $upcomingLessons = TuitionLiveLesson::select('id', 'title', 'subject', 'class_level', 'meeting_link', 'scheduled_at', 'status', 'duration')
            ->where('class_level', $student->class_level)
            ->whereIn('status', ['scheduled', 'live'])
            ->where('scheduled_at', '>=', now()->subHours(1))
            ->orderBy('scheduled_at', 'asc')
            ->limit(3)
            ->get();
        
        // If no lessons found for class level, show all upcoming lessons
        if ($upcomingLessons->isEmpty()) {
            $upcomingLessons = TuitionLiveLesson::select('id', 'title', 'subject', 'class_level', 'meeting_link', 'scheduled_at', 'status', 'duration')
                ->whereIn('status', ['scheduled', 'live'])
                ->where('scheduled_at', '>=', now()->subHours(1))
                ->orderBy('scheduled_at', 'asc')
                ->limit(3)
                ->get();
        }
        
        // Get upcoming regular schedules
        $upcomingSchedules = TuitionSchedule::active()
            ->where('tuition_option', $student->payment_option)
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->limit(5)
            ->get();
        
        return view('student.dashboard', compact('student', 'subjects', 'upcomingLessons', 'upcomingSchedules'));
    }

    public function schedule()
    {
        $studentId = session('student_id');
        
        if (!$studentId) {
            return redirect()->route('student.login');
        }

        $student = TuitionStudent::findOrFail($studentId);
        $subjects = json_decode($student->subjects);
        
        // Fetch regular schedules from database based on student's class and option
        $schedules = TuitionSchedule::active()
            ->where('tuition_option', $student->payment_option)
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->limit(50)
            ->get();
        
         // Fetch live lessons for student's class level - include both scheduled and live, show recent lessons
        // First try to get lessons for student's class, then fallback to all upcoming lessons
        $liveLessons = TuitionLiveLesson::where('class_level', $student->class_level)
            ->whereIn('status', ['scheduled', 'live'])
            ->where('scheduled_at', '>=', now()->subHours(2))
            ->orderBy('scheduled_at', 'asc')
            ->limit(20)
            ->get();
        
        // If no lessons found for class level, show all upcoming lessons
        if ($liveLessons->isEmpty()) {
            $liveLessons = TuitionLiveLesson::whereIn('status', ['scheduled', 'live'])
                ->where('scheduled_at', '>=', now()->subHours(2))
                ->orderBy('scheduled_at', 'asc')
                ->limit(20)
                ->get();
        }
        
        return view('student.schedule', compact('student', 'subjects', 'schedules', 'liveLessons'));
    }

    /**
     * Take quiz (mobile-friendly page view)
     */
    public function takeQuiz($subject, $setName = null)
    {
        $studentId = session('student_id');
        
        if (!$studentId) {
            return redirect()->route('student.login');
        }

        $student = TuitionStudent::findOrFail($studentId);
        $subjects = json_decode($student->subjects);
        
        // Build query for questions - filter by subject and optionally by set_name
        $query = TuitionQuizQuestion::where('class_level', $student->class_level)
            ->where('set_name', $subject);
            
        //dd($query);
        
        // If setName is provided, filter by it
        if ($setName && $setName !== 'All') {
            $query->where('set_name', $setName);
        }
        
        $questions = $query->orderBy('set_order')->get();
        
        if ($questions->isEmpty()) {
            return redirect()->route('student.quiz')->with('error', 'No questions found for this subject');
        }
        
        // Calculate time limit
        $timeLimit = 60;
        foreach ($questions as $q) {
            if ($q->time_limit) {
                $timeLimit = $q->time_limit;
                break;
            }
        }
        
        // Get set name for display
        $setDisplayName = $setName && $setName !== 'All' ? $setName : 'All Questions';
        
        return view('student.quiz-take', compact('student', 'subjects', 'questions', 'subject', 'timeLimit', 'setDisplayName'));
    }
  
    public function quiz()
    {
        $studentId = session('student_id');
        
        if (!$studentId) {
            return redirect()->route('student.login');
        }

        $student = TuitionStudent::findOrFail($studentId);
        $subjects = json_decode($student->subjects);
        
        
        // Get all available sets for this class level (grouped by subject and set_name)
        $availableSets = TuitionQuizQuestion::where('class_level', $student->class_level)
            ->select('subject', 'set_name')
            ->distinct()
            ->orderBy('subject')
            ->orderBy('set_name')
            ->get()
            ->groupBy('set_name');
        
        // Fetch quiz questions - limit to 20 per subject to prevent memory issues
        $quizQuestions = TuitionQuizQuestion::where('class_level', $student->class_level)
            ->orderBy('subject')
            ->orderBy('set_name')
            ->orderBy('set_order')
           // ->limit(20)
            ->get()
            ->groupBy('set_name');
        
        // Get student's quiz attempts - group by session to show separate attempts
        $allAttempts = TuitionQuizAttempt::where('student_id', $studentId)
            ->with('question')
            ->orderBy('created_at', 'desc')
            ->get();
        
        // Group by session_id to show each quiz submission as separate attempt
        $quizAttempts = [];
        $processedSessions = [];
        
        foreach ($allAttempts as $attempt) {
            $sessionId = $attempt->session_id;
            
            // Skip if already processed this session
            if (isset($processedSessions[$sessionId])) {
                continue;
            }
            $processedSessions[$sessionId] = true;
            
            // Get all attempts for this session
            // $sessionAttempts = $allAttempts->filter(function($a) use ($sessionId) {
            //     return $a->session_id === $sessionId;
            // });
            // Get all attempts for this session
            $sessionAttempts = $allAttempts->filter(function($a) use ($sessionId) {
                return $a->session_id === $sessionId;
            });
            
            //  $totalQuestions = TuitionQuizQuestion::where('class_level', $attempt->question->class_level)
            //       ->where('subject', $attempt->question->subject)
            //       ->where('set_name', $attempt->question->set_name)
            //       ->count();
            
            // $total = $totalQuestions;//$sessionAttempts->count();
            $total = $sessionAttempts->count();
            $correct = $sessionAttempts->where('is_correct', true)->count();
            $score = $total > 0 ? round(($correct / $total) * 100) : 0;
            $subject = $sessionAttempts->first()->question->subject ?? 'Unknown';
            $setName = $sessionAttempts->first()->question->set_name ?? null;
            
            $quizAttempts[] = [
                'subject' => $subject,
                'set_name' => $setName,
                'session_id'=> $sessionId,
                'correct' => $correct,
                'total' => $total,
                'score' => $score,
                'attempt_date' => $sessionAttempts->first()->created_at
            ];
            
            // Limit to 10 attempts
            if (count($quizAttempts) >= 10) {
                break;
            }
        }
        
        return view('student.quiz', compact('student', 'subjects', 'quizQuestions', 'quizAttempts', 'availableSets'));
    }
    
      /**
     * View quiz results with marking (student view)
     */
    public function quizResults($sessionId)
    {
        $studentId = session('student_id');
        
       // dd($studentId);
        if (!$studentId) {
            return redirect()->route('student.login');
        }

        $student = TuitionStudent::findOrFail($studentId);
        $subjects = json_decode($student->subjects);
        
        // Get all attempts for this session with question details
        $attempts = TuitionQuizAttempt::where('student_id', $studentId)
            ->where('session_id', $sessionId)
            ->with('question')
            ->orderBy('created_at')
            ->get();
            
       // dd($sessionId);
        
        if ($attempts->isEmpty()) {
            return redirect()->route('student.quiz')->with('error', 'Quiz attempt not found');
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
        
        return view('student.quiz-results', compact(
            'student', 
            'subjects', 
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

    public function assignments()
    {
        $studentId = session('student_id');
        
        if (!$studentId) {
            return redirect()->route('student.login');
        }

        $student = TuitionStudent::findOrFail($studentId);
        $subjects = json_decode($student->subjects);
        
        // Fetch assignments from database - limit to prevent memory issues
        $assignments = TuitionAssignment::active()
            ->where('for_class', $student->class_level)
            ->where(function($query) use ($student) {
                $query->whereNull('tuition_option')
                      ->orWhere('tuition_option', $student->payment_option);
            })
            ->orderBy('due_date', 'desc')
            ->limit(50)
            ->get();
        
        return view('student.assignments', compact('student', 'subjects', 'assignments'));
    }
    
    
    /**
     * Submit assignment
     */
    public function submitAssignment(Request $request)
    {
        $studentId = session('student_id');
        
        if (!$studentId) {
            return redirect()->route('student.login');
        }

        $validated = $request->validate([
            'assignment_id' => 'required|exists:tuition_assignments,id',
            'answers' => 'nullable|string',
            'theory_answer' => 'nullable|string',
            'file' => 'nullable|file|max:10240',
        ]);

        $filePath = null;
        if ($request->hasFile('file')) {
            $filePath = $request->file('file')->store('submissions', 'public');
        }

        // Check if already submitted
        $existingSubmission = TuitionAssignmentSubmission::where('assignment_id', $validated['assignment_id'])
            ->where('student_id', $studentId)
            ->first();

        if ($existingSubmission) {
            // Update existing submission
            $existingSubmission->update([
                'answers' => $validated['answers'],
                'theory_answer' => $validated['theory_answer'],
                'file_path' => $filePath ?? $existingSubmission->file_path,
                'status' => 'submitted',
                'submitted_at' => now(),
            ]);
            return back()->with('success', 'Assignment updated and re-submitted successfully.');
        }

        // Create new submission
        TuitionAssignmentSubmission::create([
            'assignment_id' => $validated['assignment_id'],
            'student_id' => $studentId,
            'answers' => $validated['answers'],
            'theory_answer' => $validated['theory_answer'],
            'file_path' => $filePath,
            'status' => 'submitted',
            'submitted_at' => now(),
        ]);

        return back()->with('success', 'Assignment submitted successfully!');
    }

    /**
     * View my submission results
     */
    public function myResults()
    {
        $studentId = session('student_id');
        
        if (!$studentId) {
            return redirect()->route('student.login');
        }

        $student = TuitionStudent::findOrFail($studentId);
        $subjects = json_decode($student->subjects);
        
        // Get all submissions with grades
        $submissions = TuitionAssignmentSubmission::where('student_id', $studentId)
            ->whereIn('status', ['graded', 'returned'])
            ->with('assignment')
            ->orderBy('graded_at', 'desc')
            ->get();
            
        //Get all student's assessments
          $assessments = TuitionAssessment::where('student_id', $studentId)
            ->orderBy('year', 'desc')
            ->orderByRaw("CASE month 
                WHEN 'January' THEN 1 
                WHEN 'February' THEN 2 
                WHEN 'March' THEN 3 
                WHEN 'April' THEN 4 
                WHEN 'May' THEN 5 
                WHEN 'June' THEN 6 
                WHEN 'July' THEN 7 
                WHEN 'August' THEN 8 
                WHEN 'September' THEN 9 
                WHEN 'October' THEN 10 
                WHEN 'November' THEN 11 
                WHEN 'December' THEN 12 
                END")
            ->get();
        
        return view('student.assignment-results', compact('student', 'subjects', 'submissions', 'assessments'));
    }

    public function progress()
    {
        $studentId = session('student_id');
        
        if (!$studentId) {
            return redirect()->route('student.login');
        }

        $student = TuitionStudent::findOrFail($studentId);
        $subjects = json_decode($student->subjects);
        
        // Calculate progress per subject using database queries instead of loading all
        $progress = [];
        foreach ($subjects as $subject) {
            $totalQuestions = TuitionQuizQuestion::where('class_level', $student->class_level)
                ->where('subject', $subject)
                ->count();
            
            // Count correct answers using DB join
            $correctAnswers = TuitionQuizAttempt::where('student_id', $studentId)
                ->whereHas('question', function($q) use ($subject, $student) {
                    $q->where('subject', $subject)->where('class_level', $student->class_level);
                })
                ->where('is_correct', true)
                ->count();
            
            // Total attempts for this subject
            $totalAttempts = TuitionQuizAttempt::where('student_id', $studentId)
                ->whereHas('question', function($q) use ($subject, $student) {
                    $q->where('subject', $subject)->where('class_level', $student->class_level);
                })
                ->count();
            
            $progress[] = [
                'subject' => $subject,
                'score' => $totalAttempts > 0 ? round(($correctAnswers / $totalAttempts) * 100) : 0,
                'completed' => $totalAttempts,
                'total' => $totalQuestions
            ];
        }
        
        // Get recent activity - quiz attempts and assignment submissions
        $recentQuizzes = TuitionQuizAttempt::select('tuition_quiz_attempts.*', 'tuition_quiz_questions.subject', 'tuition_quiz_questions.set_name')
            ->join('tuition_quiz_questions', 'tuition_quiz_attempts.question_id', '=', 'tuition_quiz_questions.id')
            ->where('tuition_quiz_attempts.student_id', $studentId)
            ->orderBy('tuition_quiz_attempts.created_at', 'desc')
            ->limit(10)
            ->get();
        
        // Group quiz attempts by session to calculate scores
        $quizActivity = [];
        $processedSessions = [];
        foreach ($recentQuizzes as $attempt) {
            if (isset($processedSessions[$attempt->session_id])) {
                continue;
            }
            $processedSessions[$attempt->session_id] = true;
            
            $sessionAttempts = $recentQuizzes->where('session_id', $attempt->session_id);
            $total = $sessionAttempts->count();
            $correct = $sessionAttempts->where('is_correct', true)->count();
            $score = $total > 0 ? round(($correct / $total) * 100) : 0;
            
            $quizActivity[] = [
                'type' => 'Completed Quiz',
                'subject' => $attempt->subject ?? 'General',
                'date' => $attempt->created_at,
                'score' => $score
            ];
        }
        
        // Get assignment submissions
        $recentSubmissions = TuitionAssignmentSubmission::where('student_id', $studentId)
            ->with('assignment:id,subject')
            ->orderBy('submitted_at', 'desc')
            ->limit(5)
            ->get();
        
        $assignmentActivity = [];
        foreach ($recentSubmissions as $submission) {
            $assignmentActivity[] = [
                'type' => 'Submitted Assignment',
                'subject' => $submission->assignment->subject ?? 'General',
                'date' => $submission->submitted_at,
                'score' => $submission->score ?? null,
                'status' => $submission->status
            ];
        }
        
        // Merge and sort all activities by date
        $recentActivity = array_merge($quizActivity, $assignmentActivity);
        usort($recentActivity, function($a, $b) {
            return $b['date'] <=> $a['date'];
        });
        $recentActivity = array_slice($recentActivity, 0, 10);
        
        return view('student.progress', compact('student', 'subjects', 'progress', 'recentActivity'));
    }
    
    /**
     * Submit quiz answers
     */
    public function submitQuiz(Request $request)
    {
        $studentId = session('student_id');
        
        if (!$studentId) {
            return redirect()->route('student.login');
        }

        $answers = $request->input('answers', []);
        $correctCount = 0;
        $totalCount = count($answers);
        
        if (empty($answers)) {
            return back()->with('error', 'No answers submitted');
        }
        
        // Generate unique session ID for this quiz submission
        $sessionId = uniqid('quiz_', true);
        
        // Get all questions in one query instead of N queries
        $questionIds = array_keys($answers);
        $questions = TuitionQuizQuestion::whereIn('id', $questionIds)->get()->keyBy('id');
        
        // Get subject from first question
        $firstQuestion = $questions->first();
        $subject = $firstQuestion ? $firstQuestion->subject : 'Unknown';
        
        foreach ($answers as $questionId => $answer) {
            $question = $questions->get($questionId);
            
            if ($question) {
                $isCorrect = strtolower($question->correct_answer) === strtolower($answer);
                
                if ($isCorrect) {
                    $correctCount++;
                }
                
                // Save attempt with session_id
                TuitionQuizAttempt::create([
                    'student_id' => $studentId,
                    'question_id' => $questionId,
                    'session_id' => $sessionId,
                    'selected_answer' => $answer,
                    'is_correct' => $isCorrect,
                ]);
            }
        }
        
        $score = $totalCount > 0 ? round(($correctCount / $totalCount) * 100) : 0;
        
        return back()->with('success', "You scored {$score}% ({$correctCount}/{$totalCount} correct in {$subject}");
    }
}
