<div class="container-fluid px-0">
    <div class="dashboard-page-header">
        <div>
            <h1 class="dashboard-page-title">
                {{ $productId ? 'Chỉnh sửa sản phẩm' : 'Đăng sản phẩm mới' }}
            </h1>
            <p class="dashboard-page-subtitle">Điền đầy đủ thông số kỹ thuật, giá bán và hình ảnh thực tế của thiết bị.</p>
        </div>
        <a href="{{ route('seller.products.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Quay lại danh sách
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger mb-4" role="alert">
            <div class="fw-semibold mb-1">Vui lòng kiểm tra lại thông tin:</div>
            <ul class="mb-0 ps-3 small">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form wire:submit.prevent="save">
        <div class="row g-4">
            <div class="col-12 col-lg-8">
                <div class="dashboard-card mb-4">
                    <div class="dashboard-card-header">
                        <h2 class="dashboard-card-title">Thông tin cơ bản</h2>
                    </div>
                    <div class="dashboard-card-body row g-3">
                        <div class="col-12 col-md-6">
                            <label for="category_id" class="form-label">Danh mục <span class="text-danger">*</span></label>
                            <select wire:model.live="category_id" id="category_id"
                                class="form-select @error('category_id') is-invalid @enderror" required>
                                <option value="">-- Chọn danh mục --</option>
                                @foreach ($allCategories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="brand_id" class="form-label">Thương hiệu</label>
                            <select wire:model="brand_id" id="brand_id"
                                class="form-select @error('brand_id') is-invalid @enderror">
                                <option value="">-- Chọn thương hiệu --</option>
                                @foreach ($allBrands as $brand)
                                    <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                                @endforeach
                            </select>
                            @error('brand_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="name" class="form-label">Tên sản phẩm <span class="text-danger">*</span></label>
                            <input type="text" wire:model="name" id="name"
                                class="form-control @error('name') is-invalid @enderror"
                                placeholder="VD: iPhone 15 Pro Max 256GB VN/A" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="description" class="form-label">Mô tả chi tiết</label>
                            <textarea wire:model.defer="description" id="description"
                                class="form-control @error('description') is-invalid @enderror"
                                rows="5" placeholder="Mô tả tình trạng máy, bảo hành, phụ kiện đi kèm..."></textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                @if ($categoryAttributes->isNotEmpty())
                    <div class="dashboard-card">
                        <div class="dashboard-card-header">
                            <h2 class="dashboard-card-title">Thông số kỹ thuật theo danh mục</h2>
                        </div>
                        <div class="dashboard-card-body row g-3">
                            @foreach ($categoryAttributes as $attribute)
                                <div class="col-12 col-md-6" wire:key="attribute-{{ $attribute->id }}">
                                    <label for="attribute-{{ $attribute->id }}" class="form-label">
                                        {{ $attribute->name }}
                                    </label>

                                    @if ($attribute->type == 'text')
                                        <input type="text"
                                            wire:model.defer="attributeValues.{{ $attribute->id }}"
                                            id="attribute-{{ $attribute->id }}"
                                            class="form-control @error('attributeValues.' . $attribute->id) is-invalid @enderror">
                                    @elseif ($attribute->type == 'number')
                                        <div class="input-group">
                                            <input type="number" step="any"
                                                wire:model.defer="attributeValues.{{ $attribute->id }}"
                                                id="attribute-{{ $attribute->id }}"
                                                class="form-control @error('attributeValues.' . $attribute->id) is-invalid @enderror">
                                            @if ($attribute->unit)
                                                <span class="input-group-text">{{ $attribute->unit }}</span>
                                            @endif
                                        </div>
                                    @elseif ($attribute->type == 'select')
                                        <select wire:model.defer="attributeValues.{{ $attribute->id }}"
                                            id="attribute-{{ $attribute->id }}"
                                            class="form-select @error('attributeValues.' . $attribute->id) is-invalid @enderror">
                                            <option value="">-- Chọn {{ $attribute->name }} --</option>
                                            @foreach ($attribute->options as $option)
                                                <option value="{{ $option->value }}">{{ $option->value }}</option>
                                            @endforeach
                                        </select>
                                    @endif

                                    @error('attributeValues.' . $attribute->id)
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <div class="col-12 col-lg-4">
                <div class="dashboard-card mb-4">
                    <div class="dashboard-card-header">
                        <h2 class="dashboard-card-title">Giá bán &amp; Tồn kho</h2>
                    </div>
                    <div class="dashboard-card-body">
                        <div class="mb-3">
                            <label for="price" class="form-label">Giá bán (VND) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" min="0" step="1000" wire:model="price" id="price"
                                    class="form-control font-mono @error('price') is-invalid @enderror" required>
                                <span class="input-group-text">đ</span>
                            </div>
                            @error('price')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        @if ($productId)
                            <div>
                                <label for="stock" class="form-label">Số lượng tồn kho</label>
                                <input type="number" wire:model.defer="stock" id="stock"
                                    class="form-control font-mono bg-light" readonly>
                                <div class="d-flex gap-2 mt-2">
                                    <a href="{{ route('seller.stock.history', ['action' => 'import', 'product_id' => $productId]) }}"
                                        class="btn btn-outline-primary btn-sm flex-fill">
                                        <i class="bi bi-plus-circle me-1"></i> Nhập kho
                                    </a>
                                    <a href="{{ route('seller.stock.history', ['action' => 'export', 'product_id' => $productId]) }}"
                                        class="btn btn-outline-secondary btn-sm flex-fill">
                                        <i class="bi bi-dash-circle me-1"></i> Xuất kho
                                    </a>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="dashboard-card mb-4">
                    <div class="dashboard-card-header">
                        <h2 class="dashboard-card-title">Hình ảnh sản phẩm</h2>
                    </div>
                    <div class="dashboard-card-body">
                        @if ($productId && !empty($existingImages))
                            <div class="small text-muted mb-2">Ảnh hiện tại:</div>
                            <div class="row g-2 mb-3">
                                @foreach ($existingImages as $img)
                                    <div class="col-4 existing-image-thumb" wire:key="existing-img-{{ $img['id'] }}">
                                        <div class="media-thumb-card">
                                            <img src="{{ asset('storage/' . $img['image_path']) }}" alt="Ảnh sản phẩm" style="height: 84px;">
                                            <button type="button" class="media-thumb-remove"
                                                wire:click.prevent="removeExistingImage({{ $img['id'] }})"
                                                aria-label="Xóa ảnh">
                                                <i class="bi bi-x"></i>
                                            </button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        <label for="images" class="form-label">Tải ảnh mới</label>
                        <input type="file" wire:model="images" id="images"
                            class="form-control @error('images.*') is-invalid @enderror" multiple accept="image/*">
                        @error('images.*')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <div wire:loading wire:target="images" class="mt-2 small text-primary">
                            <span class="spinner-border spinner-border-sm me-1"></span> Đang tải ảnh lên...
                        </div>

                        @if ($images)
                            <div class="row g-2 mt-2">
                                @foreach ($images as $index => $image)
                                    <div class="col-4 new-image-thumb" wire:key="new-img-{{ $index }}">
                                        <div class="media-thumb-card">
                                            <img src="{{ $image->temporaryUrl() }}" alt="Ảnh mới" style="height: 84px;">
                                            <button type="button" class="media-thumb-remove"
                                                wire:click.prevent="removeNewImage({{ $index }})"
                                                aria-label="Xóa ảnh mới">
                                                <i class="bi bi-x"></i>
                                            </button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <a href="{{ route('seller.products.index') }}" class="btn btn-outline-secondary flex-fill">Hủy</a>
                    <button type="submit" class="btn btn-primary flex-fill" wire:loading.attr="disabled">
                        <span wire:loading wire:target="save" class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>
                        <span wire:loading.remove wire:target="save">
                            {{ $productId ? 'Cập nhật sản phẩm' : 'Lưu sản phẩm' }}
                        </span>
                        <span wire:loading wire:target="save">Đang lưu...</span>
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
