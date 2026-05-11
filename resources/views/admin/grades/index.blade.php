@extends('layouts.app')
@section('title', 'Manage Grades')
@section('page-title', 'Grades')

@section('content')
<div class="row g-3">
    @foreach($grades as $grade)
    <div class="col-6 col-md-4 col-lg-3">
        <a href="{{ route('admin.subjects', $grade) }}" class="grade-card">
            <div class="grade-number">{{ $grade->order_number }}</div>
            <div style="font-weight:700;">{{ $grade->name }}</div>
            <div style="font-size:.75rem;color:var(--muted);margin-top:.25rem;">{{ $grade->subjects_count }} Subjects</div>
        </a>
    </div>
    @endforeach
</div>
@endsection
