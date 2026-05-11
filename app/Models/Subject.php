<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * موديل المادة (Subject): يمثل مادة دراسية (مثل الرياضيات، العلوم) تتبع صفاً دراسياً معيناً.
 */
class Subject extends Model
{
    // الحقول القابلة للتعبئة
    protected $fillable = ['name', 'icon', 'color', 'grade_id'];

    /**
     * علاقة المادة بالصف: كل مادة تنتمي لصف دراسي واحد.
     */
    public function grade() { return $this->belongsTo(Grade::class); }

    /**
     * دروس المادة: المادة الواحدة تحتوي على عدة دروس مرتبة.
     */
    public function lessons() { return $this->hasMany(Lesson::class)->orderBy('order_number'); }

    /**
     * حساب نسبة تقدم طالب معين في هذه المادة بناءً على إنجاز مهام جميع دروسها.
     */
    public function progressForUser(int $userId): int
    {
        $lessons = $this->lessons;
        if ($lessons->count() === 0) return 0;
        
        $totalProgress = 0;
        foreach ($lessons as $lesson) {
            $totalProgress += $lesson->progressForUser($userId);
        }
        
        return (int) round($totalProgress / $lessons->count());
    }
}
