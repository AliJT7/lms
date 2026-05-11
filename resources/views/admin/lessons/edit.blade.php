@extends('layouts.app')
@section('title', 'Edit Lesson')
@section('page-title', 'Edit Lesson')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card p-4">
            <form method="POST" action="{{ route('admin.lessons.update', $lesson) }}">
                @csrf @method('PUT')
                <div class="mb-3">
                    <label class="form-label fw-bold">Lesson Title</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title', $lesson->title) }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Description</label>
                    <textarea name="description" class="form-control" rows="3">{{ old('description', $lesson->description) }}</textarea>
                </div>
                <div class="row mb-3">
                    <div class="col">
                        <label class="form-label fw-bold">Order #</label>
                        <input type="number" name="order_number" class="form-control" value="{{ old('order_number', $lesson->order_number) }}">
                    </div>
                    <div class="col">
                        <label class="form-label fw-bold">Deadline</label>
                        <input type="date" name="deadline" class="form-control" value="{{ old('deadline', $lesson->deadline?->format('Y-m-d')) }}">
                    </div>
                </div>
                <div class="mb-4">
                    <div class="form-check">
                        <input type="checkbox" name="is_published" value="1" id="pub" class="form-check-input" {{ $lesson->is_published ? 'checked' : '' }}>
                        <label for="pub" class="form-check-label">Published</label>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary" style="border-radius:8px;">Update Lesson</button>
                    <a href="{{ route('admin.lessons', $lesson->subject) }}" class="btn btn-outline-secondary" style="border-radius:8px;">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
