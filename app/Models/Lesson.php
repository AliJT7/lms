<?php 

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * موديل الدرس (Lesson): يمثل وحدة تعليمية تنتمي لمادة معينة وتتكون من عدة مهام.
 */
class Lesson extends Model
{
    // الحقول القابلة للتعبئة
    protected $fillable = ['title', 'description', 'subject_id', 'created_by', 'order_number', 'deadline', 'is_published'];
    
    // تحويل الحقول إلى أنواع بيانات محددة
    protected $casts = ['deadline' => 'date', 'is_published' => 'boolean'];

    /**
     * علاقة الدرس بالمادة: كل درس ينتمي لمادة واحدة.
     */
    public function subject() { return $this->belongsTo(Subject::class); }

    /**
     * علاقة الدرس بالمنشئ: كل درس قام بإنشائه مستخدم (معلم أو مدير).
     */
    public function creator() { return $this->belongsTo(User::class, 'created_by'); }

    /**
     * علاقة الدرس بالمهام: الدرس الواحد يحتوي على عدة مهام (فيديو، اختبار، الخ).
     */
    public function tasks()   { return $this->hasMany(Task::class)->orderBy('order_number'); }

    /**
     * حساب نسبة تقدم طالب معين في هذا الدرس بناءً على المهام المكتملة.
     */
    public function progressForUser(int $userId): int
    {
        $total = $this->tasks()->count();
        if ($total === 0) return 0;
        
        // حساب عدد المهام التي أتمها الطالب في هذا الدرس
        $completed = TaskProgress::whereIn('task_id', $this->tasks()->pluck('id'))
            ->where('user_id', $userId)
            ->where('status', 'completed')
            ->count();
            
        return (int) round(($completed / $total) * 100);
    }

    /**
     * التحقق مما إذا كان الطالب قد أتم الدرس بالكامل (100%).
     */
    public function isCompletedByUser(int $userId): bool
    {
        return $this->progressForUser($userId) === 100;
    }
}
