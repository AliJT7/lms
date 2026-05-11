@extends('layouts.app')
@section('title', 'الدرس')
@section('page-title', '{{ $lesson->title ?? "الدرس" }}')

@section('content')
<div class="container-fluid px-0">
    {{-- Top Header Section --}}
    <div class="d-flex align-items-center justify-content-between mb-5">
        <div class="d-flex align-items-center gap-4 flex-grow-1">
            <a href="{{ route('student.lessons', $lesson->subject) }}" class="d-flex align-items-center justify-content-center transition-all hover-translate" style="width: 48px; height: 48px; border-radius: 16px; background: rgba(255,255,255,0.03); color: var(--accent); border: 1px solid rgba(255,255,255,0.05); text-decoration: none;">
                <i class="fas fa-arrow-right"></i>
            </a>
            <div class="flex-grow-1">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <h4 class="fw-900 text-white mb-0">{{ $lesson->title }}</h4>
                    <span id="progressLabel" class="fw-800 text-accent" style="font-size: 0.85rem;">{{ $progress }}% مكتمل</span>
                </div>
                <div class="progress" style="height: 10px; border-radius: 10px; background: rgba(255,255,255,0.03); overflow: hidden;">
                    <div class="progress-bar transition-all" id="mainProgressBar" style="width:{{ $progress }}%; background: linear-gradient(90deg, var(--accent), var(--accent2)); box-shadow: 0 0 20px rgba(240,165,0,0.3);"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- Task Sidebar --}}
        <div class="col-lg-3">
            <div class="card border-0 shadow-lg p-3" style="background: var(--card); border-radius: 28px; position: sticky; top: 100px;">
                <div class="px-3 py-2 mb-3">
                    <span class="text-muted fw-800 small text-uppercase" style="letter-spacing: 1.5px;">المهام التعليمية</span>
                </div>
                
                <div class="d-flex flex-column gap-2" id="taskNavigation">
                    @foreach($tasks as $index => $task)
                    <button class="task-nav-btn {{ $index === 0 ? 'active-task' : '' }} {{ $task->is_completed ? 'done' : '' }} border-0 transition-all d-flex align-items-center gap-3 p-3 text-start"
                            onclick="switchTask({{ $index }}, this)"
                            id="navBtn{{ $index }}"
                            style="border-radius: 18px; background: {{ $index === 0 ? 'rgba(240,165,0,0.1)' : 'transparent' }};">
                        <div class="task-check {{ $task->is_completed ? 'checked' : '' }} flex-shrink-0" id="check{{ $task->id }}"
                             style="width: 24px; height: 24px; border-radius: 50%; border: 2px solid {{ $task->is_completed ? 'var(--teal)' : 'rgba(255,255,255,0.1)' }}; background: {{ $task->is_completed ? 'var(--teal)' : 'transparent' }}; display: flex; align-items: center; justify-content: center; font-size: 0.7rem; color: #fff;">
                            @if($task->is_completed) <i class="fas fa-check"></i> @endif
                        </div>
                        <div style="flex: 1; min-width: 0;">
                            <div class="fw-800 text-white truncate-text" style="font-size: 0.85rem;">{{ $task->title }}</div>
                            <div class="text-muted fw-700 mt-1" style="font-size: 0.65rem;">
                                @if($task->type==='video') <i class="fas fa-play-circle me-1 text-accent"></i> فيديو
                                @elseif($task->type==='pdf') <i class="fas fa-file-pdf me-1 text-danger"></i> مستند
                                @elseif($task->type==='link') <i class="fas fa-link me-1 text-teal"></i> رابط
                                @else <i class="fas fa-question-circle me-1 text-purple"></i> اختبار @endif
                            </div>
                        </div>
                    </button>
                    @endforeach
                </div>

                @if($isCompleted)
                <div class="mt-4 p-4 text-center rounded-xl" style="background: rgba(0,196,180,0.05); border: 1px dashed rgba(0,196,180,0.2);">
                    <div style="font-size: 2.5rem; margin-bottom: 0.5rem; filter: drop-shadow(0 0 10px rgba(0,196,180,0.4));">🏆</div>
                    <div class="fw-900 text-teal" style="font-size: 0.9rem;">أحسنت! الدرس مكتمل</div>
                </div>
                @endif
            </div>
        </div>

        {{-- Main Task Content --}}
        <div class="col-lg-9">
            @foreach($tasks as $index => $task)
            @php $submission = $task->submissions()->where('user_id', auth()->id())->first(); @endphp
            <div class="task-panel {{ $index === 0 ? 'active' : '' }}" id="panel{{ $index }}">
                <div class="card border-0 shadow-2xl" style="background: var(--card); border-radius: 32px; overflow: hidden;">
                    <div class="card-header border-0 py-4 px-4 d-flex align-items-center justify-content-between" style="background: rgba(255,255,255,0.02);">
                        <div class="d-flex align-items-center gap-3">
                            <div class="px-3 py-1 rounded-pill" style="background: rgba(240,165,0,0.1); color: var(--accent); font-weight: 800; font-size: 0.7rem;">
                                @if($task->type==='video') 🎥 فيديو @elseif($task->type==='pdf') 📄 مستند @elseif($task->type==='link') 🔗 رابط @else ❓ اختبار @endif
                            </div>
                            <h5 class="mb-0 fw-900 text-white">{{ $task->title }}</h5>
                        </div>
                        <div class="px-3 py-2 rounded-pill fw-900" style="background: rgba(240,165,0,0.1); color: var(--accent); font-size: 0.8rem;">
                            +{{ $task->points }} نقطة
                        </div>
                    </div>

                    <div class="card-body p-4 p-md-5">
                        @if($task->description)
                            <div class="p-4 rounded-xl mb-5" style="background: rgba(255,255,255,0.02); border-right: 4px solid var(--accent); font-size: 0.95rem; line-height: 1.8; color: var(--muted); font-weight: 600;">
                                {{ $task->description }}
                            </div>
                        @endif

                        {{-- TYPE: VIDEO --}}
                        @if($task->type === 'video')
                            <div class="text-center p-5 rounded-3xl border mb-5 transition-all hover-glow" style="background: var(--bg3); border-color: var(--border);">
                                <div style="font-size: 4rem; margin-bottom: 2rem;">📺</div>
                                <h4 class="fw-900 text-white mb-3">مشاهدة محتوى الفيديو</h4>
                                <p class="text-muted fw-600 mb-5 mx-auto" style="max-width: 450px;">سيتم فتح الفيديو في نافذة جديدة. تأكد من المشاهدة كاملة للحصول على النقاط.</p>
                                <a href="{{ $task->content }}" target="_blank" class="btn btn-primary px-5 py-3 rounded-xl fw-900" 
                                   onclick="@if(!$task->is_completed) setTimeout(() => markComplete({{ $task->id }}, {{ $index }}, null), 1500) @endif">
                                    <i class="fas fa-play me-2"></i> البدء في المشاهدة الآن
                                </a>
                            </div>
                            @if(!$task->is_completed)
                                <button class="btn btn-outline-primary w-100 py-3 rounded-xl fw-900 transition-all mark-btn" onclick="markComplete({{ $task->id }}, {{ $index }}, this)">
                                    <i class="fas fa-check-circle me-2"></i> تحديد كمشاهد
                                </button>
                            @else
                                <div class="w-100 py-3 rounded-xl fw-900 text-center text-teal" style="background: rgba(0,196,180,0.05); border: 1px solid rgba(0,196,180,0.2);">
                                    <i class="fas fa-check-double me-2"></i> تم إنجاز المهمة بنجاح
                                </div>
                            @endif

                        {{-- TYPE: PDF --}}
                        @elseif($task->type === 'pdf')
                            <div class="rounded-3xl border overflow-hidden mb-5" style="background: var(--bg3); border-color: var(--border);">
                                <iframe src="{{ $task->content }}" style="width:100%; height:600px; border:0;" type="application/pdf"></iframe>
                            </div>
                            @if(!$task->is_completed)
                                <button class="btn btn-outline-primary w-100 py-3 rounded-xl fw-900 transition-all mark-btn" onclick="markComplete({{ $task->id }}, {{ $index }}, this)">
                                    <i class="fas fa-check-circle me-2"></i> تأكيد القراءة والإنجاز
                                </button>
                            @else
                                <div class="w-100 py-3 rounded-xl fw-900 text-center text-teal" style="background: rgba(0,196,180,0.05); border: 1px solid rgba(0,196,180,0.2);">
                                    <i class="fas fa-check-double me-2"></i> تم إنجاز المهمة بنجاح
                                </div>
                            @endif

                        {{-- TYPE: LINK --}}
                        @elseif($task->type === 'link')
                            <div class="text-center p-5 rounded-3xl border mb-5 transition-all hover-glow" style="background: var(--bg3); border-color: var(--border);">
                                <div style="font-size: 4rem; margin-bottom: 2rem;">🌐</div>
                                <h4 class="fw-900 text-white mb-3">مورد خارجي</h4>
                                <p class="text-muted fw-600 mb-5 mx-auto" style="max-width: 450px;">يتوفر محتوى إضافي مهم في الرابط التالي. يرجى المتابعة والاطلاع عليه.</p>
                                <a href="{{ $task->content }}" target="_blank" class="btn btn-primary px-5 py-3 rounded-xl fw-900" 
                                   onclick="@if(!$task->is_completed) setTimeout(() => markComplete({{ $task->id }}, {{ $index }}, null), 1500) @endif">
                                    <i class="fas fa-external-link-alt me-2"></i> زيارة الرابط
                                </a>
                            </div>
                            @if(!$task->is_completed)
                                <button class="btn btn-outline-primary w-100 py-3 rounded-xl fw-900 transition-all mark-btn" onclick="markComplete({{ $task->id }}, {{ $index }}, this)">
                                    <i class="fas fa-check-circle me-2"></i> تحديد كمكتمل
                                </button>
                            @else
                                <div class="w-100 py-3 rounded-xl fw-900 text-center text-teal" style="background: rgba(0,196,180,0.05); border: 1px solid rgba(0,196,180,0.2);">
                                    <i class="fas fa-check-double me-2"></i> تم إنجاز المهمة بنجاح
                                </div>
                            @endif
                        @endif

                        {{-- SUBMISSION SECTION --}}
                        @if($task->type !== 'quiz')
                            <div class="mt-5 pt-5 border-top border-white-50" style="--bs-border-opacity: 0.05;">
                                <div class="d-flex align-items-center justify-content-between mb-4">
                                    <h5 class="fw-900 text-white mb-0">تسليم الإجابة</h5>
                                    @if($submission)
                                        <span class="badge rounded-pill px-3 py-2 fw-800" style="background: {{ $submission->status === 'graded' ? 'rgba(0,196,180,0.1)' : 'rgba(240,165,0,0.1)' }}; color: {{ $submission->status === 'graded' ? 'var(--teal)' : 'var(--accent)' }};">
                                            {{ $submission->status === 'graded' ? 'تم التقييم' : 'قيد المراجعة' }}
                                        </span>
                                    @endif
                                </div>

                                @if($submission)
                                    <div class="p-4 rounded-3xl" style="background: rgba(255,255,255,0.02); border: 1px solid var(--border);">
                                        <div class="mb-4">
                                            <label class="text-muted fw-800 small text-uppercase mb-2">محتوى إجابتك</label>
                                            <div class="p-4 rounded-xl" style="background: var(--bg3); color: var(--text); line-height: 1.8;">
                                                {!! nl2br(e($submission->content ?: 'لم يتم تقديم نص.')) !!}
                                            </div>
                                        </div>

                                        @if($submission->file_path)
                                            <div class="mb-4">
                                                <label class="text-muted fw-800 small text-uppercase mb-2">الملف المرفوع</label>
                                                <a href="{{ $submission->file_path }}" target="_blank" class="d-flex align-items-center gap-3 p-3 rounded-xl text-decoration-none transition-all hover-translate" style="background: var(--bg3); border: 1px solid var(--border); color: #fff;">
                                                    <i class="fas fa-file-pdf fs-3 text-danger"></i>
                                                    <div class="flex-grow-1">
                                                        <div class="fw-800" style="font-size: 0.85rem;">عرض الملف المرفق</div>
                                                        <div style="font-size: 0.7rem; color: var(--muted);">انقر لفتح الملف</div>
                                                    </div>
                                                    <i class="fas fa-external-link-alt text-muted"></i>
                                                </a>
                                            </div>
                                        @endif

                                        @if($submission->status === 'graded')
                                            <div class="p-4 rounded-2xl" style="background: linear-gradient(135deg, rgba(124,92,252,0.12), rgba(124,92,252,0.05)); border: 1px solid rgba(124,92,252,0.2);">
                                                <div class="d-flex align-items-center justify-content-between mb-3">
                                                    <div class="fw-900 text-purple"><i class="fas fa-award me-1"></i> تعليق المعلم</div>
                                                    <div class="fw-900 text-purple fs-4">{{ $submission->score }}%</div>
                                                </div>
                                                <p class="mb-0 text-white fw-600" style="font-style: italic; font-size: 0.95rem;">"{{ $submission->feedback ?: 'عمل رائع جداً!' }}"</p>
                                            </div>
                                        @endif
                                    </div>
                                @else
                                    <form action="{{ route('student.task.submit', $task) }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <div class="mb-4">
                                            <textarea name="content" class="form-control border-0 p-4 shadow-lg" rows="5" style="background: var(--bg3); border-radius: 20px; color: #fff; font-weight: 600; resize: none;" placeholder="اكتب ملاحظاتك أو إجابتك النصية هنا (اختياري)..."></textarea>
                                        </div>
                                        <div class="mb-5">
                                            <div class="upload-zone p-5 text-center transition-all" style="background: var(--bg3); border: 2px dashed var(--border); border-radius: 24px; cursor: pointer;" onmouseover="this.style.borderColor='var(--accent)';" onmouseout="this.style.borderColor='var(--border)';" onclick="document.getElementById('taskFile{{ $task->id }}').click()">
                                                <input type="file" name="file_path" class="d-none" id="taskFile{{ $task->id }}" onchange="updateFileName(this, {{ $task->id }})">
                                                <i class="fas fa-cloud-upload-alt display-4 text-muted mb-3"></i>
                                                <h6 class="fw-900 text-white mb-2" id="fileName{{ $task->id }}">اضغط لرفع ملف أو اسحبه إلى هنا</h6>
                                                <p class="mb-0 text-muted fw-700 small">الحد الأقصى: 10 ميجابايت (PDF, JPG, PNG, DOCX)</p>
                                            </div>
                                        </div>
                                        <button type="submit" class="btn btn-primary w-100 py-3 rounded-xl fw-900 shadow-lg">
                                            <i class="fas fa-paper-plane me-2"></i> إرسال مهمتي للتقييم
                                        </button>
                                    </form>
                                @endif
                            </div>
                        @endif

                        {{-- TYPE: QUIZ --}}
                        @if($task->type === 'quiz')
                            <div class="quiz-container">
                                @if($task->is_completed)
                                    <div class="text-center p-5 rounded-3xl" style="background: rgba(0,196,180,0.05); border: 2px solid rgba(0,196,180,0.2);">
                                        <div class="display-1 mb-4">🏆</div>
                                        <h3 class="fw-900 text-white mb-2">تهانينا!</h3>
                                        <p class="text-teal fw-800 fs-5 mb-0">لقد عبّرت الاختبار بنجاح وحصلت على النقاط.</p>
                                    </div>
                                @else
                                    <form id="quizForm{{ $task->id }}">
                                        @foreach($task->quizQuestions as $qi => $question)
                                        <div class="mb-4 p-4 p-md-5 rounded-3xl border shadow-sm" id="qBlock{{ $question->id }}" style="background: var(--bg3); border-color: var(--border);">
                                            <h6 class="fw-900 text-white mb-4 lh-base" style="font-size: 1.05rem;">
                                                <span class="text-accent me-2">س{{ $qi + 1 }}.</span> {{ $question->question }}
                                            </h6>
                                            <div class="row g-3">
                                                @foreach($question->answers->shuffle() as $answer)
                                                <div class="col-12">
                                                    <div class="quiz-option p-3 d-flex align-items-center gap-3 transition-all" onclick="selectAnswer(this, {{ $question->id }}, {{ $answer->id }})" style="background: var(--bg2); border: 2px solid var(--border); border-radius: 16px; cursor: pointer;">
                                                        <input type="radio" name="q{{ $question->id }}" value="{{ $answer->id }}" class="d-none" id="a{{ $answer->id }}">
                                                        <div class="q-radio flex-shrink-0" style="width: 20px; height: 20px; border-radius: 50%; border: 2px solid rgba(255,255,255,0.15); transition: all 0.2s;"></div>
                                                        <label for="a{{ $answer->id }}" class="mb-0 fw-700 text-white-50 flex-grow-1" style="cursor: pointer; font-size: 0.9rem;">{{ $answer->answer }}</label>
                                                    </div>
                                                </div>
                                                @endforeach
                                            </div>
                                        </div>
                                        @endforeach

                                        <div id="quizResult{{ $task->id }}" class="mb-4 animate-up" style="display:none;"></div>

                                        <button type="button" class="btn btn-primary w-100 py-3 rounded-xl fw-900 shadow-xl" onclick="submitQuiz({{ $task->id }}, {{ $index }})">
                                            <i class="fas fa-check-circle me-1"></i> إنهاء الاختبار وإرسال النتائج
                                        </button>
                                    </form>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

