@extends('layouts.app')
@section('title', 'إدارة المستخدمين')
@section('page-title', 'إدارة المستخدمين')

@section('content')
<!-- Tabs for Role filtering -->
<div class="d-flex align-items-center gap-2 mb-4 overflow-auto pb-2" style="white-space: nowrap;">
    <a href="{{ route('admin.users', ['role' => 'all']) }}" class="btn {{ request('role', 'all') === 'all' ? 'btn-primary' : 'btn-outline-primary' }} rounded-pill px-4 fw-800">الكل</a>
    <a href="{{ route('admin.users', ['role' => 'admin']) }}" class="btn {{ request('role') === 'admin' ? 'btn-primary' : 'btn-outline-primary' }} rounded-pill px-4 fw-800">المدراء</a>
    <a href="{{ route('admin.users', ['role' => 'teacher']) }}" class="btn {{ request('role') === 'teacher' ? 'btn-primary' : 'btn-outline-primary' }} rounded-pill px-4 fw-800">المعلمين</a>
    <a href="{{ route('admin.users', ['role' => 'student']) }}" class="btn {{ request('role') === 'student' ? 'btn-primary' : 'btn-outline-primary' }} rounded-pill px-4 fw-800">الطلاب</a>
</div>

<div class="card border-0 shadow-sm" style="border-radius: 24px; overflow: hidden;">
    <div class="card-header py-4 px-4 d-flex align-items-center justify-content-between" style="background: var(--bg2);">
        <h5 class="mb-0 fw-900 text-white">قائمة المستخدمين ({{ $users->total() }})</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0 align-middle">
                <thead style="background: rgba(255,255,255,0.02);">
                    <tr>
                        <th class="px-4 py-3 border-0 text-white small fw-800 text-uppercase" style="opacity: 0.8;">المستخدم</th>
                        <th class="px-3 py-3 border-0 text-white small fw-800 text-uppercase" style="opacity: 0.8;">البريد الإلكتروني</th>
                        <th class="px-3 py-3 border-0 text-white small fw-800 text-uppercase" style="opacity: 0.8;">الدور</th>
                        <th class="px-3 py-3 border-0 text-white small fw-800 text-uppercase" style="opacity: 0.8;">التفاصيل (مادة/صفوف)</th>
                        <th class="px-3 py-3 border-0 text-white small fw-800 text-uppercase" style="opacity: 0.8;">النقاط</th>
                        <th class="px-3 py-3 border-0 text-white small fw-800 text-uppercase" style="opacity: 0.8;">تاريخ الانضمام</th>
                        <th class="px-4 py-3 border-0 text-white small fw-800 text-uppercase" style="opacity: 0.8;">الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                    <tr>
                        <td class="px-4 py-3 border-0">
                            <div class="d-flex align-items-center gap-3">
                                <div style="width: 40px; height: 40px; border-radius: 12px; background: var(--bg3); display: flex; align-items: center; justify-content: center; color: var(--accent); font-weight: 800; border: 1px solid var(--border);">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                <span class="fw-700 text-white">{{ $user->name }}</span>
                            </div>
                        </td>
                        <td class="px-3 py-3 border-0" style="color: #cbd5e1; font-size: 0.85rem;">{{ $user->email }}</td>
                        <td class="px-3 py-3 border-0">
                            <span class="badge" style="background: rgba(255,255,255,0.1); border-radius: 8px; font-weight: 700;">
                                {{ collect(['admin'=>'مدير','teacher'=>'معلم','student'=>'طالب'])->get($user->role->name, $user->role->name) }}
                            </span>
                        </td>
                        <td class="px-3 py-3 border-0">
                            @if($user->isStudent())
                                <span class="badge" style="background: rgba(0, 196, 180, 0.15); color: var(--teal);">
                                    {{ $user->grade?->name ?? 'غير محدد' }}
                                </span>
                            @elseif($user->isTeacher())
                                <div style="font-size: 0.8rem;">
                                    <span class="text-accent fw-700">{{ $user->taughtSubject?->name ?? 'لا توجد مادة' }}</span>
                                    <hr class="my-1 border-secondary opacity-25">
                                    <div class="text-muted" style="font-size: 0.75rem;">
                                        @if($user->taughtGrades->count() > 0)
                                            {{ $user->taughtGrades->pluck('name')->join('، ') }}
                                        @else
                                            لم يتم تعيين صفوف
                                        @endif
                                    </div>
                                </div>
                            @else
                                <span class="text-muted small">—</span>
                            @endif
                        </td>
                        <td class="px-3 py-3 border-0">
                            <span class="fw-800 text-accent">⭐ {{ $user->points }}</span>
                        </td>
                        <td class="px-3 py-3 border-0" style="color: #cbd5e1; font-size: 0.8rem;">
                            {{ $user->created_at->translatedFormat('j M Y') }}
                        </td>
                        <td class="px-4 py-3 border-0">
                            <div class="d-flex align-items-center gap-2">
                                <button type="button" class="btn btn-outline-primary btn-sm rounded-lg fw-700"
                                        data-bs-toggle="modal" data-bs-target="#editUserModal-{{ $user->id }}">
                                    <i class="fas fa-cog"></i> إعدادات
                                </button>
                                @if($user->id !== auth()->id())
                                <form method="POST" action="{{ route('admin.users.delete', $user) }}" onsubmit="return confirm('هل أنت متأكد من حذف هذا المستخدم؟')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm rounded-lg" title="حذف">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>

                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @if($users->hasPages())
    <div class="card-footer py-4 px-4 border-0" style="background: var(--bg2);">
        {{ $users->links() }}
    </div>
    @endif
