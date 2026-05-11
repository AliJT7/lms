<?php 

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * موديل المهمة (Task): يمثل نشاطاً تعليمياً (فيديو، ملف PDF، رابط، أو اختبار).
 */
class Task extends Model
{
    // الحقول القابلة للتعبئة
    protected $fillable = ['lesson_id', 'title', 'description', 'type', 'content', 'order_number', 'points'];

    /**
     * علاقة المهمة بالدرس: كل مهمة تنتمي لدرس واحد فقط.
     */
    public function lesson() { return $this->belongsTo(Lesson::class); }

    /**
     * سجل التقدم: يربط المهمة بحالة إنجاز الطلاب لها.
     */
    public function progress() { return $this->hasMany(TaskProgress::class); }

    /**
     * أسئلة الاختبار: إذا كانت المهمة من نوع "quiz"، فإنها تحتوي على عدة أسئلة.
     */
    public function quizQuestions()
    {
        return $this->hasMany(QuizQuestion::class)->orderBy('order_number');
    }

    /**
     * تسليمات الطلاب: خاصة بالمهام التي تتطلب رفع ملفات أو كتابة نصوص.
     */
    public function submissions()
    {
        return $this->hasMany(TaskSubmission::class);
    }

    /**
     * التحقق مما إذا كان الطالب قد أتم هذه المهمة بنجاح.
     */
    public function isCompletedByUser(int $userId): bool
    {
        return $this->progress()->where('user_id', $userId)->where('status', 'completed')->exists();
    }
}
