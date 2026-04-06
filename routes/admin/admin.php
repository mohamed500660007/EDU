<?php

use App\Http\Controllers\admin\GradeController;
use App\Http\Controllers\admin\StageController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin Routes - المنصة التعليمية
|--------------------------------------------------------------------------
| All admin routes return VIEWS ONLY (UI scaffolding phase).
| NO business logic, NO database queries.
|--------------------------------------------------------------------------
*/

// Redirect root to admin dashboard
Route::get('/', function () {
    return redirect()->route('admin.dashboard');
});

// ========================================
// Admin Routes Group
// ========================================

// ── Dashboard ──────────────────────────
Route::get('/dashboard', function () {
    return view('admin.dashboard');
})->name('dashboard');

// ── Users Management ───────────────────
Route::prefix('users')->name('users.')->group(function () {
    Route::get('/', function () {
        return view('admin.users.index');
    })->name('index');
    Route::get('/create', function () {
        return view('admin.users.create');
    })->name('create');
    Route::post('/', function () {
        return redirect()->route('admin.users.index');
    })->name('store');
    Route::get('/{user}', function ($user) {
        return view('admin.users.edit');
    })->name('show');
    Route::get('/{user}/edit', function ($user) {
        return view('admin.users.edit');
    })->name('edit');
    Route::put('/{user}', function ($user) {
        return redirect()->route('admin.users.index');
    })->name('update');
    Route::delete('/{user}', function ($user) {
        return redirect()->route('admin.users.index');
    })->name('destroy');
});

// ── Teachers ───────────────────────────
Route::prefix('teachers')->name('teachers.')->group(function () {
    Route::get('/', function () {
        return view('admin.teachers.index');
    })->name('index');
    Route::get('/{teacher}', function ($teacher) {
        return view('admin.teachers.index');
    })->name('show');
});

// ── Students
Route::prefix('students')->name('students.')->group(function () {
    Route::get('/', function () {
        return view('admin.students.index');
    })->name('index');
    Route::get('/{student}', function ($student) {
        return view('admin.students.index');
    })->name('show');
});

// ── Stages ──────────
Route::prefix('stages')->name('stages.')->group(function () {
    Route::get('/', [StageController::class, 'index'])->name('index');
    // Route::get('/{stage}', [StageController::class, 'show'])->name('show');
    Route::get('/create', [StageController::class, 'create'])->name('create');
    Route::post('/', [StageController::class, 'store'])->name('store');
    Route::get('/{stage}/edit', [StageController::class, 'edit'])->name('edit');
    Route::put('/{stage}', [StageController::class, 'update'])->name('update');
    Route::delete('/{stage}', [StageController::class, 'destroy'])->name('destroy');
    Route::patch('/{stage}/toggle-status', [StageController::class, 'toggleStatus'])->name('toggle-status');

});

//  Grades
Route::prefix('grades')->name('grades.')->group(function () {
    Route::get('/', [GradeController::class, 'index'])->name('index');
    // Route::get('/{stage}', [StageController::class, 'show'])->name('show');
    Route::get('/create', [GradeController::class, 'create'])->name('create');
    Route::post('/', [GradeController::class, 'store'])->name('store');
    Route::get('/{grade}/edit', [GradeController::class, 'edit'])->name('edit');
    Route::put('/{grade}', [GradeController::class, 'update'])->name('update');
    Route::delete('/{grade}', [GradeController::class, 'destroy'])->name('destroy');
    Route::patch('/{grade}/toggle-status', [GradeController::class, 'toggleStatus'])->name('toggle-status');
});





use App\Http\Controllers\Admin\SubjectController;

//  Subjects
Route::prefix('subjects')->name('subjects.')->group(function () {
    Route::get('/', [SubjectController::class, 'index'])->name('index');
    Route::get('/create', [SubjectController::class, 'create'])->name('create');
    Route::post('/', [SubjectController::class, 'store'])->name('store');
    Route::get('/{subject}/edit', [SubjectController::class, 'edit'])->name('edit');
    Route::put('/{subject}', [SubjectController::class, 'update'])->name('update');
    Route::delete('/{subject}', [SubjectController::class, 'destroy'])->name('destroy');
    Route::patch('/{subject}/toggle-status', [SubjectController::class, 'toggleStatus'])->name('toggle-status');
    Route::get('/get-grades/{stage}', [SubjectController::class, 'getGradesByStage'])->name('getGrades');
});

