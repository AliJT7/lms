<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Certificate extends Model
{
    protected $fillable = [
        'user_id',
        'subject_id',
        'teacher_id',
        'student_mark_id',
        'certificate_code',
        'status',
        'final_score',
        'grade_name',
        'issued_at',
    ];

    protected $casts = [
        'issued_at' => 'datetime',
    ];

    public function student()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function mark()
    {
        return $this->belongsTo(StudentMark::class, 'student_mark_id');
    }

    /**
     * رابط التحقق من الشهادة.
     */
    public function getVerificationUrl()
    {
        return route('certificate.verify', $this->certificate_code);
    }
}
