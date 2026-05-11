@extends('layouts.app')
@section('title', $grade->name . ' Subjects')
@section('page-title', $grade->name . ' – Subjects')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <a href="{{ route('admin.grades') }}" style="font-size:.85rem;color:#4F46E5;text-decoration:none;font-weight:600;">← Back to Grades</a>
    <a href="{{ route('admin.subjects.create', $grade) }}" class="btn btn-primary btn-sm" style="border-radius:8px;">
        <i class="fas fa-plus me-1"></i>Add Subject
    </a>
</div>

<div class="row g-3">
    @forelse($subjects as $subject)
    <div class="col-md-4">
        <div class="card p-4">
            <div style="font-size:2rem;margin-bottom:.75rem;">{{ $subject->icon }}</div>
            <div style="font-weight:700;font-size:1rem;margin-bottom:.25rem;">{{ $subject->name }}</div>
            <div style="font-size:.75rem;color:#64748B;margin-bottom:1rem;">{{ $subject->lessons_count }} Lessons</div>
            <a href="{{ route('admin.lessons', $subject) }}" class="btn btn-outline-primary btn-sm" style="border-radius:8px;">
                Manage Lessons
            </a>
        </div>
    </div>
    @empty
    <div class="col-12 text-center py-5" style="color:#94A3B8;">No subjects yet. Add one above.</div>
    @endforelse
</div>
@endsection
