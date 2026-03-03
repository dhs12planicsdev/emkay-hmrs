<div>
    <nav class="bg-primary-admin layout-navbar navbar navbar-expand-xl align-items-center bg-navbar-theme"
        id="layout-navbar">
        <div class="container-xxl">
            <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
                <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
                    <i class="bx bx-menu bx-sm"></i>
                </a>
            </div>
            <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">

                <div class="navbar-nav align-items-center">
                    <div class="nav-item navbar-search-wrapper mb-0">
                        <div class="nav-item nav-link d-flex align-items-center px-0">
                            <i class="bx bx-search-alt bx-sm"></i>
                            {{-- <span class="d-none d-md-inline-block">Search (Ctrl+/)</span> --}}
                            <div class="navbar-search-wrapper">
                                <input
                                type="text"
                                class="form-control search-input border-0"
                                placeholder="Search..."
                                aria-label="Search..." />
                                {{-- <i class="bx bx-x bx-sm cursor-pointer"></i> --}}
                            </div>
                        </div>
                    </div>
                </div>
                    
                <ul class="navbar-nav flex-row align-items-center ms-auto">
                    <li class="nav-item navbar-dropdown dropdown-user dropdown">
                        <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);"
                            data-bs-toggle="dropdown">
                            <div class="avatar avatar-online">
                                <img src="{{ Auth::user()->getAvatarUrl(40) }}" alt="{{ Auth::user()->name }}" class="rounded-circle" />
                            </div>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                    <div class="d-flex">
                                        <div class="flex-shrink-0 me-3">
                                            <div class="avatar avatar-online">
                                                <img src="{{ Auth::user()->getAvatarUrl(40) }}" alt="{{ Auth::user()->name }}" class="rounded-circle" />
                                            </div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <span class="fw-medium d-block lh-1">{{ Auth::check() ? Auth::user()->name : '' }}</span>
                                            <small class="text-muted">{{ Auth::check() ? Auth::user()->email : '' }}</small>
                                        </div>
                                    </div>
                                </a>
                            </li>
                            <li>
                                <div class="dropdown-divider"></div>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                    <i class="bx bx-user me-2"></i>
                                    <span class="align-middle">My Profile</span>
                                </a>
                            </li>
                            <li>
                                <div class="dropdown-divider"></div>
                            </li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                        onclick="event.preventDefault();
                                    this.closest('form').submit();">
                                        <i class="bx bx-power-off me-2"></i>
                                        <span class="align-middle">Log Out</span>
                                    </a>
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</div>
