@extends('layouts.app')
@section('title', 'Tasks')
@section('page-title', $lesson->title . ' – Tasks')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <a href="{{ route('admin.lessons', $lesson->subject) }}" style="font-size:.85rem;color:#4F46E5;text-decoration:none;font-weight:600;">← Back to Lessons</a>
    <a href="{{ route('admin.tasks.create', $lesson) }}" class="btn btn-primary btn-sm" style="border-radius:8px;">
        <i class="fas fa-plus me-1"></i>Add Task
    </a>
</div>

<div class="d-flex flex-column gap-3">
    @forelse($tasks as $task)
    <div class="task-item">
        <div class="d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-3">
                <div style="width:36px;height:36px;border-radius:8px;background:#F1F5F9;display:flex;align-items:center;justify-content:center;font-size:1rem;">
                    @if($task->type==='video') 🎥
                    @elseif($task->type==='pdf') 📄
                    @elseif($task->type==='link') 🔗
                    @else ❓ @endif
                </div>
                <div>
                    <div style="font-weight:600;">{{ $task->title }}</div>
                    <div class="d-flex gap-2 mt-1">
                        <span class="task-badge badge-{{ $task->type }}">{{ ucfirst($task->type) }}</span>
                        <span style="font-size:.7rem;color:#94A3B8;">+{{ $task->points }} pts · {{ $task->progress_count }} completions</span>
                    </div>
                </div>
            </div>
            <form method="POST" action="{{ route('admin.tasks.delete', $task) }}" onsubmit="return confirm('Delete this task?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-outline-danger btn-sm" style="border-radius:6px;font-size:.75rem;">Delete</button>
            </form>
        </div>
    </div>
    @empty
    <div class="text-center py-5" style="color:#94A3B8;">No tasks yet. Add your first task.</div>
    @endforelse
</div>
@endsection
