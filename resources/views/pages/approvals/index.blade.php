<x-app-layout page="Approvals">
    @push('custom-styles')
        <style>
            @media (max-width: 425px) {
                .pagination-container{
                    display: block !important;
                }
                .pagination-text{
                    display: flex;
                    justify-content: center;
                    margin-bottom: 1rem;
                }
                .navigation{
                    display: flex;
                    justify-content: center;
                    margin-bottom: 1rem;
                }
                .pagination .page-item .page-link{
                    padding-top: 7px !important;
                    padding-bottom: 7px !important;
                    padding: 7px 4px !important;
                    font-size: 13px !important;
                }
            }
            .leave-type-dot {
                width: 8px;
                height: 8px;
                border-radius: 50%;
                display: inline-block;
                margin-right: 6px;
            }
            .approval-badges {
                display: flex;
                flex-wrap: wrap;
                gap: 4px;
            }
            .approval-badge {
                font-size: 10px;
                padding: 2px 6px;
                min-width: 32px;
                text-align: center;
            }
        </style>
    @endpush

    <div class="card">
        <h5 class="card-header">Approvals / List All</h5>

        <div class="card-header border-bottom p-3">
            <form method="GET" action="#" id="filterForm">
                <div class="row g-3">
                    <div class="col-md-2">
                        <label class="form-label">Per Page</label>
                        <select name="per_page" class="form-select" id="perPageFilter">
                            <option value="10" selected>10</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Select Date</label>
                        <input type="date" name="date" class="form-control" id="dateFilter">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Select Leave Type</label>
                        <select name="leave_type" class="form-select" id="leaveTypeFilter">
                            <option value="all">All Leave Types</option>
                            <option value="casual">Casual Leave</option>
                            <option value="sick">Sick Leave</option>
                            <option value="emergency">Emergency Leave</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Select Status</label>
                        <select name="status" class="form-select" id="statusFilter">
                            <option value="all">All Status</option>
                            <option value="awaiting">Awaiting Approval</option>
                            <option value="approved">Approved</option>
                            <option value="rejected">Rejected</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Search</label>
                        <input type="text" name="search" class="form-control" 
                            placeholder="Search by name" 
                            value="" id="searchInput">
                    </div>
                </div>
                <div class="row g-3 mt-2">
                    <div class="col-md-12">
                        <button type="button" class="btn btn-label-secondary" id="resetFilters">
                            <i class="bx bx-refresh"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive text-nowrap">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>#ID</th>
                            <th>DATE</th>
                            <th>NAME</th>
                            <th>LEAVE TYPE</th>
                            <th>LEAVE PERIOD</th>
                            <th>DURATION</th>
                            <th>ENTITLEMENT</th>
                            <th>STATUS</th>
                            <th>APPROVAL USERS</th>
                            <th>ACTIONS</th>
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        <tr>
                            <td>135</td>
                            <td>Nov 25, 2025</td>
                            <td>
                                <div class="d-flex gap-2 align-items-center">
                                    <div class="avatar avatar-xs">
                                        <span class="avatar-initial rounded-circle bg-label-primary">ET</span>
                                    </div>
                                    <span class="fw-medium">Emily Thompson</span>
                                </div>
                            </td>
                            <td>
                                <span class="leave-type-dot bg-label-primary"></span>
                                Casual Leave
                            </td>
                            <td>Dec 12, 2025 - Dec 18, 2025</td>
                            <td>7 days</td>
                            <td>47 days</td>
                            <td>
                                <span class="badge bg-label-warning me-1">Awaiting Approval</span>
                            </td>
                            <td>
                                <div class="approval-badges">
                                    <span class="badge bg-label-success approval-badge">PL</span>
                                    <span class="badge bg-label-success approval-badge">AKV</span>
                                    <span class="badge bg-label-success approval-badge">GSJ</span>
                                    <span class="badge bg-label-danger approval-badge">NKK</span>
                                    <span class="badge bg-label-danger approval-badge">TFA</span>
                                    <span class="badge bg-label-danger approval-badge">MJK</span>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="#" class="btn btn-sm btn-icon" title="View">
                                        <i class="bx bx-show"></i>
                                    </a>
                                    <a href="#" class="btn btn-sm btn-icon text-success" title="Approve">
                                        <i class="bx bx-check"></i>
                                    </a>
                                    <a href="#" class="btn btn-sm btn-icon text-danger" title="Reject">
                                        <i class="bx bx-x"></i>
                                    </a>
                                    <div class="dropdown">
                                        <button type="button" class="btn btn-sm btn-icon p-0 dropdown-toggle hide-arrow"
                                            data-bs-toggle="dropdown">
                                            <i class="bx bx-dots-vertical-rounded"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item" href="#" title="Notes">
                                                <i class="bx bx-note"></i> Notes
                                            </a>
                                            <a class="dropdown-item" href="#" title="Approval Notes">
                                                <i class="bx bx-file"></i> Approval Notes
                                            </a>
                                            <a class="dropdown-item" href="#" title="History">
                                                <i class="bx bx-time"></i> History
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>135</td>
                            <td>Nov 25, 2025</td>
                            <td>
                                <div class="d-flex gap-2 align-items-center">
                                    <div class="avatar avatar-xs">
                                        <span class="avatar-initial rounded-circle bg-label-info">RM</span>
                                    </div>
                                    <span class="fw-medium">Rahul Menon</span>
                                </div>
                            </td>
                            <td>
                                <span class="leave-type-dot bg-label-info"></span>
                                Sick Leave
                            </td>
                            <td>Jan 5, 2026 - Jan 20, 2026</td>
                            <td>16 days</td>
                            <td>29 days</td>
                            <td>
                                <span class="badge bg-label-success me-1">Approved</span>
                            </td>
                            <td>
                                <div class="approval-badges">
                                    <span class="badge bg-label-success approval-badge">PL</span>
                                    <span class="badge bg-label-success approval-badge">AKV</span>
                                    <span class="badge bg-label-success approval-badge">GSJ</span>
                                    <span class="badge bg-label-success approval-badge">NKK</span>
                                    <span class="badge bg-label-success approval-badge">TFA</span>
                                    <span class="badge bg-label-success approval-badge">MJK</span>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="#" class="btn btn-sm btn-icon" title="View">
                                        <i class="bx bx-show"></i>
                                    </a>
                                    <a href="#" class="btn btn-sm btn-icon text-success" title="Approve">
                                        <i class="bx bx-check"></i>
                                    </a>
                                    <a href="#" class="btn btn-sm btn-icon text-danger" title="Reject">
                                        <i class="bx bx-x"></i>
                                    </a>
                                    <div class="dropdown">
                                        <button type="button" class="btn btn-sm btn-icon p-0 dropdown-toggle hide-arrow"
                                            data-bs-toggle="dropdown">
                                            <i class="bx bx-dots-vertical-rounded"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item" href="#" title="Notes">
                                                <i class="bx bx-note"></i> Notes
                                            </a>
                                            <a class="dropdown-item" href="#" title="Approval Notes">
                                                <i class="bx bx-file"></i> Approval Notes
                                            </a>
                                            <a class="dropdown-item" href="#" title="History">
                                                <i class="bx bx-time"></i> History
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>135</td>
                            <td>Nov 25, 2025</td>
                            <td>
                                <div class="d-flex gap-2 align-items-center">
                                    <div class="avatar avatar-xs">
                                        <span class="avatar-initial rounded-circle bg-label-warning">SM</span>
                                    </div>
                                    <span class="fw-medium">Sophia Martinez</span>
                                </div>
                            </td>
                            <td>
                                <span class="leave-type-dot bg-label-danger"></span>
                                Emergency Leave
                            </td>
                            <td>Nov 28, 2025 - Dec 3, 2025</td>
                            <td>6 days</td>
                            <td>21 days</td>
                            <td>
                                <span class="badge bg-label-warning me-1">Awaiting Approval</span>
                            </td>
                            <td>
                                <div class="approval-badges">
                                    <span class="badge bg-label-success approval-badge">PL</span>
                                    <span class="badge bg-label-success approval-badge">AKV</span>
                                    <span class="badge bg-label-danger approval-badge">GSJ</span>
                                    <span class="badge bg-label-danger approval-badge">NKK</span>
                                    <span class="badge bg-label-danger approval-badge">TFA</span>
                                    <span class="badge bg-label-danger approval-badge">MJK</span>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="#" class="btn btn-sm btn-icon" title="View">
                                        <i class="bx bx-show"></i>
                                    </a>
                                    <a href="#" class="btn btn-sm btn-icon text-success" title="Approve">
                                        <i class="bx bx-check"></i>
                                    </a>
                                    <a href="#" class="btn btn-sm btn-icon text-danger" title="Reject">
                                        <i class="bx bx-x"></i>
                                    </a>
                                    <div class="dropdown">
                                        <button type="button" class="btn btn-sm btn-icon p-0 dropdown-toggle hide-arrow"
                                            data-bs-toggle="dropdown">
                                            <i class="bx bx-dots-vertical-rounded"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item" href="#" title="Notes">
                                                <i class="bx bx-note"></i> Notes
                                            </a>
                                            <a class="dropdown-item" href="#" title="Approval Notes">
                                                <i class="bx bx-file"></i> Approval Notes
                                            </a>
                                            <a class="dropdown-item" href="#" title="History">
                                                <i class="bx bx-time"></i> History
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>135</td>
                            <td>Nov 25, 2025</td>
                            <td>
                                <div class="d-flex gap-2 align-items-center">
                                    <div class="avatar avatar-xs">
                                        <span class="avatar-initial rounded-circle bg-label-success">DC</span>
                                    </div>
                                    <span class="fw-medium">David Chen</span>
                                </div>
                            </td>
                            <td>
                                <span class="leave-type-dot bg-label-primary"></span>
                                Casual Leave
                            </td>
                            <td>Feb 1, 2026 - Feb 10, 2026</td>
                            <td>10 days</td>
                            <td>62 days</td>
                            <td>
                                <span class="text-danger">Rejected by AKV</span>
                            </td>
                            <td>
                                <div class="approval-badges">
                                    <span class="badge bg-label-success approval-badge">PL</span>
                                    <span class="badge bg-label-danger approval-badge">AKV</span>
                                    <span class="badge bg-label-danger approval-badge">GSJ</span>
                                    <span class="badge bg-label-danger approval-badge">NKK</span>
                                    <span class="badge bg-label-danger approval-badge">TFA</span>
                                    <span class="badge bg-label-danger approval-badge">MJK</span>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="#" class="btn btn-sm btn-icon" title="View">
                                        <i class="bx bx-show"></i>
                                    </a>
                                    <a href="#" class="btn btn-sm btn-icon text-success" title="Approve">
                                        <i class="bx bx-check"></i>
                                    </a>
                                    <a href="#" class="btn btn-sm btn-icon text-danger" title="Reject">
                                        <i class="bx bx-x"></i>
                                    </a>
                                    <div class="dropdown">
                                        <button type="button" class="btn btn-sm btn-icon p-0 dropdown-toggle hide-arrow"
                                            data-bs-toggle="dropdown">
                                            <i class="bx bx-dots-vertical-rounded"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item" href="#" title="Notes">
                                                <i class="bx bx-note"></i> Notes
                                            </a>
                                            <a class="dropdown-item" href="#" title="Approval Notes">
                                                <i class="bx bx-file"></i> Approval Notes
                                            </a>
                                            <a class="dropdown-item" href="#" title="History">
                                                <i class="bx bx-time"></i> History
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>135</td>
                            <td>Nov 25, 2025</td>
                            <td>
                                <div class="d-flex gap-2 align-items-center">
                                    <div class="avatar avatar-xs">
                                        <span class="avatar-initial rounded-circle bg-label-danger">AA</span>
                                    </div>
                                    <span class="fw-medium">Aisha Al-Farouq</span>
                                </div>
                            </td>
                            <td>
                                <span class="leave-type-dot bg-label-info"></span>
                                Sick Leave
                            </td>
                            <td>Dec 15, 2025 - Dec 22, 2025</td>
                            <td>8 days</td>
                            <td>38 days</td>
                            <td>
                                <span class="badge bg-label-warning me-1">Awaiting Approval</span>
                            </td>
                            <td>
                                <div class="approval-badges">
                                    <span class="badge bg-label-success approval-badge">PL</span>
                                    <span class="badge bg-label-success approval-badge">AKV</span>
                                    <span class="badge bg-label-danger approval-badge">GSJ</span>
                                    <span class="badge bg-label-danger approval-badge">NKK</span>
                                    <span class="badge bg-label-danger approval-badge">TFA</span>
                                    <span class="badge bg-label-danger approval-badge">MJK</span>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="#" class="btn btn-sm btn-icon" title="View">
                                        <i class="bx bx-show"></i>
                                    </a>
                                    <a href="#" class="btn btn-sm btn-icon text-success" title="Approve">
                                        <i class="bx bx-check"></i>
                                    </a>
                                    <a href="#" class="btn btn-sm btn-icon text-danger" title="Reject">
                                        <i class="bx bx-x"></i>
                                    </a>
                                    <div class="dropdown">
                                        <button type="button" class="btn btn-sm btn-icon p-0 dropdown-toggle hide-arrow"
                                            data-bs-toggle="dropdown">
                                            <i class="bx bx-dots-vertical-rounded"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item" href="#" title="Notes">
                                                <i class="bx bx-note"></i> Notes
                                            </a>
                                            <a class="dropdown-item" href="#" title="Approval Notes">
                                                <i class="bx bx-file"></i> Approval Notes
                                            </a>
                                            <a class="dropdown-item" href="#" title="History">
                                                <i class="bx bx-time"></i> History
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>135</td>
                            <td>Nov 25, 2025</td>
                            <td>
                                <div class="d-flex gap-2 align-items-center">
                                    <div class="avatar avatar-xs">
                                        <span class="avatar-initial rounded-circle bg-label-primary">ET</span>
                                    </div>
                                    <span class="fw-medium">Emily Thompson</span>
                                </div>
                            </td>
                            <td>
                                <span class="leave-type-dot bg-label-primary"></span>
                                Casual Leave
                            </td>
                            <td>Dec 12, 2025 - Dec 18, 2025</td>
                            <td>7 days</td>
                            <td>54 days</td>
                            <td>
                                <span class="badge bg-label-success me-1">Approved</span>
                            </td>
                            <td>
                                <div class="approval-badges">
                                    <span class="badge bg-label-success approval-badge">PL</span>
                                    <span class="badge bg-label-success approval-badge">AKV</span>
                                    <span class="badge bg-label-success approval-badge">GSJ</span>
                                    <span class="badge bg-label-success approval-badge">NKK</span>
                                    <span class="badge bg-label-success approval-badge">TFA</span>
                                    <span class="badge bg-label-success approval-badge">MJK</span>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="#" class="btn btn-sm btn-icon" title="View">
                                        <i class="bx bx-show"></i>
                                    </a>
                                    <a href="#" class="btn btn-sm btn-icon text-success" title="Approve">
                                        <i class="bx bx-check"></i>
                                    </a>
                                    <a href="#" class="btn btn-sm btn-icon text-danger" title="Reject">
                                        <i class="bx bx-x"></i>
                                    </a>
                                    <div class="dropdown">
                                        <button type="button" class="btn btn-sm btn-icon p-0 dropdown-toggle hide-arrow"
                                            data-bs-toggle="dropdown">
                                            <i class="bx bx-dots-vertical-rounded"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item" href="#" title="Notes">
                                                <i class="bx bx-note"></i> Notes
                                            </a>
                                            <a class="dropdown-item" href="#" title="Approval Notes">
                                                <i class="bx bx-file"></i> Approval Notes
                                            </a>
                                            <a class="dropdown-item" href="#" title="History">
                                                <i class="bx bx-time"></i> History
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>135</td>
                            <td>Nov 25, 2025</td>
                            <td>
                                <div class="d-flex gap-2 align-items-center">
                                    <div class="avatar avatar-xs">
                                        <span class="avatar-initial rounded-circle bg-label-primary">ET</span>
                                    </div>
                                    <span class="fw-medium">Emily Thompson</span>
                                </div>
                            </td>
                            <td>
                                <span class="leave-type-dot bg-label-primary"></span>
                                Casual Leave
                            </td>
                            <td>Dec 12, 2025 - Dec 18, 2025</td>
                            <td>7 days</td>
                            <td>73 days</td>
                            <td>
                                <span class="badge bg-label-warning me-1">Awaiting Approval</span>
                            </td>
                            <td>
                                <div class="approval-badges">
                                    <span class="badge bg-label-success approval-badge">PL</span>
                                    <span class="badge bg-label-success approval-badge">AKV</span>
                                    <span class="badge bg-label-danger approval-badge">GSJ</span>
                                    <span class="badge bg-label-danger approval-badge">NKK</span>
                                    <span class="badge bg-label-danger approval-badge">TFA</span>
                                    <span class="badge bg-label-danger approval-badge">MJK</span>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="#" class="btn btn-sm btn-icon" title="View">
                                        <i class="bx bx-show"></i>
                                    </a>
                                    <a href="#" class="btn btn-sm btn-icon text-success" title="Approve">
                                        <i class="bx bx-check"></i>
                                    </a>
                                    <a href="#" class="btn btn-sm btn-icon text-danger" title="Reject">
                                        <i class="bx bx-x"></i>
                                    </a>
                                    <div class="dropdown">
                                        <button type="button" class="btn btn-sm btn-icon p-0 dropdown-toggle hide-arrow"
                                            data-bs-toggle="dropdown">
                                            <i class="bx bx-dots-vertical-rounded"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item" href="#" title="Notes">
                                                <i class="bx bx-note"></i> Notes
                                            </a>
                                            <a class="dropdown-item" href="#" title="Approval Notes">
                                                <i class="bx bx-file"></i> Approval Notes
                                            </a>
                                            <a class="dropdown-item" href="#" title="History">
                                                <i class="bx bx-time"></i> History
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card-footer">
            <div class="d-flex justify-content-between align-items-center pagination-container">
                <div class="pagination-text">
                    Showing 1 to 10 of 75 entries
                </div>
                <div>
                    <nav class="navigation" aria-label="Page navigation">
                        <ul class="pagination flex-wrap mb-0">
                            <li class="page-item disabled">
                                <span class="page-link" aria-hidden="true">&laquo;&laquo;</span>
                            </li>
                            <li class="page-item disabled">
                                <span class="page-link" aria-hidden="true">&laquo;</span>
                            </li>
                            <li class="page-item active">
                                <span class="page-link">1</span>
                            </li>
                            <li class="page-item">
                                <a class="page-link" href="#" aria-label="Page 2">2</a>
                            </li>
                            <li class="page-item">
                                <a class="page-link" href="#" aria-label="Page 3">3</a>
                            </li>
                            <li class="page-item">
                                <a class="page-link" href="#" aria-label="Page 4">4</a>
                            </li>
                            <li class="page-item">
                                <a class="page-link" href="#" aria-label="Page 5">5</a>
                            </li>
                            <li class="page-item">
                                <a class="page-link" href="#" aria-label="Next">
                                    <span aria-hidden="true">&raquo;</span>
                                </a>
                            </li>
                            <li class="page-item">
                                <a class="page-link" href="#" aria-label="Last">
                                    <span aria-hidden="true">&raquo;&raquo;</span>
                                </a>
                            </li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
