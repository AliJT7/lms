@extends('layouts.app')
@section('title', 'لوحة الإدارة')
@section('page-title', 'لوحة التحكم الإدارية')

@section('content')
{{-- Welcome & Global Overview --}}
<div class="row g-4 mb-4">
    <div class="col-lg-12">
        <div class="card border-0 overflow-hidden shadow-2xl" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); border-radius: 32px; position: relative;">
            <div class="card-body p-4 p-md-5 d-flex align-items-center justify-content-between position-relative" style="z-index: 2;">
                <div>
                    <h2 class="fw-900 text-white mb-2" style="font-size: 2.2rem; letter-spacing: -0.5px;">الإدارة المركزية للطالب 🚀</h2>
                    <p class="mb-0 fw-600" style="font-size: 1.1rem; max-width: 600px; color: #cbd5e1;">أهلاً بك مجدداً. تتبع أداء المنصة، أدر شؤون المستخدمين، وراقب سير العملية التعليمية بدقة.</p>
                </div>
                <div class="d-none d-lg-block">
                    <div class="d-flex gap-3">
                        <div class="text-center px-4 py-3 rounded-2xl" style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.05); backdrop-filter: blur(10px);">
                            <div style="font-size: 1.8rem; font-weight: 900; color: var(--accent);">{{ $stats['total_students'] + $stats['total_teachers'] + 1 }}</div>
                            <div style="font-size: 0.8rem; font-weight: 800; color: var(--muted); text-transform: uppercase; letter-spacing: 1px;">إجمالي الكادر والطلاب</div>
                        </div>
                    </div>
                </div>
            </div>
            {{-- Decoration --}}
            <div style="position: absolute; top: -50px; left: -50px; width: 200px; height: 200px; background: var(--accent); opacity: 0.05; border-radius: 50%; filter: blur(60px);"></div>
            <div style="position: absolute; bottom: -30px; right: 10%; width: 150px; height: 150px; background: var(--purple); opacity: 0.03; border-radius: 50%; filter: blur(50px);"></div>
        </div>
    </div>
</div>

{{-- Stats Row --}}
<div class="row g-4 mb-5">
    @php
        $adminStats = [
            ['title' => 'الطلاب', 'value' => $stats['total_students'], 'icon' => 'fa-user-graduate', 'color' => 'var(--purple)', 'bg' => 'rgba(124,92,252,0.1)', 'route' => route('admin.users')],
            ['title' => 'المعلمون', 'value' => $stats['total_teachers'], 'icon' => 'fa-chalkboard-teacher', 'color' => 'var(--teal)', 'bg' => 'rgba(0,196,180,0.1)', 'route' => route('admin.users')],
            ['title' => 'الدروس', 'value' => $stats['total_lessons'], 'icon' => 'fa-book-open', 'color' => 'var(--accent)', 'bg' => 'rgba(240,165,0,0.1)', 'route' => route('admin.grades')],
            ['title' => 'المهام', 'value' => $stats['total_tasks'], 'icon' => 'fa-tasks', 'color' => '#f87171', 'bg' => 'rgba(248,113,113,0.1)', 'route' => route('admin.grades')],
            ['title' => 'إنجازات', 'value' => $stats['completed_tasks'], 'icon' => 'fa-check-double', 'color' => 'var(--teal)', 'bg' => 'rgba(0,196,180,0.1)', 'route' => route('admin.dashboard')]
        ];
    @endphp
    @foreach($adminStats as $stat)
    <div class="col-md-2-4">
        <a href="{{ $stat['route'] }}" class="text-decoration-none">
            <div class="card border-0 shadow-lg h-100 transition-all hover-translate" style="background: var(--card); border-radius: 28px; padding: 1.5rem;">
                <div style="width: 48px; height: 48px; border-radius: 16px; background: {{ $stat['bg'] }}; color: {{ $stat['color'] }}; display: flex; align-items: center; justify-content: center; font-size: 1.2rem;" class="mb-4 shadow-sm">
                    <i class="fas {{ $stat['icon'] }}"></i>
                </div>
                <div style="font-size: 2rem; font-weight: 900; color: #fff; line-height: 1; letter-spacing: -1px;">{{ $stat['value'] }}</div>
                <div class="mt-2 fw-800 text-uppercase" style="letter-spacing: 1px; color: #cbd5e1; font-size: 0.8rem;">{{ $stat['title'] }}</div>
            </div>
        </a>
    </div>
    @endforeach
