{{-- ============================================================ --}}
{{-- resources/views/student/grades.blade.php --}}
{{-- ============================================================ --}}
@extends('layouts.app')
@section('title', 'تصفح الصفوف')
@section('page-title', 'اختر صفك')

@section('content')
<p style="color:var(--muted);margin-bottom:1.5rem;">اختر صفك لاستكشاف المواد والدروس.</p>
<div class="row g-4 pt-3">
    @foreach($grades as $grade)
    <div class="col-6 col-md-4 col-lg-3">
        <a href="{{ route('student.subjects', $grade) }}" class="grade-card border-0 shadow-lg text-decoration-none group" style="background: linear-gradient(145deg, var(--card2), var(--bg3)); border-radius: 28px; padding: 2.2rem 1.5rem; display: block; transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);">
            <div class="grade-number mb-3" style="width: 70px; height: 70px; border-radius: 22px; background: rgba(240,165,0,0.1); color: var(--accent); font-size: 2rem; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem; transition: all 0.4s;">
                <i class="fas fa-graduation-cap"></i>
            </div>
            
            <div class="text-white fw-900 mb-1" style="font-size: 1.25rem;">{{ $grade->name }}</div>
            <div class="text-muted fw-700 mb-4" style="font-size: 0.8rem; letter-spacing: 0.5px;">{{ $grade->subjects_count }} مواد تعليمية</div>
            
            <div class="progress mb-3" style="height: 8px; background: rgba(255,255,255,0.03); border-radius: 10px; overflow: hidden;">
                <div class="progress-bar" style="width:{{ $grade->progress }}%; background: linear-gradient(90deg, var(--accent), var(--accent2)); box-shadow: 0 0 15px rgba(240,165,0,0.3);"></div>
            </div>
            
            <div class="d-flex justify-content-between align-items-center" style="font-size: 0.7rem; color: var(--muted); font-weight: 800; opacity: 0.8;">
                <span>📊 الإنجاز: {{ $grade->progress }}%</span>
                <span>{{ $grade->last_activity ? $grade->last_activity->diffForHumans() : 'لا نشاط' }}</span>
            </div>
            
            <div class="mt-4 pt-3 border-top border-white-50" style="--bs-border-opacity: 0.03;">
                <span class="text-accent fw-800" style="font-size: 0.75rem;">استعراض المنهج <i class="fas fa-chevron-left ms-1" style="font-size: 0.6rem;"></i></span>
            </div>
        </a>
    </div>
    @endforeach
</div>

<style>
.grade-card:hover { transform: translateY(-12px) scale(1.03); border-color: var(--accent) !important; box-shadow: 0 30px 60px rgba(0,0,0,0.4) !important; }
.grade-card:hover .grade-number { background: var(--accent) !important; color: #0a0e1a !important; transform: rotate(-5deg) scale(1.1); }
</style>
@endsection
