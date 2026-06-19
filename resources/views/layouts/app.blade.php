<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'منصة باشونورز')</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/operations.css') }}">
    
    @stack('styles')
</head>
<body>
    <div class="app-wrapper {{ request()->routeIs('login') ? 'login-page' : '' }}">
        @if(!request()->routeIs('login'))
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <h1 class="sidebar-title">منصة باشونورز</h1>
            </div>
            
            <nav class="sidebar-nav">
                @if(auth()->guard('client')->check())
                    <a href="{{ route('client.dashboard') }}" class="nav-item {{ request()->routeIs('client.dashboard') ? 'active' : '' }}">
                        العمليات المالية
                    </a>
                    <a href="{{ route('deposits.create') }}" class="nav-item {{ request()->routeIs('deposits.*') ? 'active' : '' }}">
                        إيداع جديد
                    </a>
                    <a href="{{ route('client.withdrawals.create') }}" class="nav-item {{ request()->routeIs('client.withdrawals.*') ? 'active' : '' }}">
                        سحب جديد
                    </a>
                @elseif(auth()->guard('freelancer')->check())
                    <a href="{{ route('freelancer.dashboard') }}" class="nav-item {{ request()->routeIs('freelancer.dashboard') ? 'active' : '' }}">
                        العمليات المالية
                    </a>
                    <a href="{{ route('freelancer.withdrawals.create') }}" class="nav-item {{ request()->routeIs('freelancer.withdrawals.*') ? 'active' : '' }}">
                        سحب جديد
                    </a>
                @endif
            </nav>
        </aside>
        @endif
        
        <!-- Main Content -->
        <main class="main-content {{ request()->routeIs('login') ? 'login-main' : '' }}">
            @if(!request()->routeIs('login'))
            <!-- Header -->
            <header class="header">
                <div class="header-title">@yield('page-title', 'لوحة التحكم')</div>
                <div class="user-info">
                    @php
                        $user = auth()->guard('client')->user() ?? auth()->guard('freelancer')->user();
                    @endphp
                    @if($user)
                        <span style="white-space: nowrap;">مرحباً، {{ $user->name }} ({{ $user->type->label() }})</span>
                        <form method="POST" action="{{ route('logout') }}" style="display: inline; margin-left: 12px;">
                            @csrf
                            <button type="submit" style="background: #dc2626; color: white; border: none; padding: 8px 16px; border-radius: 6px; cursor: pointer; font-family: inherit; white-space: nowrap;">
                                تسجيل الخروج
                            </button>
                        </form>
                    @endif
                </div>
            </header>
            @endif
            
            <!-- Content -->
            <div class="content-wrapper {{ request()->routeIs('login') ? 'login-content' : '' }}">
                @yield('content')
            </div>
        </main>
    </div>
    
    @stack('modals')
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="{{ asset('js/operations.js') }}"></script>
    
    @stack('scripts')
</body>
</html>
