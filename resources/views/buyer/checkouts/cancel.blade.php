@extends('layouts.account')

@section('title', 'Đã hủy thanh toán')

@section('account_content')
<div class="account-card p-5 text-center">
    <div class="text-muted mb-3" style="font-size: 3rem;">
        <i class="bi bi-x-circle"></i>
    </div>
    <h2 class="h4 mb-2">Thanh toán đã được hủy</h2>
    <p class="text-muted small mb-4">Bạn có thể quay lại giỏ hàng để kiểm tra hoặc chọn sản phẩm khác.</p>
    <div class="d-flex justify-content-center gap-2">
        <a href="{{ route('buyer.carts.index') }}" class="btn btn-primary">Quay lại giỏ hàng</a>
        <a href="{{ route('products.list') }}" class="btn btn-outline-primary">Tiếp tục mua hàng</a>
    </div>
</div>
@endsection
