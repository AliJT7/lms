@extends('layouts.app')
@section('title', 'البحث عن المهام')
@section('page-title', 'البحث وتصفية المهام')

@section('content')
<div class="card mb-4" style="background:var(--bg2);border:1px solid var(--border);border-radius:12px;">
    <div class="card-body p-4">
        <form action="{{ route('student.search') }}" method="GET" class="row g-3">
            <div class="col-md-4">
                <label class="form-label" style="font-size:.85rem;font-weight:600;color:var(--muted);">كلمة البحث</label>
                <div class="input-group">
                    <span class="input-group-text bg-transparent border-end-0" style="color:var(--muted);border:1px solid var(--border);"><i class="fas fa-search"></i></span>
                    <input type="text" name="keyword" class="form-control border-start-0 ps-0" style="background:var(--bg2);border:1px solid var(--border);color:var(--text);" placeholder="ابحث عن اسم المهمة..." value="{{ request('keyword') }}">
                </div>
            </div>
            <div class="col-md-3">
                <label class="form-label" style="font-size:.85rem;font-weight:600;color:var(--muted);">المادة</label>
                <select name="subject_id" class="form-select">
                    <option value="">جميع المواد</option>
                    @foreach($subjects as $subj)
                        <option value="{{ $subj->id }}" {{ request('subject_id') == $subj->id ? 'selected' : '' }}>{{ $subj->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label" style="font-size:.85rem;font-weight:600;color:var(--muted);">الحالة</label>
                <select name="status" class="form-select">
                    <option value="">أي حالة</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>قيد الانتظار</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>منجزة</option>
                </select>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100" style="font-weight:600;">تطبيق التصفية</button>
            </div>
        </form>
    </div>
</div>

<div class="row g-4">
    @forelse($tasks as $task)
    <div class="col-md-6 col-lg-4">
        <div class="card h-100 task-item {{ $task->isCompletedByUser($user->id) ? 'completed' : '' }}" style="display:flex;flex-direction:column;justify-content:space-between;">
            <div>
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="task-badge badge-{{ $task->type }}">
                        @if($task->type==='video') 🎥 فيديو
                        @elseif($task->type==='pdf') 📄 ملف PDF
                        @elseif($task->type==='link') 🔗 رابط
                        @else ❓ اختبار @endif
                    </span>
                    <span style="font-size:.75rem;font-weight:700;color:var(--muted);">{{ $task->points }} نقطة</span>
                </div>
                <h6 class="fw-bold mb-1" style="font-size:1rem;color:var(--text);">{{ $task->title }}</h6>
                <p class="text-muted" style="font-size:.8rem;line-height:1.4;margin-bottom:1rem;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">{{ $task->description }}</p>
                <div style="font-size:.75rem;color:var(--muted);font-weight:600;margin-bottom:1rem;">
                    <i class="fas fa-book me-1"></i> {{ $task->lesson->subject->name ?? 'المادة' }} - {{ $task->lesson->title }}
                </div>
            </div>
            <a href="{{ route('student.lesson', $task->lesson_id) }}" class="btn {{ $task->isCompletedByUser($user->id) ? 'btn-outline-success' : 'btn-outline-primary' }} w-100 mt-auto btn-sm" style="font-weight:600;">
                {{ $task->isCompletedByUser($user->id) ? 'مراجعة الدرس' : 'الذهاب للدرس ←' }}
            </a>
        </div>
    </div>
    @empty
    <div class="col-12 text-center py-5">
        <div style="font-size:3rem;color:var(--muted);margin-bottom:1rem;"><i class="fas fa-search"></i></div>
        <h5 style="color:var(--muted);">لم يتم العثور على مهام تطابق بحثك.</h5>
    </div>
    @endforelse
</div>

<div class="mt-4">
    {{ $tasks->links() }}
</div>
@endsection
