@extends('layouts.app')
@section('title', 'Create Subject')
@section('page-title', 'Create Subject')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card p-4">
            <form method="POST" action="{{ route('admin.subjects.store', $grade) }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-600">Subject Name</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-600">Icon (emoji)</label>
                    <input type="text" name="icon" class="form-control" value="{{ old('icon', '📚') }}" placeholder="📚">
                </div>
                <div class="mb-4">
                    <label class="form-label fw-600">Color</label>
                    <input type="color" name="color" class="form-control form-control-color" value="{{ old('color', '#4F46E5') }}">
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary" style="border-radius:8px;">Create Subject</button>
                    <a href="{{ route('admin.subjects', $grade) }}" class="btn btn-outline-secondary" style="border-radius:8px;">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
