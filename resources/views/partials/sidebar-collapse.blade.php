<div id="miniSidebar">
    <div class="brand-logo">
        <a class="d-none d-md-flex align-items-center gap-2" href="{{ route('dashboard') }}">
            <img src="{{ asset('images.brand.logo.logo-icon') }}" alt="" />
            <span class="fw-bold fs-4  site-logo-text">Dasher</span>
        </a>
    </div>
    <ul class="navbar-nav flex-column  ">


        <!-- Nav item -->
        <li class="nav-item">
            <a class="nav-link" href="{{route('produk.index')}}"><span class="nav-icon"><svg xmlns="http://www.w3.org/2000/svg"
                        width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                        class="icon icon-tabler icons-tabler-outline icon-tabler-shopping-bag">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path
                            d="M6.331 8h11.339a2 2 0 0 1 1.977 2.304l-1.255 8.152a3 3 0 0 1 -2.966 2.544h-6.852a3 3 0 0 1 -2.965 -2.544l-1.255 -8.152a2 2 0 0 1 1.977 -2.304z" />
                        <path d="M9 11v-5a3 3 0 0 1 6 0v5" />
                    </svg></span> <span class="text">Produk</span></a>
        </li>

        <!-- Nav item -->
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="{{route('pesanan.index') }}" role="button" data-bs-toggle="dropdown"
                aria-expanded="false">
                <span class="nav-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                        stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-file">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M14 3v4a1 1 0 0 0 1 1h4" />
                        <path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z" />
                    </svg>
                </span>
                <span class="text">Pesanan</span>
            </a>
            <ul class="dropdown-menu flex-column">
                <li class="nav-item">
                    <a class="nav-link" href="{{ asset('pages/error/maintenance.html') }}">Maintenance</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ asset('pages/error/404-error.html') }}">404 Error</a>
                </li>
            </ul>
        </li>
        <!-- Nav item -->
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="{{route('penjual.index')}}" role="button" data-bs-toggle="dropdown"
                aria-expanded="false">
                <span class="nav-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                        stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-menu-deep">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M4 6h16" />
                        <path d="M7 12h13" />
                        <path d="M10 18h10" />
                    </svg>
                </span>
                <span class="text">Penjual</span>
            </a>
        </li>
        <!-- Nav item -->
    </ul>
</div>


