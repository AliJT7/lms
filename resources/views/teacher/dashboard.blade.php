@extends('layouts.app')
@section('title', 'لوحة المعلم')
@section('page-title', 'لوحة التحكم')

@section('content')
{{-- Welcome Section --}}
<div class="row g-4 mb-5">
    <div class="col-lg-12">
        <div class="card border-0 overflow-hidden shadow-2xl" style="background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); border-radius: 32px; position: relative;">
            <div class="card-body p-4 p-md-5 d-flex align-items-center justify-content-between position-relative" style="z-index: 2;">
                <div>
                    <h2 class="fw-900 text-white mb-2" style="font-size: 2.2rem; letter-spacing: -0.5px;">مرحباً بك، أ. {{ $user->name }} 👋</h2>
                    <p class="text-muted mb-0 fw-600" style="font-size: 1.1rem; opacity: 0.8;">لديك اليوم <strong class="text-accent">{{ $pendingSubmissionsCount }}</strong> تسليمات جديدة تحتاج لتقييمك. هل أنت مستعد؟</p>
                </div>
                <div class="d-none d-md-block">
                    <a href="{{ route('teacher.submissions') }}" class="btn btn-primary px-5 py-3 rounded-xl shadow-lg border-0 fw-900" style="font-size: 0.95rem; box-shadow: 0 15px 30px rgba(240,165,0,0.2) !important;">
                        <i class="fas fa-clipboard-check me-2"></i> البدء بالتقييم
                    </a>
                </div>
            </div>
            {{-- Decoration --}}
            <div style="position: absolute; top: -50px; right: -50px; width: 250px; height: 250px; background: var(--accent); opacity: 0.05; border-radius: 50%; filter: blur(60px);"></div>
            <div style="position: absolute; bottom: -30px; left: 10%; width: 150px; height: 150px; background: var(--purple); opacity: 0.03; border-radius: 50%; filter: blur(50px);"></div>
        </div>
    </div>
</div>

{{-- Stats Row --}}
<div class="row g-4 mb-5">
    @php
        $stats = [
            ['title' => 'إجمالي الدروس', 'value' => $totalLessons, 'icon' => 'fa-book-open', 'color' => 'var(--purple)', 'bg' => 'rgba(124,92,252,0.1)', 'route' => route('teacher.lessons')],
            ['title' => 'المهام المنشأة', 'value' => $totalTasks, 'icon' => 'fa-tasks', 'color' => 'var(--teal)', 'bg' => 'rgba(0,196,180,0.1)', 'route' => route('teacher.lessons')],
            ['title' => 'إنجازات الطلاب', 'value' => $completedByStudents, 'icon' => 'fa-graduation-cap', 'color' => 'var(--accent)', 'bg' => 'rgba(240,165,0,0.1)', 'route' => route('teacher.submissions')],
            ['title' => 'بانتظار التقييم', 'value' => $pendingSubmissionsCount, 'icon' => 'fa-clock', 'color' => '#f87171', 'bg' => 'rgba(248,113,113,0.1)', 'alert' => $pendingSubmissionsCount > 0, 'route' => route('teacher.submissions')]
        ];
    @endphp
    @foreach($stats as $stat)
    <div class="col-md-3">
        <a href="{{ $stat['route'] }}" class="text-decoration-none">
            <div class="card border-0 shadow-lg h-100 transition-all hover-translate" style="background: var(--card); border-radius: 28px; padding: 2rem 1.5rem;">
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <div style="width: 56px; height: 56px; border-radius: 20px; background: {{ $stat['bg'] }}; color: {{ $stat['color'] }}; display: flex; align-items: center; justify-content: center; font-size: 1.4rem; box-shadow: inset 0 0 10px {{ str_replace('0.1', '0.05', $stat['bg']) }};">
                        <i class="fas {{ $stat['icon'] }}"></i>
                    </div>
                    @if($stat['alert'] ?? false)
                        <span class="badge rounded-pill bg-danger shadow-sm px-3 py-2" style="font-size: 0.65rem; font-weight: 900;">هام</span>
                    @endif
                </div>
                <div style="font-size: 2.2rem; font-weight: 900; color: #fff; line-height: 1; letter-spacing: -1px;">{{ $stat['value'] }}</div>
                <div class="mt-2 fw-800 text-uppercase" style="letter-spacing: 1.5px; color: #cbd5e1; font-size: 0.85rem;">{{ $stat['title'] }}</div>
            </div>
        </a>
    </div>
    @endforeach
</div>

