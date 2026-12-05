@extends('layouts.AdminDashBoard')

@section('title', 'Quản lý sản phẩm — DDK Mobile Market')

@section('content')
    <div class="container-fluid px-0">
        <div class="dashboard-page-header">
            <div>
                <h1 class="dashboard-page-title">Quản lý sản phẩm</h1>
                <p class="dashboard-page-subtitle">Kiểm duyệt tin đăng mới, giám sát toàn bộ sản phẩm và xử lý vi phạm.</p>
            </div>
        </div>

        @if (session('message'))
            <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
                {{ session('message') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng"></button>
            </div>
        @endif

        @php
            $currentTab = request('tab', 'pending');
        @endphp

        <nav class="console-nav-tabs" aria-label="Phân loại quản lý sản phẩm">
            <a class="console-tab-link {{ $currentTab === 'pending' ? 'is-active' : '' }}"
                href="{{ route('admin.products.index', ['tab' => 'pending']) }}">
                <i class="bi bi-hourglass-split"></i> Chờ duyệt
            </a>
            <a class="console-tab-link {{ $currentTab === 'all' ? 'is-active' : '' }}"
                href="{{ route('admin.products.index', ['tab' => 'all']) }}">
                <i class="bi bi-grid"></i> Tất cả sản phẩm
            </a>
            <a class="console-tab-link {{ $currentTab === 'hidden-rejected' ? 'is-active' : '' }}"
                href="{{ route('admin.products.index', ['tab' => 'hidden-rejected']) }}">
                <i class="bi bi-eye-slash"></i> Đã ẩn &amp; Từ chối
            </a>
            <a class="console-tab-link {{ $currentTab === 'categories' ? 'is-active' : '' }}"
                href="{{ route('admin.products.index', ['tab' => 'categories']) }}">
                <i class="bi bi-folder2"></i> Quản lý danh mục
            </a>
        </nav>

        <div>
            @if ($currentTab === 'pending')
                @livewire('admin.products.pending')
            @elseif ($currentTab === 'all')
                @livewire('admin.products.all')
            @elseif ($currentTab === 'hidden-rejected')
                @livewire('admin.products.hidden-rejected')
            @elseif ($currentTab === 'categories')
                @livewire('admin.categories.manager')
            @else
                @livewire('admin.products.pending')
            @endif
        </div>
    </div>
@endsection
