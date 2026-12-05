@extends('layouts.app')
@section('title', 'Danh sách voucher')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Kho mã giảm giá</h1>
            <p class="text-muted small mb-0">Các chương trình ưu đãi đang áp dụng trên sàn</p>
        </div>
        <a href="{{ route('products.list') }}" class="btn btn-outline-primary btn-sm">Xem sản phẩm</a>
    </div>

    @if ($vouchers->count())
        <div class="row g-3">
            @foreach ($vouchers as $voucher)
                <div class="col-md-4">
                    <div class="surface-card h-100 p-4 d-flex flex-column justify-content-between">
                        <div>
                            <span class="badge bg-light text-primary border mb-2 font-mono">
                                {{ $voucher->code ?? ('Giảm ' . $voucher->discount_rate . '%') }}
                            </span>
                            <h2 class="h5 mb-2">
                                {{ $voucher->name ?? ('Giảm ' . $voucher->discount_rate . '%') }}
                            </h2>
                            <p class="text-secondary small mb-0">
                                Điều kiện: {{ $voucher->condition ?? 'Theo đơn hàng đủ điều kiện' }}
                            </p>
                        </div>
                        <div class="pt-3 mt-3 border-top small text-muted tabular-nums">
                            Hết hạn: {{ optional($voucher->expiry_date)->format('d/m/Y') ?? 'Không giới hạn' }}
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-4 d-flex justify-content-center">
            {{ $vouchers->links('pagination::bootstrap-5') }}
        </div>
    @else
        <div class="surface-card empty-state">
            <i class="bi bi-ticket-perforated d-block"></i>
            <p class="mb-0">Hiện chưa có voucher nào.</p>
        </div>
    @endif
</div>
@endsection