// AJAX Routes for cascading dropdowns
Route::get('/grades/by-stage/{stage_id}', function ($stage_id) {
    try {
        $grades = \App\Models\Grade::where('stage_id', $stage_id)
            ->where('is_active', true)
            ->select('id', 'name')
            ->orderBy('name')
            ->get();
        
        return response()->json([
            'success' => true,
            'grades' => $grades
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error loading grades: ' . $e->getMessage()
        ], 500);
    }
});

Route::get('/subjects/by-grade/{grade_id}', function ($grade_id) {
    try {
        $subjects = \App\Models\Subject::where('grade_id', $grade_id)
            ->where('is_active', true)
            ->select('id', 'name')
            ->orderBy('name')
            ->get();
        
        return response()->json([
            'success' => true,
            'subjects' => $subjects
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error loading subjects: ' . $e->getMessage()
        ], 500);
    }
});

use App\Http\Controllers\admin\CourseController;

//  Courses
Route::prefix('courses')->name('courses.')->group(function () {
    Route::get('/', [CourseController::class, 'index'])->name('index');
    Route::get('/create', [CourseController::class, 'create'])->name('create');
    Route::post('/', [CourseController::class, 'store'])->name('store');
    Route::get('/{course}/edit', [CourseController::class, 'edit'])->name('edit');
    Route::put('/{course}', [CourseController::class, 'update'])->name('update');
    Route::delete('/{course}', [CourseController::class, 'destroy'])->name('destroy');
    Route::patch('/{course}/toggle-status', [CourseController::class, 'toggleStatus'])->name('toggle-status');
});

use App\Http\Controllers\admin\UnitController;

//  Units
Route::prefix('units')->name('units.')->group(function () {
    Route::get('/', [UnitController::class, 'index'])->name('index');
    Route::get('/create', [UnitController::class, 'create'])->name('create');
    Route::post('/', [UnitController::class, 'store'])->name('store');
    Route::get('/{unit}/edit', [UnitController::class, 'edit'])->name('edit');
    Route::put('/{unit}', [UnitController::class, 'update'])->name('update');
    Route::delete('/{unit}', [UnitController::class, 'destroy'])->name('destroy');
    Route::patch('/{unit}/toggle-status', [UnitController::class, 'toggleStatus'])->name('toggle-status');
});

use App\Http\Controllers\admin\LessonController;

// Lessons
Route::prefix('lessons')->name('lessons.')->group(function () {
    Route::get('/', [LessonController::class, 'index'])->name('index');
    Route::get('/create', [LessonController::class, 'create'])->name('create');
    Route::post('/', [LessonController::class, 'store'])->name('store');
    Route::get('/{lesson}/edit', [LessonController::class, 'edit'])->name('edit');
    Route::put('/{lesson}', [LessonController::class, 'update'])->name('update');
    Route::delete('/{lesson}', [LessonController::class, 'destroy'])->name('destroy');
    Route::patch('/{lesson}/toggle-status', [LessonController::class, 'toggleStatus'])->name('toggle-status');
});

//  Exams
Route::prefix('exams')->name('exams.')->group(function () {
    Route::get('/', function () {
        return view('admin.exams.index');
    })->name('index');
    Route::get('/create', function () {
        return view('admin.exams.create');
    })->name('create');
    Route::post('/', function () {
        return redirect()->route('admin.exams.index');
    })->name('store');
    Route::get('/{exam}', function ($exam) {
        return view('admin.exams.edit');
    })->name('show');
    Route::get('/{exam}/edit', function ($exam) {
        return view('admin.exams.edit');
    })->name('edit');
    Route::put('/{exam}', function ($exam) {
        return redirect()->route('admin.exams.index');
    })->name('update');
    Route::delete('/{exam}', function ($exam) {
        return redirect()->route('admin.exams.index');
    })->name('destroy');
});