</div>

@foreach($users as $user)
<!-- Edit Config Modal -->
<div class="modal fade" id="editUserModal-{{ $user->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" style="background: var(--card2); border: 1px solid var(--border); border-radius: 20px;" method="POST" action="{{ route('admin.users.config', $user) }}">
            @csrf
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-900 text-white">إعدادات حساب: {{ $user->name }}</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Role -->
                <div class="mb-4">
                    <label class="form-label text-muted">دور المستخدم</label>
                    <select name="role_id" class="form-select role-selector" data-user-id="{{ $user->id }}" data-roles="{{ json_encode($roles->pluck('name', 'id')) }}">
                        @foreach($roles as $role)
                            <option value="{{ $role->id }}" {{ $user->role_id == $role->id ? 'selected' : '' }}>{{ collect(['admin'=>'مدير','teacher'=>'معلم','student'=>'طالب'])->get($role->name, $role->name) }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Student Config -->
                <div class="student-config-{{ $user->id }}" style="display: {{ $user->isStudent() ? 'block' : 'none' }};">
                    <div class="mb-3">
                        <label class="form-label text-muted">الصف الدراسي (للطلاب)</label>
                        <select name="grade_id" class="form-select">
                            <option value="" disabled {{ !$user->grade_id ? 'selected' : '' }}>اختر الصف الدراسي...</option>
                            @foreach($grades as $grade)
                                <option value="{{ $grade->id }}" {{ $user->grade_id == $grade->id ? 'selected' : '' }}>{{ $grade->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Teacher Config -->
                <div class="teacher-config-{{ $user->id }}" style="display: {{ $user->isTeacher() ? 'block' : 'none' }};">
                    <div class="mb-3">
                        <label class="form-label text-muted">المادة التي يدرّسها</label>
                        <select name="subject_id" class="form-select">
                            <option value="" disabled {{ !$user->subject_id ? 'selected' : '' }}>اختر المادة...</option>
                            @foreach($subjects as $subject)
                                <option value="{{ $subject->id }}" {{ ($user->taughtSubject && $user->taughtSubject->name == $subject->name) ? 'selected' : '' }}>{{ $subject->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted mb-2">الصفوف التي يدرّس فيها</label>
                        <div class="p-3 rounded-lg" style="background: var(--bg3); border: 1px solid var(--border); max-height: 200px; overflow-y: auto;">
                            @foreach($grades as $grade)
                                <div class="form-check mb-2">
                                    <input class="form-check-input mt-1" type="checkbox" name="teacher_grades[]" value="{{ $grade->id }}" id="grade-{{ $user->id }}-{{ $grade->id }}" {{ $user->taughtGrades->contains($grade->id) ? 'checked' : '' }} style="border-color: var(--accent);">
                                    <label class="form-check-label text-white" for="grade-{{ $user->id }}-{{ $grade->id }}">
                                        {{ $grade->name }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-outline-secondary rounded-lg fw-700 px-4" data-bs-dismiss="modal">إلغاء</button>
                <button type="submit" class="btn btn-primary rounded-lg fw-700 px-4">حفظ التغييرات</button>
            </div>
        </form>
    </div>
</div>
@endforeach

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const roleSelectors = document.querySelectorAll('.role-selector');
    roleSelectors.forEach(select => {
        select.addEventListener('change', function() {
            const userId = this.getAttribute('data-user-id');
            const rolesMap = JSON.parse(this.getAttribute('data-roles'));
            const selectedRoleName = rolesMap[this.value] || '';
            const studentConfig = document.querySelector('.student-config-' + userId);
            const teacherConfig = document.querySelector('.teacher-config-' + userId);

            if (selectedRoleName === 'student') {
                studentConfig.style.display = 'block';
                teacherConfig.style.display = 'none';
            } else if (selectedRoleName === 'teacher') {
                studentConfig.style.display = 'none';
                teacherConfig.style.display = 'block';
            } else {
                studentConfig.style.display = 'none';
                teacherConfig.style.display = 'none';
            }
        });
    });
});
</script>
@endpush

<style>
.fw-900 { font-weight: 900; }
.fw-800 { font-weight: 800; }
.fw-700 { font-weight: 700; }
.rounded-lg { border-radius: 12px !important; }
.btn-outline-primary { color: var(--text); border-color: rgba(255,255,255,0.1); }
.btn-outline-primary:hover, .btn-primary { background: var(--accent); color: #0a0e1a; border-color: var(--accent); }
.form-select.role-selector option { background: var(--bg3); color: #fff; }
</style>
@endsection
