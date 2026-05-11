@extends('layouts.app')
@section('title', 'إضافة مهمة')
@section('page-title', 'إضافة مهمة لـ: ' . $lesson->title)

@push('styles')
<style>
.question-block { background:var(--bg2); border:1px solid var(--border); border-radius:12px; padding:1.25rem; margin-bottom:1rem; }
.answer-row { display:flex; align-items:center; gap:.75rem; margin-bottom:.5rem; }
.answer-row input[type=text] { flex:1; }
</style>
@endpush

@section('content')
@if(session('success'))
<div class="alert alert-success mb-4" style="border-radius:10px;">
    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
    <a href="{{ route('student.lesson', $lesson) }}" target="_blank" style="margin-left:.5rem;font-weight:600;">معاينة الدرس ↗</a>
</div>
@endif

<div class="row">
    <div class="col-lg-8">
        <div class="card p-4 mb-4">
            <h6 class="fw-bold mb-4">إضافة مهمة جديدة</h6>
            <form method="POST" action="{{ route('teacher.tasks.store', $lesson) }}" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-bold">عنوان المهمة</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">الوصف (اختياري)</label>
                    <textarea name="description" class="form-control" rows="2">{{ old('description') }}</textarea>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label fw-bold">نوع المهمة</label>
                        <select name="type" id="taskType" class="form-select" onchange="showTypeFields(this.value)" required>
                            <option value="">اختر...</option>
                            <option value="video">🎥 فيديو</option>
                            <option value="pdf">📄 ملف PDF</option>
                            <option value="link">🔗 رابط</option>
                            <option value="quiz">❓ اختبار</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">الترتيب</label>
                        <input type="number" name="order_number" class="form-control" value="{{ old('order_number', $lesson->tasks->count() + 1) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">النقاط</label>
                        <input type="number" name="points" class="form-control" value="{{ old('points', 10) }}" min="1">
                    </div>
                </div>

                <div id="field-url" style="display:none;" class="mb-3">
                    <label class="form-label fw-bold">رابط المهمة</label>
                    <input type="text" name="content_url" class="form-control" placeholder="https://...">
                </div>

                <div id="field-video" style="display:none;" class="mb-3">
                    <label class="form-label fw-bold">فيديو (رفع أو رابط)</label>
                    <input type="file" name="video_file" class="form-control mb-2" accept="video/*">
                    <input type="text" name="content_video" class="form-control" placeholder="أو ألصق الرابط...">
                </div>

                <div id="field-pdf" style="display:none;" class="mb-3">
                    <label class="form-label fw-bold">ملف PDF (رفع أو رابط)</label>
                    <input type="file" name="pdf_file" class="form-control mb-2" accept=".pdf">
                    <input type="text" name="content" class="form-control" placeholder="أو ألصق الرابط...">
                </div>

                <div id="field-quiz" style="display:none;">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <label class="form-label fw-bold mb-0">الأسئلة</label>
                        <button type="button" class="btn btn-outline-primary btn-sm" style="border-radius:8px;" onclick="addQuestion()">+ إضافة سؤال</button>
                    </div>
                    <div id="questionsContainer"></div>
                </div>

                <button type="submit" class="btn btn-primary mt-3" style="border-radius:8px;">حفظ المهمة</button>
            </form>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card p-3" style="position:sticky;top:80px;">
            <h6 class="fw-bold mb-3">مهام هذا الدرس</h6>
            @forelse($lesson->tasks as $t)
            <div class="d-flex align-items-center gap-2 mb-2 p-2 rounded" style="background:var(--bg2); border:1px solid var(--border);">
                <span>@if($t->type==='video')🎥@elseif($t->type==='pdf')📄@elseif($t->type==='link')🔗@else❓@endif</span>
                <span style="font-size:.8rem;font-weight:500;flex:1;color:var(--text);">{{ $t->title }}</span>
                <span style="font-size:.7rem;color:var(--muted);">+{{ $t->points }} نقطة</span>
            </div>
            @empty
            <p style="font-size:.8rem;color:var(--muted);">لا توجد مهام بعد.</p>
            @endforelse
            <div class="mt-3 pt-3" style="border-top:1px solid var(--border);">
                <a href="{{ route('student.lesson', $lesson) }}" target="_blank" style="font-size:.8rem;color:var(--accent);font-weight:600;text-decoration:none;">
                    👁️ معاينة كطالب ↗
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let qIndex = 0;
function showTypeFields(type) {
    ['url','pdf','quiz','video'].forEach(f => {
        const el = document.getElementById('field-'+f);
        if(el) el.style.display='none';
    });
    
    if (type==='video') {
        document.getElementById('field-video').style.display='block';
    } else if (type==='link') {
        document.getElementById('field-url').style.display='block';
    } else if (type==='pdf') {
        document.getElementById('field-pdf').style.display='block';
    } else if (type==='quiz') {
        document.getElementById('field-quiz').style.display='block';
        if(qIndex===0) addQuestion();
    }
}
function addQuestion() {
    const qi = qIndex++;
    document.getElementById('questionsContainer').insertAdjacentHTML('beforeend', `
        <div class="question-block" id="qb${qi}">
            <div class="d-flex justify-content-between mb-2">
                <label class="fw-bold mb-0" style="font-size:.85rem;color:var(--text);">سؤال ${qi+1}</label>
                <button type="button" onclick="document.getElementById('qb${qi}').remove()" style="background:none;border:none;color:var(--danger);cursor:pointer;font-size:.8rem;">✕</button>
            </div>
            <input type="text" name="questions[${qi}][text]" class="form-control form-control-sm mb-3" placeholder="سؤالك..." required>
            ${[0,1,2,3].map(ai=>`
            <div class="answer-row">
                <input type="text" name="questions[${qi}][answers][${ai}][text]" class="form-control form-control-sm" placeholder="الإجابة ${ai+1}">
                <label style="display:flex;align-items:center;gap:.35rem;font-size:.8rem;white-space:nowrap;color:var(--text);">
                    <input type="radio" name="questions[${qi}][answers][${ai}][correct]" value="1" style="accent-color:var(--accent);">صحيحة
                </label>
            </div>`).join('')}
        </div>`);
}
</script>
@endpush
