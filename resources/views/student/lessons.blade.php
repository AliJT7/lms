@extends('layouts.app')
@section('title', $subject->name . ' – الدروس')
@section('page-title', $subject->name)

@section('content')
<a href="{{ route('student.subjects', $subject->grade) }}" style="font-size:.85rem;color:var(--accent);text-decoration:none;font-weight:600;">
    ← العودة إلى {{ $subject->grade->name }}
</a>

<div class="mb-5">
    <a href="{{ route('student.subjects', $subject->grade) }}" class="d-inline-flex align-items-center gap-2 text-decoration-none px-3 py-2 rounded-pill bg-white-5 fw-800 text-accent transition-all hover-translate" style="font-size: 0.8rem; border: 1px solid rgba(240,165,0,0.2);">
        <i class="fas fa-chevron-right"></i> العودة إلى {{ $subject->grade->name }}
    </a>
</div>

<div class="row g-4 pt-2">
    @forelse($lessons as $index => $lesson)
    <div class="col-md-6 col-lg-4">
        <a href="{{ route('student.lesson', $lesson) }}" class="text-decoration-none group">
            <div class="card h-100 border-0 shadow-lg p-0 transition-all lesson-card" style="background: linear-gradient(145deg, var(--card), var(--bg3)); border-radius: 28px; overflow: hidden;">
                <div class="p-4">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <div style="width: 44px; height: 44px; border-radius: 12px; background: rgba(255,255,255,0.03); display: flex; align-items: center; justify-content: center; font-weight: 800; color: var(--muted); font-size: 0.95rem; border: 1px solid rgba(255,255,255,0.05); position: relative;">
                            {{ $index + 1 }}
                        </div>
                        <div class="d-flex gap-2">
                            @if($lesson->is_completed)
                                <span class="badge rounded-pill px-3 py-2" style="background: rgba(0,196,180,0.1); color: var(--teal); font-weight: 800; font-size: 0.65rem;">✓ مُكتمل</span>
                            @elseif($lesson->progress > 0)
                                <span class="badge rounded-pill px-3 py-2" style="background: rgba(240,165,0,0.1); color: var(--accent); font-weight: 800; font-size: 0.65rem;">⏳ قيد التقدم</span>
                            @endif
                        </div>
                    </div>
                    
                    <h5 class="fw-900 text-white mb-3" style="font-size: 1.15rem; line-height: 1.4;">{{ $lesson->title }}</h5>
                    <p class="text-muted fw-600 mb-4" style="font-size: 0.85rem; line-height: 1.6; height: 44px; overflow: hidden;">{{ Str::limit($lesson->description, 80) }}</p>
                    
                    <div class="d-flex gap-4 mb-4" style="font-size: 0.75rem; color: var(--muted); font-weight: 800;">
                        <span><i class="fas fa-layer-group text-accent me-1"></i> {{ $lesson->tasks_count }} مهام</span>
                        @if($lesson->deadline)
                        <span><i class="fas fa-calendar-alt text-accent me-1"></i> {{ $lesson->deadline->translatedFormat('j M') }}</span>
                        @endif
                    </div>

                    <div class="progress mb-2" style="height: 8px; background: rgba(255,255,255,0.03); border-radius: 10px; overflow: hidden;">
                        <div class="progress-bar transition-all" style="width:{{ $lesson->progress }}%; background: {{ $lesson->is_completed ? 'var(--teal)' : 'linear-gradient(90deg, var(--accent), var(--accent2))' }}; box-shadow: 0 0 15px {{ $lesson->is_completed ? 'rgba(0,196,180,0.2)' : 'rgba(240,165,0,0.3)' }};"></div>
                    </div>
                    <div class="d-flex justify-content-between" style="font-size: 0.7rem; color: var(--muted); font-weight: 800; opacity: 0.7;">
                        <span>نسبة الإنجاز</span>
                        <span>{{ $lesson->progress }}%</span>
                    </div>
                </div>
                <div class="py-3 px-4 d-flex align-items-center justify-content-between" style="background: rgba(255,255,255,0.02); border-top: 1px solid var(--border);">
                    <span class="text-white fw-800" style="font-size: 0.75rem;">ابدأ التعلم الآن</span>
                    <i class="fas fa-arrow-left text-accent transition-all" style="font-size: 0.8rem;"></i>
                </div>
            </div>
        </a>
    </div>
    @empty
    <div class="col-12 py-5 text-center" style="opacity: 0.4;">
        <i class="fas fa-book-reader display-1 mb-4"></i>
        <h5 class="fw-800">لا توجد دروس منشورة في هذه المادة بعد</h5>
    </div>
    @endforelse
</div>

<style>
.lesson-card:hover { transform: translateY(-10px); box-shadow: 0 25px 50px rgba(0,0,0,0.4) !important; border-color: rgba(240,165,0,0.2) !important; }
.lesson-card:hover i.fa-arrow-left { transform: translateX(-5px); }
.bg-white-5 { background: rgba(255,255,255,0.03); }
.hover-translate:hover { transform: translateX(-5px); background: rgba(240,165,0,0.1); }
</style>
@endsection
