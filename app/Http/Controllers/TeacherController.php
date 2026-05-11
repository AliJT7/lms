<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use App\Models\Task;
use App\Models\TaskProgress;
use App\Models\QuizQuestion;
use App\Models\QuizAnswer;
use App\Models\Subject;
use App\Models\Grade;
use App\Models\User;
use App\Models\TaskSubmission;
use App\Notifications\TaskCreated;
use App\Notifications\SubmissionGraded;
use App\Support\VideoUrl;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

use App\Services\CertificateService;

/**
 * متحكم المعلم: يدير كافة العمليات الخاصة بالمعلم مثل الدروس، المهام، ورصد الدرجات.
 */
class TeacherController extends Controller
{
    protected $certificateService;

    public function __construct(CertificateService $certificateService)
    {
        $this->certificateService = $certificateService;
    }
    /**
     * لوحة تحكم المعلم: عرض الإحصائيات العامة (عدد الدروس، المهام، التسليمات المعلقة).
     */
    public function dashboard()
    {
        $user  = Auth::user();
        
        // جلب آخر 6 دروس قام المعلم بإنشائها
        $myLessons = Lesson::where('created_by', $user->id)
            ->withCount('tasks')
            ->latest()->take(6)->get();

        // إحصائيات سريعة للوحة التحكم
        $totalLessons  = Lesson::where('created_by', $user->id)->count();
        $totalTasks    = Task::whereIn('lesson_id', 
            Lesson::where('created_by', $user->id)->pluck('id')
        )->count();
        
        // حساب عدد المهام المكتملة من قبل الطلاب في دروس هذا المعلم
        $completedByStudents = TaskProgress::whereIn('task_id',
            Task::whereIn('lesson_id',
                Lesson::where('created_by', $user->id)->pluck('id')
            )->pluck('id')
        )->where('status', 'completed')->count();

        // عدد التسليمات التي تنتظر التصحيح
        $pendingSubmissionsCount = TaskSubmission::whereHas('task.lesson', function ($query) use ($user) {
            $query->where('created_by', $user->id);
        })->where('status', 'submitted')->count();

        // الصفوف التي يدرسها المعلم
        $grades = $user->taughtGrades()->orderBy('order_number')->get();

        return view('teacher.dashboard', compact(
            'user', 'myLessons', 'totalLessons', 'totalTasks', 'completedByStudents', 'grades', 'pendingSubmissionsCount'
        ));
    }

    /**
     * عرض قائمة بكافة دروس المعلم الحالية.
     */
    public function myLessons()
    {
        $lessons = Lesson::where('created_by', Auth::id())
            ->with('subject.grade')
            ->withCount('tasks')
            ->latest()
            ->paginate(12);
        return view('teacher.lessons.index', compact('lessons'));
    }

    /**
     * عرض صفحة إنشاء درس جديد (يتم التحقق من المادة المخصصة للمعلم أولاً).
     */
    public function createLesson()
    {
        $user = Auth::user();
        if (!$user->subject_id) {
            return redirect()->route('teacher.dashboard')->with('error', 'يجب أن يحدد لك مسؤول النظام مادة للتدريس أولاً.');
        }

        $subjectName = $user->taughtSubject?->name;
        // جلب الصفوف والمادة المخصصة للمعلم فقط
        $grades = $user->taughtGrades()->with(['subjects' => function($q) use ($subjectName) {
            if ($subjectName) $q->where('name', $subjectName);
        }])->orderBy('order_number')->get();

        return view('teacher.lessons.create', compact('grades'));
    }

    /**
     * حفظ الدرس الجديد في قاعدة البيانات.
     */
    public function storeLesson(Request $request)
    {
        $data = $request->validate([
            'title'        => 'required|string|max:255',
            'description'  => 'nullable|string',
            'subject_id'   => 'required|exists:subjects,id',
            'order_number' => 'nullable|integer',
            'deadline'     => 'nullable|date',
            'is_published' => 'nullable|boolean',
        ]);
        $data['created_by']   = Auth::id();
        $data['is_published'] = $request->boolean('is_published');
        $lesson = Lesson::create($data);
        return redirect()->route('teacher.tasks.create', $lesson)->with('success', 'تم إنشاء الدرس بنجاح! قم بإضافة المهام الآن.');
    }

    /**
     * عرض صفحة تعديل درس موجود.
     */
    public function editLesson(Lesson $lesson)
    {
        $this->authorize('update', $lesson);
        
        $user = Auth::user();
        $subjectName = $user->taughtSubject?->name;
        $grades = $user->taughtGrades()->with(['subjects' => function($q) use ($subjectName) {
            if ($subjectName) $q->where('name', $subjectName);
        }])->orderBy('order_number')->get();

        return view('teacher.lessons.edit', compact('lesson', 'grades'));
    }

