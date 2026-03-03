<div>
    <aside id="layout-menu" class="bg-primary-admin layout-menu menu-vertical menu bg-menu-theme">
        <div class="app-brand demo">
            <a href="{{ route('dashboard') }}" class="app-brand-link">
                <span class="app-brand-logo demo">
                    <img src="{{ asset('theme-assets/assets/img/emkay-logo.png') }}" alt="EMKAY HRMS" width="100%" height="100%">
                </span>
            </a>

            <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
                <i class="bx menu-toggle-icon d-none d-xl-block fs-4 align-middle"></i>
                <i class="bx bx-x d-block d-xl-none bx-sm align-middle"></i>
            </a>
        </div>

        <div class="menu-divider mt-0"></div>

        <div class="menu-inner-shadow"></div>

        <ul class="menu-inner py-1">
            <li class="menu-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <a href="{{ route('dashboard') }}" class="menu-link">
                    <i class="menu-icon tf-icons bx bx-home-circle"></i>
                    <div data-i18n="Dashboard">Dashboard</div>
                </a>
            </li>
            <li class="menu-item">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class="menu-icon tf-icons bx bx-shield"></i>
                    <div data-i18n="Calender">Calender</div>
                </a>
                <ul class="menu-sub">
                    <li class="menu-item">
                        <a href="{{ route('calender.index') }}" class="menu-link">
                            <div data-i18n="List All">List All</div>
                        </a>
                    </li>
                    <li class="menu-item">
                        <a href="{{ route('calender.reminders') }}" class="menu-link">
                            <div data-i18n="Reminders">Reminders</div>
                        </a>
                    </li>
                    <li class="menu-item">
                        <a href="{{ route('calender.reminder-archive') }}" class="menu-link">
                            <div data-i18n="Reminder Archive">Reminder Archive</div>
                        </a>
                    </li>
                </ul>
            </li>
            <li class="menu-item">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class="menu-icon tf-icons bx bx-shield"></i>
                    <div data-i18n="CRM">CRM</div>
                </a>
                <ul class="menu-sub">
                    <li class="menu-item">
                        <a href="{{ route('staffs.index') }}" class="menu-link">
                            <div data-i18n="Staffs">Staffs</div>
                        </a>
                    </li>
                    <li class="menu-item">
                        <a href="{{ route('employees.index') }}" class="menu-link">
                            <div data-i18n="Employees">Employees</div>
                        </a>
                    </li>
                </ul>
            </li>
            <li class="menu-item">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class="menu-icon tf-icons bx bx-shield"></i>
                    <div data-i18n="Approvals">Approvals</div>
                </a>
                <ul class="menu-sub">
                    <li class="menu-item">
                        <a href="{{ route('approvals.index') }}" class="menu-link">
                            <div data-i18n="List All">List All</div>
                        </a>
                    </li>
                </ul>
            </li>
            <li class="menu-item">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class="menu-icon tf-icons bx bx-shield"></i>
                    <div data-i18n="HR Review">HR Review</div>
                </a>
                <ul class="menu-sub">
                    <li class="menu-item">
                        <a href="{{ route('hr-review.index') }}" class="menu-link">
                            <div data-i18n="List All">List All</div>
                        </a>
                    </li>
                </ul>
            </li>
            <li class="menu-item">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class="menu-icon tf-icons bx bx-shield"></i>
                    <div data-i18n="Company Profile">Company Profile</div>
                </a>
                <ul class="menu-sub">
                    <li class="menu-item">
                        <a href="{{ route('company-profile.documents') }}" class="menu-link">
                            <div data-i18n="Documents">Documents</div>
                        </a>
                    </li>
                    <li class="menu-item">
                        <a href="{{ route('company-profile.profile') }}" class="menu-link">
                            <div data-i18n="Profile">Profile</div>
                        </a>
                    </li>
                    <li class="menu-item">
                        <a href="{{ route('company-profile.rules') }}" class="menu-link">
                            <div data-i18n="Rules">Rules</div>
                        </a>
                    </li>
                </ul>
            </li>

            @can('User View')
                <li class="menu-item {{ request()->is('users*') ? 'open' : '' }}">
                    <a href="javascript:void(0);" class="menu-link menu-toggle">
                        <i class="menu-icon tf-icons bx bx-user"></i>
                        <div data-i18n="Users">Users</div>
                    </a>
                    <ul class="menu-sub">
                        <li class="menu-item {{ request()->routeIs('users.index') ? 'active' : '' }}">
                            <a href="{{ route('users.index') }}" class="menu-link">
                                <div data-i18n="List">List</div>
                            </a>
                        </li>
                        @can('User Add')
                        <li class="menu-item {{ request()->routeIs('users.create') ? 'active' : '' }}">
                            <a href="{{ route('users.create') }}" class="menu-link">
                                <div data-i18n="Add New User">Add New User</div>
                            </a>
                        </li>
                        @endcan
                    </ul>
                </li>
            @endcan
            @can('Role View')
                <li class="menu-item {{ request()->is('roles*') ? 'open' : '' }}">
                    <a href="javascript:void(0);" class="menu-link menu-toggle">
                        <i class="menu-icon tf-icons bx bx-shield"></i>
                        <div data-i18n="Roles">Roles</div>
                    </a>
                    <ul class="menu-sub">
                        <li class="menu-item {{ request()->routeIs('roles.index') ? 'active' : '' }}">
                            <a href="{{ route('roles.index') }}" class="menu-link">
                                <div data-i18n="List">List</div>
                            </a>
                        </li>
                        @can('Role Add')
                        <li class="menu-item {{ request()->routeIs('roles.create') ? 'active' : '' }}">
                            <a href="{{ route('roles.create') }}" class="menu-link">
                                <div data-i18n="Add New Role">Add New Role</div>
                            </a>
                        </li>
                        @endcan
                    </ul>
                </li>
            @endcan
        </ul>
    </aside>
</div>
