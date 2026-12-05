@extends('layouts.account')

@section('title', 'Thanh toán thành công')

@section('account_content')
<div class="account-card p-5 text-center">
    <div class="text-success mb-3" style="font-size: 3rem;">
        <i class="bi bi-check-circle"></i>
    </div>
    <h2 class="h4 mb-2">Thanh toán thành công</h2>
    <p class="text-muted small mb-4">Đơn hàng của bạn đã được ghi nhận và chuyển sang bước xử lý.</p>
    <div class="d-flex justify-content-center gap-2">
        <a href="{{ route('buyer.orders.index') }}" class="btn btn-primary">Xem đơn hàng</a>
        <a href="{{ route('products.list') }}" class="btn btn-outline-primary">Tiếp tục mua hàng</a>
    </div>
</div>
@endsection