</div>

<div class="row g-4">
    {{-- Grades Grid --}}
    <div class="col-lg-8">
        <div class="d-flex align-items-center justify-content-between mb-4 px-2">
            <h5 class="fw-900 text-white mb-0">المراحل الدراسية</h5>
            <a href="{{ route('admin.grades') }}" class="btn btn-link text-accent fw-800 text-decoration-none p-0" style="font-size: 0.9rem;">إدارة كافة الصفوف <i class="fas fa-arrow-left ms-1" style="font-size: 0.7rem;"></i></a>
        </div>
        
        <div class="row g-3">
            @foreach($grades as $grade)
            <div class="col-md-4">
                <a href="{{ route('admin.subjects', $grade) }}" class="text-decoration-none">
                    <div class="card border-0 transition-all hover-translate group" style="background: var(--card); border-radius: 28px; overflow: hidden; border: 1px solid transparent; transition: all 0.3s;">
                        <div class="card-body p-4 text-center">
                            <div class="mb-3 mx-auto" style="width: 60px; height: 60px; border-radius: 20px; background: var(--bg3); display: flex; align-items: center; justify-content: center; font-size: 2rem;">📘</div>
                            <h6 class="fw-900 text-white mb-1">{{ $grade->name }}</h6>
                            <p class="text-muted small mb-0 fw-700">{{ $grade->subjects_count }} مواد تعليمية</p>
                        </div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
    
    {{-- Recent Users --}}
    <div class="col-lg-4">
        <div class="d-flex align-items-center justify-content-between mb-4 px-2">
            <h5 class="fw-900 text-white mb-0">انضموا حديثاً</h5>
            <a href="{{ route('admin.users') }}" class="btn btn-link text-accent fw-800 text-decoration-none p-0" style="font-size: 0.9rem;">عرض الكل</a>
        </div>
        <div class="card border-0 shadow-2xl" style="background: var(--card); border-radius: 32px; overflow: hidden;">
            <div class="card-body p-4">
                @foreach($recentUsers as $user)
                <div class="d-flex align-items-center gap-3 mb-4 last-child-mb-0 p-2 rounded-2xl transition-all hover-bg">
                    <div class="flex-shrink-0" style="width: 48px; height: 48px; border-radius: 16px; background: var(--bg3); display: flex; align-items: center; justify-content: center; color: var(--accent); font-weight: 900; border: 1px solid var(--border); font-size: 1.1rem;">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                    <div style="flex: 1; min-width: 0;">
                        <div class="fw-900 text-white truncate" style="font-size: 0.95rem;">{{ $user->name }}</div>
                        <div class="fw-700 text-muted small">{{ $user->email }}</div>
                    </div>
                    <div>
                        <span class="badge rounded-pill px-3 py-2 fw-900" style="font-size: 0.7rem; background: {{ $user->isAdmin() ? 'rgba(239,68,68,0.1)' : ($user->isTeacher() ? 'rgba(16,185,129,0.1)' : 'rgba(124,92,252,0.1)') }}; color: {{ $user->isAdmin() ? '#ef4444' : ($user->isTeacher() ? '#10b981' : 'var(--purple)') }}; border: 1px solid {{ $user->isAdmin() ? 'rgba(239,68,68,0.2)' : ($user->isTeacher() ? 'rgba(16,185,129,0.2)' : 'rgba(124,92,252,0.2)') }};">
                            {{ $user->role?->name }}
                        </span>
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
.rounded-2xl { border-radius: 1.5rem !important; }
.shadow-2xl { box-shadow: 0 35px 60px -15px rgba(0, 0, 0, 0.6); }
.hover-translate:hover { transform: translateY(-8px); box-shadow: 0 30px 60px rgba(0,0,0,0.5) !important; border-color: rgba(240,165,0,0.3) !important; }
.hover-bg:hover { background: rgba(255,255,255,0.03); }
.last-child-mb-0:last-child { margin-bottom: 0 !important; }
.truncate { white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
/* Special grid for 5 columns on large screens */
@media (min-width: 992px) {
    .col-md-2-4 { flex: 0 0 20%; max-width: 20%; }
}
</style>
@endsection
