<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TestController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| ملف المسارات (Routes) - سُوار التعليمية
|--------------------------------------------------------------------------
| هنا يتم تعريف كافة روابط الموقع والتحكم في صلاحيات الوصول لكل جزء.
*/

// ── روابط المصادقة (Auth) ────────────────────────────────────────────────────────
Route::get('/', function () {
    return view('welcome'); // واجهة الترحيب الرئيسية
});

Route::get('/login',     [AuthController::class, 'showLogin'])->name('login');
Route::post('/login',    [AuthController::class, 'login']);
Route::get('/register',  [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout',   [AuthController::class, 'logout'])->name('logout');

// ── الروابط العامة للمستخدمين المسجلين ───────────────────────────────────────────
Route::middleware(['auth'])->group(function() {
    // إشعارات المستخدم
    Route::post('/notifications/mark-as-read', function () {
        auth()->user()->unreadNotifications->markAsRead();
        return back();
    });
    Route::get('/notifications/read-all', function () {
        auth()->user()->unreadNotifications->markAsRead();
        return back();
    })->name('notifications.readAll');
});

// ── التحقق من الشهادات (عام) ───────────────────────────────────────────────────
Route::get('/certificate/verify/{code}', [\App\Http\Controllers\CertificateController::class, 'verify'])->name('certificate.verify');

// ── مسارات الطالب (Student) ──────────────────────────────────────────────────
Route::middleware(['auth', 'role:student'])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard',                     [StudentController::class, 'dashboard'])->name('dashboard');
    Route::get('/analytics',                     [StudentController::class, 'analytics'])->name('analytics');
    Route::get('/grades',                        [StudentController::class, 'grades'])->name('grades');
    Route::get('/grades/{grade}/subjects',       [StudentController::class, 'subjects'])->name('subjects');
    Route::get('/subjects/{subject}/lessons',    [StudentController::class, 'lessons'])->name('lessons');
    Route::get('/lessons/{lesson}',              [StudentController::class, 'lesson'])->name('lesson');
    
    // الشهادات والأوسمة
    Route::get('/certificates',                  [\App\Http\Controllers\CertificateController::class, 'index'])->name('certificates.index');
    Route::get('/certificates/{certificate}',    [\App\Http\Controllers\CertificateController::class, 'show'])->name('certificates.show');

    // مساعد سُوار الذكي
    Route::post('/ai/chat',                      [\App\Http\Controllers\AIController::class, 'chat'])->name('ai.chat');

    // التفاعل مع المهام
    Route::post('/tasks/{task}/complete',        [StudentController::class, 'completeTask'])->name('task.complete');
    Route::post('/tasks/{task}/submit',          [StudentController::class, 'submitAssignment'])->name('task.submit');
    Route::post('/tasks/{task}/quiz',            [StudentController::class, 'submitQuiz'])->name('task.quiz');
    
    Route::get('/search',                        [StudentController::class, 'searchTasks'])->name('search');
    Route::get('/results',                       [StudentController::class, 'results'])->name('results'); // نتائج رصد الدرجات
    Route::get('/profile',                       [StudentController::class, 'profile'])->name('profile');
    Route::post('/profile',                      [StudentController::class, 'updateProfile'])->name('profile.update');
});

// ── مسارات المعلم (Teacher) ───────────────────────────────────────────────────
Route::middleware(['auth', 'role:teacher'])->prefix('teacher')->name('teacher.')->group(function () {
    Route::get('/dashboard',                         [TeacherController::class, 'dashboard'])->name('dashboard');
    
    // إدارة الدروس
    Route::get('/lessons',           [TeacherController::class, 'myLessons'])->name('lessons');
    Route::get('/lessons/create',    [TeacherController::class, 'createLesson'])->name('lessons.create');
    Route::post('/lessons',          [TeacherController::class, 'storeLesson'])->name('lessons.store');
    Route::get('/lessons/{lesson}/edit', [TeacherController::class, 'editLesson'])->name('lessons.edit');
    Route::put('/lessons/{lesson}',  [TeacherController::class, 'updateLesson'])->name('lessons.update');
    Route::delete('/lessons/{lesson}', [TeacherController::class, 'deleteLesson'])->name('lessons.delete');

    // رصد الدرجات والمعدلات
    Route::get('/marks',             [TeacherController::class, 'marksIndex'])->name('marks.index');
    Route::get('/marks/grade/{grade}', [TeacherController::class, 'marksByGrade'])->name('marks.grade');
    Route::post('/marks/store',      [TeacherController::class, 'storeMark'])->name('marks.store');

    // إدارة المهام والتصحيح
    Route::get('/lessons/{lesson}/tasks/create',     [TeacherController::class, 'createTask'])->name('tasks.create');
    Route::post('/lessons/{lesson}/tasks',           [TeacherController::class, 'storeTask'])->name('tasks.store');
    Route::get('/lessons/{lesson}/progress',         [TeacherController::class, 'lessonProgress'])->name('lessons.progress');
    Route::get('/submissions',                       [TeacherController::class, 'submissions'])->name('submissions');
    Route::post('/submissions/{submission}/grade',   [TeacherController::class, 'gradeSubmission'])->name('submissions.grade');
});

// ── مسارات المدير (Admin) ─────────────────────────────────────────────────────
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard',                         [AdminController::class, 'dashboard'])->name('dashboard');
    
    // إدارة الهيكل الدراسي
    Route::get('/grades',                            [AdminController::class, 'grades'])->name('grades');
    Route::post('/grades',                           [AdminController::class, 'storeGrade'])->name('grades.store');
    Route::get('/grades/{grade}/subjects',           [AdminController::class, 'subjects'])->name('subjects');
    Route::get('/grades/{grade}/subjects/create',    [AdminController::class, 'createSubject'])->name('subjects.create');
    Route::post('/grades/{grade}/subjects',          [AdminController::class, 'storeSubject'])->name('subjects.store');
    
    // إدارة الدروس من منظور المدير
    Route::get('/subjects/{subject}/lessons',        [AdminController::class, 'lessons'])->name('lessons');
    Route::get('/subjects/{subject}/lessons/create', [AdminController::class, 'createLesson'])->name('lessons.create');
    Route::post('/subjects/{subject}/lessons',       [AdminController::class, 'storeLesson'])->name('lessons.store');
    Route::get('/lessons/{lesson}/edit',             [AdminController::class, 'editLesson'])->name('lessons.edit');
    Route::put('/lessons/{lesson}',                  [AdminController::class, 'updateLesson'])->name('lessons.update');
    Route::delete('/lessons/{lesson}',               [AdminController::class, 'deleteLesson'])->name('lessons.delete');
    
    // إدارة المستخدمين والصلاحيات
    Route::get('/users',                             [AdminController::class, 'users'])->name('users');
    Route::post('/users',                            [AdminController::class, 'storeUser'])->name('users.store');
    Route::post('/users/{user}/configure',           [AdminController::class, 'configureUser'])->name('users.configure');
    Route::delete('/users/{user}',                   [AdminController::class, 'deleteUser'])->name('users.delete');
});

Route::get('/test', [TestController::class, 'show'])->name('test');
