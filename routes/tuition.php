<?php

use App\Http\Controllers\TuitionController;
use App\Http\Controllers\AdminTuitionController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\StudentAuthController;
use Illuminate\Support\Facades\Route;

// Public Tuition Routes (accessible to everyone)
// Route::prefix('tuition')->name('tuition.')->group(function () {
//     Route::get('/enroll', [TuitionController::class, 'enrollment'])->name('enrollment');
//     Route::post('/enroll', [TuitionController::class, 'enroll'])->name('enroll');
//     Route::get('/payment', [TuitionController::class, 'payment'])->name('payment');
//     Route::post('/payment', [TuitionController::class, 'processPayment'])->name('process-payment');
//     Route::get('/success', [TuitionController::class, 'success'])->name('success');
//     Route::get('/terms', [TuitionController::class, 'terms'])->name('terms');
// });

// // Auth Routes
// Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
// Route::post('/login', [AuthController::class, 'login']);
// Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// // Student Auth Routes
// Route::prefix('student')->name('student.')->group(function () {
//     Route::get('/login', [StudentAuthController::class, 'showLoginForm'])->name('login');
//     Route::post('/login', [StudentAuthController::class, 'login']);
//     Route::get('/logout', [StudentAuthController::class, 'logout'])->name('logout');
//     Route::get('/dashboard', [StudentAuthController::class, 'dashboard'])->name('dashboard');
//     Route::get('/schedule', [StudentAuthController::class, 'schedule'])->name('schedule');
//     Route::get('/quiz', [StudentAuthController::class, 'quiz'])->name('quiz');
//     Route::get('/quiz/{subject}/{setName}/take', [StudentAuthController::class, 'takeQuiz'])->name('quiz.take');
//     Route::post('/quiz/submit', [StudentAuthController::class, 'submitQuiz'])->name('quiz.submit');
//     Route::get('/quiz/results/{sessionId}', [StudentAuthController::class, 'quizResults'])->name('quiz.results');
//     Route::get('/assignments', [StudentAuthController::class, 'assignments'])->name('assignments');
//     Route::post('/assignments/submit', [StudentAuthController::class, 'submitAssignment'])->name('assignments.submit');
//     Route::get('/results', [StudentAuthController::class, 'myResults'])->name('results');
//     Route::get('/progress', [StudentAuthController::class, 'progress'])->name('progress');
// });

// // Admin Routes (require authentication)
// Route::prefix('admin')->middleware('auth')->group(function () {
    
//     // Dashboard redirect
//     Route::get('/', function () {
//         return redirect('/admin/dashboard');
//     });
    
//     // Dashboard
//     Route::get('/dashboard', [AdminTuitionController::class, 'dashboard'])->name('admin.dashboard');
    
//     // Students
//     Route::get('/students', [AdminTuitionController::class, 'students'])->name('admin.students');
//     Route::get('/students/{id}', [AdminTuitionController::class, 'showStudent'])->name('admin.student');
//     Route::get('/notify/{id}', [AdminTuitionController::class, 'notifyStudent'])->name('notify.student');
//     Route::post('/students/{id}/status', [AdminTuitionController::class, 'updateStatus'])->name('admin.update-status');
//     Route::post('/students/{id}/payment', [AdminTuitionController::class, 'updatePayment'])->name('admin.update-payment');
//     Route::post('/thank/{id}/payment', [AdminTuitionController::class, 'thankPayment'])->name('thank.payment');
//     Route::delete('/students/{id}', [AdminTuitionController::class, 'deleteStudent'])->name('admin.delete-student');
    
//     // Schedules
//     Route::get('/schedules', [AdminTuitionController::class, 'schedules'])->name('admin.schedules');
//     Route::post('/schedules', [AdminTuitionController::class, 'createSchedule'])->name('admin.create-schedule');
//     Route::put('/schedules/{id}', [AdminTuitionController::class, 'updateSchedule'])->name('admin.update-schedule');
//     Route::delete('/schedules/{id}', [AdminTuitionController::class, 'deleteSchedule'])->name('admin.delete-schedule');
    
//     // Assignments
//     Route::get('/assignments', [AdminTuitionController::class, 'assignments'])->name('admin.assignments');
//     Route::post('/assignments', [AdminTuitionController::class, 'createAssignment'])->name('admin.create-assignment');
//     Route::put('/assignments/{id}', [AdminTuitionController::class, 'updateAssignment'])->name('admin.update-assignment');
//     Route::delete('/assignments/{id}', [AdminTuitionController::class, 'deleteAssignment'])->name('admin.delete-assignment');
    
