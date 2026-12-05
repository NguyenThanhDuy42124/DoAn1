<nav class="navbar navbar-expand-lg storefront-navbar fixed-top" aria-label="Điều hướng chính">
    <div class="container">
        <a class="navbar-brand brand-lockup me-3" href="/">
            <span class="brand-mark" aria-hidden="true">
                <i class="bi bi-phone"></i>
            </span>
            <span class="brand-wordmark">
                <span class="brand-wordmark-primary">DDK</span>
                <span class="brand-wordmark-sub">Mobile Market</span>
            </span>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarsExample09"
            aria-controls="navbarsExample09" aria-expanded="false" aria-label="Mở menu điều hướng">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse gap-lg-3" id="navbarsExample09">
            <ul class="navbar-nav me-lg-2">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle d-inline-flex align-items-center gap-2" href="#"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-grid"></i>
                        <span>Danh mục</span>
                    </a>

                    <div class="dropdown-menu mega-menu">
                        <div class="mega-menu-inner-container">
                            <div class="col-lg-3 col-md-4 mega-menu-column-1">
                                <ul class="list-unstyled mb-0 py-2">
                                    @foreach ($navbar_categories as $index => $category)
                                        <li class="mega-menu-item {{ $index == 0 ? 'active' : '' }}"
                                            data-target="#menu-cat-{{ $category->id }}">
                                            <a href="{{ route('products.list', ['category' => $category->id]) }}">
                                                <i class="bi bi-tag"></i>
                                                <span>{{ $category->name }}</span>
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>

                            <div class="col-lg-9 col-md-8 mega-menu-column-2 p-4">
                                @foreach ($navbar_categories as $index => $category)
                                    <div class="mega-menu-content {{ $index == 0 ? 'active' : '' }}"
                                        id="menu-cat-{{ $category->id }}">
                                        <h5 class="mb-3">Thương hiệu {{ $category->name }}</h5>

                                        <div class="row row-cols-2 row-cols-md-3 g-2 mega-brand-list">
                                            @foreach ($navbar_brands as $brand)
                                                <div class="col">
                                                    <a href="{{ route('products.list', ['category' => $category->id, 'brand' => $brand->id]) }}"
                                                        class="mega-brand-link"
                                                        data-base-href="{{ route('products.list', ['category' => $category->id, 'brand' => $brand->id]) }}">
                                                        {{ $brand->name }}
                                                    </a>
                                                </div>
                                            @endforeach
                                        </div>

                                        <hr class="my-4">
                                        <div class="mega-price-filter">
                                            <label for="mega-price-{{ $category->id }}" class="form-label mb-2">
                                                Lọc theo mức giá
                                            </label>
                                            <select class="form-select form-select-sm mega-price-select"
                                                id="mega-price-{{ $category->id }}">
                                                <option value="">Tất cả mức giá</option>
                                                <option value="0-5000000">Dưới 5 triệu</option>
                                                <option value="5000000-10000000">5 - 10 triệu</option>
                                                <option value="10000000-20000000">10 - 20 triệu</option>
                                                <option value="20000000-">Trên 20 triệu</option>
                                            </select>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </li>
            </ul>

            <form class="storefront-search" role="search" action="{{ route('products.list') }}" method="GET">
                <input class="form-control" type="search" placeholder="Tìm sản phẩm, thương hiệu"
                    aria-label="Tìm kiếm sản phẩm" name="search" value="{{ request('search') }}">
                <button class="storefront-search-btn" type="submit" aria-label="Tìm kiếm">
                    <i class="bi bi-search"></i>
                </button>
            </form>

            <div class="d-flex align-items-lg-center flex-column flex-lg-row gap-2 ms-lg-auto">
                <a href="#" class="location-display" data-bs-toggle="modal" data-bs-target="#locationModal">
                    <i class="bi bi-geo-alt"></i>
                    <span class="location-text" id="user-location-text">Chọn vị trí</span>
                    <i class="bi bi-chevron-right location-chevron"></i>
                </a>

                <ul class="navbar-nav align-items-lg-center">
                    @if (Auth::check())
                        <li class="nav-item dropdown">
                            <a href="#" class="nav-link d-inline-flex align-items-center gap-2 dropdown-toggle"
                                id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                @if (Auth::user()->img == '')
                                    <img src="{{ asset('storage/profile_images/default.jpg') }}"
                                        alt="{{ Auth::user()->name }}" class="nav-avatar-img">
                                @else
                                    <img src="{{ asset('storage/' . Auth::user()->img) }}"
                                        alt="{{ Auth::user()->name }}" class="nav-avatar-img">
                                @endif
                                <span>{{ Auth::user()->name }}</span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                                <li>
                                    <a class="dropdown-item" href="/dashboard">
                                        <i class="bi bi-person me-2"></i> Tài khoản của tôi
                                    </a>
                                </li>

                                @if (Auth::user()->role == 'seller')
                                    <li>
                                        <a class="dropdown-item text-primary fw-medium"
                                            href="{{ route('switchRole', 'seller') }}">
                                            <i class="bi bi-shop me-2"></i> Kênh người bán
                                        </a>
                                    </li>
                                @endif

                                @if (Auth::user()->role == 'admin')
                                    <li>
                                        <a class="dropdown-item text-primary fw-medium"
                                            href="{{ route('switchRole', 'admin') }}">
                                            <i class="bi bi-shield-check me-2"></i> Trang quản trị
                                        </a>
                                    </li>
                                @endif

                                @if (Auth::user()->role == 'seller' || Auth::user()->role == 'admin')
                                    <li><hr class="dropdown-divider"></li>
                                @endif

                                <li>
                                    <a href="{{ route('buyer.carts.index') }}"
                                        class="dropdown-item d-flex justify-content-between align-items-center">
                                        <span><i class="bi bi-bag me-2"></i> Giỏ hàng</span>
                                        @if ($totalItems > 0)
                                            <span class="badge bg-primary rounded-pill tabular-nums">{{ $totalItems }}</span>
                                        @endif
                                    </a>
                                </li>

                                <li>
                                    <a class="dropdown-item d-flex justify-content-between align-items-center"
                                        href="{{ route('notifications.index') }}">
                                        <span><i class="bi bi-bell me-2"></i> Thông báo</span>
                                        @php
                                            $unreadCount = \App\Models\Notification::where('user_id', auth()->id())
                                                ->where('is_read', false)
                                                ->count();
                                        @endphp
                                        @if ($unreadCount > 0)
                                            <span class="badge bg-danger rounded-pill tabular-nums">{{ $unreadCount }}</span>
                                        @endif
                                    </a>
                                </li>

                                <li><hr class="dropdown-divider"></li>

                                <li>
                                    <form action="/logout" method="POST" class="m-0">
                                        @csrf
                                        <button class="dropdown-item text-danger" type="submit">
                                            <i class="bi bi-box-arrow-right me-2"></i> Đăng xuất
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item">
                            <a href="/login" class="nav-login-link">
                                <i class="bi bi-person"></i>
                                <span>Đăng nhập</span>
                            </a>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
    </div>
