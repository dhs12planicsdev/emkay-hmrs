<x-app-layout page="Company Documents">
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
            .expiry-text {
                font-size: 12px;
            }
            .expiry-text.expired {
                color: #ff3e1d;
            }
            .expiry-text.upcoming {
                color: #71dd37;
            }
        </style>
    @endpush

    <div class="card">
        <h5 class="card-header">Company Profile / Documents</h5>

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
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select" id="statusFilter">
                            <option value="all">All Status</option>
                            <option value="expired">Expired</option>
                            <option value="active">Active</option>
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
                    <div class="col-md-3">
                        <label class="form-label">Search</label>
                        <input type="text" name="search" class="form-control" 
                            placeholder="Search" 
                            value="" id="searchInput">
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <div class="form-check mt-3">
                            <input class="form-check-input" type="checkbox" id="displayHidden">
                            <label class="form-check-label" for="displayHidden">
                                Display hidden documents
                            </label>
                        </div>
                    </div>
                </div>
                <div class="row g-3 mt-2">
                    <div class="col-md-12">
                        <button type="button" class="btn btn-label-secondary" id="resetFilters">
                            <i class="bx bx-refresh"></i>
                        </button>
                        <a href="#" class="btn btn-primary float-end" title="Add Document Type">
                            <i class="bx bx-plus"></i> Add Document Type
                        </a>
                        <a href="#" class="btn btn-primary float-end me-2" title="Add Document">
                            <i class="bx bx-plus"></i> Add Document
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
                            <th>DOCUMENT NAME</th>
                            <th>DOCUMENT TYPE</th>
                            <th>EXPIRY DATE</th>
                            <th>LAST UPDATE</th>
                            <th>STATUS</th>
                            <th>ACTIONS</th>
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        <tr>
                            <td>#1</td>
                            <td>Trade License</td>
                            <td>
                                <span class="badge bg-label-info">Company Essentials</span>
                            </td>
                            <td>
                                <div>14 May, 2026</div>
                                <small class="expiry-text upcoming">(Expiry in 66 Days)</small>
                            </td>
                            <td>
                                <small>Updated by John Doe, 12 May, 2025</small>
                            </td>
                            <td>
                                <span class="badge bg-label-success me-1">Active</span>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="#" class="btn btn-sm btn-icon" title="View">
                                        <i class="bx bx-show"></i>
                                    </a>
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
                                            <a class="dropdown-item" href="#" title="Hide Document">
                                                <i class="bx bx-hide"></i> Hide Document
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
                            <td>Memorandum of Association (MOA)</td>
                            <td>
                                <span class="badge bg-label-info">Company Essentials</span>
                            </td>
                            <td>
                                <div>14 May, 2026</div>
                                <small class="expiry-text upcoming">(Expiry in 180 Days)</small>
                            </td>
                            <td>
                                <small>Updated by John Doe, 12 May, 2025</small>
                            </td>
                            <td>
                                <span class="badge bg-label-success me-1">Active</span>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="#" class="btn btn-sm btn-icon" title="View">
                                        <i class="bx bx-show"></i>
                                    </a>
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
                                            <a class="dropdown-item" href="#" title="Hide Document">
                                                <i class="bx bx-hide"></i> Hide Document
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
                            <td>Articles of Association (AOA)</td>
                            <td>
                                <span class="badge bg-label-info">Company Essentials</span>
                            </td>
                            <td>
                                <div>14 May, 2026</div>
                                <small class="expiry-text upcoming">(Expiry in 250 Days)</small>
                            </td>
                            <td>
                                <small>Updated by John Doe, 12 May, 2025</small>
                            </td>
                            <td>
                                <span class="badge bg-label-success me-1">Active</span>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="#" class="btn btn-sm btn-icon" title="View">
                                        <i class="bx bx-show"></i>
                                    </a>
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
                                            <a class="dropdown-item" href="#" title="Hide Document">
                                                <i class="bx bx-hide"></i> Hide Document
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
                            <td>Commercial Lease Agreement</td>
                            <td>
                                <span class="badge bg-label-info">Company Essentials</span>
                            </td>
                            <td>
                                <div>14 May, 2026</div>
                                <small class="expiry-text expired">(Expired)</small>
                            </td>
                            <td>
                                <small>Updated by John Doe, 12 May, 2025</small>
                            </td>
                            <td>
                                <span class="badge bg-label-danger me-1">Expired</span>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="#" class="btn btn-sm btn-icon" title="View">
                                        <i class="bx bx-show"></i>
                                    </a>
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
                                            <a class="dropdown-item" href="#" title="Hide Document">
                                                <i class="bx bx-hide"></i> Hide Document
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
                            <td>VAT CERTIFICATE</td>
                            <td>
                                <span class="badge bg-label-info">Company Essentials</span>
                            </td>
                            <td>
                                <div>14 May, 2026</div>
                                <small class="expiry-text upcoming">(Expiry in 75 Days)</small>
                            </td>
                            <td>
                                <small>Updated by John Doe, 12 May, 2025</small>
                            </td>
                            <td>
                                <span class="badge bg-label-success me-1">Active</span>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="#" class="btn btn-sm btn-icon" title="View">
                                        <i class="bx bx-show"></i>
                                    </a>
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
                                            <a class="dropdown-item" href="#" title="Hide Document">
                                                <i class="bx bx-hide"></i> Hide Document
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
                            <td>Non-Disclosure Agreement (NDA)</td>
                            <td>
                                <span class="badge bg-label-warning">Additional Documents</span>
                            </td>
                            <td>
                                <div>14 May, 2026</div>
                                <small class="expiry-text upcoming">(Expiry in 200 Days)</small>
                            </td>
                            <td>
                                <small>Updated by John Doe, 12 May, 2025</small>
                            </td>
                            <td>
                                <span class="badge bg-label-success me-1">Active</span>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="#" class="btn btn-sm btn-icon" title="View">
                                        <i class="bx bx-show"></i>
                                    </a>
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
                                            <a class="dropdown-item" href="#" title="Hide Document">
                                                <i class="bx bx-hide"></i> Hide Document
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
                            <td>Trademark Registration</td>
                            <td>
                                <span class="badge bg-label-warning">Additional Documents</span>
                            </td>
                            <td>
                                <div>14 May, 2026</div>
                                <small class="expiry-text expired">(Expired)</small>
                            </td>
                            <td>
                                <small>Updated by John Doe, 12 May, 2025</small>
                            </td>
                            <td>
                                <span class="badge bg-label-danger me-1">Expired</span>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="#" class="btn btn-sm btn-icon" title="View">
                                        <i class="bx bx-show"></i>
                                    </a>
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
                                            <a class="dropdown-item" href="#" title="Hide Document">
                                                <i class="bx bx-hide"></i> Hide Document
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
                            <td>Power of Attorney</td>
                            <td>
                                <span class="badge bg-label-warning">Additional Documents</span>
                            </td>
                            <td>
                                <div>14 May, 2026</div>
                                <small class="expiry-text upcoming">(Expiry in 270 Days)</small>
                            </td>
                            <td>
                                <small>Updated by John Doe, 12 May, 2025</small>
                            </td>
                            <td>
                                <span class="badge bg-label-success me-1">Active</span>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="#" class="btn btn-sm btn-icon" title="View">
                                        <i class="bx bx-show"></i>
                                    </a>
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
                                            <a class="dropdown-item" href="#" title="Hide Document">
                                                <i class="bx bx-hide"></i> Hide Document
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
