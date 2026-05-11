@extends('layouts.app')
@section('title', 'إنشاء درس')
@section('page-title', 'إنشاء درس جديد')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card p-4">
            <form method="POST" action="{{ route('teacher.lessons.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-bold">الصف والمادة</label>
                    <select name="subject_id" class="form-select" required>
                        <option value="">اختر مادة...</option>
                        @foreach($grades as $grade)
                        <optgroup label="{{ $grade->name }}">
                            @foreach($grade->subjects as $subject)
                            <option value="{{ $subject->id }}" {{ (old('subject_id') == $subject->id || request('subject') == $subject->id) ? 'selected' : '' }}>
                                {{ $subject->icon }} {{ $subject->name }}
                            </option>
                            @endforeach
                        </optgroup>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">عنوان الدرس</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">الوصف</label>
                    <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
                </div>
                <div class="row mb-3">
                    <div class="col">
                        <label class="form-label fw-bold">الترتيب</label>
                        <input type="number" name="order_number" class="form-control" value="{{ old('order_number', 1) }}">
                    </div>
                    <div class="col">
                        <label class="form-label fw-bold">تاريخ التسليم</label>
                        <input type="date" name="deadline" class="form-control" value="{{ old('deadline') }}">
                    </div>
                </div>
                <div class="mb-4">
                    <div class="form-check">
                        <input type="checkbox" name="is_published" value="1" id="pub" class="form-check-input">
                        <label for="pub" class="form-check-label">نشر فوراً</label>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary" style="border-radius:8px;">إنشاء وإضافة مهام ←</button>
                    <a href="{{ route('teacher.lessons') }}" class="btn btn-outline-secondary" style="border-radius:8px;">إلغاء</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
