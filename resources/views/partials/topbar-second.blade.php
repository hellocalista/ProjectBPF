<div class="navbar-glass navbar navbar-expand-lg px-0 px-lg-4">
    <div class="container-fluid px-lg-0">
        <div class="d-flex align-items-center gap-4">
            <div class="d-block d-lg-none">
                <a class="text-inherit" data-bs-toggle="offcanvas" href="#offcanvasExample" role="button" aria-controls="offcanvasExample">
                    <i class="bi bi-list fs-4"></i>
                </a>
            </div>
            <div class="d-none d-lg-block">
                <a class="sidebar-toggle d-flex texttooltip p-3" href="javascript:void(0)">
                    <i class="bi bi-layout-sidebar-inset fs-4 text-secondary"></i>
                </a>
            </div>
        </div>
        <ul class="list-unstyled d-flex align-items-center mb-0 gap-3">
            <li class="text-end">
                <div class="fw-semibold">{{ auth()->user()->name }}</div>
                <small class="text-secondary">{{ ucfirst(auth()->user()->role) }}</small>
            </li>
            <li class="dropdown">
                <a href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <img src="{{ asset('assets/images/avatar/avatar-1.jpg') }}" alt="Profil" class="avatar avatar-sm rounded-circle" />
                </a>
                <div class="dropdown-menu dropdown-menu-end p-3">
                    <div class="mb-2">
                        <strong>{{ auth()->user()->name }}</strong>
                        <div class="small text-secondary">{{ auth()->user()->email }}</div>
                    </div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm w-100">Keluar</button>
                    </form>
                </div>
            </li>
        </ul>
    </div>
</div>
