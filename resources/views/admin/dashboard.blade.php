<x-app-layout page="Dashboard">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="py-3 breadcrumb-wrapper">
            Dashboard
        </h4>
        <div>
            <div class="dropdown">
                <button class="btn btn-outline-secondary dropdown-toggle" type="button" id="orederStatistics"
                    data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                    Current month
                </button>
                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="orederStatistics"
                    data-popper-placement="bottom-end">
                    <a class="dropdown-item" href="javascript:void(0);">January</a>
                    <a class="dropdown-item" href="javascript:void(0);">February</a>
                    <a class="dropdown-item" href="javascript:void(0);">March</a>
                    <a class="dropdown-item" href="javascript:void(0);">April</a>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        @can('User View')
        <div class="col-sm-6 col-lg-3 mb-4">
            <a href="{{ route('users.index') }}" class="text-decoration-none text-reset">
                <div class="card h-100 bg-primary-admin">
                    <div class="card-body">
                        <div class="avatar mb-4">
                            <span class="avatar-initial rounded bg-label-primary">
                                <svg width="22" height="22" viewBox="0 0 22 22" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M19.5556 2.44444V4.88889H14.6667V2.44444H19.5556ZM7.33333 2.44444V9.77778H2.44444V2.44444H7.33333ZM19.5556 12.2222V19.5556H14.6667V12.2222H19.5556ZM7.33333 17.1111V19.5556H2.44444V17.1111H7.33333ZM22 0H12.2222V7.33333H22V0ZM9.77778 0H0V12.2222H9.77778V0ZM22 9.77778H12.2222V22H22V9.77778ZM9.77778 14.6667H0V22H9.77778V14.6667Z"
                                        fill="#FDCD08" />
                                </svg>
                            </span>
                        </div>
                        <div class="d-flex flex-column align-items-start">
                            <h3 class="mb-2">{{ $totalUsers }}</h3>
                            <p class="mb-0 text-uppercase">Pending Requests</p>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-sm-6 col-lg-3 mb-4">
            <a href="{{ route('users.index') }}" class="text-decoration-none text-reset">
                <div class="card h-100 bg-primary-admin">
                    <div class="card-body">
                        <div class="avatar mb-4">
                            <span class="avatar-initial rounded bg-label-danger">
                                <svg width="22" height="22" viewBox="0 0 22 22" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M19.5556 2.44444V4.88889H14.6667V2.44444H19.5556ZM7.33333 2.44444V9.77778H2.44444V2.44444H7.33333ZM19.5556 12.2222V19.5556H14.6667V12.2222H19.5556ZM7.33333 17.1111V19.5556H2.44444V17.1111H7.33333ZM22 0H12.2222V7.33333H22V0ZM9.77778 0H0V12.2222H9.77778V0ZM22 9.77778H12.2222V22H22V9.77778ZM9.77778 14.6667H0V22H9.77778V14.6667Z"
                                        fill="#EC2226" />
                                </svg>
                            </span>
                        </div>
                        <div class="d-flex flex-column align-items-start">
                            <h3 class="mb-2">{{ $totalUsers }}</h3>
                            <p class="mb-0 text-uppercase">Approved Leaves</p>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        @endcan
        @can('Role View')
        <div class="col-sm-6 col-lg-3 mb-4">
            <a href="{{ route('roles.index') }}" class="text-decoration-none text-reset">
                <div class="card h-100 bg-primary-admin">
                    <div class="card-body">
                        <div class="avatar mb-4">
                            <span class="avatar-initial rounded bg-label-warning">
                                <svg width="22" height="22" viewBox="0 0 22 22" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M19.5556 2.44444V4.88889H14.6667V2.44444H19.5556ZM7.33333 2.44444V9.77778H2.44444V2.44444H7.33333ZM19.5556 12.2222V19.5556H14.6667V12.2222H19.5556ZM7.33333 17.1111V19.5556H2.44444V17.1111H7.33333ZM22 0H12.2222V7.33333H22V0ZM9.77778 0H0V12.2222H9.77778V0ZM22 9.77778H12.2222V22H22V9.77778ZM9.77778 14.6667H0V22H9.77778V14.6667Z"
                                        fill="#FF6F00" />
                                </svg>
                            </span>
                        </div>
                        <div class="d-flex flex-column align-items-start">
                            <h3 class="mb-2">{{ $totalRoles }}</h3>
                            <p class="mb-0 text-uppercase">Staffs on Leave</p>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-sm-6 col-lg-3 mb-4">
            <a href="{{ route('users.index') }}" class="text-decoration-none text-reset">
                <div class="card h-100 bg-primary-admin">
                    <div class="card-body">
                        <div class="avatar mb-4">
                            <span class="avatar-initial rounded bg-label-info">
                                <svg width="22" height="22" viewBox="0 0 22 22" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M19.5556 2.44444V4.88889H14.6667V2.44444H19.5556ZM7.33333 2.44444V9.77778H2.44444V2.44444H7.33333ZM19.5556 12.2222V19.5556H14.6667V12.2222H19.5556ZM7.33333 17.1111V19.5556H2.44444V17.1111H7.33333ZM22 0H12.2222V7.33333H22V0ZM9.77778 0H0V12.2222H9.77778V0ZM22 9.77778H12.2222V22H22V9.77778ZM9.77778 14.6667H0V22H9.77778V14.6667Z"
                                        fill="#00FFEA" />
                                </svg>
                            </span>
                        </div>
                        <div class="d-flex flex-column align-items-start">
                            <h3 class="mb-2">{{ $totalUsers }}</h3>
                            <p class="mb-0 text-uppercase">Employees on Leave</p>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        @endcan
    </div>

    <div class="row mt-4">
        <div class="col-12 col-md-6 col-lg-8">
            <div class="card h-100 leave-requests-card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <div class="me-2">
                        <h5 class="mb-0">Recent Leave Requests</h5>
                        <small class="text-muted">Review and approve pending approvals</small>
                    </div>
                    <a href="#" class="text-white fw-normal fs-12">
                        View All <i class="bx bx-right-arrow-alt text-white fs-5"></i>
                    </a>
                </div>
                <div class="table-responsive">
                    <table class="table table-borderless table-light my-3 table-gap">
                        <tbody>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar me-3">
                                            <img src="{{ asset('theme-assets/assets/img/avatars/1.png') }}" alt="Avatar"
                                                class="rounded-circle" />
                                        </div>
                                        <div class="d-flex flex-column">
                                            <p class="mb-1">David Chen <span class="badge-label-small ms-1">Casual
                                                    Leave</span></p>
                                            <small class="text-muted">Feb 1, 2024 - Feb 10, 2024 (10 days)</small>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-end">
                                    <div class="d-flex justify-content-end gap-2">
                                        <button class="btn btn-primary"><i class='bx bx-show'></i> Preview</button>
                                        <button class="btn btn-success"><i class='bx bxs-check-circle'></i>
                                            Approve</button>
                                        <button class="btn btn-secondary"><i class='bx bxs-x-circle'></i>
                                            Reject</button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar me-3">
                                            <img src="{{ asset('theme-assets/assets/img/avatars/2.png') }}" alt="Avatar"
                                                class="rounded-circle" />
                                        </div>
                                        <div class="d-flex flex-column">
                                            <p class="mb-1">Rahul Menon <span class="badge-label-small ms-1">Sick
                                                    Leave</span></p>
                                            <small class="text-muted">Jan 5, 2024 - Jan 20, 2024 (16 days)</small>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-end">
                                    <div class="d-flex justify-content-end gap-2">
                                        <button class="btn btn-primary"><i class='bx bx-show'></i> Preview</button>
                                        <button class="btn btn-success"><i class='bx bxs-check-circle'></i>
                                            Approve</button>
                                        <button class="btn btn-secondary"><i class='bx bxs-x-circle'></i>
                                            Reject</button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar me-3">
                                            <img src="{{ asset('theme-assets/assets/img/avatars/3.png') }}" alt="Avatar"
                                                class="rounded-circle" />
                                        </div>
                                        <div class="d-flex flex-column">
                                            <p class="mb-1">Aisha Al-Faruoq <span
                                                    class="badge badge-label-small ms-1">Sick Leave</span></p>
                                            <small class="text-muted">Dec 15, 2023 - Dec 25, 2023 (11 days)</small>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-end">
                                    <div class="d-flex justify-content-end gap-2">
                                        <button class="btn btn-primary"><i class='bx bx-show'></i> Preview</button>
                                        <button class="btn btn-success"><i class='bx bxs-check-circle'></i>
                                            Approve</button>
                                        <button class="btn btn-secondary"><i class='bx bxs-x-circle'></i>
                                            Reject</button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar me-3">
                                            <img src="{{ asset('theme-assets/assets/img/avatars/4.png') }}" alt="Avatar"
                                                class="rounded-circle" />
                                        </div>
                                        <div class="d-flex flex-column">
                                            <p class="mb-1">Emily Thompson <span
                                                    class="badge badge-label-small ms-1">Casual Leave</span></p>
                                            <small class="text-muted">Dec 21, 2023 - Dec 31, 2023 (11 days)</small>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-end">
                                    <div class="d-flex justify-content-end gap-2">
                                        <button class="btn btn-primary"><i class='bx bx-show'></i> Preview</button>
                                        <button class="btn btn-success"><i class='bx bxs-check-circle'></i>
                                            Approve</button>
                                        <button class="btn btn-secondary"><i class='bx bxs-x-circle'></i>
                                            Reject</button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>


        <div class="col-12 col-md-6 col-lg-4 mb-4">
            <div class="card">
                <div class="card-header">
                    <div class="me-2">
                        <h5 class="mb-0">Leave Types Breakdown</h5>
                        <small class="text-muted">Current month statistics</small>
                    </div>
                </div>
                <div class="card-body">
                    <ul class="p-0 m-0 list-group">
                        <li class="mb-4 list-group-item p-0">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="fw-medium text-white">Casual Leave</span>
                                <span class="fw-medium text-white">78</span>
                            </div>
                            <div class="progress">
                                <div class="progress-bar bg-secondary" style="width: 45%;" role="progressbar"
                                    aria-valuenow="45" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <div class="mt-1 ms-1">
                                <small class="text-white">45% of Total</small>
                            </div>
                        </li>
                        <li class="mb-4 list-group-item p-0">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="fw-medium text-white">Sick Leave</span>
                                <span class="fw-medium text-white">43</span>
                            </div>
                            <div class="progress">
                                <div class="progress-bar bg-secondary" style="width: 33%;" role="progressbar"
                                    aria-valuenow="33" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <div class="mt-1 ms-1">
                                <small class="text-white">33% of Total</small>
                            </div>
                        </li>
                        <li class="list-group-item p-0">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="fw-medium text-white">Emergency Leave</span>
                                <span class="fw-medium text-white">21</span>
                            </div>
                            <div class="progress">
                                <div class="progress-bar bg-secondary" style="width: 22%;" role="progressbar"
                                    aria-valuenow="22" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <div class="mt-1 ms-1">
                                <small class="text-white">22% of Total</small>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
