@extends('layouts.app')
@section('title', 'Chỉnh sửa giỏ hàng')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="surface-card p-4">
                <h1 class="h4 mb-3">Cập nhật số lượng</h1>

                @if (session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <form action="{{ route('buyer.cart_items.update', $cartItem->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="cart-item-qty" class="form-label">Sản phẩm: {{ $cartItem->product->name }}</label>
                        <input
                            id="cart-item-qty"
                            type="number"
                            name="quantity"
                            class="form-control font-mono"
                            value="{{ $cartItem->quantity }}"
                            min="1"
                            max="{{ $cartItem->product->stock }}"
                            required>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Cập nhật</button>
                        <a href="{{ route('buyer.carts.index') }}" class="btn btn-secondary">Hủy</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
