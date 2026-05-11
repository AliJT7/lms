<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * موديل الصف الدراسي (Grade): يمثل المستوى الدراسي (مثلاً الصف العاشر، الحادي عشر).
 */
class Grade extends Model
{
    // الحقول القابلة للتعبئة
    protected $fillable = ['name', 'order_number'];

    /**
     * مواد الصف: كل صف يحتوي على عدة مواد دراسية.
     */
    public function subjects() { return $this->hasMany(Subject::class); }

    /**
     * الطلاب المنتمون لهذا الصف.
     */
    public function students() { return $this->hasMany(User::class); }

    /**
     * حساب نسبة تقدم طالب معين في كامل الصف (متوسط تقدمه في جميع المواد).
     */
    public function progressForUser(int $userId): int
    {
        $subjects = $this->subjects;
        if ($subjects->count() === 0) return 0;
        
        $totalProgress = 0;
        foreach ($subjects as $subject) {
            $totalProgress += $subject->progressForUser($userId);
        }
        
        return (int) round($totalProgress / $subjects->count());
    }
}
