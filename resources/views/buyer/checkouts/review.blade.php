@extends('layouts.app')

@section('title', 'Xác nhận thanh toán')

@section('content')
<div class="container">
    <nav aria-label="Breadcrumb" class="mb-4">
        <ol class="breadcrumb small mb-0">
            <li class="breadcrumb-item"><a href="{{ route('buyer.carts.index') }}" class="text-decoration-none">Giỏ hàng</a></li>
            <li class="breadcrumb-item active text-primary fw-medium" aria-current="page">Thanh toán</li>
        </ol>
    </nav>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng"></button>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
            <i class="bi bi-exclamation-circle me-2"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng"></button>
        </div>
    @endif

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="surface-card mb-4">
                <div class="card-header d-flex align-items-center gap-2">
                    <i class="bi bi-geo-alt text-primary"></i>
                    <span>Địa chỉ nhận hàng</span>
                </div>
                <div class="card-body">
                    <div class="fw-semibold mb-1">
                        {{ $user->name }}
                        <span class="fw-normal text-muted font-mono ms-1">({{ $user->phoneNumber ?? 'Chưa có SĐT' }})</span>
                    </div>
                    <p class="mb-0 text-secondary">{{ $shippingAddress }}</p>
                </div>
            </div>

            @foreach ($ordersBySeller as $sellerId => $group)
                <div class="surface-card mb-4 overflow-hidden">
                    <div class="card-header d-flex align-items-center gap-2">
                        <i class="bi bi-shop text-secondary"></i>
                        <span>{{ $group['seller_name'] }}</span>
                    </div>

                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table mb-0">
                                <tbody>
                                    @foreach ($group['items'] as $item)
                                        <tr>
                                            <td style="width: 72px;" class="ps-4 py-3">
                                                @php
                                                    $imagePath = $item->product->images->isNotEmpty()
                                                        ? asset('storage/' . $item->product->images->first()->image_path)
                                                        : asset('storage/product_images/default.jpg');
                                                @endphp
                                                <img src="{{ $imagePath }}" class="rounded border" style="width: 56px; height: 56px; object-fit: cover;" alt="{{ $item->product->name }}">
                                            </td>
                                            <td class="py-3">
                                                <div class="fw-medium">{{ $item->product->name }}</div>
                                                <div class="text-muted small tabular-nums">Số lượng: {{ $item->quantity }}</div>
                                            </td>
                                            <td class="text-end pe-4 py-3 font-mono">
                                                {{ number_format($item->price * $item->quantity, 0, ',', '.') }}₫
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="card-footer p-4" style="background-color: var(--bg-page); border-top: 1px solid var(--border-hairline);">
                        <div class="row g-3 align-items-start">
                            <div class="col-md-7">
                                @if ($group['voucher'])
                                    <div class="alert alert-success d-flex justify-content-between align-items-center py-2 mb-0 small">
                                        <div>
                                            <i class="bi bi-ticket-perforated me-2"></i>
                                            Đã áp dụng: <strong class="font-mono">{{ $group['voucher']->code }}</strong>
                                            <span class="text-muted ms-1 font-mono">(-{{ number_format($group['discount_amount']) }}₫)</span>
                                        </div>

                                        <form action="{{ route('buyer.checkouts.remove-voucher') }}" method="POST" class="m-0">
                                            @csrf
                                            <input type="hidden" name="seller_id" value="{{ $sellerId }}">
                                            <button type="submit" class="btn-close btn-sm" aria-label="Bỏ voucher"></button>
                                        </form>
                                    </div>
                                @else
                                    <form action="{{ route('buyer.checkouts.apply-voucher') }}" method="POST" class="d-flex gap-2">
                                        @csrf
                                        <input type="hidden" name="seller_id" value="{{ $sellerId }}">
                                        <input type="text" name="code" class="form-control form-control-sm" placeholder="Nhập mã voucher của shop" required>
                                        <button type="submit" class="btn btn-outline-primary btn-sm flex-shrink-0">Áp dụng</button>
                                    </form>
                                    @if (isset($group['voucher_error']))
                                        <div class="text-danger small mt-1">
                                            <i class="bi bi-exclamation-circle me-1"></i> {{ $group['voucher_error'] }}
                                        </div>
                                    @endif

                                    @if (!empty($group['available_vouchers']) && $group['voucher'] === null)
                                        <div class="mt-3">
                                            <div class="text-muted small mb-2">Voucher khả dụng từ gian hàng</div>
                                            <div class="d-flex flex-column gap-2">
                                                @foreach ($group['available_vouchers'] as $v)
                                                    <form action="{{ route('buyer.checkouts.apply-voucher') }}" method="POST" class="d-flex align-items-center gap-2">
                                                        @csrf
                                                        <input type="hidden" name="seller_id" value="{{ $sellerId }}">
                                                        <input type="hidden" name="code" value="{{ $v->code }}">

                                                        <div class="p-2 px-3 bg-white border rounded flex-grow-1 small">
                                                            <div class="fw-semibold font-mono">{{ $v->code }}</div>
                                                            <div class="text-muted tabular-nums">
                                                                @if ($v->type === 'fixed')
                                                                    Giảm {{ number_format($v->value) }}₫
                                                                @else
                                                                    Giảm {{ $v->value }}%
                                                                    @if ($v->max_discount_amount)
                                                                        (tối đa {{ number_format($v->max_discount_amount) }}₫)
                                                                    @endif
                                                                @endif
                                                                · Đơn tối thiểu {{ number_format($v->min_order_value) }}₫
                                                            </div>
                                                        </div>

                                                        <button type="submit" class="btn btn-primary btn-sm flex-shrink-0">Dùng</button>
                                                    </form>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif
                                @endif
                            </div>

                            <div class="col-md-5">
                                <div class="d-flex justify-content-between text-muted small mb-1">
                                    <span>Tổng tiền hàng</span>
                                    <span class="font-mono">{{ number_format($group['subtotal'], 0, ',', '.') }}₫</span>
                                </div>
                                @if ($group['discount_amount'] > 0)
                                    <div class="d-flex justify-content-between text-success small mb-1">
                                        <span>Giảm giá voucher</span>
                                        <span class="font-mono">-{{ number_format($group['discount_amount'], 0, ',', '.') }}₫</span>
                                    </div>
                                @endif
                                <hr class="my-2">
                                <div class="d-flex justify-content-between align-items-center fw-semibold">
                                    <span>Thành tiền</span>
                                    <span class="font-mono fs-5 text-primary">{{ number_format($group['final_total'], 0, ',', '.') }}₫</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <aside class="col-lg-4">
            <div class="surface-card sticky-top" style="top: 88px;">
                <div class="card-header">Thông tin thanh toán</div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2 small">
                        <span class="text-muted">Tổng tiền hàng</span>
                        <span class="font-mono fw-medium">{{ number_format(collect($ordersBySeller)->sum('subtotal'), 0, ',', '.') }}₫</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3 small text-success">
                        <span class="text-muted">Tổng giảm giá</span>
                        <span class="font-mono">-{{ number_format(collect($ordersBySeller)->sum('discount_amount'), 0, ',', '.') }}₫</span>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <span class="fw-semibold">Tổng thanh toán</span>
                        <span class="h4 mb-0 font-mono text-primary fw-semibold">{{ number_format($grandTotal, 0, ',', '.') }}₫</span>
                    </div>

                    <form action="{{ route('buyer.checkouts.process') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-primary w-100 py-2">
                            Xác nhận thanh toán
                        </button>
                    </form>

                    <div class="text-center mt-3 small text-muted">
                        <i class="bi bi-shield-check me-1"></i> Thanh toán an toàn qua cổng Stripe
                    </div>
                </div>
            </div>
        </aside>
    </div>
</div>
@endsection
