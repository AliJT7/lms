<?php
// ============================================================
// App\Models\User.php
// ============================================================
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * موديل المستخدم (User): يمثل العمود الفقري للنظام (مدير، معلم، أو طالب).
 */
class User extends Authenticatable
{
    use HasApiTokens, Notifiable;

    // الحقول التي يمكن تخزينها في قاعدة البيانات
    protected $fillable = ['name', 'email', 'password', 'role_id', 'points', 'avatar', 'grade_id', 'subject_id'];
    
    // الحقول المخفية عند التحويل إلى JSON
    protected $hidden   = ['password', 'remember_token'];
    
    // تحويل أنواع البيانات
    protected $casts    = ['email_verified_at' => 'datetime', 'password' => 'hashed'];

    /**
     * علاقة الرتبة: كل مستخدم له رتبة (Role) محددة.
     */
    public function role(): \Illuminate\Database\Eloquent\Relations\BelongsTo { return $this->belongsTo(Role::class); }

    // دوال للتحقق السريع من رتبة المستخدم
    public function isAdmin():   bool { return $this->role?->name === 'admin'; }
    public function isTeacher(): bool { return $this->role?->name === 'teacher'; }
    public function isStudent(): bool { return $this->role?->name === 'student'; }

    /**
     * علاقة الطالب بالصف الدراسي.
     */
    public function grade(): \Illuminate\Database\Eloquent\Relations\BelongsTo { return $this->belongsTo(Grade::class); }

    /**
     * المادة التي يقوم المعلم بتدريسها.
     */
    public function taughtSubject(): \Illuminate\Database\Eloquent\Relations\BelongsTo { return $this->belongsTo(Subject::class, 'subject_id'); }

    /**
     * الصفوف التي يشرف عليها المعلم.
     */
    public function taughtGrades(): BelongsToMany { return $this->belongsToMany(Grade::class, 'teacher_grades'); }

    /**
     * سجل تقدم الطالب في المهام.
     */
    public function taskProgress(): HasMany { return $this->hasMany(TaskProgress::class); }

    /**
     * تسليمات الواجبات التي قام بها الطالب.
     */
    public function submissions(): HasMany { return $this->hasMany(TaskSubmission::class); }

    /**
     * الأوسمة التي حصل عليها الطالب.
     */
    public function badges(): BelongsToMany { return $this->belongsToMany(Badge::class, 'user_badges')->withPivot('earned_at'); }

    /**
     * الدروس التي قام المعلم بإنشائها.
     */
    public function createdLessons(): HasMany { return $this->hasMany(Lesson::class, 'created_by'); }

    /**
     * نتائج الطالب في رصد الدرجات النهائي.
     */
    public function marks(): HasMany
    {
        return $this->hasMany(StudentMark::class, 'student_id');
    }

    /**
     * حساب عدد المهام التي أكملها الطالب بنجاح.
     */
    public function completedTasksCount(): int
    {
        return $this->taskProgress()->where('status', 'completed')->count();
    }

    /**
     * حساب عدد الدروس التي أكملها الطالب بالكامل (جميع مهام الدرس مكتملة).
     */
    public function completedLessonsCount(): int
    {
        return TaskProgress::where('user_id', $this->id)
            ->where('status', 'completed')
            ->with('task.lesson')
            ->get()
            ->pluck('task.lesson_id')
            ->unique()
            ->filter(function ($lessonId) {
                $lesson = Lesson::find($lessonId);
                return $lesson && $lesson->isCompletedByUser($this->id);
            })->count();
    }
}
