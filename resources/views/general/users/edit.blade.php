@extends('layouts.app')

@section('title', 'Chỉnh sửa hồ sơ')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-1">Chỉnh sửa thông tin cá nhân</h1>
                    <p class="text-muted small mb-0">Cập nhật hồ sơ, địa chỉ giao hàng và tài liệu xác thực eKYC</p>
                </div>
                <a href="{{ route('dashboard') }}" class="btn btn-outline-primary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i> Quay lại
                </a>
            </div>

            @if (session()->has('message'))
                <div class="alert alert-success mb-4">{{ session('message') }}</div>
            @endif
            @if (session()->has('error'))
                <div class="alert alert-danger mb-4">{{ session('error') }}</div>
            @endif

            <div class="surface-card p-4 p-md-5">
                <form action="{{ route('general.users.update', $user->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="avatar-preview-wrapper">
                        @if ($user->img == '' || $user->img == null)
                            <img id="preview" src="{{ asset('storage/profile_images/default.jpg') }}" alt="Ảnh đại diện mặc định" class="avatar-preview">
                        @else
                            <img id="preview" src="{{ asset('storage/' . $user->img) }}" alt="Ảnh đại diện" class="avatar-preview">
                        @endif
                    </div>

                    <div class="mb-4">
                        <label for="img" class="form-label">Thay đổi ảnh đại diện</label>
                        <input type="file" class="form-control" id="img" name="img" accept="image/*">
                        @error('img') <span class="text-danger small d-block mt-1">{{ $message }}</span> @enderror
                    </div>

                    <hr class="my-4">

                    <div class="mb-3">
                        <label for="name" class="form-label">Họ và tên</label>
                        <input type="text" class="form-control" id="name" name="name"
                            value="{{ old('name', $user->name) }}" placeholder="Nhập họ và tên đầy đủ" required>
                        @error('name') <span class="text-danger small d-block mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email"
                            value="{{ old('email', $user->email) }}" placeholder="Nhập địa chỉ email" required>
                        @error('email') <span class="text-danger small d-block mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="phoneNumber" class="form-label">Số điện thoại</label>
                            <input type="text" class="form-control font-mono" id="phoneNumber" name="phoneNumber"
                                value="{{ old('phoneNumber', $user->phoneNumber) }}" placeholder="Nhập số điện thoại" required>
                            @error('phoneNumber') <span class="text-danger small d-block mt-1">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="dateOfBirth" class="form-label">Ngày sinh</label>
                            <input type="date" class="form-control" id="dateOfBirth" name="dateOfBirth"
                                value="{{ old('dateOfBirth', $user->dateOfBirth) }}" required>
                            @error('dateOfBirth') <span class="text-danger small d-block mt-1">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="gender" class="form-label">Giới tính</label>
                        <select id="gender" name="gender" class="form-select" required>
                            <option value="male" {{ old('gender', $user->gender) === 'male' ? 'selected' : '' }}>Nam</option>
                            <option value="female" {{ old('gender', $user->gender) === 'female' ? 'selected' : '' }}>Nữ</option>
                            <option value="other" {{ old('gender', $user->gender) === 'other' ? 'selected' : '' }}>Khác</option>
                        </select>
                        @error('gender') <span class="text-danger small d-block mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label for="address" class="form-label mb-0">
                                @if (Auth::user()->role == 'buyer')
                                    Địa chỉ giao hàng
                                @elseif (Auth::user()->role == 'seller')
                                    Địa chỉ cửa hàng
                                @else
                                    Địa chỉ
                                @endif
                            </label>
                            <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none" id="use-current-location">
                                <i class="bi bi-geo-alt me-1"></i> Dùng vị trí đã lưu
                            </button>
                        </div>

                        <input type="text" class="form-control" id="address" name="address"
                            value="{{ old('address', $user->address) }}"
                            placeholder="{{ Auth::user()->role == 'seller' ? 'Nhập địa chỉ cửa hàng' : 'Nhập địa chỉ giao hàng' }}" required>
                        @error('address') <span class="text-danger small d-block mt-1">{{ $message }}</span> @enderror
                    </div>

                    @if (Auth::user()->role == 'seller')
                        <div class="mb-3">
                            <label for="shop_name" class="form-label">Tên cửa hàng</label>
                            <input type="text" class="form-control" id="shop_name" name="shop_name"
                                value="{{ old('shop_name', $user->shop_name) }}" placeholder="Nhập tên cửa hàng" required>
                            @error('shop_name') <span class="text-danger small d-block mt-1">{{ $message }}</span> @enderror
                        </div>
                    @endif

                    <div class="mt-4 pt-4 border-top">
                        <h2 class="h5 mb-1">Xác thực eKYC</h2>
                        <p class="text-muted small mb-3">Tải lên ảnh giấy tờ tùy thân và ảnh chân dung để xác minh danh tính.</p>

                        <div class="row g-3">
                            <div class="col-md-4">
                                <label for="cccd_front_image" class="form-label">Mặt trước CCCD</label>
                                <input type="file" class="form-control form-control-sm" id="cccd_front_image" name="cccd_front_image" accept="image/*">
                                <img id="cccd_front_preview" class="img-thumbnail mt-2" style="max-width: 100%; display: none;" alt="Xem trước mặt trước CCCD">
                                @error('cccd_front_image') <span class="text-danger small d-block mt-1">{{ $message }}</span> @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="cccd_back_image" class="form-label">Mặt sau CCCD</label>
                                <input type="file" class="form-control form-control-sm" id="cccd_back_image" name="cccd_back_image" accept="image/*">
                                <img id="cccd_back_preview" class="img-thumbnail mt-2" style="max-width: 100%; display: none;" alt="Xem trước mặt sau CCCD">
                                @error('cccd_back_image') <span class="text-danger small d-block mt-1">{{ $message }}</span> @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="selfie_image" class="form-label">Ảnh chân dung</label>
                                <input type="file" class="form-control form-control-sm" id="selfie_image" name="selfie_image" accept="image/*">
                                <img id="selfie_preview" class="img-thumbnail mt-2" style="max-width: 100%; display: none;" alt="Xem trước ảnh chân dung">
                                @error('selfie_image') <span class="text-danger small d-block mt-1">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-top">
                        <button type="submit" class="btn btn-primary w-100 py-2">Lưu thay đổi</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const useLocationBtn = document.getElementById('use-current-location');
        if (useLocationBtn) {
            useLocationBtn.addEventListener('click', function() {
                const chosenLocation = localStorage.getItem('userChosenLocation');
                const detectedLocation = sessionStorage.getItem('userDetectedLocation');
                const authoritativeLocation = chosenLocation || detectedLocation;
                const addressInput = document.getElementById('address');

                if (authoritativeLocation && addressInput) {
                    const currentAddress = addressInput.value.trim();
                    if (currentAddress && !currentAddress.toLowerCase().includes(authoritativeLocation.toLowerCase())) {
                        addressInput.value = currentAddress + ', ' + authoritativeLocation;
                    } else if (!currentAddress) {
                        addressInput.value = authoritativeLocation;
                    }
                } else {
                    alert('Không tìm thấy vị trí đã lưu. Vui lòng chọn vị trí trên thanh điều hướng trước.');
                }
            });
        }

        const bindPreview = (inputId, previewId, keepOnEmpty = false) => {
            const input = document.getElementById(inputId);
            const preview = document.getElementById(previewId);
            if (!input || !preview) return;
            input.addEventListener('change', function(event) {
                const file = event.target.files[0];
                if (file) {
                    preview.src = URL.createObjectURL(file);
                    preview.style.display = 'block';
                } else if (!keepOnEmpty) {
                    preview.style.display = 'none';
                }
            });
        };

        bindPreview('img', 'preview', true);
        bindPreview('cccd_front_image', 'cccd_front_preview');
        bindPreview('cccd_back_image', 'cccd_back_preview');
        bindPreview('selfie_image', 'selfie_preview');
    });
</script>
@endpush
