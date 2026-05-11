@extends('layouts.auth')
@section('title', 'إنشاء حساب – سُوار')

@section('content')
<div class="auth-card">
    <div class="auth-brand text-center mb-4">
        <div class="auth-icon"><i class="fas fa-user-plus"></i></div>
        <h2>سُوار<span> التعليمية</span></h2>
        <p style="color:#64748B;font-size:.85rem;margin:0;">إنشاء حساب طالب جديد</p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger" style="border-radius:10px;font-size:.85rem;">
            @foreach($errors->all() as $e) <div>{{ $e }}</div> @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label">الاسم الكامل</label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">البريد الإلكتروني</label>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">كلمة المرور</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">اختر المستوى الدراسي (الصف)</label>
            <select name="grade_id" class="form-control" required style="background: rgba(255,255,255,0.05); color:#fff; border:1px solid rgba(255,255,255,0.1); border-radius:12px; padding:.75rem;">
                <option value="" disabled selected>اختر مستواك الدراسي...</option>
                @foreach($grades as $grade)
                    <option value="{{ $grade->id }}" {{ old('grade_id') == $grade->id ? 'selected' : '' }} style="background:#1c2338; color:#fff;">
                        {{ $grade->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="mb-4">
            <label class="form-label">تأكيد كلمة المرور</label>
            <input type="password" name="password_confirmation" class="form-control" required>
        </div>
        <button type="submit" class="btn-auth">إنشاء حساب ←</button>
    </form>

    <p style="text-align:center;margin-top:1rem;font-size:.85rem;color:#64748B;">
        لديك حساب بالفعل؟ <a href="{{ route('login') }}" style="color:#4F46E5;font-weight:600;">تسجيل الدخول</a>
    </p>
</div>
@endsection