</nav>

<div class="modal fade" id="locationModal" tabindex="-1" aria-labelledby="locationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="locationModalLabel">Chọn tỉnh, thành phố</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <input type="search" class="form-control" id="location-search-input"
                        placeholder="Tìm tỉnh, thành phố" aria-label="Tìm tỉnh thành">
                </div>

                <div class="row row-cols-2 row-cols-md-3 g-2" id="location-list-container">
                    @foreach ([
                        'An Giang', 'Bắc Ninh', 'Bạc Liêu', 'Cà Mau', 'Cao Bằng', 'Đắk Lắk',
                        'Điện Biên', 'Đồng Nai', 'Đồng Tháp', 'Gia Lai', 'Hà Tĩnh', 'Hưng Yên',
                        'Khánh Hòa', 'Lai Châu', 'Lâm Đồng', 'Lạng Sơn', 'Lào Cai', 'Nghệ An',
                        'Ninh Bình', 'Phú Thọ', 'Quảng Ngãi', 'Quảng Ninh', 'Quảng Trị', 'Sơn La',
                        'Tây Ninh', 'Thái Nguyên', 'Thanh Hóa', 'Trà Vinh', 'TP. Cần Thơ',
                        'TP. Đà Nẵng', 'TP. Hà Nội', 'TP. Hải Phòng', 'TP. Hồ Chí Minh', 'TP. Huế',
                        'Tuyên Quang', 'Vĩnh Long',
                    ] as $province)
                        <div>
                            <a href="#" class="location-select-item" data-location="{{ $province }}">
                                <span>{{ $province }}</span>
                                <i class="bi bi-check-lg location-check-icon"></i>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<script data-livewire-eval="false">
    document.addEventListener("DOMContentLoaded", function() {
        const menuItems = document.querySelectorAll('.mega-menu-item');
        const menuContents = document.querySelectorAll('.mega-menu-content');
        const priceSelects = document.querySelectorAll('.mega-price-select');

        menuItems.forEach(item => {
            item.addEventListener('mouseenter', function() {
                menuItems.forEach(i => i.classList.remove('active'));
                menuContents.forEach(c => c.classList.remove('active'));
                this.classList.add('active');
                const targetId = this.getAttribute('data-target');
                const activeContent = document.querySelector(targetId);
                if (activeContent) {
                    activeContent.classList.add('active');
                    const currentSelect = activeContent.querySelector('.mega-price-select');
                    if (currentSelect) {
                        updateBrandLinks(activeContent, currentSelect.value);
                    }
                }
            });
        });

        priceSelects.forEach(select => {
            select.addEventListener('change', function() {
                const activeContent = this.closest('.mega-menu-content');
                if (activeContent) {
                    updateBrandLinks(activeContent, this.value);
                }
            });
        });

        function updateBrandLinks(contentPanel, priceRange) {
            const brandLinks = contentPanel.querySelectorAll('.mega-brand-link');
            brandLinks.forEach(link => {
                const baseHref = link.getAttribute('data-base-href');
                if (priceRange) {
                    const separator = baseHref.includes('?') ? '&' : '?';
                    link.setAttribute('href', `${baseHref}${separator}price_range=${priceRange}`);
                } else {
                    link.setAttribute('href', baseHref);
                }
            });
        }

        const initialActiveContent = document.querySelector('.mega-menu-content.active');
        if (initialActiveContent) {
            const initialSelect = initialActiveContent.querySelector('.mega-price-select');
            if (initialSelect) {
                updateBrandLinks(initialActiveContent, initialSelect.value);
            }
        }

        const overlay = document.createElement('div');
        overlay.className = 'page-overlay';
        document.body.appendChild(overlay);
        const dropdownElement = document.querySelector('.storefront-navbar .nav-item.dropdown');
        if (dropdownElement) {
            dropdownElement.addEventListener('show.bs.dropdown', function() {
                overlay.classList.add('show');
            });
            dropdownElement.addEventListener('hide.bs.dropdown', function() {
                overlay.classList.remove('show');
            });
        }

        const locationTextElement = document.getElementById('user-location-text');
        const locationModalEl = document.getElementById('locationModal');
        if (!locationTextElement || !locationModalEl) return;

        const locationModalInstance = new bootstrap.Modal(locationModalEl);
        const searchInput = document.getElementById('location-search-input');
        const listContainer = document.getElementById('location-list-container');
        const locationItems = listContainer.querySelectorAll('div');

        const defaultLocationText = "Chọn vị trí";
        const chosenLocationKey = 'userChosenLocation';
        const detectedLocationKey = 'userDetectedLocation';

        loadLocation();

        listContainer.addEventListener('click', function(e) {
            const clickedLink = e.target.closest('.location-select-item');
            if (clickedLink) {
                e.preventDefault();
                const selectedLocation = clickedLink.dataset.location;
                locationTextElement.textContent = selectedLocation;
                localStorage.setItem(chosenLocationKey, selectedLocation);
                sessionStorage.removeItem(detectedLocationKey);

                listContainer.querySelectorAll('.location-select-item').forEach(link => {
                    link.classList.remove('active');
                });
                clickedLink.classList.add('active');
                locationModalInstance.hide();
            }
        });

        searchInput.addEventListener('input', function() {
            const filter = searchInput.value.toLowerCase().trim();
            locationItems.forEach(itemWrapper => {
                const link = itemWrapper.querySelector('.location-select-item');
                const textElement = link?.querySelector('span');
                if (textElement) {
                    const text = textElement.textContent.toLowerCase();
                    itemWrapper.style.display = text.includes(filter) ? 'block' : 'none';
                }
            });
        });

        locationModalEl.addEventListener('show.bs.modal', function() {
            searchInput.value = '';
            locationItems.forEach(itemWrapper => {
                itemWrapper.style.display = 'block';
            });

            const currentSavedLocation = localStorage.getItem(chosenLocationKey) || sessionStorage.getItem(detectedLocationKey);
            listContainer.querySelectorAll('.location-select-item').forEach(link => {
                link.classList.toggle('active', link.dataset.location === currentSavedLocation);
            });
        });

        function loadLocation() {
            const chosenLocation = localStorage.getItem(chosenLocationKey);
            const detectedLocation = sessionStorage.getItem(detectedLocationKey);

            if (chosenLocation) {
                locationTextElement.textContent = chosenLocation;
            } else if (detectedLocation) {
                locationTextElement.textContent = detectedLocation;
                runGeolocation();
            } else {
                locationTextElement.textContent = "Đang định vị";
                runGeolocation();
            }
        }

        function runGeolocation() {
            if (localStorage.getItem(chosenLocationKey)) return;
            if ("geolocation" in navigator) {
                navigator.geolocation.getCurrentPosition(handleGeoSuccess, handleGeoError);
            } else {
                locationTextElement.textContent = defaultLocationText;
            }
        }

        function handleGeoSuccess(position) {
            if (localStorage.getItem(chosenLocationKey)) return;
            const apiUrl = `https://api.bigdatacloud.net/data/reverse-geocode-client?latitude=${position.coords.latitude}&longitude=${position.coords.longitude}&localityLanguage=vi`;
            fetch(apiUrl)
                .then(response => response.json())
                .then(data => {
                    const locationName = data.principalSubdivision || data.city;
                    if (locationName && !localStorage.getItem(chosenLocationKey)) {
                        locationTextElement.textContent = locationName;
                        sessionStorage.setItem(detectedLocationKey, locationName);
                    } else if (!localStorage.getItem(chosenLocationKey)) {
                        locationTextElement.textContent = defaultLocationText;
                    }
                })
                .catch(() => {
                    if (!localStorage.getItem(chosenLocationKey)) {
                        locationTextElement.textContent = defaultLocationText;
                    }
                });
        }

        function handleGeoError() {
            if (!localStorage.getItem(chosenLocationKey)) {
                locationTextElement.textContent = defaultLocationText;
            }
        }
    });
</script>