<style>
.fw-900 { font-weight: 900; }
.fw-800 { font-weight: 800; }
.shadow-2xl { box-shadow: 0 35px 60px -15px rgba(0, 0, 0, 0.6); }
.rounded-3xl { border-radius: 2rem !important; }
.task-panel { display: none; }
.task-panel.active { display: block; animation: fadeIn 0.4s ease-out; }
.task-nav-btn:hover { background: rgba(255,255,255,0.03); transform: translateX(-5px); }
.task-nav-btn.active-task { background: rgba(240,165,0,0.12) !important; scale: 1.02; border-right: 4px solid var(--accent) !important; }
.task-nav-btn.done .task-check { border-color: var(--teal) !important; background: var(--teal) !important; }
.hover-glow:hover { box-shadow: 0 0 30px rgba(124,92,252,0.1); border-color: rgba(124,92,252,0.2) !important; }
.quiz-option:hover { border-color: var(--accent) !important; background: rgba(255,255,255,0.03) !important; }
.quiz-option.active { border-color: var(--accent) !important; background: rgba(240,165,0,0.05) !important; }
.quiz-option.active .q-radio { border-color: var(--accent) !important; background: var(--accent) !important; box-shadow: 0 0 10px rgba(240,165,0,0.4); }
.quiz-option.active label { color: #fff !important; }
@keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
.animate-up { animation: slideUp 0.4s ease-out; }
@keyframes slideUp { from { transform: translateY(20px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
.truncate-text { white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.mark-btn:hover { background: rgba(240,165,0,0.08); transform: translateY(-3px); }
</style>
@endsection

@push('scripts')
<script>
const CSRF = document.querySelector('meta[name="csrf-token"]').content;

function updateFileName(input, taskId) {
    const fileNameDiv = document.getElementById('fileName' + taskId);
    if (input.files && input.files.length > 0) {
        fileNameDiv.textContent = '✅ ' + input.files[0].name;
        fileNameDiv.style.color = 'var(--teal)';
    }
}

function switchTask(index, btn) {
    document.querySelectorAll('.task-panel').forEach(p => p.classList.remove('active'));
    document.querySelectorAll('.task-nav-btn').forEach(b => b.classList.remove('active-task'));
    document.getElementById('panel' + index).classList.add('active');
    btn.classList.add('active-task');
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function markComplete(taskId, panelIndex, btn) {
    if (btn) btn.disabled = true;
    fetch(`/student/tasks/${taskId}/complete`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF },
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            if (btn) btn.innerHTML = '<i class="fas fa-check-double me-2"></i> تم التقييم كمكتمل';
            markTaskDone(taskId, panelIndex);
            updateProgress(data.progress, data.points);
            showToast(data.message, '✨');
        }
    });
}

function markTaskDone(taskId, panelIndex) {
    const check = document.getElementById('check' + taskId);
    if (check) { 
        check.classList.add('checked'); 
        check.style.background = 'var(--teal)';
        check.style.borderColor = 'var(--teal)';
        check.innerHTML = '<i class="fas fa-check"></i>'; 
    }
    const btn = document.getElementById('navBtn' + panelIndex);
    if (btn) btn.classList.add('done');
}

function updateProgress(progress, points) {
    const bar = document.getElementById('mainProgressBar');
    const label = document.getElementById('progressLabel');
    bar.style.width = progress + '%';
    label.textContent = progress + '% مكتمل';
    if (progress === 100) {
        label.classList.add('text-teal');
        showToast('🎉 تهانينا! لقد أنهيت الدرس بالكامل!', '🎓');
    }
}

function selectAnswer(el, questionId, answerId) {
    const block = document.getElementById('qBlock' + questionId);
    block.querySelectorAll('.quiz-option').forEach(o => o.classList.remove('active'));
    el.classList.add('active');
    document.getElementById('a' + answerId).checked = true;
}

function submitQuiz(taskId, panelIndex) {
    const form = document.getElementById('quizForm' + taskId);
    const radios = form.querySelectorAll('input[type=radio]:checked');
    const answers = {};
    radios.forEach(r => {
        const id = r.name.replace('q', '');
        answers[id] = r.value;
    });

    fetch(`/student/tasks/${taskId}/quiz`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF },
        body: JSON.stringify({ answers }),
    })
    .then(r => r.json())
    .then(data => {
        const resultDiv = document.getElementById('quizResult' + taskId);
        resultDiv.style.display = 'block';
        if (data.passed) {
            resultDiv.innerHTML = `<div class="p-4 rounded-xl d-flex align-items-center gap-3" style="background: rgba(0,196,180,0.1); border: 1px solid var(--teal); color: var(--teal); font-weight: 800;">
                <i class="fas fa-check-circle fs-4"></i>
                <div style="flex:1;">
                    <div>تم اجتياز الاختبار بنجاح! الدرجة: ${data.score}%</div>
                    <div style="font-size: 0.75rem;">${data.correct} من أصل ${data.total} إجابات صحيحة</div>
                </div>
            </div>`;
            markTaskDone(taskId, panelIndex);
            updateProgress(data.progress, data.points);
            showToast(data.message, '🏅');
        } else {
            resultDiv.innerHTML = `<div class="p-4 rounded-xl d-flex align-items-center gap-3" style="background: rgba(220,38,38,0.1); border: 1px solid #ff6b6b; color: #ff6b6b; font-weight: 800;">
                <i class="fas fa-times-circle fs-4"></i>
                <div>${data.message} | الدرجة: ${data.score}%</div>
            </div>`;
        }
    });
}
</script>
@endpush
