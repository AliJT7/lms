@extends('layouts.app')

@section('title', 'رصد درجات ' . $grade->name)

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('teacher.marks.index') }}" class="text-primary">رصد الدرجات</a></li>
                    <li class="breadcrumb-item active text-muted">{{ $grade->name }}</li>
                </ol>
            </nav>
            <div class="d-flex align-items-center justify-content-between bg-zinc-900 p-4 rounded-4 border border-border mt-3">
                <div>
                    <h2 class="fw-900 mb-1">رصد درجات مادة: <span class="text-primary">{{ $subject->name }}</span></h2>
                    <p class="text-muted mb-0">الصف: {{ $grade->name }} | إجمالي الطلاب: {{ $students->count() }}</p>
                </div>
                <div class="badge bg-primary px-3 py-2 rounded-3 fw-bold">توزيع الدرجات: 20 مهام | 30 نصفي | 50 نهائي</div>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 rounded-3 mb-4">{{ session('success') }}</div>
    @endif

    <div class="bg-zinc-900 rounded-4 border border-border overflow-hidden">
        <div class="table-responsive">
            <table class="table table-dark table-hover mb-0 align-middle">
                <thead class="bg-zinc-800">
                    <tr>
                        <th class="ps-4 py-3">اسم الطالب</th>
                        <th class="text-center">أعمال السنة/المهام (20) <i class="fas fa-edit small text-primary ms-1"></i></th>
                        <th class="text-center">الاختبار النصفي (30) <i class="fas fa-edit small text-primary ms-1"></i></th>
                        <th class="text-center">الاختبار النهائي (50) <i class="fas fa-edit small text-primary ms-1"></i></th>
                        <th class="text-center">المجموع الكلي (100)</th>
                        <th class="text-center">ملاحظات <i class="fas fa-pen small text-primary ms-1"></i></th>
                        <th class="text-center pe-4">إجراء</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($students as $student)
                    @php $mark = $student->marks->first(); @endphp
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center">
                                <div class="avatar-sm bg-primary rounded-circle me-3 d-flex align-items-center justify-content-center fw-bold" style="width:40px;height:40px;">
                                    {{ mb_substr($student->name, 0, 1) }}
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-bold">{{ $student->name }}</h6>
                                    <small class="text-muted">{{ $student->email }}</small>
                                </div>
                            </div>
                        </td>
                        <form action="{{ route('teacher.marks.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="student_id" value="{{ $student->id }}">
                            <input type="hidden" name="subject_id" value="{{ $subject->id }}">
                            
                            <td class="text-center">
                                <input type="number" name="tasks_score" step="0.5" min="0" max="20" class="form-control form-control-sm text-center mx-auto" style="max-width: 80px;" value="{{ $mark ? $mark->tasks_score : $student->auto_tasks_score }}">
                                <small class="text-muted d-block" style="font-size: 0.6rem;">التلقائي: {{ $student->auto_tasks_score }}</small>
                            </td>
                            <td class="text-center">
                                <input type="number" name="midterm_score" step="0.5" min="0" max="30" class="form-control form-control-sm text-center mx-auto" style="max-width: 80px;" value="{{ $mark ? $mark->midterm_score : 0 }}">
                            </td>
                            <td class="text-center">
                                <input type="number" name="final_score" step="0.5" min="0" max="50" class="form-control form-control-sm text-center mx-auto" style="max-width: 80px;" value="{{ $mark ? $mark->final_score : 0 }}">
                            </td>
                            <td class="text-center">
                                <div class="badge {{ ($mark && $mark->total_score >= 50) ? 'bg-success' : 'bg-danger' }} fs-5 px-3 py-2">
                                    {{ $mark ? $mark->total_score : '0' }}
                                </div>
                            </td>
                            <td>
                                <input type="text" name="notes" class="form-control form-control-sm" placeholder="ملاحظات..." value="{{ $mark ? $mark->notes : '' }}">
                            </td>
                            <td class="text-center pe-4">
                                <button type="submit" class="btn btn-primary btn-sm rounded-3 px-3">حفظ ورصد <i class="fas fa-save ms-1"></i></button>
                            </td>
                        </form>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    .bg-zinc-900 { background: #09090b; }
    .bg-zinc-800 { background: #18181b; }
    .border-border { border-color: rgba(255,255,255,0.06) !important; }
    .table-dark { --bs-table-bg: #09090b; --bs-table-border-color: rgba(255,255,255,0.06); }
    .form-control-sm { background: #18181b; border-color: rgba(255,255,255,0.1); color: #fff; }
    .form-control-sm:focus { background: #1f1f23; border-color: var(--accent); box-shadow: none; }
</style>
@endsection
