@extends('layouts.app')

@section('title', 'Lịch sử mua hàng')

@section('content')
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0">Lịch sử mua hàng</h1>
            <a href="{{ route('dashboard') }}" class="btn btn-outline-primary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Quay lại tài khoản
            </a>
        </div>

        @if ($ordersGrouped->isEmpty())
            <div class="surface-card p-5 text-center text-muted">
                <i class="bi bi-bag fs-1 d-block mb-2"></i>
                <p class="mb-0">Bạn chưa có đơn hàng nào.</p>
            </div>
        @else
            <div class="surface-card overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Mã đơn hàng</th>
                                <th>Ngày đặt</th>
                                <th>Sản phẩm</th>
                                <th>Số lượng</th>
                                <th>Thành tiền</th>
                                <th>Tổng đơn</th>
                                <th>Trạng thái</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($ordersGrouped as $group)
                                @php
                                    $firstOrder = $group->first();
                                    if ($firstOrder->status !== 'paid') {
                                        continue;
                                    }
                                    $allItems = $group->flatMap->items;
                                    $totalPrice = $allItems->sum(fn ($item) => $item->price * $item->quantity);
                                @endphp
                                <tr>
                                    <td rowspan="{{ count($allItems) }}" class="font-mono">#{{ $firstOrder->id }}</td>
                                    <td rowspan="{{ count($allItems) }}" class="tabular-nums">{{ $firstOrder->created_at->format('d/m/Y H:i') }}</td>
                                    @foreach ($allItems as $index => $item)
                                        @if ($index > 0) <tr> @endif
                                        <td>{{ $item->product->name }}</td>
                                        <td class="tabular-nums">{{ $item->quantity }}</td>
                                        <td class="font-mono">{{ number_format($item->price * $item->quantity, 0, ',', '.') }}₫</td>
                                        @if ($index === 0)
                                            <td rowspan="{{ count($allItems) }}" class="font-mono fw-semibold">{{ number_format($totalPrice, 0, ',', '.') }}₫</td>
                                            <td rowspan="{{ count($allItems) }}">
                                                <span class="badge bg-success-subtle text-success">{{ $firstOrder->status }}</span>
                                            </td>
                                        @endif
                                        @if ($index > 0) </tr> @endif
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>
@endsection
