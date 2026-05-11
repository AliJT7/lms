<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SubmissionGraded extends Notification
{
    use Queueable;

    public $submission;

    public function __construct($submission)
    {
        $this->submission = $submission;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $status = $this->submission->score >= 60 ? 'ناجح' : 'يحتاج تحسين';
        return [
            'type' => 'submission_graded',
            'title' => 'تم تقييم المهمة',
            'message' => 'تم تقييم تسليمك لمهمة "' . $this->submission->task->title . '". الدرجة: ' . $this->submission->score . '/100 (' . $status . ').',
            'url' => route('student.lesson', $this->submission->task->lesson_id),
        ];
    }
}
