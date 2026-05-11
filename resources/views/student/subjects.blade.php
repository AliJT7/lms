@extends('layouts.app')
@section('title', $grade->name . ' – المواد')
@section('page-title', $grade->name . ' – المواد')

@section('content')
<div class="mb-5">
    <a href="{{ route('student.grades') }}" class="d-inline-flex align-items-center gap-2 text-decoration-none px-3 py-2 rounded-pill bg-white-5 fw-800 text-accent transition-all hover-translate" style="font-size: 0.8rem; border: 1px solid rgba(240,165,0,0.2);">
        <i class="fas fa-chevron-right"></i> العودة إلى الصفوف
    </a>
</div>

<div class="row g-4 pt-2">
    @forelse($subjects as $subject)
    <div class="col-md-6 col-lg-3">
        <a href="{{ route('student.lessons', $subject) }}" class="subject-card h-100 border-0 shadow-lg text-decoration-none" style="background: linear-gradient(145deg, var(--card2), var(--bg3)); border-radius: 28px; padding: 2.5rem 1.75rem; display: flex; flex-direction: column; transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); position: relative; overflow: hidden;">
            <div style="position: absolute; top: -20px; right: -20px; font-size: 6rem; opacity: 0.04; transform: rotate(-15deg); color: {{ $subject->color ?? 'var(--accent)' }};">
                {{ $subject->icon }}
            </div>
            
            <div style="font-size: 3rem; margin-bottom: 1.5rem; filter: drop-shadow(0 10px 15px rgba(0,0,0,0.3));">{{ $subject->icon }}</div>
            <div class="text-white fw-900 mb-1" style="font-size: 1.2rem;">{{ $subject->name }}</div>
            <div class="text-muted fw-700 mb-4" style="font-size: 0.8rem; letter-spacing: 0.5px;">{{ $subject->lessons_count }} دروس تعليمية</div>
            
            <div class="mt-auto">
                <div class="progress mb-3" style="height: 8px; background: rgba(255,255,255,0.03); border-radius: 10px; overflow: hidden;">
                    <div class="progress-bar" style="width:{{ $subject->progress }}%; background: {{ $subject->color ?? 'linear-gradient(90deg, var(--accent), var(--accent2))' }}; box-shadow: 0 0 15px {{ $subject->color ?? 'rgba(240,165,0,0.3)' }}; opacity: 0.8;"></div>
                </div>
                <div class="d-flex justify-content-between align-items-center" style="font-size: 0.7rem; color: var(--muted); font-weight: 800; opacity: 0.8;">
                    <span>📊 الإنجاز: {{ $subject->progress }}%</span>
                </div>
            </div>
        </a>
    </div>
    @empty
    <div class="col-12 py-5">
        <div class="text-center py-5" style="opacity: 0.4;">
            <i class="fas fa-folder-open display-1 mb-4"></i>
            <h5 class="fw-800">لا توجد مواد متاحة لهذا الصف بعد</h5>
        </div>
    </div>
    @endforelse
</div>

<style>
.subject-card:hover { transform: translateY(-12px) scale(1.03); box-shadow: 0 30px 60px rgba(0,0,0,0.4) !important; }
.bg-white-5 { background: rgba(255,255,255,0.03); }
.hover-translate:hover { transform: translateX(-5px); background: rgba(240,165,0,0.1); }
</style>
@endsection
