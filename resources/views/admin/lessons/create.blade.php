@extends('layouts.app')
@section('title', 'Create Lesson')
@section('page-title', 'Create Lesson for ' . $subject->name)

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card p-4">
            <form method="POST" action="{{ route('admin.lessons.store', $subject) }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-bold">Lesson Title</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Description</label>
                    <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
                </div>
                <div class="row mb-3">
                    <div class="col">
                        <label class="form-label fw-bold">Order Number</label>
                        <input type="number" name="order_number" class="form-control" value="{{ old('order_number', 1) }}">
                    </div>
                    <div class="col">
                        <label class="form-label fw-bold">Deadline (optional)</label>
                        <input type="date" name="deadline" class="form-control" value="{{ old('deadline') }}">
                    </div>
                </div>
                <div class="mb-4">
                    <div class="form-check">
                        <input type="checkbox" name="is_published" value="1" id="published" class="form-check-input" {{ old('is_published') ? 'checked' : '' }}>
                        <label for="published" class="form-check-label fw-500">Publish immediately</label>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary" style="border-radius:8px;">Create Lesson</button>
                    <a href="{{ route('admin.lessons', $subject) }}" class="btn btn-outline-secondary" style="border-radius:8px;">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