<div class="offcanvasNav offcanvas offcanvas-start" tabindex="-1" id="offcanvasExample"
    aria-labelledby="offcanvasExampleLabel">
    <div class="offcanvas-header">

        <a class="d-flex align-items-center gap-2" href="@webRoot/index.html">
            <img src="{{ asset('assets/images/brand/logo/logo-icon.svg') }}" alt="" />
            <span class="fw-bold fs-4  site-logo-text">Dasher</span>
        </a>

        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body p-0">
        <ul class="navbar-nav flex-column  ">
            <!-- Nav item -->
            <li class="nav-item">
                <a class="nav-link" href="{{route('produk.index')}}"><span class="nav-icon"><svg
                            xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                            stroke-linejoin="round"
                            class="icon icon-tabler icons-tabler-outline icon-tabler-shopping-bag">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path
                                d="M6.331 8h11.339a2 2 0 0 1 1.977 2.304l-1.255 8.152a3 3 0 0 1 -2.966 2.544h-6.852a3 3 0 0 1 -2.965 -2.544l-1.255 -8.152a2 2 0 0 1 1.977 -2.304z" />
                            <path d="M9 11v-5a3 3 0 0 1 6 0v5" />
                        </svg></span> <span class="text">Produk</span></a>
            </li>
            <!-- Nav item -->

            <li class="nav-item">
                <a class="nav-link" href="@webRoot/dashboard/finance.html"><span class="nav-icon"><svg
                            xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                            stroke-linejoin="round"
                            class="icon icon-tabler icons-tabler-outline icon-tabler-brand-mastercard">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M14 12m-3 0a3 3 0 1 0 6 0a3 3 0 1 0 -6 0" />
                            <path d="M12 9.765a3 3 0 1 0 0 4.47" />
                            <path d="M3 5m0 2a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2z" />
                        </svg></span> <span class="text">Finance</span></a>
            </li>
            <!-- Nav item -->
            <li class="nav-item">
                <a class="nav-link" href="@webRoot/dashboard/blog.html"><span class="nav-icon"><svg
                            xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                            stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-news">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path
                                d="M16 6h3a1 1 0 0 1 1 1v11a2 2 0 0 1 -4 0v-13a1 1 0 0 0 -1 -1h-10a1 1 0 0 0 -1 1v12a3 3 0 0 0 3 3h11" />
                            <path d="M8 8l4 0" />
                            <path d="M8 12l4 0" />
                            <path d="M8 16l4 0" />
                        </svg></span> <span class="text">Blog</span></a>
            </li>
            <!-- Nav item -->
            <li class="nav-item">
                <a class="nav-link" href="@webRoot/dashboard/file.html"><span class="nav-icon"><svg
                            xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                            stroke-linejoin="round"
                            class="icon icon-tabler icons-tabler-outline icon-tabler-file-text">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M14 3v4a1 1 0 0 0 1 1h4" />
                            <path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z" />
                            <path d="M9 9l1 0" />
                            <path d="M9 13l6 0" />
                            <path d="M9 17l6 0" />
                        </svg></span> <span class="text">File</span></a>
            </li>

            <!-- Nav item -->
            <li class="nav-item">
                <div class="nav-heading">Apps</div>
                <hr class="mx-5 nav-line mb-1" />
            </li>

            <!-- Nav item -->
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="{{route('produk.index')}}" role="button" data-bs-toggle="dropdown"
                    aria-expanded="false">
                    <span class="nav-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                            stroke-linejoin="round"
                            class="icon icon-tabler icons-tabler-outline icon-tabler-shopping-bag-edit">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path
                                d="M11 21h-2.426a3 3 0 0 1 -2.965 -2.544l-1.255 -8.152a2 2 0 0 1 1.977 -2.304h11.339a2 2 0 0 1 1.977 2.304l-.109 .707" />
                            <path d="M9 11v-5a3 3 0 0 1 6 0v5" />
                            <path d="M18.42 15.61a2.1 2.1 0 0 1 2.97 2.97l-3.39 3.42h-3v-3l3.42 -3.39z" />
                        </svg>
                    </span>
                    <span class="text">Produk</span>
                </a>
                <ul class="dropdown-menu flex-column">
                    <li class="nav-item">
                        <a class="nav-link" href="@webRoot/apps/e-commerce/ecommerce-products.html">Products</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="@webRoot/apps/e-commerce/ecommerce-products-details.html">Product
                            Detail</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="@webRoot/apps/e-commerce/ecommerce-product-edit.html">Add
                            Product</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="@webRoot/apps/e-commerce/ecommerce-cart.html">Shopping cart</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="@webRoot/apps/e-commerce/ecommerce-checkout.html">Checkout</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="@webRoot/apps/e-commerce/ecommerce-customer.html">Customer</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="@webRoot/apps/e-commerce/ecommerce-seller.html">Seller</a>
                    </li>
                </ul>
            </li>

            <!-- Nav item -->
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="{{route('pesanan.index')}}" role="button" data-bs-toggle="dropdown"
                    aria-expanded="false">
                    <span class="nav-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                            stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-file">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M14 3v4a1 1 0 0 0 1 1h4" />
                            <path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z" />
                        </svg>
                    </span>
                    <span class="text">Pesanan</span>
                </a>
            </li>

            <!-- Nav item -->
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="{{route('penjual.index')}}" role="button" data-bs-toggle="dropdown"
                    aria-expanded="false">
                    <span class="nav-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                            stroke-linejoin="round"
                            class="icon icon-tabler icons-tabler-outline icon-tabler-menu-deep">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M4 6h16" />
                            <path d="M7 12h13" />
                            <path d="M10 18h10" />
                        </svg>
                    </span>
                    <span class="text">Penjual</span>
                </a>
            </li>
            <!-- Nav item -->
            <li class="nav-item">
                <a class="nav-link position-relative " href="{{route('produk.index')}}">
                    <span class="nav-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                            stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-tag">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M7.5 7.5m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" />
                            <path
                                d="M3 6v5.172a2 2 0 0 0 .586 1.414l7.71 7.71a2.41 2.41 0 0 0 3.408 0l5.592 -5.592a2.41 2.41 0 0 0 0 -3.408l-7.71 -7.71a2 2 0 0 0 -1.414 -.586h-5.172a3 3 0 0 0 -3 3z" />
                        </svg>
                    </span>
                    <span class="text">Produk
                        <span
                            class="badge bg-info-subtle text-info-emphasis position-absolute end-0 me-2">New</span></span>
                </a>
            </li>
            <!-- Nav item -->
            <li class="nav-item">
                <a class="nav-link position-relative" href="{{ route('penjual.index') }}" aria-label="External Link">
                    <span class="nav-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                            stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-file">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M14 3v4a1 1 0 0 0 1 1h4" />
                            <path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z" />
                        </svg>
                    </span>
                    <span class="text">Penjual</span>

                </a>
            </li>
        </ul>
    </div>
</div>
