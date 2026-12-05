@extends('layouts.AdminDashBoard')

@section('title', 'Chỉnh sửa người dùng — DDK Mobile Market')

@section('content')
    <div class="container-fluid px-0">
        <div class="dashboard-page-header">
            <div>
                <h1 class="dashboard-page-title">Chỉnh sửa tài khoản #{{ $user->id }}</h1>
                <p class="dashboard-page-subtitle">{{ $user->name }} ({{ $user->email }})</p>
            </div>
            <a class="btn btn-outline-secondary btn-sm" href="{{ route('admin.users.manager') }}">
                <i class="bi bi-arrow-left me-1"></i> Quay lại danh sách
            </a>
        </div>

        <div class="dashboard-card">
            <div class="dashboard-card-body">
                @if ($errors->any())
                    <div class="alert alert-danger mb-4" role="alert">
                        <div class="fw-semibold mb-1">Không thể cập nhật thông tin:</div>
                        <ul class="mb-0 ps-3 small">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('users.update', $user->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row g-3 mb-4">
                        <div class="col-12 col-md-4">
                            <label for="role" class="form-label">Vai trò tài khoản</label>
                            <select class="form-select" id="role" name="role" required>
                                <option value="buyer" {{ $user->role === 'buyer' ? 'selected' : '' }}>Buyer (Người mua)</option>
                                <option value="seller" {{ $user->role === 'seller' ? 'selected' : '' }}>Seller (Người bán)</option>
                            </select>
                        </div>

                        <div class="col-12 col-md-4">
                            <label for="status" class="form-label">Trạng thái tài khoản</label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="active" {{ $user->status === 'active' ? 'selected' : '' }}>Hoạt động (Active)</option>
                                <option value="inactive" {{ $user->status === 'inactive' ? 'selected' : '' }}>Tạm ngưng (Inactive)</option>
                            </select>
                        </div>

                        <div class="col-12 col-md-4">
                            <label for="ekyc" class="form-label">Trạng thái xác minh eKYC</label>
                            <select class="form-select" id="ekyc" name="ekyc_status" required>
                                <option value="not_submitted" {{ $user->ekyc_status === 'not_submitted' ? 'selected' : '' }}>Chưa thêm eKYC</option>
                                <option value="pending" {{ $user->ekyc_status === 'pending' ? 'selected' : '' }}>Chờ duyệt</option>
                                <option value="verified" {{ $user->ekyc_status === 'verified' ? 'selected' : '' }}>Đã xác nhận</option>
                                <option value="rejected" {{ $user->ekyc_status === 'rejected' ? 'selected' : '' }}>Bị từ chối</option>
                            </select>
                        </div>
                    </div>

                    @if ($user->img)
                        <div class="mb-4 pb-4 border-bottom">
                            <h2 class="h6 mb-3">Ảnh đại diện hiện tại</h2>
                            <div class="kyc-preview-card d-inline-block" style="max-width: 220px;">
                                <img src="{{ asset('storage/' . $user->img) }}" alt="User Image" class="mb-2">
                                <div class="form-check text-start">
                                    <input class="form-check-input" type="checkbox" name="delete_image" value="1" id="deleteImage">
                                    <label class="form-check-label small" for="deleteImage">Xóa ảnh đại diện</label>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if ($user->cccd_front_image || $user->cccd_back_image || $user->cccd_front_image_path || $user->cccd_back_image_path || $user->cccd_selfie_image_path)
                        <div class="mb-4">
                            <h2 class="h6 mb-3">Hồ sơ xác minh CCCD / eKYC</h2>
                            <div class="row g-3">
                                @if ($user->cccd_front_image_path)
                                    <div class="col-12 col-md-4">
                                        <div class="kyc-preview-card">
                                            <div class="small fw-medium mb-2">Mặt trước CCCD</div>
                                            <img src="{{ route('admin.kyc.image', ['type' => 'front', 'userId' => $user->id]) }}"
                                                alt="CCCD Front Image" class="mb-2">
                                            <div class="form-check text-start">
                                                <input class="form-check-input" type="checkbox" name="delete_cccd_front_image" value="1" id="deleteCccdFrontImage">
                                                <label class="form-check-label small" for="deleteCccdFrontImage">Xóa ảnh mặt trước</label>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                @if ($user->cccd_back_image_path)
                                    <div class="col-12 col-md-4">
                                        <div class="kyc-preview-card">
                                            <div class="small fw-medium mb-2">Mặt sau CCCD</div>
                                            <img src="{{ route('admin.kyc.image', ['type' => 'back', 'userId' => $user->id]) }}"
                                                alt="CCCD Back Image" class="mb-2">
                                            <div class="form-check text-start">
                                                <input class="form-check-input" type="checkbox" name="delete_cccd_back_image" value="1" id="deleteCccdBackImage">
                                                <label class="form-check-label small" for="deleteCccdBackImage">Xóa ảnh mặt sau</label>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                @if ($user->cccd_selfie_image_path)
                                    <div class="col-12 col-md-4">
                                        <div class="kyc-preview-card">
                                            <div class="small fw-medium mb-2">Ảnh chân dung đối chiếu</div>
                                            <img src="{{ route('admin.kyc.image', ['type' => 'selfie', 'userId' => $user->id]) }}"
                                                alt="CCCD Selfie Image" class="mb-2">
                                            <div class="form-check text-start">
                                                <input class="form-check-input" type="checkbox" name="delete_cccd_selfie_image" value="1" id="deleteCccdSelfieImage">
                                                <label class="form-check-label small" for="deleteCccdSelfieImage">Xóa ảnh chân dung</label>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif

                    <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                        <a href="{{ route('admin.users.manager') }}" class="btn btn-outline-secondary">Hủy bỏ</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check2 me-1"></i> Cập nhật tài khoản
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
