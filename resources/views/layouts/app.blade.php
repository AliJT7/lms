{{-- 
    القالب الأساسي للوحة التحكم (Dashboard Layout).
    يحتوي على القائمة الجانبية (Sidebar) وشريط التنبيهات العلوي.
    يتم تحميل محتوى كل صفحة داخل @yield('content').
--}}
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'سُوار - المنصة التعليمية')</title>
    <!-- RTL Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800;900&display=swap"
        rel="stylesheet">
    <style>
        :root {
            --bg: #030712;
            --bg2: #0f172a;
            --bg3: #1e293b;
            --card: #111827;
            --card2: #1f2937;
            --accent: #7c3aed;
            --accent2: #6d28d9;
            --teal: #00c4b4;
            --purple: #7c5cfc;
            --text: #f9fafb;
            --muted: #9ca3af;
            --border: rgba(255, 255, 255, 0.08);
            --primary: #7c3aed;
            --primary-light: rgba(124, 58, 237, 0.15);
            --success: #00c4b4;
            --success-light: rgba(0, 196, 180, 0.15);
            --danger: #ef4444;
            --sidebar-width: 260px;
            --sidebar-bg: #030712;
            --sidebar-active: #7c3aed;
        }

        * {
            box-sizing: border-box;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        body,
        button,
        input,
        select,
        textarea {
            font-family: 'Tajawal', sans-serif;
        }

        body {
            background: radial-gradient(circle at top right, #1a1f35, #0a0e1a);
            color: var(--text);
            overflow-x: hidden;
            min-height: 100vh;
        }

        ::-webkit-scrollbar {
            width: 5px;
        }

        ::-webkit-scrollbar-track {
            background: var(--bg);
        }

        ::-webkit-scrollbar-thumb {
            background: var(--accent);
            border-radius: 10px;
        }

        /* ── Sidebar ── */
        .sidebar {
            position: fixed;
            top: 0;
            right: 0;
            left: auto;
            width: var(--sidebar-width);
            height: 100vh;
            background: rgba(15, 20, 34, 0.8);
            backdrop-filter: blur(25px);
            border-left: 1px solid rgba(255, 255, 255, 0.05);
            display: flex;
            flex-direction: column;
            z-index: 1050;
            overflow-y: auto;
            transition: transform .4s cubic-bezier(0.16, 1, 0.3, 1);
            box-shadow: -15px 0 45px rgba(0, 0, 0, 0.6);
        }

        .sidebar-brand {
            padding: 2.5rem 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.03);
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.02) 0%, transparent 100%);
        }

        .sidebar-brand h4 {
            color: #fff;
            font-weight: 900;
            font-size: 1.5rem;
            margin: 0;
            letter-spacing: -0.5px;
        }

        .sidebar-brand span {
            color: var(--accent);
        }

        .sidebar-nav {
            padding: 1.5rem 0.75rem;
            flex: 1;
        }

        .nav-section-label {
            padding: 1.5rem 1rem .5rem;
            font-size: .7rem;
            font-weight: 900;
            letter-spacing: 2px;
            color: var(--muted);
            text-transform: uppercase;
            opacity: 0.8;
        }

        .sidebar-nav .nav-link {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: .85rem 1.25rem;
            color: var(--muted);
            font-size: .95rem;
            font-weight: 600;
            border-radius: 14px;
            margin-bottom: 0.4rem;
            text-decoration: none;
        }

        .sidebar-nav .nav-link:hover {
            color: #fff;
            background: rgba(255, 255, 255, 0.05);
            transform: translateX(-8px);
        }

        .sidebar-nav .nav-link.active {
            color: #fff;
            background: linear-gradient(90deg, #2563eb, #1d4ed8);
            font-weight: 700;
            box-shadow: 0 10px 20px rgba(37, 99, 235, 0.25);
            transform: translateX(-5px);
        }

        .sidebar-nav .nav-link i {
            width: 24px;
            text-align: center;
            font-size: 1.2rem;
            opacity: 0.7;
            transition: 0.3s;
        }

        .sidebar-nav .nav-link.active i {
            opacity: 1;
            transform: scale(1.1);
        }

        .sidebar-footer {
            border-top: 1px solid rgba(255, 255, 255, 0.03);
            padding: 1.5rem;
            background: rgba(255, 255, 255, 0.01);
        }

        /* ── Main ── */
        .main-content {
            margin-right: var(--sidebar-width);
            margin-left: 0;
            min-height: 100vh;
        }

        .topbar {
            background: rgba(10, 14, 26, 0.7);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            padding: 1rem 2.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .topbar-title {
            font-weight: 900;
            font-size: 1.4rem;
            color: #fff;
            margin: 0;
            letter-spacing: -0.5px;
        }

        .page-content {
            padding: 2.5rem;
        }

        /* ── Cards ── */
        .card {
            background: linear-gradient(145deg, #1c2338, #161c2e);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 24px;
            color: var(--text);
            box-shadow: 0 10px 40px rgba(0, 0, 0, .3);
            overflow: hidden;
        }

        .card:hover {
            border-color: rgba(255, 255, 255, 0.1);
        }

        .card-header {
            background: rgba(255, 255, 255, 0.02);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            padding: 1.25rem 1.5rem;
        }

        .stat-card {
            border-radius: 24px;
            padding: 1.75rem;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.05) 0%, transparent 100%);
            border: 1px solid rgba(255, 255, 255, 0.05);
            position: relative;
            overflow: hidden;
        }

        .stat-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
        }

        .stat-card .stat-icon {
            width: 52px;
            height: 52px;
            border-radius: 16px;
            background: var(--primary-light);
            color: var(--accent);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
        }

        .stat-card .stat-value {
            font-size: 2.2rem;
            font-weight: 900;
            color: #fff;
            margin-top: 0.5rem;
        }

        .stat-card .stat-label {
            font-size: .85rem;
            color: var(--muted);
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* ── Progress bar ── */
        .progress {
            height: 10px;
            border-radius: 10px;
            background: #334155;
            overflow: hidden;
        }

        .progress-bar {
            border-radius: 10px;
            background: linear-gradient(90deg, #22c55e, #10b981);
            box-shadow: 0 0 10px rgba(34, 197, 94, 0.4);
        }

        /* ── Task Items ── */
        .task-item {
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 1rem 1.25rem;
            background: var(--bg2);
            transition: box-shadow .15s;
            margin-bottom: 1rem;
        }

        .task-item:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, .3);
            border-color: var(--accent);
        }

        .task-item.completed {
            border-color: var(--teal);
            background: rgba(0, 196, 180, 0.05);
        }

        .task-badge {
            display: inline-flex;
            align-items: center;
            gap: .35rem;
            padding: .25rem .6rem;
            border-radius: 6px;
            font-size: .7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        .badge-video {
            background: rgba(124, 92, 252, 0.15);
            color: var(--purple);
        }

        .badge-pdf {
            background: rgba(220, 38, 38, 0.15);
            color: var(--danger);
        }

        .badge-link {
            background: rgba(0, 196, 180, 0.15);
            color: var(--teal);
        }

        .badge-quiz {
            background: rgba(240, 165, 0, 0.15);
            color: var(--accent);
        }

        /* ── Buttons ── */
        .btn-primary {
            background: var(--accent);
            border-color: var(--accent);
            color: #0a0e1a;
            font-weight: 700;
            border-radius: 10px;
        }

        .btn-primary:hover {
            background: var(--accent2);
            border-color: var(--accent2);
            color: #0a0e1a;
        }

        .btn-outline-primary {
            border-color: var(--border);
            color: var(--text);
            border-radius: 10px;
        }

        .btn-outline-primary:hover {
            border-color: var(--accent);
            color: var(--accent);
            background: transparent;
        }

        .btn-complete {
            background: var(--accent);
            color: #0a0e1a;
            border: none;
            border-radius: 8px;
            padding: .6rem 1.25rem;
            font-size: .85rem;
            font-weight: 700;
            transition: all .2s;
        }

        .btn-complete:hover {
            background: var(--accent2);
            transform: translateY(-2px);
        }

        .btn-complete:disabled {
            background: rgba(0, 196, 180, 0.2);
            color: var(--teal);
            cursor: default;
            transform: none;
        }

        /* ── Common Cards ── */
        .grade-card,
        .subject-card {
            background: linear-gradient(145deg, #1e293b, #0f172a);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 20px;
            padding: 2rem 1.5rem;
            text-align: center;
            color: var(--text);
            text-decoration: none;
            display: block;
            position: relative;
            overflow: hidden;
        }

        .grade-card:hover,
        .subject-card:hover {
            transform: translateY(-10px) scale(1.03);
            border-color: var(--accent);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.5);
            color: #fff;
        }

        .grade-number {
            width: 64px;
            height: 64px;
            border-radius: 18px;
            background: rgba(240, 165, 0, 0.1);
            color: var(--accent);
            font-size: 1.8rem;
            font-weight: 900;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.25rem;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
        }

        /* ── Alerts ── */
        .alert-success {
            background: rgba(0, 196, 180, 0.15);
            border: 1px solid var(--teal);
            color: var(--teal);
        }

        .alert-danger {
            background: rgba(220, 38, 38, 0.15);
            border: 1px solid var(--danger);
            color: #ff6b6b;
        }

        /* ── Form Inputs ── */
        .form-control,
        .form-select {
            background: var(--bg2);
            border: 1px solid var(--border);
            color: var(--text);
            border-radius: 10px;
        }

        .form-control:focus,
        .form-select:focus {
            background: var(--bg3);
            border-color: var(--accent);
            color: var(--text);
            box-shadow: 0 0 0 .25rem rgba(240, 165, 0, 0.25);
        }

        .form-label {
            color: var(--muted);
            font-size: .9rem;
            font-weight: 600;
        }

        ::placeholder {
            color: var(--muted) !important;
            opacity: 0.6;
        }

        /* ── Tables ── */
        .table {
            color: var(--text);
        }

        .table-striped>tbody>tr:nth-of-type(odd)>* {
            color: var(--text);
        }

        .table td,
        .table th {
            border-color: var(--border);
            background: var(--card);
        }

        .table thead th {
            background: var(--bg2);
            color: var(--text);
            opacity: 0.8;
            font-size: .85rem;
            border-bottom: 1px solid var(--border);
        }

        /* ── Quiz ── */
        .quiz-option {
            border: 2px solid var(--border);
            border-radius: 12px;
            padding: 1rem;
            cursor: pointer;
            transition: all .15s;
            background: var(--bg2);
            margin-bottom: .5rem;
            display: flex;
            align-items: center;
            gap: .75rem;
        }

        .quiz-option:hover {
            border-color: var(--accent);
        }

        .quiz-option.selected {
            border-color: var(--accent);
            background: rgba(240, 165, 0, 0.1);
        }

        .quiz-option.correct {
            border-color: var(--teal);
            background: rgba(0, 196, 180, 0.1);
        }

        .quiz-option.wrong {
            border-color: var(--danger);
            background: rgba(220, 38, 38, 0.1);
        }

        /* ── Toast ── */
        .toast-container {
            position: fixed;
            bottom: 1.5rem;
            left: 1.5rem;
            right: auto;
            z-index: 9999;
        }

        .lms-toast {
            background: var(--card2);
            color: var(--text);
            border-radius: 12px;
            padding: 1rem 1.5rem;
            font-size: .9rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: .8rem;
            box-shadow: 0 8px 30px rgba(0, 0, 0, .4);
            border: 1px solid var(--border);
            animation: slideUp .3s ease;
        }

        @keyframes slideUp {
            from {
                transform: translateY(20px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        /* ── Badge chips ── */
        .badge-chip {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            background: var(--bg2);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: .4rem .75rem;
            font-size: .8rem;
            font-weight: 600;
            color: var(--text);
        }

        /* ── Responsive ── */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(100%);
                width: 280px;
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main-content {
                margin-right: 0;
            }

            .topbar {
                padding: 1rem 1.5rem;
            }

            .page-content {
                padding: 1.5rem;
            }
        }

        .sidebar-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(5px);
            z-index: 1045;
            display: none;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .sidebar-overlay.show {
            display: block;
            opacity: 1;
        }

        /* ── Premium extras ── */
        .fw-900 {
            font-weight: 900;
        }

        .fw-800 {
            font-weight: 800;
        }

        .rounded-xl {
            border-radius: 1.25rem !important;
        }

        .text-accent {
            color: var(--accent) !important;
        }

        .text-teal {
            color: var(--teal) !important;
        }

        .hover-translate {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .hover-translate:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4) !important;
        }

        .transition-all {
            transition: all 0.25s ease;
        }
    </style>
    @stack('styles')
</head>

<body>
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    {{-- Sidebar --}}
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand text-center">
            <h4 class="mb-0">سُوار<span> التعليمية</span></h4>
            <div
                style="font-size:.7rem;color:var(--muted);margin-top:.5rem;letter-spacing:1px;text-transform:uppercase;font-weight:700;">
                بوابة
                {{ auth()->user()->isAdmin() ? 'الإدارة' : (auth()->user()->isTeacher() ? 'المعلمين' : 'الطلاب') }}
            </div>
        </div>

        <nav class="sidebar-nav">
            <div class="nav-section-label">البوابة</div>
            <a href="{{ url('/') }}" class="nav-link">
                <i class="fas fa-external-link-alt"></i> معاينة الموقع
            </a>

            @if(auth()->user()->isAdmin())
                <div class="nav-section-label">الرئيسية</div>
                <a href="{{ route('admin.dashboard') }}"
                    class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-th-large"></i> لوحة التحكم
                </a>
                <a href="{{ route('admin.grades') }}"
                    class="nav-link {{ request()->routeIs('admin.grades') ? 'active' : '' }}">
                    <i class="fas fa-layer-group"></i> الصفوف
                </a>
                <a href="{{ route('admin.users') }}"
                    class="nav-link {{ request()->routeIs('admin.users') ? 'active' : '' }}">
                    <i class="fas fa-users"></i> المستخدمين
                </a>
            @elseif(auth()->user()->isTeacher())
                <div class="nav-section-label">الرئيسية</div>
                <a href="{{ route('teacher.dashboard') }}"
                    class="nav-link {{ request()->routeIs('teacher.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-th-large"></i> لوحة التحكم
                </a>
                <a href="{{ route('teacher.submissions') }}"
                    class="nav-link {{ request()->routeIs('teacher.submissions*') ? 'active' : '' }}">
                    <i class="fas fa-clipboard-check"></i> التسليمات
                </a>
                <a href="{{ route('teacher.lessons') }}"
                    class="nav-link {{ request()->routeIs('teacher.lessons*') ? 'active' : '' }}">
                    <i class="fas fa-book-open"></i> دروسي
                </a>
                <a href="{{ route('teacher.lessons.create') }}"
                    class="nav-link {{ request()->routeIs('teacher.lessons.create') ? 'active' : '' }}">
                    <i class="fas fa-plus-circle"></i> إنشاء درس
                </a>
                <a href="{{ route('teacher.marks.index') }}"
                    class="nav-link {{ request()->routeIs('teacher.marks.*') ? 'active' : '' }}">
                    <i class="fas fa-file-invoice"></i> رصد الدرجات والمعدلات
                </a>
            @else
                <div class="nav-section-label">التعلم</div>
                <a href="{{ route('student.dashboard') }}"
                    class="nav-link {{ request()->routeIs('student.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-th-large"></i> لوحة التحكم
                </a>
                <a href="{{ route('student.analytics') }}"
                    class="nav-link {{ request()->routeIs('student.analytics') ? 'active' : '' }}">
                    <i class="fas fa-chart-pie"></i> تحليلات التعلم
                </a>
                <a href="{{ route('student.grades') }}"
                    class="nav-link {{ request()->routeIs('student.grades*') ? 'active' : '' }}">
                    <i class="fas fa-graduation-cap"></i> تصفح الصفوف
                </a>
                <a href="{{ route('student.search') }}"
                    class="nav-link {{ request()->routeIs('student.search') ? 'active' : '' }}">
                    <i class="fas fa-search"></i> البحث عن المهام
                </a>
                <a href="{{ route('student.results') }}"
                    class="nav-link {{ request()->routeIs('student.results') ? 'active' : '' }}">
                    <i class="fas fa-poll-h"></i> كشف الدرجات
                </a>
                <a href="{{ route('student.certificates.index') }}"
                    class="nav-link {{ request()->routeIs('student.certificates.*') ? 'active' : '' }}">
                    <i class="fas fa-award"></i> لوحة الإنجازات
                </a>
                <div class="nav-section-label" style="margin-top:1rem;">الحساب</div>
                <a href="{{ route('student.profile') }}"
                    class="nav-link {{ request()->routeIs('student.profile') ? 'active' : '' }}">
                    <i class="fas fa-user-circle"></i> الملف الشخصي
                </a>
            @endif

            <div class="nav-section-label" style="margin-top:1rem;">الحساب</div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="nav-link w-100 text-start" style="background:none;border:none;">
                    <i class="fas fa-sign-out-alt"></i> تسجيل الخروج
                </button>
            </form>
        </nav>

        <div class="sidebar-footer">
            <div class="d-flex align-items-center gap-3">
                <div
                    style="width:42px;height:42px;border-radius:50%;background:linear-gradient(45deg, var(--accent), var(--accent2));display:flex;align-items:center;justify-content:center;color:#0a0e1a;font-weight:800;font-size:1.1rem;box-shadow: 0 4px 12px rgba(240,165,0,0.3);">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div style="flex:1;min-width:0;">
                    <div
                        style="color:#fff;font-size:.85rem;font-weight:700;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                        {{ auth()->user()->name }}</div>
                    <div style="color:var(--muted);font-size:.7rem;font-weight:600;text-transform:capitalize;">
                        {{ auth()->user()->role?->name ?? 'مستخدم' }}</div>
                </div>
            </div>
        </div>
    </aside>

    {{-- Main Content --}}
    <div class="main-content">
        <div class="topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-link d-md-none p-0 text-white" id="sidebarToggle">
                    <i class="fas fa-bars fs-4"></i>
                </button>
                <h1 class="topbar-title">@yield('page-title', 'لوحة التحكم')</h1>
            </div>

            <div class="d-flex align-items-center gap-4">
                <div class="d-none d-lg-flex align-items-center gap-2 text-muted"
                    style="font-size:.85rem;font-weight:600;">
                    <i class="far fa-calendar-alt"></i>
                    <span>{{ now()->translatedFormat('l, j F') }}</span>
                </div>

                @if(auth()->check() && auth()->user()->isStudent())
                    <a href="{{ route('student.certificates.index') }}" class="text-decoration-none d-flex align-items-center gap-2 px-3 py-2 rounded-pill me-2" 
                        style="background:rgba(124, 58, 237, 0.1); border:1px solid rgba(124, 58, 237, 0.2); color: var(--accent);">
                        <i class="fas fa-trophy"></i>
                        <span class="d-none d-md-inline" style="font-size:.75rem;font-weight:800;">إنجازاتي</span>
                    </a>
                    
                    <div class="d-flex align-items-center gap-2 px-3 py-2 rounded-pill"
                        style="background:rgba(240,165,0,0.1); border:1px solid rgba(240,165,0,0.2);">
                        <span style="font-size:.9rem;font-weight:800;color:var(--accent);">⭐
                            {{ auth()->user()->points }}</span>
                        <span class="d-none d-sm-inline"
                            style="font-size:.75rem;font-weight:700;color:var(--accent);opacity:0.8;">نقطة</span>
                    </div>
                @endif

                <div class="d-flex align-items-center gap-3">
                    {{-- Notifications --}}
                    <div class="dropdown">
                        @php $unreadCount = auth()->user()->unreadNotifications->count(); @endphp
                        <button class="btn btn-link p-0 position-relative text-decoration-none" type="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            <div
                                style="width: 40px; height: 40px; border-radius: 12px; background: rgba(255,255,255,0.05); display: flex; align-items: center; justify-content: center; border: 1px solid rgba(255,255,255,0.1); color: var(--muted); position: relative;">
                                <i class="fas fa-bell fs-5"></i>
                                @if($unreadCount > 0)
                                    <span
                                        class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger shadow-sm"
                                        style="font-size:0.5rem; padding:.3em .45em; border: 2px solid #1c2338; transform: translate(-50%, -10%) !important;">
                                        {{ $unreadCount }}
                                    </span>
                                @endif
                            </div>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 p-2"
                            style="width:340px; background: #1c2338; border-radius:24px; margin-top: 15px !important;">
                            <li class="px-3 py-3 d-flex align-items-center justify-content-between border-bottom mb-2"
                                style="border-color: rgba(255,255,255,0.05) !important;">
                                <h6 class="dropdown-header text-white fw-900 p-0" style="font-size: 0.95rem;">الإشعارات
                                </h6>
                                @if($unreadCount > 0)
                                    <a href="{{ route('notifications.readAll') }}" class="text-decoration-none fw-800"
                                        style="font-size: 0.7rem; color: var(--accent);">تحديد الكل كمقروء</a>
                                @endif
                            </li>
                            <div style="max-height: 380px; overflow-y: auto;">
                                @php $recentNotifications = auth()->user()->notifications()->take(10)->get(); @endphp
                                @forelse($recentNotifications as $notification)
                                    <li class="mb-1">
                                        <a class="dropdown-item rounded-xl p-3 d-flex gap-3 position-relative"
                                            href="{{ $notification->data['url'] ?? '#' }}"
                                            style="background: {{ $notification->read_at ? 'transparent' : 'rgba(37,99,235,0.08)' }}; white-space: normal;">
                                            <div
                                                style="width: 10px; height: 10px; border-radius: 50%; background: var(--accent); position: absolute; right: 12px; top: 22px; display: {{ $notification->read_at ? 'none' : 'block' }};">
                                            </div>
                                            <div class="flex-shrink-0"
                                                style="width: 42px; height: 42px; border-radius: 12px; background: {{ $notification->read_at ? 'var(--bg3)' : 'rgba(37,99,235,0.15)' }}; display: flex; align-items: center; justify-content: center; font-size: 1.2rem;">
                                                @if(($notification->data['type'] ?? '') == 'submission_graded') 🎓
                                                @elseif(($notification->data['type'] ?? '') == 'task_submitted') 📥 @else 📢
                                                @endif
                                            </div>
                                            <div style="flex: 1;">
                                                <div
                                                    style="font-size:.85rem; font-weight:800; color:#fff; line-height: 1.2;">
                                                    {{ $notification->data['title'] }}</div>
                                                <div
                                                    style="font-size:.7rem; color:var(--muted); margin-top:4px; font-weight: 600;">
                                                    {{ $notification->data['message'] }}</div>
                                                <div
                                                    style="font-size:.6rem; color:var(--muted); margin-top:6px; opacity: 0.6;">
                                                    {{ $notification->created_at->diffForHumans() }}</div>
                                            </div>
                                        </a>
                                    </li>
                                @empty
                                    <li class="p-5 text-center">
                                        <div style="font-size: 2.5rem; margin-bottom: 1rem; opacity: 0.2;">🔔</div>
                                        <p class="text-muted fw-700 m-0" style="font-size: 0.85rem;">لا توجد إشعارات حالياً
                                        </p>
                                    </li>
                                @endforelse
                            </div>
                            <li class="pt-2 mt-2 border-top" style="border-color: rgba(255,255,255,0.05) !important;">
                                <a class="dropdown-item text-center fw-800 text-muted rounded-xl py-2"
                                    style="font-size: 0.75rem;">عرض جميع الإشعارات</a>
                            </li>
                        </ul>
                    </div>

                    <div class="d-flex align-items-center gap-2 ps-3 border-start"
                        style="border-color: rgba(255,255,255,0.07) !important;">
                        <div class="text-end d-none d-sm-block">
                            <div style="font-size:.85rem; font-weight:800; color:#fff;">أهلاً،
                                {{ auth()->user()->name }}</div>
                            <div style="font-size:.7rem; color:var(--muted); font-weight:600;">
                                {{ auth()->user()->role?->name ?? 'مستخدم' }}</div>
                        </div>
                        <div
                            style="width:40px;height:40px;border-radius:12px;background:rgba(255,255,255,0.05);display:flex;align-items:center;justify-content:center;border:1px solid rgba(255,255,255,0.1);">
                            <i class="fas fa-user text-muted" style="font-size:1.1rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="page-content">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    {{-- Toast container --}}
    <div class="toast-container" id="toastContainer"></div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
    <script>
        function showToast(message, icon = '✅') {
            const container = document.getElementById('toastContainer');
            const toast = document.createElement('div');
            toast.className = 'lms-toast';
            toast.innerHTML = `<span>${icon}</span><span>${message}</span>`;
            container.appendChild(toast);
            setTimeout(() => toast.remove(), 3500);
        }

        // Sidebar Toggle Logic
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        const toggle = document.getElementById('sidebarToggle');

        if (toggle) {
            toggle.addEventListener('click', () => {
                sidebar.classList.add('show');
                overlay.classList.add('show');
            });
        }

        if (overlay) {
            overlay.addEventListener('click', () => {
                sidebar.classList.remove('show');
                overlay.classList.remove('show');
            });
        }

        // GSAP Scroll Animations
        document.addEventListener("DOMContentLoaded", function() {
            gsap.registerPlugin(ScrollTrigger);

            const animatedElements = document.querySelectorAll('.animate-on-scroll');
            
            animatedElements.forEach((el) => {
                const distance = parseFloat(el.dataset.distance) || 40;
                const direction = el.dataset.direction || 'vertical';
                const reverse = el.dataset.reverse === 'true';
                const duration = parseFloat(el.dataset.duration) || 0.6;
                const delay = parseFloat(el.dataset.delay) || 0;
                const scale = parseFloat(el.dataset.scale) || 1;
                const threshold = parseFloat(el.dataset.threshold) || 0.1;
                
                const axis = direction === 'horizontal' ? 'x' : 'y';
                const offset = reverse ? -distance : distance;
                const startPct = (1 - threshold) * 100;

                gsap.set(el, {
                    [axis]: offset,
                    scale: scale,
                    opacity: 0,
                    visibility: 'visible'
                });

                gsap.to(el, {
                    scrollTrigger: {
                        trigger: el,
                        start: `top ${startPct}%`,
                        once: true
                    },
                    [axis]: 0,
                    scale: 1,
                    opacity: 1,
                    duration: duration,
                    delay: delay,
                    ease: 'power3.out'
                });
            });
        });
    </script>
    @stack('scripts')
    <script>
        // تنظيف الـ Service Worker القديم الخاص بمشروع المدونة
        if ('serviceWorker' in navigator) {
            navigator.serviceWorker.getRegistrations().then(function(registrations) {
                for(let registration of registrations) {
                    registration.unregister();
                }
            });
        }
    </script>
    @if(auth()->check() && auth()->user()->isStudent())
        @include('partials.ai-widget')
    @endif
</body>

</html>