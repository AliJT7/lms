@extends('layouts.app')
@section('title', 'Lessons')
@section('page-title', $subject->name . ' – Lessons')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <a href="{{ route('admin.subjects', $subject->grade) }}" style="font-size:.85rem;color:#4F46E5;text-decoration:none;font-weight:600;">← Back</a>
    <a href="{{ route('admin.lessons.create', $subject) }}" class="btn btn-primary btn-sm" style="border-radius:8px;">
        <i class="fas fa-plus me-1"></i>Add Lesson
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table mb-0" style="font-size:.875rem;">
            <thead style="background:#F8FAFC;">
                <tr>
                    <th style="padding:.75rem 1.25rem;border-bottom:1px solid #E2E8F0;">#</th>
                    <th style="padding:.75rem 1rem;border-bottom:1px solid #E2E8F0;">Title</th>
                    <th style="padding:.75rem 1rem;border-bottom:1px solid #E2E8F0;">Tasks</th>
                    <th style="padding:.75rem 1rem;border-bottom:1px solid #E2E8F0;">Status</th>
                    <th style="padding:.75rem 1rem;border-bottom:1px solid #E2E8F0;">Deadline</th>
                    <th style="padding:.75rem 1rem;border-bottom:1px solid #E2E8F0;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($lessons as $lesson)
                <tr>
                    <td style="padding:.75rem 1.25rem;border-bottom:1px solid #F1F5F9;color:#94A3B8;">{{ $lesson->order_number }}</td>
                    <td style="padding:.75rem 1rem;border-bottom:1px solid #F1F5F9;font-weight:600;">{{ $lesson->title }}</td>
                    <td style="padding:.75rem 1rem;border-bottom:1px solid #F1F5F9;">{{ $lesson->tasks_count }}</td>
                    <td style="padding:.75rem 1rem;border-bottom:1px solid #F1F5F9;">
                        <span style="background:{{ $lesson->is_published ? '#ECFDF5' : '#F1F5F9' }};color:{{ $lesson->is_published ? '#059669' : '#64748B' }};border-radius:6px;padding:.2rem .6rem;font-size:.7rem;font-weight:700;">
                            {{ $lesson->is_published ? 'Published' : 'Draft' }}
                        </span>
                    </td>
                    <td style="padding:.75rem 1rem;border-bottom:1px solid #F1F5F9;color:#64748B;">
                        {{ $lesson->deadline?->format('M j, Y') ?? '—' }}
                    </td>
                    <td style="padding:.75rem 1rem;border-bottom:1px solid #F1F5F9;">
                        <div class="d-flex gap-2">
                            <a href="{{ route('admin.tasks', $lesson) }}" class="btn btn-outline-primary btn-sm" style="border-radius:6px;font-size:.75rem;">Tasks</a>
                            <a href="{{ route('admin.lessons.edit', $lesson) }}" class="btn btn-outline-secondary btn-sm" style="border-radius:6px;font-size:.75rem;">Edit</a>
                            <form method="POST" action="{{ route('admin.lessons.delete', $lesson) }}" onsubmit="return confirm('Delete this lesson?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm" style="border-radius:6px;font-size:.75rem;">Del</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-4" style="color:#94A3B8;">No lessons yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
