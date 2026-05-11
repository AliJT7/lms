@extends('layouts.app')
@section('title', 'دروسي')
@section('page-title', 'إدارة الدروس')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-5">
    <div>
        <h4 class="fw-900 text-white mb-1">إدارة الدروس التعليمية</h4>
        <p class="text-muted fw-700 mb-0" style="font-size: 0.85rem;">يمكنك إنشاء، تعديل، ومتابعة جميع المحتويات التعليمية الخاصة بك</p>
    </div>
    <a href="{{ route('teacher.lessons.create') }}" class="btn btn-primary px-4 py-2 rounded-xl fw-900 shadow-lg">
        <i class="fas fa-plus me-2"></i> إضافة درس جديد
    </a>
</div>

<div class="row g-4">
    @forelse($lessons as $lesson)
    <div class="col-md-6 col-lg-4">
        <div class="card h-100 border-0 shadow-lg transition-all hover-translate scroll-reveal" style="background: var(--card); border-radius: 32px; overflow: hidden; position: relative;">
            <div class="p-4">
                <div class="d-flex align-items-start justify-content-between mb-4">
                    <div class="flex-shrink-0" style="width: 52px; height: 52px; border-radius: 16px; background: var(--bg3); display: flex; align-items: center; justify-content: center; font-size: 1.6rem; filter: drop-shadow(0 5px 10px rgba(0,0,0,0.2));">
                        📚
                    </div>
                    <span class="badge rounded-pill px-3 py-2 fw-800" style="background: {{ $lesson->is_published ? 'rgba(0,196,180,0.1)' : 'rgba(255,255,255,0.03)' }}; color: {{ $lesson->is_published ? 'var(--teal)' : 'var(--muted)' }}; font-size: 0.65rem; border: 1px solid {{ $lesson->is_published ? 'rgba(0,196,180,0.2)' : 'rgba(255,255,255,0.05)' }};">
                        {{ $lesson->is_published ? 'منشور للطلاب' : 'مسودة حالية' }}
                    </span>
                </div>
                
                <h6 class="fw-900 text-white mb-2" style="font-size: 1.1rem; line-height: 1.4;">{{ $lesson->title }}</h6>
                <div class="mb-3 d-flex flex-wrap gap-2">
                    <span class="px-2 py-1 rounded-lg fw-800 text-accent bg-accent-soft" style="font-size: 0.65rem;">{{ $lesson->subject->grade->name }}</span>
                    <span class="px-2 py-1 rounded-lg fw-800 text-teal bg-teal-soft" style="font-size: 0.65rem;">{{ $lesson->subject->name }}</span>
                </div>
                
                <div class="d-flex align-items-center gap-3 text-muted fw-700 mb-4" style="font-size: 0.75rem;">
                    <span><i class="fas fa-tasks text-accent me-1"></i> {{ $lesson->tasks_count }} مهام تعليمية</span>
                    @if($lesson->deadline)
                    <span><i class="fas fa-calendar-alt text-danger me-1"></i> {{ $lesson->deadline->translatedFormat('j M') }}</span>
                    @endif
                </div>

                <div class="d-flex gap-2 pt-3 border-top border-white-50" style="--bs-border-opacity: 0.05;">
                    <a href="{{ route('teacher.tasks.create', $lesson) }}" class="btn btn-primary flex-grow-1 py-2 rounded-xl fw-900" style="font-size: 0.75rem;">إدارة المهام</a>
                    <a href="{{ route('teacher.lessons.progress', $lesson) }}" class="btn btn-glass px-3 py-2 rounded-xl fw-900" title="متابعة التقدم"><i class="fas fa-chart-line"></i></a>
                    <a href="{{ route('teacher.lessons.edit', $lesson) }}" class="btn btn-glass px-3 py-2 rounded-xl fw-900" title="تعديل"><i class="fas fa-pen"></i></a>
                    <form method="POST" action="{{ route('teacher.lessons.delete', $lesson) }}" onsubmit="return confirm('هل أنت متأكد من حذف هذا الدرس نهائياً؟')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-glass px-3 py-2 rounded-xl fw-900 text-danger" title="حذف"><i class="fas fa-trash"></i></button>
                    </form>
                </div>
            </div>
            
            @if(!$lesson->is_published)
            <div style="position: absolute; top: 0; left: 0; width: 4px; height: 100%; background: var(--muted); opacity: 0.3;"></div>
            @else
            <div style="position: absolute; top: 0; left: 0; width: 4px; height: 100%; background: var(--teal); opacity: 0.5;"></div>
            @endif
        </div>
    </div>
    @empty
    <div class="col-12 text-center py-5">
        <div class="display-1 mb-4" style="opacity: 0.1;">📔</div>
        <h4 class="fw-900 text-white opacity-20">لا توجد دروس حتى الآن</h4>
        <p class="text-muted fw-700 mb-4">ابدأ بإنشاء أول محتوى تعليمي في دقيقتين</p>
        <a href="{{ route('teacher.lessons.create') }}" class="btn btn-primary px-5 py-3 rounded-xl fw-900 shadow-xl">إنشاء أول درس</a>
    </div>
    @endforelse
</div>

@if($lessons->hasPages())
<div class="mt-5 d-flex justify-content-center">
    {{ $lessons->links() }}
</div>
@endif

<style>
.fw-900 { font-weight: 900; }
.fw-800 { font-weight: 800; }
.rounded-xl { border-radius: 1.25rem !important; }
.hover-translate:hover { transform: translateY(-10px); box-shadow: 0 40px 80px rgba(0,0,0,0.6) !important; }
.bg-accent-soft { background: rgba(240,165,0,0.08); }
.bg-teal-soft { background: rgba(0,196,180,0.08); }
.btn-glass { background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.05); color: #fff; }
.btn-glass:hover { background: rgba(255,255,255,0.08); transform: translateY(-2px); }
.scroll-reveal { animation: reveal 0.6s cubic-bezier(0.23, 1, 0.32, 1) backwards; }
@keyframes reveal { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
</style>
@endsection
