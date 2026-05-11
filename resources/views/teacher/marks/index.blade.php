@extends('layouts.app')

@section('title', 'رصد الدرجات - سُوار')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex align-items-center justify-content-between bg-zinc-900 p-4 rounded-4 border border-border">
                <div>
                    <h2 class="fw-900 mb-1">رصد درجات الطلاب</h2>
                    <p class="text-muted mb-0">اختر الصف الدراسي لرصد الدرجات النهائية للمادة</p>
                </div>
                <div class="feature-icon-wrapper m-0" style="width:60px; height:60px;">
                    <i class="fas fa-file-invoice"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        @foreach($grades as $grade)
        <div class="col-md-4">
            <a href="{{ route('teacher.marks.grade', $grade) }}" class="text-decoration-none">
                <div class="card-premium p-4 text-center position-relative overflow-hidden">
                    <div class="edit-overlay">
                        <i class="fas fa-edit"></i> تعديل الدرجات
                    </div>
                    <div class="card-icon"><i class="fas fa-graduation-cap"></i></div>
                    <h3 class="mb-2">{{ $grade->name }}</h3>
                    <p class="text-muted small mb-0">عرض طلاب الصف ورصد الدرجات</p>
                </div>
            </a>
        </div>
        @endforeach
    </div>
</div>

<style>
    .bg-zinc-900 { background: #09090b; }
    .border-border { border-color: rgba(255,255,255,0.06) !important; }
    .card-premium {
        background: #111827;
        border: 1px solid rgba(255,255,255,0.05);
        border-radius: 20px;
        transition: all 0.3s ease;
    }
    .card-premium:hover {
        transform: translateY(-5px);
        border-color: var(--accent);
    }
    .edit-overlay {
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(124, 58, 237, 0.9);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-weight: 800;
        opacity: 0;
        transition: opacity 0.3s ease;
        z-index: 2;
    }
    .card-premium:hover .edit-overlay {
        opacity: 1;
    }
    .edit-overlay i {
        font-size: 2rem;
        margin-bottom: 0.5rem;
    }
</style>
@endsection
