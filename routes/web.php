<?php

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
Route::prefix('admin')->name('admin.')->group(function () {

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

    // ── Students ───────────────────────────
    Route::prefix('students')->name('students.')->group(function () {
        Route::get('/', function () {
            return view('admin.students.index');
        })->name('index');
        Route::get('/{student}', function ($student) {
            return view('admin.students.index');
        })->name('show');
    });

    // ── Stages (المراحل الدراسية) ──────────
    Route::prefix('stages')->name('stages.')->group(function () {
        Route::get('/', function () {
            return view('admin.stages.index');
        })->name('index');
        Route::get('/create', function () {
            return view('admin.stages.create');
        })->name('create');
        Route::post('/', function () {
            return redirect()->route('admin.stages.index');
        })->name('store');
        Route::get('/{stage}/edit', function ($stage) {
            return view('admin.stages.edit');
        })->name('edit');
        Route::put('/{stage}', function ($stage) {
            return redirect()->route('admin.stages.index');
        })->name('update');
        Route::delete('/{stage}', function ($stage) {
            return redirect()->route('admin.stages.index');
        })->name('destroy');
    });

    // ── Grades (الصفوف الدراسية) ───────────
    Route::prefix('grades')->name('grades.')->group(function () {
        Route::get('/', function () {
            return view('admin.grades.index');
        })->name('index');
        Route::get('/create', function () {
            return view('admin.grades.create');
        })->name('create');
        Route::post('/', function () {
            return redirect()->route('admin.grades.index');
        })->name('store');
        Route::get('/{grade}/edit', function ($grade) {
            return view('admin.grades.edit');
        })->name('edit');
        Route::put('/{grade}', function ($grade) {
            return redirect()->route('admin.grades.index');
        })->name('update');
        Route::delete('/{grade}', function ($grade) {
            return redirect()->route('admin.grades.index');
        })->name('destroy');
    });

    // ── Subjects (المواد الدراسية) ─────────
    Route::prefix('subjects')->name('subjects.')->group(function () {
        Route::get('/', function () {
            return view('admin.subjects.index');
        })->name('index');
        Route::get('/create', function () {
            return view('admin.subjects.create');
        })->name('create');
        Route::post('/', function () {
            return redirect()->route('admin.subjects.index');
        })->name('store');
        Route::get('/{subject}/edit', function ($subject) {
            return view('admin.subjects.edit');
        })->name('edit');
        Route::put('/{subject}', function ($subject) {
            return redirect()->route('admin.subjects.index');
        })->name('update');
        Route::delete('/{subject}', function ($subject) {
            return redirect()->route('admin.subjects.index');
        })->name('destroy');
    });

    // ── Courses (الكورسات) ─────────────────
    Route::prefix('courses')->name('courses.')->group(function () {
        Route::get('/', function () {
            return view('admin.courses.index');
        })->name('index');
        Route::get('/create', function () {
            return view('admin.courses.create');
        })->name('create');
        Route::post('/', function () {
            return redirect()->route('admin.courses.index');
        })->name('store');
        Route::get('/{course}', function ($course) {
            return view('admin.courses.edit');
        })->name('show');
        Route::get('/{course}/edit', function ($course) {
            return view('admin.courses.edit');
        })->name('edit');
        Route::put('/{course}', function ($course) {
            return redirect()->route('admin.courses.index');
        })->name('update');
        Route::delete('/{course}', function ($course) {
            return redirect()->route('admin.courses.index');
        })->name('destroy');
    });

    // ── Units (الوحدات) ────────────────────
    Route::prefix('units')->name('units.')->group(function () {
        Route::get('/', function () {
            return view('admin.units.index');
        })->name('index');
        Route::get('/create', function () {
            return view('admin.units.create');
        })->name('create');
        Route::post('/', function () {
            return redirect()->route('admin.units.index');
        })->name('store');
        Route::get('/{unit}/edit', function ($unit) {
            return view('admin.units.edit');
        })->name('edit');
        Route::put('/{unit}', function ($unit) {
            return redirect()->route('admin.units.index');
        })->name('update');
        Route::delete('/{unit}', function ($unit) {
            return redirect()->route('admin.units.index');
        })->name('destroy');
    });

    // ── Lessons (الدروس) ───────────────────
    Route::prefix('lessons')->name('lessons.')->group(function () {
        Route::get('/', function () {
            return view('admin.lessons.index');
        })->name('index');
        Route::get('/create', function () {
            return view('admin.lessons.create');
        })->name('create');
        Route::post('/', function () {
            return redirect()->route('admin.lessons.index');
        })->name('store');
        Route::get('/{lesson}/edit', function ($lesson) {
            return view('admin.lessons.edit');
        })->name('edit');
        Route::put('/{lesson}', function ($lesson) {
            return redirect()->route('admin.lessons.index');
        })->name('update');
        Route::delete('/{lesson}', function ($lesson) {
            return redirect()->route('admin.lessons.index');
        })->name('destroy');
    });

    // ── Exams (الامتحانات) ──────────────────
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

    // ── Questions (الأسئلة) ─────────────────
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

    // ── Exam Attempts (محاولات الامتحانات) ──
    Route::prefix('exam-attempts')->name('exam-attempts.')->group(function () {
        Route::get('/', function () {
            return view('admin.exam-attempts.index');
        })->name('index');
        Route::get('/{attempt}', function ($attempt) {
            return view('admin.exam-attempts.index');
        })->name('show');
    });

    // ── Subscriptions (الاشتراكات) ──────────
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

    // ── Payments (المدفوعات) ─────────────────
    Route::prefix('payments')->name('payments.')->group(function () {
        Route::get('/', function () {
            return view('admin.payments.index');
        })->name('index');
        Route::get('/{payment}', function ($payment) {
            return view('admin.payments.index');
        })->name('show');
    });

    // ── Coupons (كوبونات الخصم) ──────────────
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

    // ── AI Conversations (محادثات AI) ───────
    Route::prefix('ai-conversations')->name('ai-conversations.')->group(function () {
        Route::get('/', function () {
            return view('admin.ai-conversations.index');
        })->name('index');
        Route::get('/{conversation}', function ($conversation) {
            return view('admin.ai-conversations.index');
        })->name('show');
    });

    // ── AI Messages (رسائل AI) ──────────────
    Route::prefix('ai-messages')->name('ai-messages.')->group(function () {
        Route::get('/', function () {
            return view('admin.ai-messages.index');
        })->name('index');
    });

    // ── Reports (التقارير) ──────────────────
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

    // ── Settings (الإعدادات) ─────────────────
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

    // ── Notifications (الإشعارات) ───────────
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
});
