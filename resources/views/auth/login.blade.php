@extends('layouts.auth')
@section('title', 'تسجيل الدخول – سُوار')

@section('content')
<div class="auth-card">
    <div class="auth-brand text-center mb-4">
        <div class="auth-icon"><i class="fas fa-user-lock"></i></div>
        <h2>سُوار<span> التعليمية</span></h2>
        <p style="color:#64748B;font-size:.85rem;margin:0;">المنصة التعليمية القائمة على المهام</p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger" style="border-radius:10px;font-size:.85rem;">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label">البريد الإلكتروني</label>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus>
        </div>
        <div class="mb-4">
            <label class="form-label">كلمة المرور</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn-auth">دخول ←</button>
    </form>

    <div class="divider"></div>

    <div class="demo-box">
        <p style="font-weight:700;margin-bottom:.5rem;color:#374151;">حسابات تجريبية</p>
        <p>👤 <strong>مدير:</strong> admin@lms.com / password</p>
        <p>👩‍🏫 <strong>معلم:</strong> teacher@lms.com / password</p>
        <p>👨‍🎓 <strong>طالب:</strong> student@lms.com / password</p>
    </div>

    <p style="text-align:center;margin-top:1rem;font-size:.85rem;color:#64748B;">
        ليس لديك حساب؟ <a href="{{ route('register') }}" style="color:#4F46E5;font-weight:600;">سجل كطالب</a>
    </p>
</div>
@endsection
