@extends('layouts.app')

@section('content')
<div class="container account-container">
    <div class="account-header mb-4">
        @if (Auth::user()->img == '')
            <img src="{{ asset('storage/profile_images/default.jpg') }}" alt="{{ Auth::user()->name }}" class="account-avatar">
        @else
            <img src="{{ asset('storage/' . Auth::user()->img) }}" alt="{{ Auth::user()->name }}" class="account-avatar">
        @endif

        <div class="min-w-0">
            <h1 class="h4 mb-1 text-truncate">{{ Auth::user()->name }}</h1>
            <p class="tabular-nums mb-0">Thành viên từ {{ Auth::user()->created_at->format('d/m/Y') }}</p>
        </div>
    </div>

    <div class="row g-4">
        <aside class="col-lg-3">
            <div class="account-card account-sidebar p-2">
                <nav class="nav flex-column nav-pills" aria-label="Menu tài khoản">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                        href="{{ route('dashboard') }}">
                        <i class="bi bi-person"></i>
                        <span>Thông tin cá nhân</span>
                    </a>

                    <a class="nav-link {{ request()->routeIs('buyer.orders.index') ? 'active' : '' }}"
                        href="{{ route('buyer.orders.index') }}">
                        <i class="bi bi-bag-check"></i>
                        <span>Đơn hàng</span>
                    </a>

                    <a class="nav-link {{ request()->routeIs('buyer.carts.index') ? 'active' : '' }}"
                        href="{{ route('buyer.carts.index') }}">
                        <i class="bi bi-cart"></i>
                        <span>Giỏ hàng</span>
                    </a>

                    <a class="nav-link {{ request()->routeIs('notifications.index') ? 'active' : '' }}"
                        href="{{ route('notifications.index') }}">
                        <i class="bi bi-bell"></i>
                        <span>Thông báo</span>
                    </a>
                </nav>
            </div>
        </aside>

        <div class="col-lg-9">
            @yield('account_content')
        </div>
    </div>
</div>
@endsection
