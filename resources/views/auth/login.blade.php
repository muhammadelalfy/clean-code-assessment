@extends('layouts.app')
@section('title', 'تسجيل الدخول')

@section('content')
<div class="login-container">
    <div class="login-header">
        <h1>تسجيل الدخول</h1>
        <p>مرحباً بك، يرجى تسجيل الدخول للمتابعة</p>
    </div>

    @if ($errors->any())
        <x-alert type="error">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </x-alert>
    @endif

    @if (session('error'))
        <x-alert type="error">{{ session('error') }}</x-alert>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <x-form-select 
            name="user_type" 
            label="نوع الحساب" 
            :options="[
                'client' => 'عميل',
                'freelancer' => 'مقدم خدمة'
            ]"
            placeholder="اختر نوع الحساب"
            required
        />

        <x-form-input 
            name="email" 
            label="البريد الإلكتروني" 
            type="email"
            placeholder="example@domain.com"
            required
        />

        <x-form-input 
            name="password" 
            label="كلمة المرور" 
            type="password"
            placeholder="••••••••"
            required
        />

        <div class="remember-me">
            <input type="checkbox" id="remember" name="remember" {{ old('remember') ? 'checked' : '' }}>
            <label for="remember">تذكرني</label>
        </div>

        <x-button type="submit" variant="primary" style="width: 100%;">
            تسجيل الدخول
        </x-button>
    </form>
</div>
@endsection
