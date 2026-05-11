@extends('layouts.app')
@section('title', 'لوحة الطالب')
@section('page-title', 'لوحة التحكم')

@section('content')
{{-- Welcome & Global Progress --}}
<div class="row g-4 mb-4">
    <div class="col-lg-8 animate-on-scroll" data-distance="30">
        <div class="card border-0 overflow-hidden shadow-lg" style="background: linear-gradient(135deg, #1c2338 0%, #0a0e1a 100%); border-radius: 28px; min-height: 280px; position: relative;">
            <div class="card-body p-4 p-md-5 d-flex flex-column justify-content-between position-relative" style="z-index: 2;">
                <div>
                    <h2 class="fw-900 text-white mb-2" style="font-size: 2rem;">أهلاً بك مجدداً، {{ $user->name }} 👋</h2>
                    <p class="text-muted mb-4" style="font-size: 1.1rem; max-width: 500px;">أنت تقوم بعمل رائع! لقد أكملت <strong>{{ $progressPercentage }}%</strong> من مهامك لهذا الصف الدراسي.</p>
                </div>
                
                <div class="mt-auto">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span style="font-weight: 800; color: var(--accent); font-size: 0.9rem;">تقدمك العام</span>
                        <span style="font-weight: 800; color: #fff; font-size: 1.1rem;">{{ $progressPercentage }}%</span>
                    </div>
                    <div class="progress" style="height: 14px; border-radius: 20px; background: rgba(255,255,255,0.05);">
                        <div class="progress-bar" style="width: {{ $progressPercentage }}%; background: linear-gradient(90deg, var(--accent), #ffca2c); border-radius: 20px; box-shadow: 0 0 15px rgba(240,165,0,0.3);"></div>
                    </div>
                </div>
            </div>
            {{-- Abstract background shapes --}}
            <div style="position: absolute; top: -50px; left: -50px; width: 200px; height: 200px; background: rgba(240,165,0,0.05); border-radius: 50%; filter: blur(60px);"></div>
            <div style="position: absolute; bottom: -20px; right: 10%; width: 150px; height: 150px; background: rgba(124,92,252,0.1); border-radius: 50%; filter: blur(40px);"></div>
        </div>
    </div>
    
    <div class="col-lg-4 animate-on-scroll" data-distance="30" data-delay="0.1">
        <a href="{{ route('student.certificates.index') }}" class="text-decoration-none">
            <div class="card border-0 h-100 shadow-sm transition-all hover-translate" style="background: linear-gradient(145deg, #1e1b4b 0%, #312e81 100%); border-radius: 28px;">
                <div class="card-body p-4 d-flex flex-column justify-content-center text-center">
                    <div class="mb-3">
                        <div style="width: 70px; height: 70px; border-radius: 22px; background: rgba(245,158,11,0.1); color: #f59e0b; display: flex; align-items: center; justify-content: center; font-size: 2rem; margin: 0 auto; box-shadow: 0 10px 20px rgba(0,0,0,0.2);">
                            <i class="fas fa-trophy"></i>
                        </div>
                    </div>
                    <h4 class="fw-900 text-white mb-1">لوحة الإنجازات</h4>
                    <p class="text-light opacity-75 small fw-700 text-uppercase letter-spacing-1 mb-4">استعرض أوسمتك وشهاداتك</p>
                    <div class="d-flex justify-content-center gap-2">
                        @foreach($badges->take(3) as $badge)
                            <div title="{{ $badge->name }}" style="width: 40px; height: 40px; border-radius: 12px; background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.1); display: flex; align-items: center; justify-content: center; font-size: 1.2rem;">
                                {{ $badge->icon }}
                            </div>
                        @endforeach
                        @if($badges->count() > 3)
                            <div style="width: 40px; height: 40px; border-radius: 12px; background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.1); display: flex; align-items: center; justify-content: center; font-size: 0.8rem; font-weight: 800; color: #fff;">
                                +{{ $badges->count() - 3 }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </a>
    </div>
</div>

{{-- Stats Row --}}
<div class="row g-4 mb-5">
    <div class="col-md-4 animate-on-scroll" data-distance="20" data-delay="0.2">
        <div class="p-4 rounded-xl d-flex align-items-center gap-4 shadow-sm" style="background: var(--card2); border: 1px solid var(--border);">
            <div style="width: 56px; height: 56px; border-radius: 16px; background: rgba(37,99,235,0.1); color: #3b82f6; display: flex; align-items: center; justify-content: center; font-size: 1.4rem;">
                <i class="fas fa-book-reader"></i>
            </div>
            <div>
                <div style="font-size: 1.5rem; font-weight: 900; color: #fff;">{{ $totalTasksCount }}</div>
                <div style="font-size: 0.8rem; font-weight: 700; color: var(--muted); text-transform: uppercase;">إجمالي المهام</div>
            </div>
        </div>
    </div>
    <div class="col-md-4 animate-on-scroll" data-distance="20" data-delay="0.3">
        <div class="p-4 rounded-xl d-flex align-items-center gap-4 shadow-sm" style="background: var(--card2); border: 1px solid var(--border);">
            <div style="width: 56px; height: 56px; border-radius: 16px; background: rgba(240,165,0,0.1); color: var(--accent); display: flex; align-items: center; justify-content: center; font-size: 1.4rem;">
                <i class="fas fa-clock"></i>
            </div>
            <div>
                <div style="font-size: 1.5rem; font-weight: 900; color: #fff;">{{ $pendingTasksCount }}</div>
                <div style="font-size: 0.8rem; font-weight: 700; color: var(--muted); text-transform: uppercase;">مهام قيد الانتظار</div>
            </div>
        </div>
    </div>
    <div class="col-md-4 animate-on-scroll" data-distance="20" data-delay="0.4">
        <div class="p-4 rounded-xl d-flex align-items-center gap-4 shadow-sm" style="background: var(--card2); border: 1px solid var(--border);">
            <div style="width: 56px; height: 56px; border-radius: 16px; background: rgba(0,196,180,0.1); color: var(--teal); display: flex; align-items: center; justify-content: center; font-size: 1.4rem;">
                <i class="fas fa-check-circle"></i>
            </div>
            <div>
                <div style="font-size: 1.5rem; font-weight: 900; color: #fff;">{{ $completedTasksCount }}</div>
                <div style="font-size: 0.8rem; font-weight: 700; color: var(--muted); text-transform: uppercase;">مهام مكتملة</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    {{-- Active Lessons Section --}}
    <div class="col-lg-8">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h5 class="fw-900 text-white mb-0"><i class="fas fa-rocket text-accent me-2"></i> تابع دروسك الحالية</h5>
            <a href="{{ route('student.grades') }}" style="color: var(--accent); font-weight: 700; text-decoration: none; font-size: 0.9rem;">تصفح الكل ←</a>
        </div>
        
        <div class="row g-4">
            @forelse($activeLessons as $lesson)
            <div class="col-md-6 animate-on-scroll" data-distance="40" data-delay="{{ $loop->iteration * 0.1 }}">
                <a href="{{ route('student.lesson', $lesson) }}" class="text-decoration-none">
                    <div class="card h-100 border-0 transition-all hover-translate" style="background: var(--card2); border-radius: 22px; overflow: hidden;">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-start justify-content-between mb-3">
                                <div style="width: 44px; height: 44px; border-radius: 12px; background: var(--bg3); display: flex; align-items: center; justify-content: center; font-size: 1.2rem;">
                                    📖
                                </div>
                                <span class="badge rounded-pill px-3 py-2" style="background: rgba(0,196,180,0.1); color: var(--teal); font-weight: 800; font-size: 0.7rem;">{{ $lesson->progress }}% مكتمل</span>
                            </div>
                            <h6 class="fw-800 text-white mb-1" style="font-size: 0.95rem; line-height: 1.4;">{{ $lesson->title }}</h6>
                            <p class="text-muted small mb-3">{{ $lesson->subject->name }}</p>
                            <div class="progress" style="height: 6px; border-radius: 10px; background: var(--bg3);">
                                <div class="progress-bar" style="width: {{ $lesson->progress }}%; background: var(--teal);"></div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            @empty
            <div class="col-12">
                <div class="text-center py-5 rounded-4" style="background: var(--bg2); border: 2px dashed var(--border);">
                    <i class="fas fa-search text-muted display-4 mb-3"></i>
                    <p class="text-muted fw-700">لا توجد دروس قيد المتابعة حالياً.</p>
                    <a href="{{ route('student.grades') }}" class="btn btn-primary px-4 py-2 mt-2">استكشف المنهج</a>
                </div>
            </div>
            @endforelse
        </div>
    </div>
    
    {{-- Side Section: Recent Activity & Badges --}}
    <div class="col-lg-4">
        <div class="mb-5">
            <h5 class="fw-900 text-white mb-4"><i class="fas fa-history text-purple me-2"></i> النشاط الأخير</h5>
            <div class="card border-0 shadow-sm" style="background: var(--bg2); border-radius: 22px;">
                <div class="card-body p-4">
                    @forelse($recentProgress as $progress)
                    <div class="d-flex align-items-center gap-3 mb-4 last-child-mb-0">
                        <div style="width: 42px; height: 42px; border-radius: 12px; background: rgba(124,92,252,0.1); color: var(--purple); display: flex; align-items: center; justify-content: center; font-size: 1.1rem; flex-shrink: 0;">
                            <i class="fas fa-check"></i>
                        </div>
                        <div style="flex: 1; min-width: 0;">
                            <div style="font-weight: 800; font-size: 0.85rem; color: #fff; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $progress->task->title }}</div>
                            <div style="font-size: 0.7rem; color: var(--muted);">{{ $progress->completed_at?->diffForHumans() }}</div>
                        </div>
                        <div style="font-weight: 900; color: var(--teal); font-size: 0.8rem;">+{{ $progress->task->points }}</div>
                    </div>
                    @empty
                    <p class="text-center text-muted small my-4">لا يوجد نشاط مؤخراً.</p>
                    @endforelse
                </div>
            </div>
        </div>
        
        @if($badges->count() > 0)
        <div>
            <h5 class="fw-900 text-white mb-4"><i class="fas fa-award text-warning me-2"></i> الأوسمة المحققة</h5>
            <div class="d-flex flex-wrap gap-2">
                @foreach($badges as $badge)
                <div class="px-3 py-2 rounded-lg d-flex align-items-center gap-2" style="background: var(--card2); border: 1px solid var(--border); font-size: 0.8rem; font-weight: 800; color: #fff;">
                    <span>{{ $badge->icon }}</span> {{ $badge->name }}
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>

<style>
.fw-900 { font-weight: 900; }
.fw-800 { font-weight: 800; }
.letter-spacing-1 { letter-spacing: 1px; }
.hover-translate:hover { transform: translateY(-5px); box-shadow: 0 15px 30px rgba(0,0,0,0.3) !important; }
.rounded-xl { border-radius: 1.25rem !important; }
.last-child-mb-0:last-child { margin-bottom: 0 !important; }
</style>
@endsection
