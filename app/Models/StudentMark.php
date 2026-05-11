<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * موديل درجات الطالب (StudentMark): يخزن النتائج النهائية للمواد (نصفي، نهائي، أعمال سنة).
 */
class StudentMark extends Model
{
    // الحقول التي يتم رصدها وحفظها
    protected $fillable = [
        'student_id',
        'subject_id',
        'teacher_id',
        'tasks_score',
        'midterm_score',
        'final_score',
        'total_score',
        'notes',
    ];

    /**
     * علاقة الطالب: العلامة تنتمي لطالب محدد.
     */
    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    /**
     * علاقة المادة: العلامة تتبع مادة دراسية محددة.
     */
    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    /**
     * المعلم الذي قام برصد هذه الدرجة.
     */
    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }
}
