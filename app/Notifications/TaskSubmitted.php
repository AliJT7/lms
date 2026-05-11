<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TaskSubmitted extends Notification
{
    use Queueable;

    public $task;
    public $student;

    /**
     * Create a new notification instance.
     */
    public function __construct($task, $student)
    {
        $this->task = $task;
        $this->student = $student;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'task_submitted',
            'title' => 'تسليم جديد لمهمة',
            'message' => 'قام ' . $this->student->name . ' بتسليم إجابة لمهمة "' . $this->task->title . '".',
            'url' => route('teacher.lessons.progress', $this->task->lesson_id)
        ];
    }
}