//  Questions
Route::prefix('questions')->name('questions.')->group(function () {
    Route::get('/', function () {
        return view('admin.questions.index');
    })->name('index');
    Route::get('/create', function () {
        return view('admin.questions.create');
    })->name('create');
    Route::post('/', function () {
        return redirect()->route('admin.questions.index');
    })->name('store');
    Route::get('/{question}/edit', function ($question) {
        return view('admin.questions.edit');
    })->name('edit');
    Route::put('/{question}', function ($question) {
        return redirect()->route('admin.questions.index');
    })->name('update');
    Route::delete('/{question}', function ($question) {
        return redirect()->route('admin.questions.index');
    })->name('destroy');
});

//  Exam Attempts
Route::prefix('exam-attempts')->name('exam-attempts.')->group(function () {
    Route::get('/', function () {
        return view('admin.exam-attempts.index');
    })->name('index');
    Route::get('/{attempt}', function ($attempt) {
        return view('admin.exam-attempts.index');
    })->name('show');
});

//  Subscriptions
Route::prefix('subscriptions')->name('subscriptions.')->group(function () {
    Route::get('/', function () {
        return view('admin.subscriptions.index');
    })->name('index');
    Route::get('/{subscription}', function ($subscription) {
        return view('admin.subscriptions.index');
    })->name('show');
    Route::post('/{subscription}/cancel', function ($subscription) {
        return redirect()->route('admin.subscriptions.index');
    })->name('cancel');
});

// ── Payments
Route::prefix('payments')->name('payments.')->group(function () {
    Route::get('/', function () {
        return view('admin.payments.index');
    })->name('index');
    Route::get('/{payment}', function ($payment) {
        return view('admin.payments.index');
    })->name('show');
});

//  Coupons
Route::prefix('coupons')->name('coupons.')->group(function () {
    Route::get('/', function () {
        return view('admin.coupons.index');
    })->name('index');
    Route::get('/create', function () {
        return view('admin.coupons.create');
    })->name('create');
    Route::post('/', function () {
        return redirect()->route('admin.coupons.index');
    })->name('store');
    Route::get('/{coupon}/edit', function ($coupon) {
        return view('admin.coupons.edit');
    })->name('edit');
    Route::put('/{coupon}', function ($coupon) {
        return redirect()->route('admin.coupons.index');
    })->name('update');
    Route::delete('/{coupon}', function ($coupon) {
        return redirect()->route('admin.coupons.index');
    })->name('destroy');
});

//  AI Conversations
Route::prefix('ai-conversations')->name('ai-conversations.')->group(function () {
    Route::get('/', function () {
        return view('admin.ai-conversations.index');
    })->name('index');
    Route::get('/{conversation}', function ($conversation) {
        return view('admin.ai-conversations.index');
    })->name('show');
});

//  AI Messages
Route::prefix('ai-messages')->name('ai-messages.')->group(function () {
    Route::get('/', function () {
        return view('admin.ai-messages.index');
    })->name('index');
});

//  Reports
Route::prefix('reports')->name('reports.')->group(function () {
    Route::get('/students', function () {
        return view('admin.reports.students');
    })->name('students');
    Route::get('/courses', function () {
        return view('admin.reports.courses');
    })->name('courses');
    Route::get('/payments', function () {
        return view('admin.reports.payments');
    })->name('payments');
    Route::get('/exams', function () {
        return view('admin.reports.exams');
    })->name('exams');
});

//  Settings
Route::prefix('settings')->name('settings.')->group(function () {
    Route::get('/general', function () {
        return view('admin.settings.general');
    })->name('general');
    Route::post('/general', function () {
        return redirect()->route('admin.settings.general');
    })->name('updateGeneral');
    Route::get('/notifications', function () {
        return view('admin.settings.notifications');
    })->name('notifications');
    Route::post('/notifications', function () {
        return redirect()->route('admin.settings.notifications');
    })->name('updateNotifications');
});

// ── Notifications
Route::prefix('notifications')->name('notifications.')->group(function () {
    Route::get('/', function () {
        return view('admin.notifications.index');
    })->name('index');
    Route::get('/create', function () {
        return view('admin.notifications.create');
    })->name('create');
    Route::post('/', function () {
        return redirect()->route('admin.notifications.index');
    })->name('store');
    Route::delete('/{notification}', function ($notification) {
        return redirect()->route('admin.notifications.index');
    })->name('destroy');
    Route::post('/{notification}/mark-read', function ($notification) {
        return redirect()->route('admin.notifications.index');
    })->name('markRead');
});
