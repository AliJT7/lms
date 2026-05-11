@extends('layouts.app')

@section('title', 'كشف الدرجات والمعدلات - سُوار')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex align-items-center justify-content-between bg-zinc-900 p-4 rounded-4 border border-border">
                <div>
                    <h2 class="fw-900 mb-1">كشف الدرجات النهائي</h2>
                    <p class="text-muted mb-0">توزيع الدرجات: 20 أعمال سنة | 30 اختبار نصفي | 50 اختبار نهائي</p>
                </div>
                <div class="feature-icon-wrapper m-0" style="width:60px; height:60px;">
                    <i class="fas fa-poll"></i>
                </div>
            </div>
        </div>
    </div>

    @if($marks->isEmpty())
        <div class="bg-zinc-900 rounded-4 border border-border p-5 text-center">
            <i class="fas fa-info-circle fs-1 text-muted mb-3"></i>
            <h4 class="text-white fw-bold">لا يوجد درجات مرصودة بعد</h4>
            <p class="text-muted">سيتم عرض نتائجك هنا فور قيام المعلمين برصدها.</p>
        </div>
    @else
        <div class="bg-zinc-900 rounded-4 border border-border overflow-hidden">
            <div class="table-responsive">
                <table class="table table-dark table-hover mb-0 align-middle text-center">
                    <thead class="bg-zinc-800">
                        <tr>
                            <th class="text-start ps-4 py-3">المادة</th>
                            <th>أعمال السنة (20)</th>
                            <th>الاختبار النصفي (30)</th>
                            <th>الاختبار النهائي (50)</th>
                            <th>المجموع الكلي (100)</th>
                            <th>الحالة</th>
                            <th class="pe-4">ملاحظات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($marks as $mark)
                        <tr>
                            <td class="text-start ps-4">
                                <div class="fw-bold fs-5">{{ $mark->subject->name }}</div>
                                <small class="text-muted">بإشراف: {{ $mark->teacher->name }}</small>
                            </td>
                            <td><span class="badge bg-info-light text-info px-3 py-2">{{ $mark->tasks_score }}</span></td>
                            <td><span class="badge bg-zinc-800 border border-border text-white px-3 py-2">{{ $mark->midterm_score }}</span></td>
                            <td><span class="badge bg-zinc-800 border border-border text-white px-3 py-2">{{ $mark->final_score }}</span></td>
                            <td>
                                <div class="fw-900 fs-4 {{ $mark->total_score >= 50 ? 'text-success' : 'text-danger' }}">
                                    {{ $mark->total_score }}
                                </div>
                            </td>
                            <td>
                                @if($mark->total_score >= 50)
                                    <span class="badge bg-success-light text-success px-3 py-2 rounded-pill fw-bold">ناجح <i class="fas fa-check-circle ms-1"></i></span>
                                @else
                                    <span class="badge bg-danger-light text-danger px-3 py-2 rounded-pill fw-bold">راسب <i class="fas fa-times-circle ms-1"></i></span>
                                @endif
                            </td>
                            <td class="pe-4 text-muted small italic">{{ $mark->notes ?? '---' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>

<style>
    .bg-zinc-900 { background: #09090b; }
    .bg-zinc-800 { background: #18181b; }
    .border-border { border-color: rgba(255,255,255,0.06) !important; }
    .bg-success-light { background: rgba(16, 185, 129, 0.1); }
    .bg-danger-light { background: rgba(239, 68, 68, 0.1); }
    .bg-info-light { background: rgba(14, 165, 233, 0.1); }
    .table-dark { --bs-table-bg: #09090b; --bs-table-border-color: rgba(255,255,255,0.06); }
</style>
@endsection
