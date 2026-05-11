<?php

namespace App\Http\Controllers;

use App\Models\Grade;
use App\Models\Subject;
use App\Models\Lesson;
use App\Models\Task;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

/**
 * متحكم المدير (Admin): يدير كافة إعدادات النظام، المستخدمين، الصفوف، والمواد.
 */
class AdminController extends Controller
{
    /**
     * لوحة تحكم المدير: عرض إحصائيات عامة وشاملة عن المنصة.
     */
    public function dashboard()
    {
        $stats = [
            'total_students' => User::whereHas('role', fn($q) => $q->where('name', 'student'))->count(),
            'total_teachers' => User::whereHas('role', fn($q) => $q->where('name', 'teacher'))->count(),
            'total_lessons'  => Lesson::count(),
            'total_tasks'    => Task::count(),
            'completed_tasks' => \App\Models\TaskProgress::where('status', 'completed')->count(),
        ];
        $grades = Grade::withCount('subjects')->orderBy('order_number')->take(6)->get();
        $recentUsers = User::with('role')->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'grades', 'recentUsers'));
    }

    /**
     * عرض وإدارة الصفوف الدراسية.
     */
    public function grades()
    {
        $grades = Grade::withCount('subjects')->orderBy('order_number')->get();
        return view('admin.grades.index', compact('grades'));
    }

    /**
     * حفظ صف دراسي جديد.
     */
    public function storeGrade(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255']);
        Grade::create($request->all());
        return back()->with('success', 'تم إنشاء الصف بنجاح!');
    }

    /**
     * عرض المواد الدراسية التابعة لصف معين.
     */
    public function subjects(Grade $grade)
    {
        $subjects = $grade->subjects()->withCount('lessons')->get();
        return view('admin.subjects.index', compact('grade', 'subjects'));
    }

    /**
     * عرض صفحة إنشاء مادة جديدة لصف معين.
     */
    public function createSubject(Grade $grade)
    {
        return view('admin.subjects.create', compact('grade'));
    }

    /**
     * حفظ المادة الجديدة وربطها بالصف الدراسي.
     */
    public function storeSubject(Request $request, Grade $grade)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'icon'  => 'nullable|string',
            'color' => 'nullable|string',
        ]);
        $grade->subjects()->create($request->all());
        return redirect()->route('admin.subjects', $grade)->with('success', 'تم إنشاء المادة بنجاح!');
    }

    /**
     * عرض الدروس التابعة لمادة معينة.
     */
    public function lessons(Subject $subject)
    {
        $lessons = $subject->lessons()->withCount('tasks')->get();
        return view('admin.lessons.index', compact('subject', 'lessons'));
    }

    /**
     * عرض صفحة إنشاء درس جديد (من صلاحيات المدير أيضاً).
     */
    public function createLesson(Subject $subject)
    {
        return view('admin.lessons.create', compact('subject'));
    }

    /**
     * حفظ الدرس الجديد.
     */
    public function storeLesson(Request $request, Subject $subject)
    {
        $request->validate(['title' => 'required|string|max:255']);
        $subject->lessons()->create($request->all() + ['created_by' => auth()->id()]);
        return redirect()->route('admin.lessons', $subject)->with('success', 'تم إنشاء الدرس بنجاح!');
    }

    /**
     * عرض صفحة تعديل درس.
     */
    public function editLesson(Lesson $lesson)
    {
        return view('admin.lessons.edit', compact('lesson'));
    }

    /**
     * تحديث بيانات درس.
     */
    public function updateLesson(Request $request, Lesson $lesson)
    {
        $request->validate(['title' => 'required|string|max:255']);
        $lesson->update($request->all());
        return redirect()->route('admin.lessons', $lesson->subject_id)->with('success', 'تم تحديث الدرس!');
    }

    /**
     * حذف درس نهائياً.
     */
    public function deleteLesson(Lesson $lesson)
    {
        $lesson->delete();
        return back()->with('success', 'تم حذف الدرس.');
    }

    /**
     * إدارة مستخدمي النظام (بحث، عرض، تعديل صلاحيات).
     */
    public function users(Request $request)
    {
        $query = User::with(['role', 'grade', 'taughtSubject']);
        if ($request->filled('search')) {
            $query->where('name', 'like', "%{$request->search}%")
                  ->orWhere('email', 'like', "%{$request->search}%");
        }
        $users = $query->paginate(20);
        $roles = Role::all();
        $grades = Grade::all();
        $subjects = Subject::all();
        return view('admin.users.index', compact('users', 'roles', 'grades', 'subjects'));
    }

    /**
     * إنشاء مستخدم جديد يدوياً من قبل المدير.
     */
    public function storeUser(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:6',
            'role_id'  => 'required|exists:roles,id',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role_id'  => $request->role_id,
        ]);

        return back()->with('success', 'تم إنشاء المستخدم بنجاح!');
    }

    /**
     * إعداد تهيئة المستخدم: تخصيص الصف للطالب، أو المادة والصفوف للمعلم.
     */
    public function configureUser(Request $request, User $user)
    {
        if ($user->isStudent()) {
            // تخصيص صف دراسي للطالب
            $user->update([
                'grade_id'   => $request->grade_id,
                'subject_id' => null // الطالب لا يملك مادة مخصصة كالمعلم
            ]);
            $user->taughtGrades()->sync([]);
        } elseif ($user->isTeacher()) {
            // تخصيص مادة دراسية ومجموعة صفوف للمعلم
            $user->update([
                'subject_id' => $request->subject_id,
                'grade_id'   => null
            ]);
            if ($request->has('teacher_grades')) {
                $user->taughtGrades()->sync($request->teacher_grades);
            } else {
                $user->taughtGrades()->sync([]);
            }
        } elseif ($user->isAdmin()) {
            $user->update(['grade_id' => null, 'subject_id' => null]);
            $user->taughtGrades()->sync([]);
        }

        return back()->with('success', 'تم تحديث إعدادات المستخدم بنجاح!');
    }

    /**
     * حذف مستخدم نهائياً من النظام.
     */
    public function deleteUser(User $user)
    {
        $user->delete();
        return back()->with('success', 'تم حذف المستخدم.');
    }
}