//      // Assignment Submissions
//     Route::get('/assignment-submissions', [AdminTuitionController::class, 'assignmentSubmissions'])->name('admin.assignment-submissions');
//     Route::get('/assignment-submissions/{id}/view', [AdminTuitionController::class, 'viewSubmission'])->name('admin.view-submission');
//     Route::post('/assignment-submissions/{id}/grade', [AdminTuitionController::class, 'gradeSubmission'])->name('admin.grade-submission');
//     Route::post('/assignment-submissions/{id}/return', [AdminTuitionController::class, 'returnSubmission'])->name('admin.return-submission');
    
//     // Assessments
//     Route::get('/assessments', [AdminTuitionController::class, 'assessments'])->name('admin.assessments');
//     Route::post('/assessments', [AdminTuitionController::class, 'createAssessment'])->name('admin.create-assessment');
//     Route::delete('/assessments/{id}', [AdminTuitionController::class, 'deleteAssessment'])->name('admin.delete-assessment');
    
//     // Pending Payments
//     Route::get('/pending-payments', [AdminTuitionController::class, 'pendingPayments'])->name('admin.pending');
    
//     // Analytics
//     Route::get('/analytics', [AdminTuitionController::class, 'analytics'])->name('admin.analytics');
    
//    // Live Lessons
//     Route::get('/live-lessons', [AdminTuitionController::class, 'liveLessons'])->name('admin.live');
//     Route::post('/live-lessons', [AdminTuitionController::class, 'createLiveLesson'])->name('admin.create-live');
//     Route::get('/live-lessons/{id}/edit', [AdminTuitionController::class, 'editLiveLesson'])->name('admin.edit-lesson');
//     Route::put('/live-lessons/{id}', [AdminTuitionController::class, 'updateLiveLesson'])->name('admin.update-lesson');
//     Route::post('/live-lessons/{id}/start', [AdminTuitionController::class, 'startLiveLesson'])->name('admin.start-lesson');
//      Route::post('/live-lessons/{id}/end', [AdminTuitionController::class, 'endLiveLesson'])->name('admin.end-lesson');
//     Route::delete('/live-lessons/{id}', [AdminTuitionController::class, 'deleteLiveLesson'])->name('admin.delete-lesson');
    
//     // Quiz Questions
//     Route::get('/quiz-questions', [AdminTuitionController::class, 'quizQuestions'])->name('admin.quiz-questions');
//     Route::post('/quiz-questions', [AdminTuitionController::class, 'createQuizQuestion'])->name('admin.create-question');
//      Route::delete('/quiz-questions/group', [AdminTuitionController::class, 'deleteQuizGroup'])->name('admin.quiz-questions.delete-group');
//     Route::delete('/quiz-questions/{id}', [AdminTuitionController::class, 'deleteQuizQuestion'])->name('admin.delete-question');
//     Route::get('/quiz-questions/list', [AdminTuitionController::class, 'getQuizQuestions'])->name('admin.quiz-questions.list');
//     Route::post('/quiz-questions/assign-set', [AdminTuitionController::class, 'assignQuizToSet'])->name('admin.quiz-questions.assign-set');
   
    
//      // Quiz Scores (AJAX)
//     Route::get('/quiz-scores/{studentId}', [AdminTuitionController::class, 'getStudentQuizSessions'])->name('admin.quiz-sessions');
    
//     // Quiz Results (View detailed results)
//     Route::get('/quiz-results/{studentId}/{sessionId}', [AdminTuitionController::class, 'viewQuizResults'])->name('admin.quiz-results');
    
//     // Users Management (avoid conflict with Filament)
//     Route::get('/manage-users', [AdminTuitionController::class, 'users'])->name('admin.users');
//     Route::post('/manage-users', [AdminTuitionController::class, 'createUser'])->name('admin.create-user');
//     Route::put('/manage-users/{id}', [AdminTuitionController::class, 'updateUser'])->name('admin.update-user');
//     Route::delete('/manage-users/{id}', [AdminTuitionController::class, 'deleteUser'])->name('admin.delete-user');
    
//       // Password Update
//     Route::post('/password-update', [AdminTuitionController::class, 'updatePassword'])->name('admin.password.update');
    
//      // Attendance
//     Route::get('/attendance', [AdminTuitionController::class, 'attendance'])->name('admin.attendance');
//     Route::post('/attendance', [AdminTuitionController::class, 'recordAttendance'])->name('admin.attendance.record');
//     Route::post('/attendance/mark', [AdminTuitionController::class, 'markAttendance'])->name('admin.attendance.mark');
    
// });
