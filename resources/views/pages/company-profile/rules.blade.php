<x-app-layout page="Company Rules">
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
            .rule-description {
                font-size: 12px;
                color: #a1acb8;
                margin-top: 4px;
            }
        </style>
    @endpush

    <div class="card">
        <h5 class="card-header">Company Profile / Rules</h5>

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
                        <label class="form-label">Rule Type</label>
                        <select name="rule_type" class="form-select" id="ruleTypeFilter">
                            <option value="all">All Rule Types</option>
                            <option value="company-document">Company Document</option>
                            <option value="staff-document">Staff Document</option>
                            <option value="leave-rules">Leave Rules</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Document Type</label>
                        <select name="document_type" class="form-select" id="documentTypeFilter">
                            <option value="all">All Document Types</option>
                            <option value="company-essentials">Company Essentials</option>
                            <option value="additional-documents">Additional Documents</option>
                        </select>
                    </div>
                    <div class="col-md-4">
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
                        <a href="#" class="btn btn-primary float-end" title="Add New">
                            <i class="bx bx-plus"></i> Add New
                        </a>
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
                            <th>RULE TITLE</th>
                            <th>RULE TYPE</th>
                            <th>CREATED BY</th>
                            <th>LAST UPDATE</th>
                            <th>STATUS</th>
                            <th>ACTIONS</th>
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        <tr>
                            <td>#1</td>
                            <td>
                                <div class="fw-medium">Company Document Expiry Notification</div>
                                <div class="rule-description">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</div>
                            </td>
                            <td>
                                <span class="badge bg-label-info">Company Document</span>
                            </td>
                            <td>John Doe</td>
                            <td>12 May, 2025</td>
                            <td>
                                <span class="badge bg-label-success me-1">Active</span>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="#" class="btn btn-sm btn-icon" title="Edit">
                                        <i class="bx bx-edit-alt"></i>
                                    </a>
                                    <a href="#" class="btn btn-sm btn-icon text-danger" title="Delete">
                                        <i class="bx bx-trash"></i>
                                    </a>
                                    <div class="dropdown">
                                        <button type="button" class="btn btn-sm btn-icon p-0 dropdown-toggle hide-arrow"
                                            data-bs-toggle="dropdown">
                                            <i class="bx bx-dots-vertical-rounded"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item" href="#" title="View">
                                                <i class="bx bx-show"></i> View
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
                            <td>#1</td>
                            <td>
                                <div class="fw-medium">Staff Document Expiry Notification</div>
                                <div class="rule-description">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</div>
                            </td>
                            <td>
                                <span class="badge bg-label-info">Staff Document</span>
                            </td>
                            <td>John Doe</td>
                            <td>12 May, 2025</td>
                            <td>
                                <span class="badge bg-label-success me-1">Active</span>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="#" class="btn btn-sm btn-icon" title="Edit">
                                        <i class="bx bx-edit-alt"></i>
                                    </a>
                                    <a href="#" class="btn btn-sm btn-icon text-danger" title="Delete">
                                        <i class="bx bx-trash"></i>
                                    </a>
                                    <div class="dropdown">
                                        <button type="button" class="btn btn-sm btn-icon p-0 dropdown-toggle hide-arrow"
                                            data-bs-toggle="dropdown">
                                            <i class="bx bx-dots-vertical-rounded"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item" href="#" title="View">
                                                <i class="bx bx-show"></i> View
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
                            <td>#1</td>
                            <td>
                                <div class="fw-medium">MEP Division Leave Rules</div>
                                <div class="rule-description">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</div>
                            </td>
                            <td>
                                <span class="badge bg-label-warning">Leave Rules</span>
                            </td>
                            <td>John Doe</td>
                            <td>12 May, 2025</td>
                            <td>
                                <span class="badge bg-label-danger me-1">Inactive</span>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="#" class="btn btn-sm btn-icon" title="Edit">
                                        <i class="bx bx-edit-alt"></i>
                                    </a>
                                    <a href="#" class="btn btn-sm btn-icon text-danger" title="Delete">
                                        <i class="bx bx-trash"></i>
                                    </a>
                                    <div class="dropdown">
                                        <button type="button" class="btn btn-sm btn-icon p-0 dropdown-toggle hide-arrow"
                                            data-bs-toggle="dropdown">
                                            <i class="bx bx-dots-vertical-rounded"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item" href="#" title="View">
                                                <i class="bx bx-show"></i> View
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
                            <td>#1</td>
                            <td>
                                <div class="fw-medium">Estimation Division Leave Rules</div>
                                <div class="rule-description">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</div>
                            </td>
                            <td>
                                <span class="badge bg-label-warning">Leave Rules</span>
                            </td>
                            <td>John Doe</td>
                            <td>12 May, 2025</td>
                            <td>
                                <span class="badge bg-label-success me-1">Active</span>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="#" class="btn btn-sm btn-icon" title="Edit">
                                        <i class="bx bx-edit-alt"></i>
                                    </a>
                                    <a href="#" class="btn btn-sm btn-icon text-danger" title="Delete">
                                        <i class="bx bx-trash"></i>
                                    </a>
                                    <div class="dropdown">
                                        <button type="button" class="btn btn-sm btn-icon p-0 dropdown-toggle hide-arrow"
                                            data-bs-toggle="dropdown">
                                            <i class="bx bx-dots-vertical-rounded"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item" href="#" title="View">
                                                <i class="bx bx-show"></i> View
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
                            <td>#1</td>
                            <td>
                                <div class="fw-medium">Accounts Division Leave Rules</div>
                                <div class="rule-description">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</div>
                            </td>
                            <td>
                                <span class="badge bg-label-warning">Leave Rules</span>
                            </td>
                            <td>John Doe</td>
                            <td>12 May, 2025</td>
                            <td>
                                <span class="badge bg-label-success me-1">Active</span>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="#" class="btn btn-sm btn-icon" title="Edit">
                                        <i class="bx bx-edit-alt"></i>
                                    </a>
                                    <a href="#" class="btn btn-sm btn-icon text-danger" title="Delete">
                                        <i class="bx bx-trash"></i>
                                    </a>
                                    <div class="dropdown">
                                        <button type="button" class="btn btn-sm btn-icon p-0 dropdown-toggle hide-arrow"
                                            data-bs-toggle="dropdown">
                                            <i class="bx bx-dots-vertical-rounded"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item" href="#" title="View">
                                                <i class="bx bx-show"></i> View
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
