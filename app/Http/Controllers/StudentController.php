<?php

namespace App\Http\Controllers;

use App\Models\Grade;
use App\Models\Subject;
use App\Models\Lesson;
use App\Models\Task;
use App\Models\TaskProgress;
use App\Models\QuizQuestion;
use App\Models\Badge;
use App\Models\User;
use App\Models\TaskSubmission;
use App\Notifications\TaskSubmitted;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * متحكم الطالب: يدير كافة العمليات التي يقوم بها الطالب داخل المنصة.
 */
class StudentController extends Controller
{
    /**
     * لوحة تحكم الطالب: عرض الإحصائيات (النقاط، التقدم، المهام المعلقة) والدروس النشطة.
     */
    public function dashboard()
    {
        $user = Auth::user();
        
        // جلب عدد المهام الكلي والمهام التي أكملها الطالب
        $totalTasksCount = Task::whereHas('lesson.subject', fn($q) => $q->where('grade_id', $user->grade_id))->count();
        $completedTasksCount = TaskProgress::where('user_id', $user->id)->where('status', 'completed')->count();
        $pendingTasksCount = $totalTasksCount - $completedTasksCount;
        
        // حساب نسبة التقدم الإجمالية
        $progressPercentage = $totalTasksCount > 0 
            ? round(($completedTasksCount / $totalTasksCount) * 100) 
            : 0;
        
        $totalPoints = $user->points;
        $badges = $user->badges;
        
        // جلب آخر نشاط (مهام مكتملة مؤخراً)
        $recentProgress = TaskProgress::where('user_id', $user->id)
            ->where('status', 'completed')
            ->with('task.lesson.subject.grade')
            ->latest('completed_at')
            ->take(5)
            ->get();

        // جلب الدروس التي بدأها الطالب ولم يكملها بعد
        $startedTaskIds = TaskProgress::where('user_id', $user->id)
            ->pluck('task_id');
        
        $activeLessons = Lesson::whereHas('tasks', fn($q) => $q->whereIn('id', $startedTaskIds))
            ->where('is_published', true)
            ->whereHas('subject', fn($q) => $q->where('grade_id', $user->grade_id))
            ->with(['subject.grade', 'tasks'])
            ->take(4)
            ->get()
            ->filter(fn($l) => $l->progressForUser($user->id) < 100);

        return view('student.dashboard', compact(
            'user', 'completedTasksCount', 'totalTasksCount', 'pendingTasksCount', 
            'progressPercentage', 'totalPoints', 'badges', 'recentProgress', 'activeLessons'
        ));
    }

    /**
     * البحث عن المهام والأنشطة باستخدام الكلمات المفتاحية أو المادة أو الحالة.
     */
    public function searchTasks(Request $request)
    {
        $user = Auth::user();
        $query = Task::whereHas('lesson.subject', fn($q) => $q->where('grade_id', $user->grade_id))
            ->with('lesson.subject.grade');

        // البحث بكلمة مفتاحية
        if ($request->filled('keyword')) {
            $keyword = $request->keyword;
            $query->where(function ($q) use ($keyword) {
                $q->where('title', 'like', "%{$keyword}%")
                  ->orWhere('description', 'like', "%{$keyword}%");
            });
        }

        // الفلترة حسب المادة
        if ($request->filled('subject_id')) {
            $query->whereHas('lesson', function ($q) use ($request) {
                $q->where('subject_id', $request->subject_id);
            });
        }

        // الفلترة حسب حالة المهمة (مكتملة / معلقة)
        if ($request->filled('status')) {
            $status = $request->status;
            if ($status === 'completed') {
                $query->whereHas('progress', function ($q) use ($user) {
                    $q->where('user_id', $user->id)->where('status', 'completed');
                });
            } elseif ($status === 'pending') {
                $query->whereDoesntHave('progress', function ($q) use ($user) {
                    $q->where('user_id', $user->id)->where('status', 'completed');
                });
            }
        }

        $tasks = $query->paginate(15)->appends($request->all());
        $subjects = Subject::all();

        return view('student.search', compact('tasks', 'subjects', 'user'));
    }

    /**
     * عرض نتائج الطالب والدرجات النهائية (رصد الدرجات).
     */
    public function results()
    {
        $user = Auth::user();
        $marks = \App\Models\StudentMark::where('student_id', $user->id)
            ->with(['subject', 'teacher'])
            ->get();
        return view('student.results', compact('marks'));
    }

