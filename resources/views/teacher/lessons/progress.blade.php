@extends('layouts.app')
@section('title', 'تقدم الدرس')
@section('page-title', $lesson->title . ' – تقدم الطلاب')

@section('content')
<a href="{{ route('teacher.lessons') }}" style="font-size:.85rem;color:var(--accent);text-decoration:none;font-weight:600;">← العودة إلى دروسي</a>

<div class="row g-4 mt-2">
    {{-- Task completion stats --}}
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header py-3 px-4">
                <h6 class="mb-0 fw-bold">معدلات إنجاز المهام</h6>
            </div>
            <div class="card-body p-4">
                @foreach($tasks as $task)
                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <div style="font-size:.85rem;font-weight:600;flex:1;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;color:var(--text);">
                            @if($task->type==='video')🎥@elseif($task->type==='pdf')📄@elseif($task->type==='link')🔗@else❓@endif
                            {{ $task->title }}
                        </div>
                        <span style="font-size:.75rem;font-weight:700;color:var(--accent);margin-left:.5rem;">{{ $task->completed_count }}</span>
                    </div>
                    <div class="progress" style="height:6px;">
                        @php $pct = $students->count() > 0 ? round($task->completed_count / $students->count() * 100) : 0 @endphp
                        <div class="progress-bar" style="width:{{ $pct }}%;"></div>
                    </div>
                    <div style="font-size:.7rem;color:var(--muted);margin-top:.25rem;">{{ $pct }}% من الطلاب المنجزين</div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Per-student progress table --}}
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header py-3 px-4">
                <h6 class="mb-0 fw-bold">تقدم الطلاب ({{ $students->count() }} طلاب)</h6>
            </div>
            <div class="card-body p-0">
                <table class="table mb-0" style="font-size:.8rem;">
                    <thead style="background:var(--bg2);">
                        <tr>
                            <th style="padding:.75rem 1rem;border-bottom:1px solid var(--border);">الطالب</th>
                            @foreach($tasks as $task)
                            <th style="padding:.75rem .5rem;border-bottom:1px solid var(--border);text-align:center;" title="{{ $task->title }}">
                                @if($task->type==='video')🎥@elseif($task->type==='pdf')📄@elseif($task->type==='link')🔗@else❓@endif
                            </th>
                            @endforeach
                            <th style="padding:.75rem 1rem;border-bottom:1px solid var(--border);text-align:center;">الإجمالي</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($students as $student)
                        @php
                            $studentProgress = $student->taskProgress->keyBy('task_id');
                            $completedCount = $student->taskProgress->where('status','completed')->count();
                        @endphp
                        <tr>
                            <td style="padding:.6rem 1rem;border-bottom:1px solid var(--border);">
                                <div style="font-weight:600;color:var(--text);">{{ $student->name }}</div>
                            </td>
                            @foreach($tasks as $task)
                            <td style="padding:.6rem .5rem;border-bottom:1px solid var(--border);text-align:center;">
                                @if(isset($studentProgress[$task->id]) && $studentProgress[$task->id]->status === 'completed')
                                    <span style="color:var(--teal);font-size:.9rem;">✓</span>
                                @else
                                    <span style="color:var(--border);font-size:.9rem;">○</span>
                                @endif
                            </td>
                            @endforeach
                            <td style="padding:.6rem 1rem;border-bottom:1px solid var(--border);text-align:center;">
                                <span style="font-weight:700;color:{{ $completedCount === $tasks->count() ? 'var(--teal)' : 'var(--muted)' }};">
                                    {{ $completedCount }}/{{ $tasks->count() }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="{{ $tasks->count() + 2 }}" class="text-center py-4" style="color:var(--muted);">لم يبدأ أي طالب هذا الدرس بعد.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    {{-- Submissions Table --}}
    <div class="col-12 mt-5">
        <div class="card">
            <div class="card-header py-3 px-4">
                <h6 class="mb-0 fw-bold">تسليمات الطلاب</h6>
            </div>
            <div class="card-body p-0">
                <table class="table mb-0" style="font-size:.85rem;">
                    <thead style="background:var(--bg2);">
                        <tr>
                            <th style="padding:.75rem 1rem;">الطالب</th>
                            <th>المهمة</th>
                            <th>المحتوى</th>
                            <th>الحالة / الدرجة</th>
                            <th style="text-align:left;padding-left:1rem;">الإجراء</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($submissions as $sub)
                        <tr>
                            <td style="padding:.75rem 1rem;font-weight:600;color:var(--text);">{{ $sub->user->name }}</td>
                            <td style="color:var(--text);">{{ $sub->task->title }}</td>
                            <td>
                                @if($sub->file_path)
                                    <a href="{{ $sub->file_path }}" target="_blank" class="badge bg-primary text-decoration-none"><i class="fas fa-paperclip"></i> عرض الملف</a>
                                @endif
                                <div style="color:var(--muted);font-size:.8rem;max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;" title="{{ $sub->content }}">{{ $sub->content }}</div>
                            </td>
                            <td>
                                @if($sub->status === 'graded')
                                    <span class="badge" style="background:rgba(0,196,180,0.15);color:var(--teal);border:1px solid var(--border);">مقَيَّم: {{ $sub->score }}/100</span>
                                @else
                                    <span class="badge" style="background:rgba(240,165,0,0.15);color:var(--accent);border:1px solid var(--border);">قيد المراجعة</span>
                                @endif
                            </td>
                            <td style="text-align:left;padding-left:1rem;">
                                <!-- Modal Trigger for Grading -->
                                <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#gradeModal{{ $sub->id }}">
                                    @if($sub->status === 'graded') تعديل الدرجة @else تقييم @endif
                                </button>
                                
                                <!-- Grading Modal -->
                                <div class="modal fade" id="gradeModal{{ $sub->id }}" tabindex="-1" style="text-align:right;">
                                    <div class="modal-dialog">
                                        <div class="modal-content" style="background:var(--card);border:1px solid var(--border);color:var(--text);">
                                            <form action="{{ route('teacher.submissions.grade', $sub) }}" method="POST">
                                                @csrf
                                                <div class="modal-header" style="border-bottom:1px solid var(--border);">
                                                    <h5 class="modal-title">تقييم تسليم: {{ $sub->user->name }}</h5>
                                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label class="form-label" style="font-weight:600;color:var(--muted);">الدرجة (0-100)</label>
                                                        <input type="number" name="score" class="form-control" min="0" max="100" value="{{ $sub->score ?? '' }}" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label" style="font-weight:600;color:var(--muted);">ملاحظات / تعليقات</label>
                                                        <textarea name="feedback" class="form-control" rows="3">{{ $sub->feedback }}</textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer d-flex justify-content-between" style="border-top:1px solid var(--border);">
                                                    <div style="font-size:.8rem;color:var(--muted);">الدرجة >= 60 تعتبر المهمة منجزة وتمنح النقاط.</div>
                                                    <button type="submit" class="btn btn-primary">حفظ الدرجة</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center py-4" style="color:var(--muted);">لا توجد تسليمات بعد.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
