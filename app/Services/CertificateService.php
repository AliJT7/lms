<?php

namespace App\Services;

use App\Models\Certificate;
use App\Models\Badge;
use App\Models\User;
use App\Models\StudentMark;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class CertificateService
{
    /**
     * معالجة الإنجازات للطالب بعد رصد الدرجة.
     */
    public function processAchievement(StudentMark $mark)
    {
        // دائماً نقوم بمعالجة الشهادة لتحديث البيانات أو سحبها إذا تغيرت الدرجة
        $this->issueCertificate($mark);

        // منح الوسام إذا كانت الدرجة ناجحة
        if ($mark->total_score >= 50) {
            $this->assignDynamicBadge($mark);
        }
    }

    /**
     * منح وسام ديناميكي بناءً على المادة.
     */
    protected function assignDynamicBadge(StudentMark $mark)
    {
        $subject = $mark->subject;
        $student = $mark->student;
        
        $badgeName = $subject->name . ' Mastery';
        $badgeDescription = 'وسام التميز لإكمال مادة ' . $subject->name . ' بنجاح.';
        
        // جلب أو إنشاء الوسام
        $badge = Badge::firstOrCreate(
            ['name' => $badgeName],
            [
                'description' => $badgeDescription,
                'icon' => 'fas fa-award', // أيقونة افتراضية
            ]
        );

        // منح الوسام للطالب إذا لم يحصل عليه مسبقاً
        if (!$student->badges()->where('badge_id', $badge->id)->exists()) {
            $student->badges()->attach($badge->id, ['earned_at' => now()]);
        }
    }

    /**
     * إصدار شهادة رقمية أو تحديث البيانات إذا كانت موجودة مسبقاً.
     */
    protected function issueCertificate(StudentMark $mark)
    {
        $student = $mark->student;
        $subject = $mark->subject;
        
        // البحث عن شهادة موجودة مسبقاً لهذا الطالب في هذه المادة
        $certificate = Certificate::where('user_id', $student->id)
                                  ->where('subject_id', $subject->id)
                                  ->first();

        if ($certificate) {
            // تحديث البيانات إذا كانت موجودة لضمان مطابقتها لآخر تعديل في الدرجات
            $certificate->update([
                'final_score' => $mark->total_score,
                'grade_name'  => $student->grade?->name ?? 'N/A',
                'teacher_id'  => Auth::id(), // المعلم الذي قام بآخر تعديل
                'status'      => $mark->total_score >= 50 ? 'active' : 'revoked' // سحب الشهادة إذا أصبحت الدرجة أقل من 50
            ]);
            return;
        }

        // إذا لم تكن موجودة والدرجة ناجحة، ننشئ واحدة جديدة
        if ($mark->total_score >= 50) {
            $code = 'SWAR-' . strtoupper(Str::random(4)) . '-' . strtoupper(Str::random(4));

            Certificate::create([
                'user_id'          => $student->id,
                'subject_id'       => $subject->id,
                'teacher_id'       => Auth::id(),
                'student_mark_id'  => $mark->id,
                'certificate_code' => $code,
                'status'           => 'active',
                'final_score'      => $mark->total_score,
                'grade_name'       => $student->grade?->name ?? 'N/A',
                'issued_at'        => now(),
            ]);
        }
    }
}
