@extends('layouts.app')
@section('title', 'الملف الشخصي')
@section('page-title', 'إعدادات الحساب')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-9 col-lg-7">
        <div class="card border-0 shadow-2xl p-4 p-md-5" style="background: var(--card); border-radius: 32px; position: relative; overflow: hidden;">
            <div style="position: absolute; top: -50px; left: -50px; width: 150px; height: 150px; background: var(--accent); opacity: 0.03; filter: blur(50px); border-radius: 50%;"></div>
            
            <div class="d-flex align-items-center gap-4 mb-5">
                <div style="width: 80px; height: 80px; border-radius: 24px; background: linear-gradient(45deg, var(--accent), var(--accent2)); display: flex; align-items: center; justify-content: center; font-size: 2rem; color: #0a0e1a; font-weight: 900; box-shadow: 0 15px 35px rgba(240,165,0,0.2);">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div>
                    <h4 class="mb-1 fw-900 text-white">إعدادات الحساب</h4>
                    <p class="mb-0 text-muted fw-600" style="font-size: 0.9rem;">إدارة بياناتك الشخصية وتفضيلات التعلم</p>
                </div>
            </div>
            
            @if(session('success'))
                <div class="alert shadow-sm border-0 d-flex align-items-center gap-3 p-3 mb-4" style="background: rgba(0,196,180,0.1); color: var(--teal); border-radius: 16px;">
                    <i class="fas fa-check-circle fs-5"></i>
                    <span class="fw-800">{{ session('success') }}</span>
                </div>
            @endif

            <form method="POST" action="{{ route('student.profile.update') }}">
                @csrf
                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <label class="form-label fw-800 text-muted small mb-2 ms-2">الاسم الكامل</label>
                        <div class="input-group">
                            <span class="input-group-text border-0 ps-3" style="background: var(--bg3); border-radius: 16px 0 0 16px; color: var(--muted);"><i class="fas fa-user"></i></span>
                            <input type="text" name="name" class="form-control border-0 ps-0" value="{{ old('name', $user->name) }}" required 
                                   style="background: var(--bg3); color:#fff; border-radius: 0 16px 16px 0; padding:.85rem; font-weight: 700;">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-800 text-muted small mb-2 ms-2">البريد الإلكتروني</label>
                        <div class="input-group">
                            <span class="input-group-text border-0 ps-3" style="background: var(--bg3); border-radius: 16px 0 0 16px; color: var(--muted);"><i class="fas fa-envelope"></i></span>
                            <input type="email" name="email" class="form-control border-0 ps-0" value="{{ old('email', $user->email) }}" required 
                                   style="background: var(--bg3); color:#fff; border-radius: 0 16px 16px 0; padding:.85rem; font-weight: 700;">
                        </div>
                    </div>
                </div>

                <div class="mb-5">
                    <label class="form-label fw-800 text-muted small mb-2 ms-2">المستوى الدراسي (الصف الحالي)</label>
                    <div class="input-group">
                        <span class="input-group-text border-0 ps-3" style="background: var(--bg3); border-radius: 16px 0 0 16px; color: var(--muted);"><i class="fas fa-graduation-cap"></i></span>
                        <select name="grade_id" class="form-select border-0 ps-0" required 
                                style="background: var(--bg3); color:#fff; border-radius: 0 16px 16px 0; padding:.85rem; font-weight: 700; cursor: pointer;">
                            @foreach($grades as $grade)
                                <option value="{{ $grade->id }}" {{ old('grade_id', $user->grade_id) == $grade->id ? 'selected' : '' }} style="background: var(--card); color:#fff;">
                                    {{ $grade->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mt-3 p-3 rounded-xl d-flex align-items-center gap-3" style="background: rgba(240,165,0,0.05); border: 1px dashed rgba(240,165,0,0.2);">
                        <i class="fas fa-info-circle text-accent"></i>
                        <span style="font-size:.75rem; color:var(--accent); font-weight:700;">تنبيه: تغيير المستوى سيؤدي إلى تحديث الدروس والمهام المتاحة لك على لوحة التحكم.</span>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-3 rounded-xl" style="font-weight: 900; box-shadow: 0 12px 25px rgba(240,165,0,0.25);">
                    حفظ التغييرات وتحديث الحساب
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