    /**
     * عرض الصفوف الدراسية المتاحة للطالب (يظهر الصف المخصص له فقط).
     */
    public function grades()
    {
        $user = Auth::user();
        $grades = Grade::where('id', $user->grade_id)
            ->withCount('subjects')
            ->get();
        foreach ($grades as $grade) {
            $grade->progress = $grade->progressForUser($user->id);
            $grade->last_activity = TaskProgress::where('user_id', $user->id)
                ->whereHas('task.lesson.subject', fn($q) => $q->where('grade_id', $grade->id))
                ->latest('completed_at')
                ->first()?->completed_at;
        }
        return view('student.grades', compact('grades'));
    }

    /**
     * لوحة تحليلات الطالب: عرض إحصائيات بيانية متقدمة.
     */
    public function analytics()
    {
        $user = Auth::user();
        
        // 1. التقدم حسب المواد
        $subjects = Subject::where('grade_id', $user->grade_id)->get();
        $subjectProgress = $subjects->map(function($subject) use ($user) {
            return [
                'name' => $subject->name,
                'progress' => $subject->progressForUser($user->id),
                'color' => $subject->color ?? '#7c3aed'
            ];
        });

        // 2. النشاط الأسبوعي (عدد المهام المكتملة في آخر 7 أيام)
        $activityLog = TaskProgress::where('user_id', $user->id)
            ->where('status', 'completed')
            ->where('completed_at', '>=', now()->subDays(7))
            ->selectRaw('DATE(completed_at) as date, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // 3. مقارنة الدرجات (إذا رصدت)
        $marks = \App\Models\StudentMark::where('student_id', $user->id)->with('subject')->get();

        return view('student.analytics', compact('user', 'subjectProgress', 'activityLog', 'marks'));
    }

    /**
     * عرض المواد الدراسية داخل صف معين.
     */
    public function subjects(Grade $grade)
    {
        $user = Auth::user();
        $subjects = $grade->subjects()->withCount('lessons')->get();
        foreach ($subjects as $subject) {
            $subject->progress = $subject->progressForUser($user->id);
        }
        return view('student.subjects', compact('grade', 'subjects'));
    }

    /**
     * عرض الدروس المتاحة داخل مادة معينة.
     */
    public function lessons(Subject $subject)
    {
        $user = Auth::user();
        $lessons = $subject->lessons()
            ->where('is_published', true)
            ->orderBy('order_number')
            ->withCount('tasks')
            ->get();
        foreach ($lessons as $lesson) {
            $lesson->progress = $lesson->progressForUser($user->id);
            $lesson->is_completed = $lesson->isCompletedByUser($user->id);
        }
        return view('student.lessons', compact('subject', 'lessons'));
    }

    /**
     * عرض محتوى الدرس بكافة مهامه (فيديوهات، ملفات، اختبارات).
     */
    public function lesson(Lesson $lesson)
    {
        $user = Auth::user();
        $tasks = $lesson->tasks()->with('quizQuestions.answers')->get();
        foreach ($tasks as $task) {
            $task->is_completed = $task->isCompletedByUser($user->id);
        }
        $progress = $lesson->progressForUser($user->id);
        $isCompleted = $lesson->isCompletedByUser($user->id);
        return view('student.lesson', compact('lesson', 'tasks', 'progress', 'isCompleted'));
    }

    /**
     * وضع علامة "مكتمل" على مهمة عادية (مشاهدة فيديو أو قراءة ملف) ومنح نقاط للطالب.
     */
    public function completeTask(Request $request, Task $task)
    {
        $user = Auth::user();

        $progress = TaskProgress::firstOrCreate(
            ['user_id' => $user->id, 'task_id' => $task->id],
            ['status' => 'completed', 'completed_at' => now()]
        );

        if ($progress->wasRecentlyCreated) {
            $user->increment('points', $task->points);
            $this->checkBadges($user); // التحقق من استحقاق أوسمة جديدة
            
            // إخطار المعلم بأن الطالب أكمل المهمة
            if ($task->lesson && $task->lesson->creator) {
                $task->lesson->creator->notify(new TaskSubmitted($task, $user));
            }
        }

        return response()->json([
            'success'  => true,
            'message'  => 'Task completed! +' . $task->points . ' points',
            'points'   => $user->fresh()->points,
            'progress' => $task->lesson->progressForUser($user->id),
        ]);
    }

    /**
     * تسليم واجب (رفع ملف أو كتابة نص) ليقوم المعلم بتصحيحه لاحقاً.
     */
    public function submitAssignment(Request $request, Task $task)
    {
        $user = Auth::user();
        
        $request->validate([
            'content'   => 'nullable|string',
            'file_path' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:10240',
        ]);

        $submissionData = [
            'content' => $request->input('content'),
            'status'  => 'pending',
        ];

        if ($request->hasFile('file_path')) {
            $path = $request->file('file_path')->store('submissions', 'public');
            $submissionData['file_path'] = \Illuminate\Support\Facades\Storage::url($path);
        }

        $submission = TaskSubmission::updateOrCreate(
            ['user_id' => $user->id, 'task_id' => $task->id],
            $submissionData
        );

        if ($submission->wasRecentlyCreated || $submission->wasChanged()) {
            if ($task->lesson && $task->lesson->creator) {
                $task->lesson->creator->notify(new TaskSubmitted($task, $user));
            }
        }

        return back()->with('success', 'تم تسليم الواجب بنجاح! بانتظار تصحيح المعلم.');
    }

    /**
     * تسليم اختبار (Quiz) وحساب النتيجة فوراً ومنح النقاط إذا تجاوز الطالب 60%.
     */
    public function submitQuiz(Request $request, Task $task)
    {
        $user = Auth::user();
        $answers = $request->input('answers', []);
        $questions = $task->quizQuestions()->with('answers')->get();

        $correct = 0;
        foreach ($questions as $question) {
            $selectedAnswerId = $answers[$question->id] ?? null;
            if ($selectedAnswerId) {
                $answer = $question->answers()->find($selectedAnswerId);
                if ($answer && $answer->is_correct) {
                    $correct++;
                }
            }
        }

        $score = $questions->count() > 0
            ? (int) round(($correct / $questions->count()) * 100)
            : 0;

        $passed = $score >= 60;

        if ($passed) {
            TaskProgress::updateOrCreate(
                ['user_id' => $user->id, 'task_id' => $task->id],
                ['status' => 'completed', 'score' => $score, 'completed_at' => now()]
            );
            $user->increment('points', $task->points);
            $this->checkBadges($user);

            if ($task->lesson && $task->lesson->creator) {
                $task->lesson->creator->notify(new TaskSubmitted($task, $user));
            }
        }

        return response()->json([
            'success'  => $passed,
            'score'    => $score,
            'correct'  => $correct,
            'total'    => $questions->count(),
            'passed'   => $passed,
            'message'  => $passed ? "أحسنت! لقد حصلت على $score%" : "لقد حصلت على $score%. تحتاج لـ 60% للنجاح. حاول مجدداً!",
            'progress' => $task->lesson->progressForUser($user->id),
            'points'   => $user->fresh()->points,
        ]);
    }

    /**
     * عرض صفحة الملف الشخصي للطالب لتعديل البيانات الأساسية.
     */
    public function profile()
    {
        $user = Auth::user();
        $grades = Grade::orderBy('order_number')->get();
        return view('student.profile', compact('user', 'grades'));
    }

    /**
     * تحديث بيانات الملف الشخصي للطالب.
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email,' . $user->id,
            'grade_id' => 'required|exists:grades,id',
        ]);

        $user->update($data);
        return back()->with('success', 'تم تحديث البيانات بنجاح!');
    }

    /**
     * نظام الأوسمة (Badges): التحقق من إنجازات الطالب (النقاط أو الدروس المكتملة) ومنحه أوسمة جديدة.
     */
    private function checkBadges($user): void
    {
        $user->refresh();
        $earnedBadgeIds = $user->badges->pluck('id')->toArray();
        $completedLessons = $user->completedLessonsCount();

        Badge::all()->each(function ($badge) use ($user, $earnedBadgeIds, $completedLessons) {
            if (in_array($badge->id, $earnedBadgeIds)) return;
            $qualifies = ($badge->required_points > 0 && $user->points >= $badge->required_points)
                || ($badge->required_lessons > 0 && $completedLessons >= $badge->required_lessons);
            if ($qualifies) {
                $user->badges()->attach($badge->id, ['earned_at' => now()]);
            }
        });
    }
}
