@extends('layouts.app')
@section('title', 'Create Task')
@section('page-title', 'Add Task to: ' . $lesson->title)

@push('styles')
<style>
.question-block {
    background: #F8FAFC; border: 1px solid #E2E8F0;
    border-radius: 12px; padding: 1.25rem; margin-bottom: 1rem;
}
.answer-row { display: flex; align-items: center; gap: .75rem; margin-bottom: .5rem; }
.answer-row input[type=text] { flex: 1; }
.answer-row .form-check { margin: 0; white-space: nowrap; }
</style>
@endpush

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card p-4">
            <form method="POST" action="{{ route('admin.tasks.store', $lesson) }}" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-bold">Task Title</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Description</label>
                    <textarea name="description" class="form-control" rows="2">{{ old('description') }}</textarea>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Task Type</label>
                        <select name="type" id="taskType" class="form-select" onchange="showTypeFields(this.value)" required>
                            <option value="">Select type…</option>
                            <option value="video" {{ old('type')=='video'?'selected':'' }}>🎥 Video</option>
                            <option value="pdf"   {{ old('type')=='pdf'?'selected':'' }}>📄 PDF</option>
                            <option value="link"  {{ old('type')=='link'?'selected':'' }}>🔗 Link</option>
                            <option value="quiz"  {{ old('type')=='quiz'?'selected':'' }}>❓ Quiz</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Order #</label>
                        <input type="number" name="order_number" class="form-control" value="{{ old('order_number', 1) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Points</label>
                        <input type="number" name="points" class="form-control" value="{{ old('points', 10) }}" min="1">
                    </div>
                </div>

                {{-- Video / Link URL field --}}
                <div id="field-url" style="display:none;" class="mb-3">
                    <label class="form-label fw-bold">URL <span id="urlHint" style="color:#94A3B8;font-weight:400;font-size:.8rem;"></span></label>
                    <input type="text" name="content" id="contentUrl" class="form-control" value="{{ old('content') }}" placeholder="https://...">
                    <div class="form-text" id="urlHelp"></div>
                </div>

                {{-- PDF Upload field --}}
                <div id="field-pdf" style="display:none;" class="mb-3">
                    <label class="form-label fw-bold">PDF File or URL</label>
                    <input type="file" name="pdf_file" class="form-control mb-2" accept=".pdf">
                    <span style="font-size:.8rem;color:#94A3B8;">— or paste a URL —</span>
                    <input type="text" name="content" class="form-control mt-2" value="{{ old('content') }}" placeholder="https://example.com/file.pdf">
                </div>

                {{-- Quiz builder --}}
                <div id="field-quiz" style="display:none;">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <label class="form-label fw-bold mb-0">Quiz Questions</label>
                        <button type="button" class="btn btn-outline-primary btn-sm" style="border-radius:8px;" onclick="addQuestion()">
                            + Add Question
                        </button>
                    </div>
                    <div id="questionsContainer"></div>
                </div>

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-primary" style="border-radius:8px;">Save Task</button>
                    <a href="{{ route('admin.tasks', $lesson) }}" class="btn btn-outline-secondary" style="border-radius:8px;">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let qIndex = 0;

function showTypeFields(type) {
    document.getElementById('field-url').style.display  = 'none';
    document.getElementById('field-pdf').style.display  = 'none';
    document.getElementById('field-quiz').style.display = 'none';

    if (type === 'video') {
        document.getElementById('field-url').style.display = 'block';
        document.getElementById('urlHint').textContent = '(YouTube embed URL)';
        document.getElementById('urlHelp').textContent = 'Use the embed URL: https://www.youtube.com/embed/VIDEO_ID';
        document.getElementById('contentUrl').placeholder = 'https://www.youtube.com/embed/...';
    } else if (type === 'link') {
        document.getElementById('field-url').style.display = 'block';
        document.getElementById('urlHint').textContent = '(external resource URL)';
        document.getElementById('urlHelp').textContent = '';
        document.getElementById('contentUrl').placeholder = 'https://...';
    } else if (type === 'pdf') {
        document.getElementById('field-pdf').style.display = 'block';
    } else if (type === 'quiz') {
        document.getElementById('field-quiz').style.display = 'block';
        if (qIndex === 0) addQuestion();
    }
}

function addQuestion() {
    const container = document.getElementById('questionsContainer');
    const qi = qIndex++;
    const block = document.createElement('div');
    block.className = 'question-block';
    block.id = 'qblock' + qi;
    block.innerHTML = `
        <div class="d-flex align-items-center justify-content-between mb-2">
            <label class="form-label fw-bold mb-0">Question ${qi + 1}</label>
            <button type="button" onclick="removeQuestion(${qi})" style="background:none;border:none;color:#DC2626;font-size:.8rem;cursor:pointer;">✕ Remove</button>
        </div>
        <input type="text" name="questions[${qi}][text]" class="form-control mb-3" placeholder="Enter your question…" required>
        <div style="font-size:.8rem;font-weight:600;color:#64748B;margin-bottom:.5rem;">Answer Choices <span style="font-weight:400;">(check the correct one)</span></div>
        <div id="answers${qi}">
            ${[0,1,2,3].map(ai => answerRow(qi, ai)).join('')}
        </div>
        <button type="button" onclick="addAnswer(${qi})" style="background:none;border:1px dashed #CBD5E1;border-radius:6px;padding:.3rem .75rem;color:#64748B;font-size:.8rem;cursor:pointer;margin-top:.25rem;">+ Add Answer</button>
    `;
    container.appendChild(block);
}

function answerRow(qi, ai) {
    return `<div class="answer-row" id="ar${qi}_${ai}">
        <input type="text" name="questions[${qi}][answers][${ai}][text]" class="form-control form-control-sm" placeholder="Answer ${ai + 1}…">
        <div class="form-check">
            <input type="radio" name="questions[${qi}][correct_answer]" value="${ai}" class="form-check-input" style="accent-color:#4F46E5;" ${ai === 0 ? 'checked' : ''}>
            <label class="form-check-label" style="font-size:.8rem;color:#64748B;">Correct</label>
        </div>
    </div>`;
}

let answerCounts = {};
function addAnswer(qi) {
    answerCounts[qi] = (answerCounts[qi] || 4);
    const ai = answerCounts[qi]++;
    const container = document.getElementById('answers' + qi);
    container.insertAdjacentHTML('beforeend', answerRow(qi, ai));
}

function removeQuestion(qi) {
    document.getElementById('qblock' + qi)?.remove();
}

// Init if old value
const savedType = document.getElementById('taskType').value;
if (savedType) showTypeFields(savedType);
</script>
@endpush
