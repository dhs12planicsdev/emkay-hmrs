<x-app-layout page="HR Review">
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
        </style>
    @endpush

    <div class="card">
        <h5 class="card-header">HR Review / List All</h5>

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
                    <div class="col-md-3">
                        <label class="form-label">Select Department</label>
                        <select name="department" class="form-select" id="departmentFilter">
                            <option value="all">All Departments</option>
                            <option value="management">Management Team</option>
                            <option value="finance">Finance</option>
                            <option value="hr">HR</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Select Designation</label>
                        <select name="designation" class="form-select" id="designationFilter">
                            <option value="all">All Designations</option>
                            <option value="project-manager">Project Manager</option>
                            <option value="finance-manager">Finance Manager</option>
                            <option value="pro">PRO</option>
                            <option value="accountant">Accountant</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Select Status</label>
                        <select name="status" class="form-select" id="statusFilter">
                            <option value="all">All Status</option>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Search</label>
                        <input type="text" name="search" class="form-control" 
                            placeholder="Search" 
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
                            <th>NAME</th>
                            <th>DESIGNATION</th>
                            <th>DEPARTMENT</th>
                            <th>DOJ</th>
                            <th>ENTITLEMENT</th>
                            <th>AVAILED</th>
                            <th>BALANCE</th>
                            <th>REMARKS</th>
                            <th>STATUS</th>
                            <th>ACTIONS</th>
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        <tr>
                            <td>135</td>
                            <td>
                                <div class="d-flex gap-2 align-items-center">
                                    <div class="avatar avatar-xs">
                                        <span class="avatar-initial rounded-circle bg-label-primary">ET</span>
                                    </div>
                                    <span class="fw-medium">Emily Thompson</span>
                                </div>
                            </td>
                            <td>Project Manager</td>
                            <td>Management Team</td>
                            <td>14 May, 2021</td>
                            <td>123 days</td>
                            <td>47 days</td>
                            <td>47 days</td>
                            <td>Leave salary paid till 19th Dec 2014</td>
                            <td>
                                <span class="badge bg-label-success me-1">Active</span>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="#" class="btn btn-sm btn-icon" title="View">
                                        <i class="bx bx-show"></i>
                                    </a>
                                    <div class="dropdown">
                                        <button type="button" class="btn btn-sm btn-icon p-0 dropdown-toggle hide-arrow"
                                            data-bs-toggle="dropdown">
                                            <i class="bx bx-dots-vertical-rounded"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item" href="#" title="Carry Over">
                                                <i class="bx bx-transfer"></i> Carry Over
                                            </a>
                                            <a class="dropdown-item" href="#" title="Lapse">
                                                <i class="bx bx-calendar-x"></i> Lapse
                                            </a>
                                            <a class="dropdown-item" href="#" title="Encash">
                                                <i class="bx bx-money"></i> Encash
                                            </a>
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
                            <td>
                                <div class="d-flex gap-2 align-items-center">
                                    <div class="avatar avatar-xs">
                                        <span class="avatar-initial rounded-circle bg-label-info">RM</span>
                                    </div>
                                    <span class="fw-medium">Rahul Menon</span>
                                </div>
                            </td>
                            <td>Finance Manager</td>
                            <td>Management Team</td>
                            <td>09 Jan, 2023</td>
                            <td>29 days</td>
                            <td>456 days</td>
                            <td>29 days</td>
                            <td>Leave salary paid till 19th Dec 2014</td>
                            <td>
                                <span class="badge bg-label-success me-1">Active</span>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="#" class="btn btn-sm btn-icon" title="View">
                                        <i class="bx bx-show"></i>
                                    </a>
                                    <div class="dropdown">
                                        <button type="button" class="btn btn-sm btn-icon p-0 dropdown-toggle hide-arrow"
                                            data-bs-toggle="dropdown">
                                            <i class="bx bx-dots-vertical-rounded"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item" href="#" title="Carry Over">
                                                <i class="bx bx-transfer"></i> Carry Over
                                            </a>
                                            <a class="dropdown-item" href="#" title="Lapse">
                                                <i class="bx bx-calendar-x"></i> Lapse
                                            </a>
                                            <a class="dropdown-item" href="#" title="Encash">
                                                <i class="bx bx-money"></i> Encash
                                            </a>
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
                            <td>
                                <div class="d-flex gap-2 align-items-center">
                                    <div class="avatar avatar-xs">
                                        <span class="avatar-initial rounded-circle bg-label-warning">SM</span>
                                    </div>
                                    <span class="fw-medium">Sophia Martinez</span>
                                </div>
                            </td>
                            <td>PRO</td>
                            <td>Management Team</td>
                            <td>23 Mar, 2022</td>
                            <td>21 days</td>
                            <td>789 days</td>
                            <td>21 days</td>
                            <td>Leave salary paid till 19th Dec 2014</td>
                            <td>
                                <span class="badge bg-label-success me-1">Active</span>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="#" class="btn btn-sm btn-icon" title="View">
                                        <i class="bx bx-show"></i>
                                    </a>
                                    <div class="dropdown">
                                        <button type="button" class="btn btn-sm btn-icon p-0 dropdown-toggle hide-arrow"
                                            data-bs-toggle="dropdown">
                                            <i class="bx bx-dots-vertical-rounded"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item" href="#" title="Carry Over">
                                                <i class="bx bx-transfer"></i> Carry Over
                                            </a>
                                            <a class="dropdown-item" href="#" title="Lapse">
                                                <i class="bx bx-calendar-x"></i> Lapse
                                            </a>
                                            <a class="dropdown-item" href="#" title="Encash">
                                                <i class="bx bx-money"></i> Encash
                                            </a>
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
                            <td>
                                <div class="d-flex gap-2 align-items-center">
                                    <div class="avatar avatar-xs">
                                        <span class="avatar-initial rounded-circle bg-label-success">DC</span>
                                    </div>
                                    <span class="fw-medium">David Chen</span>
                                </div>
                            </td>
                            <td>Project Manager</td>
                            <td>Management Team</td>
                            <td>11 Dec, 2024</td>
                            <td>62 days</td>
                            <td>234 days</td>
                            <td>62 days</td>
                            <td>Leave salary paid till 19th Dec 2014</td>
                            <td>
                                <span class="badge bg-label-danger me-1">Inactive</span>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="#" class="btn btn-sm btn-icon" title="View">
                                        <i class="bx bx-show"></i>
                                    </a>
                                    <div class="dropdown">
                                        <button type="button" class="btn btn-sm btn-icon p-0 dropdown-toggle hide-arrow"
                                            data-bs-toggle="dropdown">
                                            <i class="bx bx-dots-vertical-rounded"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item" href="#" title="Carry Over">
                                                <i class="bx bx-transfer"></i> Carry Over
                                            </a>
                                            <a class="dropdown-item" href="#" title="Lapse">
                                                <i class="bx bx-calendar-x"></i> Lapse
                                            </a>
                                            <a class="dropdown-item" href="#" title="Encash">
                                                <i class="bx bx-money"></i> Encash
                                            </a>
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
                            <td>
                                <div class="d-flex gap-2 align-items-center">
                                    <div class="avatar avatar-xs">
                                        <span class="avatar-initial rounded-circle bg-label-danger">AA</span>
                                    </div>
                                    <span class="fw-medium">Aisha Al-Farouq</span>
                                </div>
                            </td>
                            <td>Accountant</td>
                            <td>Management Team</td>
                            <td>05 Aug, 2023</td>
                            <td>38 days</td>
                            <td>567 days</td>
                            <td>38 days</td>
                            <td>Leave salary paid till 19th Dec 2014</td>
                            <td>
                                <span class="badge bg-label-success me-1">Active</span>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="#" class="btn btn-sm btn-icon" title="View">
                                        <i class="bx bx-show"></i>
                                    </a>
                                    <div class="dropdown">
                                        <button type="button" class="btn btn-sm btn-icon p-0 dropdown-toggle hide-arrow"
                                            data-bs-toggle="dropdown">
                                            <i class="bx bx-dots-vertical-rounded"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item" href="#" title="Carry Over">
                                                <i class="bx bx-transfer"></i> Carry Over
                                            </a>
                                            <a class="dropdown-item" href="#" title="Lapse">
                                                <i class="bx bx-calendar-x"></i> Lapse
                                            </a>
                                            <a class="dropdown-item" href="#" title="Encash">
                                                <i class="bx bx-money"></i> Encash
                                            </a>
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
                            <td>
                                <div class="d-flex gap-2 align-items-center">
                                    <div class="avatar avatar-xs">
                                        <span class="avatar-initial rounded-circle bg-label-primary">ET</span>
                                    </div>
                                    <span class="fw-medium">Emily Thompson</span>
                                </div>
                            </td>
                            <td>Finance Manager</td>
                            <td>Management Team</td>
                            <td>17 Oct, 2022</td>
                            <td>54 days</td>
                            <td>890 days</td>
                            <td>54 days</td>
                            <td>Leave salary paid till 19th Dec 2014</td>
                            <td>
                                <span class="badge bg-label-danger me-1">Inactive</span>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="#" class="btn btn-sm btn-icon" title="View">
                                        <i class="bx bx-show"></i>
                                    </a>
                                    <div class="dropdown">
                                        <button type="button" class="btn btn-sm btn-icon p-0 dropdown-toggle hide-arrow"
                                            data-bs-toggle="dropdown">
                                            <i class="bx bx-dots-vertical-rounded"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item" href="#" title="Carry Over">
                                                <i class="bx bx-transfer"></i> Carry Over
                                            </a>
                                            <a class="dropdown-item" href="#" title="Lapse">
                                                <i class="bx bx-calendar-x"></i> Lapse
                                            </a>
                                            <a class="dropdown-item" href="#" title="Encash">
                                                <i class="bx bx-money"></i> Encash
                                            </a>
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
                            <td>
                                <div class="d-flex gap-2 align-items-center">
                                    <div class="avatar avatar-xs">
                                        <span class="avatar-initial rounded-circle bg-label-primary">ET</span>
                                    </div>
                                    <span class="fw-medium">Emily Thompson</span>
                                </div>
                            </td>
                            <td>Planning Manager</td>
                            <td>Management Team</td>
                            <td>02 Jun, 2026</td>
                            <td>73 days</td>
                            <td>345 days</td>
                            <td>73 days</td>
                            <td>Leave salary paid till 19th Dec 2014</td>
                            <td>
                                <span class="badge bg-label-success me-1">Active</span>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="#" class="btn btn-sm btn-icon" title="View">
                                        <i class="bx bx-show"></i>
                                    </a>
                                    <div class="dropdown">
                                        <button type="button" class="btn btn-sm btn-icon p-0 dropdown-toggle hide-arrow"
                                            data-bs-toggle="dropdown">
                                            <i class="bx bx-dots-vertical-rounded"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item" href="#" title="Carry Over">
                                                <i class="bx bx-transfer"></i> Carry Over
                                            </a>
                                            <a class="dropdown-item" href="#" title="Lapse">
                                                <i class="bx bx-calendar-x"></i> Lapse
                                            </a>
                                            <a class="dropdown-item" href="#" title="Encash">
                                                <i class="bx bx-money"></i> Encash
                                            </a>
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