    /**
     * تحديث بيانات الدرس في قاعدة البيانات.
     */
    public function updateLesson(Request $request, Lesson $lesson)
    {
        $this->authorize('update', $lesson);
        $data = $request->validate([
            'title'        => 'required|string|max:255',
            'description'  => 'nullable|string',
            'order_number' => 'nullable|integer',
            'deadline'     => 'nullable|date',
            'is_published' => 'nullable|boolean',
        ]);
        $data['is_published'] = $request->boolean('is_published');
        $lesson->update($data);
        return redirect()->route('teacher.lessons')->with('success', 'تم تحديث الدرس بنجاح!');
    }

    /**
     * حذف الدرس من النظام.
     */
    public function deleteLesson(Lesson $lesson)
    {
        $this->authorize('delete', $lesson);
        $lesson->delete();
        return redirect()->route('teacher.lessons')->with('success', 'تم حذف الدرس.');
    }

    /**
     * عرض صفحة إضافة مهمة (فيديو، PDF، اختبار) للدرس.
     */
    public function createTask(Lesson $lesson)
    {
        return view('teacher.tasks.create', compact('lesson'));
    }

    /**
     * معالجة وحفظ المهمة الجديدة مع دعم رفع الملفات وتنسيق الروابط.
     */
    public function storeTask(Request $request, Lesson $lesson)
    {
        $validatedData = $request->validate([
            'title'        => 'required|string|max:255',
            'description'  => 'nullable|string',
            'type'         => 'required|in:video,pdf,link,quiz',
            'content'      => 'nullable|string',
            'content_video' => 'nullable|string',
            'content_url'  => 'nullable|url',
            'pdf_file'     => 'nullable|file|mimes:pdf|max:10240',
            'video_file'   => 'nullable|file|mimes:mp4,mov,ogg,qt|max:20480',
            'order_number' => 'nullable|integer',
            'points'       => 'nullable|integer|min:1',
        ]);

        // منطق معالجة نوع المحتوى (رفع ملفات أو روابط)
        $content = '';
        if ($request->type === 'pdf') {
            if ($request->hasFile('pdf_file')) {
                $path = $request->file('pdf_file')->store('tasks', 'public');
                $content = asset('storage/' . $path);
            } else {
                $content = $request->input('content');
            }
        } elseif ($request->type === 'video') {
            if ($request->hasFile('video_file')) {
                $path = $request->file('video_file')->store('tasks', 'public');
                $content = asset('storage/' . $path);
            } else {
                $content = VideoUrl::toEmbeddable($request->content_video);
            }
        } elseif ($request->type === 'link') {
            $content = $request->content_url;
        } else {
            $content = $request->input('content');
        }

        $task = $lesson->tasks()->create([
            'title'        => $validatedData['title'],
            'description'  => $validatedData['description'],
            'type'         => $validatedData['type'],
            'content'      => $content,
            'order_number' => $validatedData['order_number'],
            'points'       => $validatedData['points'],
        ]);

        // إذا كانت المهمة اختبار (Quiz)، يتم حفظ الأسئلة والأجوبة
        if ($validatedData['type'] === 'quiz' && $request->has('questions')) {
            foreach ($request->input('questions') as $qi => $q) {
                if (empty($q['text'])) continue;
                $question = QuizQuestion::create([
                    'task_id'      => $task->id,
                    'question'     => $q['text'],
                    'order_number' => $qi + 1,
                ]);
                foreach (($q['answers'] ?? []) as $ai => $a) {
                    if (empty($a['text'])) continue;
                    QuizAnswer::create([
                        'question_id' => $question->id,
                        'answer'      => $a['text'],
                        'is_correct'  => isset($a['correct']) && $a['correct'] == '1',
                    ]);
                }
            }
        }

        // إرسال إشعار للطلاب عند إضافة مهمة جديدة
        $grade_id = $lesson->subject->grade_id;
        $students = User::whereHas('role', fn($q) => $q->where('name', 'student'))->where('grade_id', $grade_id)->get();
        \Illuminate\Support\Facades\Notification::send($students, new TaskCreated($task));

        return redirect()->route('teacher.tasks.create', $lesson)->with('success', 'تمت إضافة المهمة بنجاح!');
    }

    /**
     * عرض تقدم الطلاب في درس معين.
     */
    public function lessonProgress(Lesson $lesson)
    {
        $tasks = $lesson->tasks()->withCount([
            'progress as completed_count' => fn($q) => $q->where('status', 'completed')
        ])->get();

        $students = User::whereHas('role', fn($q) => $q->where('name', 'student'))
            ->with(['taskProgress' => fn($q) => $q->whereIn('task_id', $lesson->tasks()->pluck('id'))])
            ->get();
            
        $submissions = TaskSubmission::whereHas('task', fn($q) => $q->where('lesson_id', $lesson->id))
            ->with(['user', 'task'])
            ->latest()
            ->get();

        return view('teacher.lessons.progress', compact('lesson', 'tasks', 'students', 'submissions'));
    }

    /**
     * عرض كافة تسليمات الواجبات التي تحتاج تصحيح.
     */
    public function submissions()
    {
        $user = Auth::user();
        $submissions = TaskSubmission::whereHas('task.lesson', function ($query) use ($user) {
            $query->where('created_by', $user->id);
        })
        ->with(['user', 'task.lesson.subject'])
        ->latest()
        ->paginate(20);

        return view('teacher.submissions.index', compact('submissions'));
    }

