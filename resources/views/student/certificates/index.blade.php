@extends('layouts.app')

@section('title', 'شهاداتي وإنجازاتي - سُوار')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex align-items-center justify-content-between bg-zinc-900 p-4 rounded-4 border border-border">
                <div>
                    <h2 class="fw-900 mb-1">لوحة الإنجازات</h2>
                    <p class="text-muted mb-0">تهانينا! هنا تجد كافة الشهادات والأوسمة التي حصلت عليها خلال رحلتك التعليمية.</p>
                </div>
                <div class="feature-icon-wrapper m-0" style="width:60px; height:60px;">
                    <i class="fas fa-trophy text-warning"></i>
                </div>
            </div>
        </div>
    </div>

    @if($certificates->isEmpty())
        <div class="text-center py-5">
            <i class="fas fa-certificate text-muted mb-3" style="font-size: 4rem; opacity: 0.2;"></i>
            <h4 class="text-muted">لا توجد شهادات حالياً</h4>
            <p class="text-secondary">اجتهد في دروسك واحصل على درجة 50 فأكثر في المادة لتنال شهادتك الأولى!</p>
        </div>
    @else
        <div class="row g-4">
            @foreach($certificates as $cert)
            <div class="col-md-4">
                <div class="card-premium p-4">
                    <div class="d-flex justify-content-between align-items-start mb-4">
                        <div class="card-icon m-0"><i class="fas fa-graduation-cap"></i></div>
                        <div class="badge bg-success-soft text-success px-3 py-2 rounded-pill">ناجح</div>
                    </div>
                    <h4 class="fw-bold mb-2">{{ $cert->subject->name }}</h4>
                    <p class="text-muted small mb-4">صدرت بتاريخ: {{ $cert->issued_at->format('Y/m/d') }}</p>
                    
                    <div class="bg-zinc-800 p-3 rounded-3 mb-4 border border-border">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="small text-muted">الدرجة النهائية</span>
                            <span class="fw-bold text-primary">{{ $cert->final_score }}%</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="small text-muted">كود التحقق</span>
                            <span class="small outfit">{{ $cert->certificate_code }}</span>
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <a href="{{ route('student.certificates.show', $cert) }}" class="btn btn-primary rounded-3">
                            عرض الشهادة <i class="fas fa-eye ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @endif
</div>

<style>
    .card-premium {
        background: #09090b;
        border: 1px solid rgba(255,255,255,0.06);
        border-radius: 24px;
        transition: all 0.3s ease;
    }
    .card-premium:hover {
        transform: translateY(-5px);
        border-color: var(--primary);
        box-shadow: 0 10px 30px rgba(124, 58, 237, 0.1);
    }
    .bg-success-soft { background: rgba(25, 135, 84, 0.1); }
    .bg-zinc-900 { background: #09090b; }
    .bg-zinc-800 { background: #18181b; }
    .border-border { border-color: rgba(255,255,255,0.06) !important; }
</style>
@endsection
