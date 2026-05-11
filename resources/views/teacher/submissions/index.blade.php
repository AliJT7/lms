@extends('layouts.app')
@section('title', 'إدارة التسليمات')
@section('page-title', 'إدارة تسليمات الطلاب')

@section('content')
<div class="card border-0 shadow-lg" style="background: var(--card); border-radius: 28px; overflow: hidden;">
    <div class="card-header border-0 py-4 px-4 d-flex align-items-center justify-content-between" style="background: rgba(255,255,255,0.02);">
        <h5 class="mb-0 fw-900 text-white">
            <i class="fas fa-inbox text-accent me-2"></i> إدارة تسليمات الطلاب
        </h5>
        <div class="d-flex gap-2">
            <span class="px-3 py-2 rounded-pill fw-800 text-accent" style="background: rgba(240,165,0,0.1); font-size: 0.75rem; border: 1px solid rgba(240,165,0,0.2);">
                إجمالي: {{ $submissions->total() }}
            </span>
        </div>
    </div>
    
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" style="background: transparent;">
            <thead>
                <tr style="background: rgba(255,255,255,0.01);">
                    <th class="ps-4 border-0 text-muted small fw-800 text-uppercase py-3">الطالب</th>
                    <th class="border-0 text-muted small fw-800 text-uppercase py-3">المهمة / الدرس</th>
                    <th class="border-0 text-muted small fw-800 text-uppercase py-3">التاريخ</th>
                    <th class="border-0 text-muted small fw-800 text-uppercase py-3">الحالة</th>
                    <th class="border-0 text-muted small fw-800 text-uppercase py-3">الدرجة</th>
                    <th class="pe-4 border-0 text-center text-muted small fw-800 text-uppercase py-3">إجراءات</th>
                </tr>
            </thead>
            <tbody>
                @forelse($submissions as $submission)
                <tr class="transition-all" style="border-bottom: 1px solid var(--border);">
                    <td class="ps-4 py-3">
                        <div class="d-flex align-items-center gap-3">
                            <div style="width: 42px; height: 42px; border-radius: 12px; background: var(--bg3); display: flex; align-items: center; justify-content: center; font-weight: 800; color: var(--accent); border: 1px solid var(--border);">
                                {{ strtoupper(substr($submission->user->name, 0, 1)) }}
                            </div>
                            <div>
                                <div class="fw-800 text-white" style="font-size: 0.9rem;">{{ $submission->user->name }}</div>
                                <div style="font-size: 0.75rem; color: var(--muted); font-weight: 600;">{{ $submission->user->email }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="py-3">
                        <div class="fw-700 text-white" style="font-size: 0.85rem;">{{ $submission->task->title }}</div>
                        <div style="font-size: 0.75rem; color: var(--muted); font-weight: 600;">
                            <i class="fas fa-book-open me-1"></i> {{ $submission->task->lesson->title }} 
                            <span class="mx-1">·</span>
                            <span class="text-accent">{{ $submission->task->lesson->subject->name }}</span>
                        </div>
                    </td>
                    <td class="py-3" style="font-size: 0.8rem; color: var(--muted); font-weight: 600;">
                        {{ $submission->created_at->diffForHumans() }}
                    </td>
                    <td class="py-3">
                        @if($submission->status === 'graded')
                            <span class="badge rounded-pill px-3 py-2" style="background: rgba(0,196,180,0.1); color: var(--teal); font-weight: 800; font-size: 0.65rem;">تم التقييم</span>
                        @else
                            <span class="badge rounded-pill px-3 py-2" style="background: rgba(240,165,0,0.1); color: var(--accent); font-weight: 800; font-size: 0.65rem;">قيد المراجعة</span>
                        @endif
                    </td>
                    <td class="py-3">
                        @if($submission->status === 'graded')
                            <span class="fw-900 text-purple" style="font-size: 1rem;">{{ $submission->score }}%</span>
                        @else
                            <span class="text-muted" style="font-size: 0.85rem; font-weight: 800;">--</span>
                        @endif
                    </td>
                    <td class="pe-4 text-center py-3">
                        <button class="btn btn-primary btn-sm px-4 rounded-xl shadow-lg border-0" style="font-weight: 800; font-size: 0.75rem;" data-bs-toggle="modal" data-bs-target="#gradeModal{{ $submission->id }}">
                            <i class="fas fa-edit me-1"></i> تقييم
                        </button>
                        
                        <!-- Grading Modal -->
                        <div class="modal fade" id="gradeModal{{ $submission->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-lg text-start">
                                <div class="modal-content border-0 shadow-2xl" style="background: var(--bg2); border-radius: 28px; overflow: hidden;">
                                    <div class="modal-header border-0 p-4" style="background: rgba(255,255,255,0.02);">
                                        <h5 class="modal-title fw-900 text-white" id="exampleModalLabel">تقييم تسليم: {{ $submission->user->name }}</h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form action="{{ route('teacher.submissions.grade', $submission) }}" method="POST">
                                        @csrf
                                        <div class="modal-body p-4 p-md-5">
                                            <div class="row g-4">
                                                <div class="col-md-7">
                                                    <h6 class="fw-800 text-white mb-3 d-flex align-items-center gap-2">
                                                        <i class="fas fa-align-right text-accent"></i> محتوى الحل
                                                    </h6>
                                                    <div class="p-4 rounded-xl border mb-4" style="background: var(--bg3); border-color: var(--border); min-height: 150px; font-size: 0.95rem; line-height: 1.7; color: var(--text);">
                                                        {!! nl2br(e($submission->content ?: 'لا يوجد محتوى نصي.')) !!}
                                                    </div>
                                                    
                                                    @if($submission->file_path)
                                                    <h6 class="fw-800 text-white mb-3 d-flex align-items-center gap-2">
                                                        <i class="fas fa-paperclip text-accent"></i> الملف المرفق
                                                    </h6>
                                                    <a href="{{ $submission->file_path }}" target="_blank" class="d-flex align-items-center gap-3 p-3 rounded-xl border text-decoration-none transition-all hover-translate" style="background: var(--card); border-color: var(--border);">
                                                        <i class="fas fa-file-pdf text-danger fs-1"></i>
                                                        <div style="flex: 1;">
                                                            <div style="font-weight: 800; color: #fff; font-size: 0.9rem;">فتح الملف المرفق</div>
                                                            <div style="font-size: 0.75rem; color: var(--muted); font-weight: 600;">سيتم الفتح في نافذة جديدة</div>
                                                        </div>
                                                        <i class="fas fa-external-link-alt text-muted"></i>
                                                    </a>
                                                    @endif
                                                </div>
                                                
                                                <div class="col-md-5">
                                                    <div class="p-4 rounded-xl" style="background: var(--bg3); border: 1px solid var(--border);">
                                                        <h6 class="fw-800 text-white mb-4 d-flex align-items-center gap-2">
                                                            <i class="fas fa-star text-accent"></i> وضع الدرجة
                                                        </h6>
                                                        <div class="mb-4">
                                                            <label class="form-label fw-800 text-muted small mb-2">الدرجة النهائية (من 100)</label>
                                                            <input type="number" name="score" class="form-control form-control-lg border-0 shadow-lg" style="background: var(--bg2); border-radius: 14px; color: #fff; font-weight: 900;" min="0" max="100" value="{{ $submission->score ?? '' }}" required>
                                                        </div>
                                                        <div class="mb-4">
                                                            <label class="form-label fw-800 text-muted small mb-2">التغذية الراجعة</label>
                                                            <textarea name="feedback" class="form-control border-0 shadow-lg" rows="5" style="background: var(--bg2); border-radius: 14px; color: #fff; resize: none; font-size: 0.85rem;" placeholder="اكتب ملاحظاتك للطالب هنا...">{{ $submission->feedback }}</textarea>
                                                        </div>
                                                        <button type="submit" class="btn btn-primary w-100 py-3 mt-2 rounded-xl" style="font-weight: 900; box-shadow: 0 10px 20px rgba(240,165,0,0.2);">حفظ التقييم</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-5">
                        <div class="py-5" style="opacity: 0.3;">
                            <i class="fas fa-inbox display-1 mb-4 d-block"></i>
                            <h5 class="fw-800">لا توجد تسليمات متاحة حالياً</h5>
                            <p class="small">عندما يقوم الطلاب بتسليم مهامهم، ستظهر هنا.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($submissions->hasPages())
    <div class="card-footer py-4 px-4 border-0" style="background: rgba(255,255,255,0.01);">
        {{ $submissions->links() }}
    </div>
    @endif
</div>

<style>
.fw-900 { font-weight: 900; }
.fw-800 { font-weight: 800; }
.shadow-2xl { box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5); }
.hover-translate:hover { transform: translateY(-3px); border-color: var(--accent) !important; }
</style>
@endsection