    /**
     * رصد درجة لتسليم معين وإعطاء الطالب نقاط إذا نجح.
     */
    public function gradeSubmission(Request $request, TaskSubmission $submission)
    {
        $request->validate([
            'score' => 'required|integer|min:0|max:100',
            'feedback' => 'nullable|string'
        ]);

        $submission->update([
            'score' => $request->score,
            'feedback' => $request->feedback,
            'status' => 'graded'
        ]);

        // إذا حصل الطالب على درجة >= 60، نعتبر المهمة مكتملة ونعطيه نقاطاً
        if ($request->score >= 60) {
            $progress = TaskProgress::firstOrCreate(
                ['user_id' => $submission->user_id, 'task_id' => $submission->task_id],
                ['status' => 'completed', 'score' => $request->score, 'completed_at' => now()]
            );

            if ($progress->wasRecentlyCreated) {
                $submission->user->increment('points', $submission->task->points);
            }
        }
        
        $submission->user->notify(new SubmissionGraded($submission));

        return back()->with('success', 'تم تصحيح التسليم بنجاح!');
    }

    /**
     * عرض الصفحة الرئيسية لرصد الدرجات النهائية (اختيار الصف).
     */
    public function marksIndex()
    {
        $user = Auth::user();
        $grades = $user->taughtGrades()->orderBy('order_number')->get();
        return view('teacher.marks.index', compact('grades'));
    }

    /**
     * عرض قائمة الطلاب في صف معين لرصد الدرجات النهائية (نصفي، نهائي، والمهام المؤتمتة).
     */
    public function marksByGrade(Grade $grade)
    {
        $user = Auth::user();
        $subject = $user->taughtSubject;
        
        if (!$subject) {
            return redirect()->route('teacher.marks.index')->with('error', 'لم يتم تحديد مادة لك بعد.');
        }

        $students = User::whereHas('role', fn($q) => $q->where('name', 'student'))
            ->where('grade_id', $grade->id)
            ->with(['marks' => fn($q) => $q->where('subject_id', $subject->id)])
            ->get();

        // حساب درجة أعمال السنة (المهام) تلقائياً بناءً على إنجاز الطالب في المادة
        $totalTasksInSubject = \App\Models\Task::whereHas('lesson', fn($q) => $q->where('subject_id', $subject->id))->count();

        foreach($students as $student) {
            $completedTasks = \App\Models\TaskProgress::where('user_id', $student->id)
                ->where('status', 'completed')
                ->whereHas('task.lesson', fn($q) => $q->where('subject_id', $subject->id))
                ->count();
            
            // درجة المهام من 20 درجة
            $student->auto_tasks_score = $totalTasksInSubject > 0 
                ? round(($completedTasks / $totalTasksInSubject) * 20, 2) 
                : 0;
        }

        return view('teacher.marks.grade', compact('grade', 'students', 'subject'));
    }

    /**
     * حفظ وحساب المعدل النهائي للطالب (مهام + نصفي + نهائي).
     */
    public function storeMark(Request $request)
    {
        $request->validate([
            'student_id'    => 'required|exists:users,id',
            'subject_id'    => 'required|exists:subjects,id',
            'tasks_score'   => 'nullable|numeric|min:0|max:20',
            'midterm_score' => 'required|numeric|min:0|max:30',
            'final_score'   => 'required|numeric|min:0|max:50',
            'notes'         => 'nullable|string|max:500',
        ]);

        // إذا تم إرسال درجة المهام يدوياً نستخدمها، وإلا نقوم بحسابها تلقائياً
        if ($request->has('tasks_score') && $request->tasks_score !== null) {
            $tasksScore = $request->tasks_score;
        } else {
            $totalTasksInSubject = \App\Models\Task::whereHas('lesson', fn($q) => $q->where('subject_id', $request->subject_id))->count();
            $completedTasks = \App\Models\TaskProgress::where('user_id', $request->student_id)
                ->where('status', 'completed')
                ->whereHas('task.lesson', fn($q) => $q->where('subject_id', $request->subject_id))
                ->count();
            $tasksScore = $totalTasksInSubject > 0 ? ($completedTasks / $totalTasksInSubject) * 20 : 0;
        }

        $total = $tasksScore + $request->midterm_score + $request->final_score;

        $studentMark = \App\Models\StudentMark::updateOrCreate(
            [
                'student_id' => $request->student_id,
                'subject_id' => $request->subject_id,
            ],
            [
                'teacher_id'    => Auth::id(),
                'tasks_score'   => round($tasksScore, 2),
                'midterm_score' => $request->midterm_score,
                'final_score'   => $request->final_score,
                'total_score'   => round($total, 2),
                'notes'         => $request->notes
            ]
        );

        // معالجة الشهادات والأوسمة تلقائياً بناءً على النتيجة
        $this->certificateService->processAchievement($studentMark);

        return back()->with('success', 'تم رصد الدرجات وتحديث السجل الإنجازي للطالب بنجاح.');
    }
}