<div class="row g-4">
    {{-- Lessons Section --}}
    <div class="col-lg-8">
        <div class="d-flex align-items-center justify-content-between mb-4 px-2">
            <h5 class="fw-900 text-white mb-0">دروسي النشطة</h5>
            <a href="{{ route('teacher.lessons.create') }}" class="btn btn-outline-primary rounded-pill px-4 fw-800" style="font-size: 0.8rem;">
                <i class="fas fa-plus me-1"></i> درس جديد
            </a>
        </div>
        
        <div class="row g-3">
            @forelse($myLessons as $lesson)
            <div class="col-12">
                <div class="card border-0 transition-all shadow-sm group lesson-row" style="background: var(--card); border-radius: 24px; overflow: hidden; border-right: 4px solid transparent; transition: all 0.3s;">
                    <div class="card-body p-4 d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-4">
                            <div class="flex-shrink-0" style="width: 60px; height: 60px; border-radius: 18px; background: var(--bg3); display: flex; align-items: center; justify-content: center; font-size: 1.8rem; filter: drop-shadow(0 5px 10px rgba(0,0,0,0.2));">
                                📚
                            </div>
                            <div>
                                <h6 class="fw-900 text-white mb-1" style="font-size: 1.05rem;">{{ $lesson->title }}</h6>
                                <div class="d-flex align-items-center gap-3 text-muted fw-700" style="font-size: 0.75rem;">
                                    <span><i class="fas fa-layer-group text-accent me-1"></i> {{ $lesson->tasks_count }} مهام</span>
                                    <span class="v-divider"></span>
                                    <span style="color: {{ $lesson->is_published ? 'var(--teal)' : 'var(--muted)' }}">
                                        <i class="fas fa-circle me-1" style="font-size: 0.5rem; vertical-align: middle;"></i>
                                        {{ $lesson->is_published ? 'منشور للطلاب' : 'مسودة خاصة' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex gap-2 action-btns">
                            <a href="{{ route('teacher.tasks.create', $lesson) }}" class="btn btn-glass btn-sm px-3 rounded-xl fw-900" title="إضافة مهمة"><i class="fas fa-plus"></i></a>
                            <a href="{{ route('teacher.lessons.progress', $lesson) }}" class="btn btn-glass btn-sm px-3 rounded-xl fw-900" title="متابعة التقدم"><i class="fas fa-chart-line"></i></a>
                            <a href="{{ route('teacher.lessons.edit', $lesson) }}" class="btn btn-glass btn-sm px-3 rounded-xl fw-900" title="تعديل"><i class="fas fa-edit"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5 rounded-3xl" style="background: rgba(255,255,255,0.02); border: 2px dashed rgba(255,255,255,0.05);">
                <div class="display-3 mb-4" style="opacity: 0.2;">📖</div>
                <h5 class="text-white fw-900 mb-2">لا توجد دروس حالياً</h5>
                <p class="text-muted fw-700 mb-4">ابدأ بإنشاء أول محتوى تعليمي لطلابك</p>
                <a href="{{ route('teacher.lessons.create') }}" class="btn btn-primary px-5 py-3 rounded-xl fw-900 shadow-lg">أنشئ درسك الأول</a>
            </div>
            @endforelse
        </div>
    </div>
    
    {{-- Quick Action Section --}}
    <div class="col-lg-4">
        <h5 class="fw-900 text-white mb-4 px-2">اختصارات سريعة</h5>
        <div class="card border-0 shadow-2xl overflow-hidden" style="background: var(--card); border-radius: 32px;">
            <div class="p-4" style="background: rgba(255,255,255,0.02);">
                <p class="fw-800 text-muted small mb-0">اختر الصف والمادة للبدء فوراً:</p>
            </div>
            <div class="card-body p-4 pt-0">
                @foreach($grades->take(3) as $grade)
                <div class="mt-4 first-child-mt-0">
                    <div class="fw-900 text-accent mb-3 d-flex align-items-center gap-2" style="font-size: 0.7rem; text-transform: uppercase; letter-spacing: 1.5px;">
                        <i class="fas fa-graduation-cap"></i> {{ $grade->name }}
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($grade->subjects as $subject)
                        <a href="{{ route('teacher.lessons.create') }}?subject={{ $subject->id }}" class="subject-tag transition-all">
                            {{ $subject->icon }} {{ $subject->name }}
                        </a>
                        @endforeach
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<style>
.fw-900 { font-weight: 900; }
.fw-800 { font-weight: 800; }
.shadow-2xl { box-shadow: 0 35px 60px -15px rgba(0, 0, 0, 0.6); }
.rounded-3xl { border-radius: 2rem !important; }
.hover-translate:hover { transform: translateY(-8px); box-shadow: 0 30px 60px rgba(0,0,0,0.5) !important; }
.lesson-row:hover { border-right-color: var(--accent) !important; background: rgba(255,255,255,0.04) !important; }
.btn-glass { background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.05); color: var(--accent); }
.btn-glass:hover { background: var(--accent); color: #0a0e1a; border-color: var(--accent); }
.v-divider { width: 1px; height: 12px; background: rgba(255,255,255,0.1); }
.subject-tag { background: rgba(255,255,255,0.03); border: 1px solid var(--border); border-radius: 14px; padding: 0.6rem 1rem; font-size: 0.75rem; font-weight: 800; color: #fff; text-decoration: none; }
.subject-tag:hover { border-color: var(--accent); background: rgba(240,165,0,0.1); color: var(--accent); transform: scale(1.05); }
.first-child-mt-0:first-child { margin-top: 0 !important; }
</style>
@endsection
