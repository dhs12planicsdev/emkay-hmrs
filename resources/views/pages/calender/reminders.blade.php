<x-app-layout page="Reminders">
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
        <h5 class="card-header">Calendar / Reminders</h5>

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
                        <label class="form-label">Select Status</label>
                        <select name="status" class="form-select" id="statusFilter">
                            <option value="all">All Status</option>
                            <option value="expired">Expired</option>
                            <option value="near-expiry">Near Expiry</option>
                            <option value="active">Active</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Select Document Type</label>
                        <select name="document_type" class="form-select" id="documentTypeFilter">
                            <option value="all">All Document Types</option>
                            <option value="passport">Passport</option>
                            <option value="trade-license">Trade License</option>
                            <option value="vat">VAT Certification</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Search</label>
                        <div class="input-group">
                            <input type="text" name="search" class="form-control" 
                                placeholder="Search" 
                                value="" id="searchInput">
                            <button type="submit" class="btn btn-primary">
                                <i class="bx bx-search"></i> Search
                            </button>
                        </div>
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
                            <th>DOCUMENT NAME</th>
                            <th>EXPIRATION FOR</th>
                            <th>EXPIRATION DATE</th>
                            <th>DOC. STATUS</th>
                            <th>STATUS</th>
                            <th>ACTIONS</th>
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        <tr>
                            <td>#1</td>
                            <td>Passport</td>
                            <td>
                                <div class="d-flex gap-2 align-items-center">
                                    <div class="avatar avatar-xs">
                                        <span class="avatar-initial rounded-circle bg-label-primary">ET</span>
                                    </div>
                                    <div>
                                        <div class="fw-medium">Employee Document</div>
                                        <small class="text-muted">Emily Thompson</small>
                                    </div>
                                </div>
                            </td>
                            <td>10 Jan, 2026</td>
                            <td>
                                <span class="badge bg-label-danger me-1">Expired</span>
                            </td>
                            <td>
                                <span class="badge bg-label-danger me-1">Under Process</span>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="#" class="btn btn-sm btn-icon" title="View Document">
                                        <i class="bx bx-file"></i>
                                    </a>
                                    <a href="#" class="btn btn-sm btn-icon" title="Upload">
                                        <i class="bx bx-upload"></i>
                                    </a>
                                    <div class="dropdown">
                                        <button type="button" class="btn btn-sm btn-icon p-0 dropdown-toggle hide-arrow"
                                            data-bs-toggle="dropdown">
                                            <i class="bx bx-dots-vertical-rounded"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item" href="#" title="Update Status">
                                                <i class="bx bx-edit"></i> Update Status
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>#1</td>
                            <td>Trade License</td>
                            <td>
                                <div class="d-flex gap-2 align-items-center">
                                    <div class="avatar avatar-xs">
                                        <span class="avatar-initial rounded-circle bg-label-success">CE</span>
                                    </div>
                                    <div>
                                        <div class="fw-medium">Company Document</div>
                                        <small class="text-muted">Company Essentials</small>
                                    </div>
                                </div>
                            </td>
                            <td>15 Feb, 2026</td>
                            <td>
                                <span class="badge bg-label-warning me-1">Near Expiry</span>
                            </td>
                            <td>
                                <span class="badge bg-label-info me-1">Awaiting Action</span>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="#" class="btn btn-sm btn-icon" title="View Document">
                                        <i class="bx bx-file"></i>
                                    </a>
                                    <a href="#" class="btn btn-sm btn-icon" title="Upload">
                                        <i class="bx bx-upload"></i>
                                    </a>
                                    <div class="dropdown">
                                        <button type="button" class="btn btn-sm btn-icon p-0 dropdown-toggle hide-arrow"
                                            data-bs-toggle="dropdown">
                                            <i class="bx bx-dots-vertical-rounded"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item" href="#" title="Update Status">
                                                <i class="bx bx-edit"></i> Update Status
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>#1</td>
                            <td>Trademark Registration</td>
                            <td>
                                <div class="d-flex gap-2 align-items-center">
                                    <div class="avatar avatar-xs">
                                        <span class="avatar-initial rounded-circle bg-label-info">AD</span>
                                    </div>
                                    <div>
                                        <div class="fw-medium">Company Document</div>
                                        <small class="text-muted">Additional Documents</small>
                                    </div>
                                </div>
                            </td>
                            <td>5 Mar, 2026</td>
                            <td>
                                <span class="badge bg-label-warning me-1">Near Expiry</span>
                            </td>
                            <td>
                                <span class="badge bg-label-info me-1">Awaiting Action</span>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="#" class="btn btn-sm btn-icon" title="View Document">
                                        <i class="bx bx-file"></i>
                                    </a>
                                    <a href="#" class="btn btn-sm btn-icon" title="Upload">
                                        <i class="bx bx-upload"></i>
                                    </a>
                                    <div class="dropdown">
                                        <button type="button" class="btn btn-sm btn-icon p-0 dropdown-toggle hide-arrow"
                                            data-bs-toggle="dropdown">
                                            <i class="bx bx-dots-vertical-rounded"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item" href="#" title="Update Status">
                                                <i class="bx bx-edit"></i> Update Status
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>#1</td>
                            <td>Vat Certification</td>
                            <td>
                                <div class="d-flex gap-2 align-items-center">
                                    <div class="avatar avatar-xs">
                                        <span class="avatar-initial rounded-circle bg-label-warning">CE</span>
                                    </div>
                                    <div>
                                        <div class="fw-medium">Company Document</div>
                                        <small class="text-muted">Company Essentials</small>
                                    </div>
                                </div>
                            </td>
                            <td>10 Jan, 2026</td>
                            <td>
                                <span class="badge bg-label-danger me-1">Expired</span>
                            </td>
                            <td>
                                <span class="badge bg-label-info me-1">Awaiting Action</span>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="#" class="btn btn-sm btn-icon" title="View Document">
                                        <i class="bx bx-file"></i>
                                    </a>
                                    <a href="#" class="btn btn-sm btn-icon" title="Upload">
                                        <i class="bx bx-upload"></i>
                                    </a>
                                    <div class="dropdown">
                                        <button type="button" class="btn btn-sm btn-icon p-0 dropdown-toggle hide-arrow"
                                            data-bs-toggle="dropdown">
                                            <i class="bx bx-dots-vertical-rounded"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item" href="#" title="Update Status">
                                                <i class="bx bx-edit"></i> Update Status
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>#1</td>
                            <td>Passport</td>
                            <td>
                                <div class="d-flex gap-2 align-items-center">
                                    <div class="avatar avatar-xs">
                                        <span class="avatar-initial rounded-circle bg-label-danger">JD</span>
                                    </div>
                                    <div>
                                        <div class="fw-medium">Staff Document</div>
                                        <small class="text-muted">John Doe</small>
                                    </div>
                                </div>
                            </td>
                            <td>12 Jan, 2026</td>
                            <td>
                                <span class="badge bg-label-danger me-1">Expired</span>
                            </td>
                            <td>
                                <span class="badge bg-label-info me-1">Awaiting Action</span>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="#" class="btn btn-sm btn-icon" title="View Document">
                                        <i class="bx bx-file"></i>
                                    </a>
                                    <a href="#" class="btn btn-sm btn-icon" title="Upload">
                                        <i class="bx bx-upload"></i>
                                    </a>
                                    <div class="dropdown">
                                        <button type="button" class="btn btn-sm btn-icon p-0 dropdown-toggle hide-arrow"
                                            data-bs-toggle="dropdown">
                                            <i class="bx bx-dots-vertical-rounded"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item" href="#" title="Update Status">
                                                <i class="bx bx-edit"></i> Update Status
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>#1</td>
                            <td>Passport</td>
                            <td>
                                <div class="d-flex gap-2 align-items-center">
                                    <div class="avatar avatar-xs">
                                        <span class="avatar-initial rounded-circle bg-label-primary">AM</span>
                                    </div>
                                    <div>
                                        <div class="fw-medium">Staff Document</div>
                                        <small class="text-muted">Aslam Muahammad</small>
                                    </div>
                                </div>
                            </td>
                            <td>15 Feb, 2026</td>
                            <td>
                                <span class="badge bg-label-warning me-1">Near Expiry</span>
                            </td>
                            <td>
                                <span class="badge bg-label-info me-1">Awaiting Action</span>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="#" class="btn btn-sm btn-icon" title="View Document">
                                        <i class="bx bx-file"></i>
                                    </a>
                                    <a href="#" class="btn btn-sm btn-icon" title="Upload">
                                        <i class="bx bx-upload"></i>
                                    </a>
                                    <div class="dropdown">
                                        <button type="button" class="btn btn-sm btn-icon p-0 dropdown-toggle hide-arrow"
                                            data-bs-toggle="dropdown">
                                            <i class="bx bx-dots-vertical-rounded"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item" href="#" title="Update Status">
                                                <i class="bx bx-edit"></i> Update Status
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>#1</td>
                            <td>Passport</td>
                            <td>
                                <div class="d-flex gap-2 align-items-center">
                                    <div class="avatar avatar-xs">
                                        <span class="avatar-initial rounded-circle bg-label-info">DJ</span>
                                    </div>
                                    <div>
                                        <div class="fw-medium">Staff Document</div>
                                        <small class="text-muted">David John DK</small>
                                    </div>
                                </div>
                            </td>
                            <td>20 Feb, 2026</td>
                            <td>
                                <span class="badge bg-label-warning me-1">Near Expiry</span>
                            </td>
                            <td>
                                <span class="badge bg-label-info me-1">Awaiting Action</span>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="#" class="btn btn-sm btn-icon" title="View Document">
                                        <i class="bx bx-file"></i>
                                    </a>
                                    <a href="#" class="btn btn-sm btn-icon" title="Upload">
                                        <i class="bx bx-upload"></i>
                                    </a>
                                    <div class="dropdown">
                                        <button type="button" class="btn btn-sm btn-icon p-0 dropdown-toggle hide-arrow"
                                            data-bs-toggle="dropdown">
                                            <i class="bx bx-dots-vertical-rounded"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item" href="#" title="Update Status">
                                                <i class="bx bx-edit"></i> Update Status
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
