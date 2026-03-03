<x-app-layout page="Staffs">
    @push('custom-styles')
        <style>
            .doc-status-badges {
                display: inline-flex;
                flex-wrap: wrap;
                gap: 5px;
                min-width: 200px;
            }

            .profile-card-panel {
                background-color: #0E0E0E;
                border: 2px solid var(--bs-primary);
                border-radius: 8px;
                padding: 20px;
                height: 100%;
            }
            .profile-avatar-wrap {
                width: 130px;
                height: 130px;
                border-radius: 8px;
                overflow: hidden;
                margin: 0 auto 10px;
                background: #1A1A1A;
            }
            .profile-avatar-wrap img {
                width: 100%;
                height: 100%;
                object-fit: cover;
            }
            .profile-stat-box {
                display: flex;
                align-items: center;
                gap: 10px;
                padding: 10px 14px;
                background: #1A1A1A;
                border-radius: 6px;
                flex: 1;
            }
            .profile-stat-box .stat-icon {
                color: var(--bs-primary);
                font-size: 20px;
                line-height: 1;
            }
            .profile-stat-box .stat-days {
                font-size: 16px;
                font-weight: 700;
                color: var(--bs-white);
                line-height: 1;
            }
            .profile-stat-box .stat-label {
                font-size: 10px;
                color: rgba(255,255,255,0.4);
                text-transform: uppercase;
                letter-spacing: 0.06em;
                margin-top: 2px;
            }
            .profile-info-table td {
                padding: 6px 0;
                font-size: 13px;
                vertical-align: top;
            }
            .profile-info-table .info-label {
                color: rgba(255,255,255,0.5);
                width: 120px;
                white-space: nowrap;
            }
            .profile-info-table .info-sep {
                color: rgba(255,255,255,0.3);
                padding: 6px 10px 6px 4px;
            }
            .profile-info-table .info-value {
                color: var(--bs-white);
            }
            .profile-section-title {
                font-size: 14px;
                font-weight: 600;
                color: var(--bs-white);
                margin-bottom: 10px;
                margin-top: 18px;
            }

            .vp-tabs .nav-link {
                font-size: 13px;
                padding: 7px 18px;
                border-radius: 4px;
                color: rgba(255,255,255,0.6);
                background: transparent;
                border: 1px solid rgba(255,255,255,0.1);
                margin-right: 6px;
            }
            .vp-tabs .nav-link.active {
                background: var(--bs-primary);
                color: #020202;
                border-color: var(--bs-primary);
                font-weight: 600;
            }

            .entitlement-year-block {
                margin-bottom: 28px;
            }
            .entitlement-year-label {
                font-size: 12px;
                font-weight: 600;
                color: rgba(255,255,255,0.5);
                letter-spacing: 0.05em;
                margin-bottom: 10px;
            }
            .ent-summary-table td,
            .ent-availed-table td,
            .ent-summary-table th,
            .ent-availed-table th {
                font-size: 12px;
                padding: 7px 10px;
                border-color: rgba(255,255,255,0.06) !important;
            }
            .ent-summary-table .row-carryover td { color: var(--bs-warning); }
            .ent-summary-table .row-lapse td { color: var(--bs-danger); }
            .ent-summary-table .row-encash td { color: var(--bs-success); }
            .ent-availed-table thead th {
                font-size: 11px;
                color: rgba(255,255,255,0.4);
                font-weight: 600;
                background: transparent;
            }

            .document-table {
                border-collapse: separate !important;
                border-spacing: 1px 1px;
            }
            .document-table td {
                background-color: rgba(255, 255, 255, 0.1) !important;
                padding:6px 10px !important;
                height: 36px !important;
            }
            .document-table th {
                background-color: #222222 !important;
                padding:6px 10px !important;
                height: 36px !important;
                vertical-align: middle !important;
            }

            .document-table .preview-btn {
                display: inline-flex;
                flex-direction: row;
                align-items: center;
                padding: 2px 6px;
                gap: 5px;
                background: var(--bs-primary);
                color: var(--bs-black);
                border-radius: 3px;
            }
        </style>
    @endpush

    <h4 class="py-3 breadcrumb-wrapper mb-4">
        <span class="text-muted">CRM /</span> Staffs
    </h4>    
    <div class="card">
        <div class="card-header border-bottom p-3">
            <h5>Search Filter</h5>
            <div>
                <div class="d-flex gap-3 justify-content-between">
                    <div class="d-flex gap-3 flex-wrap flex-md-nowrap">
                        <div style="min-width: 80px; max-width: 80px; flex: 0 0 80px;">
                            <select name="per_page" class="form-select" id="perPageFilter" style="min-width: 80px; max-width: 80px;">
                                <option value="10" selected>10</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                                <option value="100">100</option>
                            </select>
                        </div>
                        <div style="min-width: 250px; max-width: 250px; flex: 0 0 250px;">
                            <select name="doc_status" class="form-select" id="docStatusFilter" style="min-width: 250px; max-width: 250px;">
                                <option value="all">Select Doc Status</option>
                                <option value="complete">Complete</option>
                                <option value="pending">Pending</option>
                                <option value="incomplete">Incomplete</option>
                            </select>
                        </div>
                        <div style="min-width: 250px; max-width: 250px; flex: 0 0 250px;">
                            <select name="status" class="form-select" id="statusFilter" style="min-width: 250px; max-width: 250px;">
                                <option value="all">Select Status</option>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                        <div style="min-width: 250px; max-width: 250px; flex: 0 0 250px;">
                            <input type="text" name="search" class="form-control" 
                                placeholder="Search" 
                                value="" id="searchInput" style="min-width: 250px; max-width: 250px;">
                        </div>
                    </div>
                    <div>
                        <a href="#" class="btn btn-primary px-3" title="Add New">
                            <i class="bx bx-plus"></i> Add New
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive text-nowrap">
                <table class="table table-hover">
                    <thead class="table-header">
                        <tr>
                            <th>#ID</th>
                            <th>NAME</th>
                            <th>HR PROFILE</th>
                            <th>DOJ</th>
                            <th>EMAIL</th>
                            <th>PHONE</th>
                            <th>ADDRESS</th>
                            <th>DOC STATUS</th>
                            <th>STATUS</th>
                            <th>ACTIONS</th>
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        <tr>
                            <td>135</td>
                            <td>
                                David Chen
                            </td>
                            <td>1Y 1M</td>
                            <td>15 May, 2021</td>
                            <td>david.chen@example.com</td>
                            <td>+971 50 123 4567</td>
                            <td>Al Barsha 1, Sheikh Zayed Road, Dubai, UAE</td>
                            <td>
                                <div class="doc-status-badges">
                                    <span class="badge-outline rounded-pill badge-outline-success bg-label-success">PP</span>
                                    <span class="badge-outline rounded-pill badge-outline-warning bg-label-warning">EID</span>
                                    <span class="badge-outline rounded-pill badge-outline-danger bg-label-danger">DL</span>
                                    <span class="badge-outline rounded-pill badge-outline-success bg-label-success">DOC 1</span>
                                </div>
                            </td>
                            <td>
                                <span class="badge rounded-pill bg-label-success">Active</span>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="#" class="btn btn-icon btn-outline-primary" title="View"
                                        data-bs-toggle="offcanvas"
                                        data-bs-target="#offCanvasViewProfile"
                                        aria-controls="offCanvasViewProfile">
                                        <i class="bx bx-show text-primary"></i>
                                    </a>
                                    <a href="#" class="btn btn-icon btn-outline-info" title="Edit">
                                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M12.4444 12.4444V1.55556H1.55556V12.4444H12.4444ZM12.4444 0C12.857 0 13.2527 0.163888 13.5444 0.455612C13.8361 0.747335 14 1.143 14 1.55556V12.4444C14 13.3078 13.3 14 12.4444 14H1.55556C1.143 14 0.747335 13.8361 0.455612 13.5444C0.163888 13.2527 0 12.857 0 12.4444V1.55556C0 1.143 0.163888 0.747335 0.455612 0.455612C0.747335 0.163888 1.143 0 1.55556 0H12.4444ZM10.6556 4.93889L9.87778 5.71667L8.28333 4.12222L9.06111 3.34444C9.22444 3.17333 9.49667 3.17333 9.66 3.34444L10.6556 4.34C10.8267 4.50333 10.8267 4.77556 10.6556 4.93889ZM3.11111 9.28667L7.82444 4.57333L9.42667 6.17556L4.71333 10.8889H3.11111V9.28667Z" fill="#179EF2"/>
                                        </svg>
                                    </a>
                                    <div class="dropdown">
                                        <button type="button" class="btn-icon border-0 bg-transparent p-0 dropdown-toggle hide-arrow"
                                            data-bs-toggle="dropdown">
                                            <i class="bx bx-dots-vertical-rounded"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item" href="#" title="Notes">
                                                <svg class="me-2" width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M9.77778 6.22222H14.6667L9.77778 1.33333V6.22222ZM1.77778 0H10.6667L16 5.33333V14.2222C16 14.6937 15.8127 15.1459 15.4793 15.4793C15.1459 15.8127 14.6937 16 14.2222 16H1.77778C0.791111 16 0 15.2 0 14.2222V1.77778C0 0.791111 0.791111 0 1.77778 0ZM1.77778 8V9.77778H14.2222V8H1.77778ZM1.77778 11.5556V13.3333H9.77778V11.5556H1.77778Z" fill="white"/>
                                                </svg>
                                                Notes
                                            </a>
                                            <a class="dropdown-item" href="#" title="History">
                                                <i class="bx bx-history me-2"></i> History
                                            </a>
                                            <a class="dropdown-item" href="#" title="View Documents"
                                                data-bs-toggle="offcanvas"
                                                data-bs-target="#offCanvasViewDocuments"
                                                aria-controls="offCanvasViewDocuments">
                                                <svg class="me-2" width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M9.66993 7.06229C11.6039 7.06229 13.1511 8.63168 13.1511 10.5934C13.1511 11.284 12.9577 11.9353 12.6173 12.4767L15 14.9093L13.9247 16L11.5111 13.591C10.9773 13.9284 10.343 14.1246 9.66993 14.1246C7.73595 14.1246 6.18876 12.5552 6.18876 10.5934C6.18876 8.63168 7.73595 7.06229 9.66993 7.06229ZM9.66993 8.63168C9.15701 8.63168 8.66509 8.83837 8.3024 9.20626C7.93971 9.57416 7.73595 10.0731 7.73595 10.5934C7.73595 11.1137 7.93971 11.6127 8.3024 11.9806C8.66509 12.3485 9.15701 12.5552 9.66993 12.5552C10.1829 12.5552 10.6748 12.3485 11.0375 11.9806C11.4002 11.6127 11.6039 11.1137 11.6039 10.5934C11.6039 10.0731 11.4002 9.57416 11.0375 9.20626C10.6748 8.83837 10.1829 8.63168 9.66993 8.63168ZM1.54719 0H12.3775C13.2362 0 13.9247 0.698382 13.9247 1.5694V7.87052C13.5379 7.24277 13.0041 6.70132 12.3775 6.27759V1.5694H1.54719V12.5552H5.02837C5.26818 13.1437 5.6163 13.6694 6.04177 14.1246H1.54719C0.688499 14.1246 0 13.4262 0 12.5552V1.5694C0 0.698382 0.688499 0 1.54719 0ZM3.09438 3.13879H10.8303V4.70819H3.09438V3.13879ZM3.09438 6.27759H6.98556C6.36668 6.66994 5.8329 7.21138 5.41516 7.84698H3.09438V6.27759ZM3.09438 9.41638H4.77308C4.68798 9.80873 4.64157 10.2011 4.64157 10.5934V10.9858H3.09438V9.41638Z" fill="white"/>
                                                </svg>
                                                View Documents
                                            </a>
                                            <a class="dropdown-item text-danger" href="#" title="Delete">
                                                <i class="bx bx-trash me-2"></i> Delete
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>135</td>
                            <td>
                                Rahul Menon
                            </td>
                            <td>2Y 1M</td>
                            <td>22 Jun, 2022</td>
                            <td>rahul.menon@example.com</td>
                            <td>+971 50 234 5678</td>
                            <td>Bur Dubai, Oud Metha Road, Dubai, UAE</td>
                            <td>
                                <div class="doc-status-badges">
                                    <span class="badge-outline rounded-pill badge-outline-success bg-label-success">PP</span>
                                    <span class="badge-outline rounded-pill badge-outline-warning bg-label-warning">EID</span>
                                    <span class="badge-outline rounded-pill badge-outline-danger bg-label-danger">DL</span>
                                    <span class="badge-outline rounded-pill badge-outline-success bg-label-success">DOC 1</span>
                                </div>
                            </td>
                            <td>
                                <span class="badge rounded-pill bg-label-success">Active</span>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="#" class="btn btn-icon btn-outline-primary" title="View"
                                        data-bs-toggle="offcanvas"
                                        data-bs-target="#offCanvasViewProfile"
                                        aria-controls="offCanvasViewProfile">
                                        <i class="bx bx-show text-primary"></i>
                                    </a>
                                    <a href="#" class="btn btn-icon btn-outline-info" title="Edit">
                                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M12.4444 12.4444V1.55556H1.55556V12.4444H12.4444ZM12.4444 0C12.857 0 13.2527 0.163888 13.5444 0.455612C13.8361 0.747335 14 1.143 14 1.55556V12.4444C14 13.3078 13.3 14 12.4444 14H1.55556C1.143 14 0.747335 13.8361 0.455612 13.5444C0.163888 13.2527 0 12.857 0 12.4444V1.55556C0 1.143 0.163888 0.747335 0.455612 0.455612C0.747335 0.163888 1.143 0 1.55556 0H12.4444ZM10.6556 4.93889L9.87778 5.71667L8.28333 4.12222L9.06111 3.34444C9.22444 3.17333 9.49667 3.17333 9.66 3.34444L10.6556 4.34C10.8267 4.50333 10.8267 4.77556 10.6556 4.93889ZM3.11111 9.28667L7.82444 4.57333L9.42667 6.17556L4.71333 10.8889H3.11111V9.28667Z" fill="#179EF2"/>
                                        </svg>
                                    </a>
                                    <div class="dropdown">
                                        <button type="button" class="btn-icon border-0 bg-transparent p-0 dropdown-toggle hide-arrow"
                                            data-bs-toggle="dropdown">
                                            <i class="bx bx-dots-vertical-rounded"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item" href="#" title="Notes">
                                                <svg class="me-2" width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M9.77778 6.22222H14.6667L9.77778 1.33333V6.22222ZM1.77778 0H10.6667L16 5.33333V14.2222C16 14.6937 15.8127 15.1459 15.4793 15.4793C15.1459 15.8127 14.6937 16 14.2222 16H1.77778C0.791111 16 0 15.2 0 14.2222V1.77778C0 0.791111 0.791111 0 1.77778 0ZM1.77778 8V9.77778H14.2222V8H1.77778ZM1.77778 11.5556V13.3333H9.77778V11.5556H1.77778Z" fill="white"/>
                                                </svg>
                                                Notes
                                            </a>
                                            <a class="dropdown-item" href="#" title="History">
                                                <i class="bx bx-history me-2"></i> History
                                            </a>
                                            <a class="dropdown-item" href="#" title="View Documents"
                                                data-bs-toggle="offcanvas"
                                                data-bs-target="#offCanvasViewDocuments"
                                                aria-controls="offCanvasViewDocuments">
                                                <svg class="me-2" width="15" height="16" viewBox="0 0 15 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M9.66993 7.06229C11.6039 7.06229 13.1511 8.63168 13.1511 10.5934C13.1511 11.284 12.9577 11.9353 12.6173 12.4767L15 14.9093L13.9247 16L11.5111 13.591C10.9773 13.9284 10.343 14.1246 9.66993 14.1246C7.73595 14.1246 6.18876 12.5552 6.18876 10.5934C6.18876 8.63168 7.73595 7.06229 9.66993 7.06229ZM9.66993 8.63168C9.15701 8.63168 8.66509 8.83837 8.3024 9.20626C7.93971 9.57416 7.73595 10.0731 7.73595 10.5934C7.73595 11.1137 7.93971 11.6127 8.3024 11.9806C8.66509 12.3485 9.15701 12.5552 9.66993 12.5552C10.1829 12.5552 10.6748 12.3485 11.0375 11.9806C11.4002 11.6127 11.6039 11.1137 11.6039 10.5934C11.6039 10.0731 11.4002 9.57416 11.0375 9.20626C10.6748 8.83837 10.1829 8.63168 9.66993 8.63168ZM1.54719 0H12.3775C13.2362 0 13.9247 0.698382 13.9247 1.5694V7.87052C13.5379 7.24277 13.0041 6.70132 12.3775 6.27759V1.5694H1.54719V12.5552H5.02837C5.26818 13.1437 5.6163 13.6694 6.04177 14.1246H1.54719C0.688499 14.1246 0 13.4262 0 12.5552V1.5694C0 0.698382 0.688499 0 1.54719 0ZM3.09438 3.13879H10.8303V4.70819H3.09438V3.13879ZM3.09438 6.27759H6.98556C6.36668 6.66994 5.8329 7.21138 5.41516 7.84698H3.09438V6.27759ZM3.09438 9.41638H4.77308C4.68798 9.80873 4.64157 10.2011 4.64157 10.5934V10.9858H3.09438V9.41638Z" fill="white"/>
                                                </svg>
                                                View Documents
                                            </a>
                                            <a class="dropdown-item text-danger" href="#" title="Delete">
                                                <i class="bx bx-trash me-2"></i> Delete
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>135</td>
                            <td>
                                Aisha Al-Farouq
                            </td>
                            <td>2Y 2M</td>
                            <td>9 Jul, 2023</td>
                            <td>aisha.alfarouq@example.com</td>
                            <td>+971 50 345 6789</td>
                            <td>Jumeirah, Beach Road, Dubai, UAE</td>
                            <td>
                                <div class="doc-status-badges">
                                    <span class="badge-outline rounded-pill badge-outline-success bg-label-success">PP</span>
                                    <span class="badge-outline rounded-pill badge-outline-warning bg-label-warning">EID</span>
                                    <span class="badge-outline rounded-pill badge-outline-danger bg-label-danger">DL</span>
                                    <span class="badge-outline rounded-pill badge-outline-success bg-label-success">DOC 1</span>
                                </div>
                            </td>
                            <td>
                                <span class="badge rounded-pill bg-label-success">Active</span>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="#" class="btn btn-icon btn-outline-primary" title="View"
                                        data-bs-toggle="offcanvas"
                                        data-bs-target="#offCanvasViewProfile"
                                        aria-controls="offCanvasViewProfile">
                                        <i class="bx bx-show text-primary"></i>
                                    </a>
                                    <a href="#" class="btn btn-icon btn-outline-info" title="Edit">
                                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M12.4444 12.4444V1.55556H1.55556V12.4444H12.4444ZM12.4444 0C12.857 0 13.2527 0.163888 13.5444 0.455612C13.8361 0.747335 14 1.143 14 1.55556V12.4444C14 13.3078 13.3 14 12.4444 14H1.55556C1.143 14 0.747335 13.8361 0.455612 13.5444C0.163888 13.2527 0 12.857 0 12.4444V1.55556C0 1.143 0.163888 0.747335 0.455612 0.455612C0.747335 0.163888 1.143 0 1.55556 0H12.4444ZM10.6556 4.93889L9.87778 5.71667L8.28333 4.12222L9.06111 3.34444C9.22444 3.17333 9.49667 3.17333 9.66 3.34444L10.6556 4.34C10.8267 4.50333 10.8267 4.77556 10.6556 4.93889ZM3.11111 9.28667L7.82444 4.57333L9.42667 6.17556L4.71333 10.8889H3.11111V9.28667Z" fill="#179EF2"/>
                                        </svg>
                                    </a>
                                    <div class="dropdown">
                                        <button type="button" class="btn-icon border-0 bg-transparent p-0 dropdown-toggle hide-arrow"
                                            data-bs-toggle="dropdown">
                                            <i class="bx bx-dots-vertical-rounded"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item" href="#" title="Notes">
                                                <svg class="me-2" width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M9.77778 6.22222H14.6667L9.77778 1.33333V6.22222ZM1.77778 0H10.6667L16 5.33333V14.2222C16 14.6937 15.8127 15.1459 15.4793 15.4793C15.1459 15.8127 14.6937 16 14.2222 16H1.77778C0.791111 16 0 15.2 0 14.2222V1.77778C0 0.791111 0.791111 0 1.77778 0ZM1.77778 8V9.77778H14.2222V8H1.77778ZM1.77778 11.5556V13.3333H9.77778V11.5556H1.77778Z" fill="white"/>
                                                </svg>
                                                Notes
                                            </a>
                                            <a class="dropdown-item" href="#" title="History">
                                                <i class="bx bx-history me-2"></i> History
                                            </a>
                                            <a class="dropdown-item" href="#" title="View Documents"
                                                data-bs-toggle="offcanvas"
                                                data-bs-target="#offCanvasViewDocuments"
                                                aria-controls="offCanvasViewDocuments">
                                                <svg class="me-2" width="15" height="16" viewBox="0 0 15 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M9.66993 7.06229C11.6039 7.06229 13.1511 8.63168 13.1511 10.5934C13.1511 11.284 12.9577 11.9353 12.6173 12.4767L15 14.9093L13.9247 16L11.5111 13.591C10.9773 13.9284 10.343 14.1246 9.66993 14.1246C7.73595 14.1246 6.18876 12.5552 6.18876 10.5934C6.18876 8.63168 7.73595 7.06229 9.66993 7.06229ZM9.66993 8.63168C9.15701 8.63168 8.66509 8.83837 8.3024 9.20626C7.93971 9.57416 7.73595 10.0731 7.73595 10.5934C7.73595 11.1137 7.93971 11.6127 8.3024 11.9806C8.66509 12.3485 9.15701 12.5552 9.66993 12.5552C10.1829 12.5552 10.6748 12.3485 11.0375 11.9806C11.4002 11.6127 11.6039 11.1137 11.6039 10.5934C11.6039 10.0731 11.4002 9.57416 11.0375 9.20626C10.6748 8.83837 10.1829 8.63168 9.66993 8.63168ZM1.54719 0H12.3775C13.2362 0 13.9247 0.698382 13.9247 1.5694V7.87052C13.5379 7.24277 13.0041 6.70132 12.3775 6.27759V1.5694H1.54719V12.5552H5.02837C5.26818 13.1437 5.6163 13.6694 6.04177 14.1246H1.54719C0.688499 14.1246 0 13.4262 0 12.5552V1.5694C0 0.698382 0.688499 0 1.54719 0ZM3.09438 3.13879H10.8303V4.70819H3.09438V3.13879ZM3.09438 6.27759H6.98556C6.36668 6.66994 5.8329 7.21138 5.41516 7.84698H3.09438V6.27759ZM3.09438 9.41638H4.77308C4.68798 9.80873 4.64157 10.2011 4.64157 10.5934V10.9858H3.09438V9.41638Z" fill="white"/>
                                                </svg>
                                                View Documents
                                            </a>
                                            <a class="dropdown-item text-danger" href="#" title="Delete">
                                                <i class="bx bx-trash me-2"></i> Delete
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>135</td>
                            <td>
                                Emily Thompson
                            </td>
                            <td>1Y 3M</td>
                            <td>12 Aug, 2023</td>
                            <td>emily.thompson@example.com</td>
                            <td>+971 50 456 7890</td>
                            <td>Downtown Dubai, Business Bay, Dubai, UAE</td>
                            <td>
                                <div class="doc-status-badges">
                                    <span class="badge-outline rounded-pill badge-outline-success bg-label-success">PP</span>
                                    <span class="badge-outline rounded-pill badge-outline-warning bg-label-warning">EID</span>
                                    <span class="badge-outline rounded-pill badge-outline-danger bg-label-danger">DL</span>
                                    <span class="badge-outline rounded-pill badge-outline-success bg-label-success">DOC 1</span>
                                </div>
                            </td>
                            <td>
                                <span class="badge rounded-pill bg-label-success">Active</span>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="#" class="btn btn-icon btn-outline-primary" title="View"
                                        data-bs-toggle="offcanvas"
                                        data-bs-target="#offCanvasViewProfile"
                                        aria-controls="offCanvasViewProfile">
                                        <i class="bx bx-show text-primary"></i>
                                    </a>
                                    <a href="#" class="btn btn-icon btn-outline-info" title="Edit">
                                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M12.4444 12.4444V1.55556H1.55556V12.4444H12.4444ZM12.4444 0C12.857 0 13.2527 0.163888 13.5444 0.455612C13.8361 0.747335 14 1.143 14 1.55556V12.4444C14 13.3078 13.3 14 12.4444 14H1.55556C1.143 14 0.747335 13.8361 0.455612 13.5444C0.163888 13.2527 0 12.857 0 12.4444V1.55556C0 1.143 0.163888 0.747335 0.455612 0.455612C0.747335 0.163888 1.143 0 1.55556 0H12.4444ZM10.6556 4.93889L9.87778 5.71667L8.28333 4.12222L9.06111 3.34444C9.22444 3.17333 9.49667 3.17333 9.66 3.34444L10.6556 4.34C10.8267 4.50333 10.8267 4.77556 10.6556 4.93889ZM3.11111 9.28667L7.82444 4.57333L9.42667 6.17556L4.71333 10.8889H3.11111V9.28667Z" fill="#179EF2"/>
                                        </svg>
                                    </a>
                                    <div class="dropdown">
                                        <button type="button" class="btn-icon border-0 bg-transparent p-0 dropdown-toggle hide-arrow"
                                            data-bs-toggle="dropdown">
                                            <i class="bx bx-dots-vertical-rounded"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item" href="#" title="Notes">
                                                <svg class="me-2" width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M9.77778 6.22222H14.6667L9.77778 1.33333V6.22222ZM1.77778 0H10.6667L16 5.33333V14.2222C16 14.6937 15.8127 15.1459 15.4793 15.4793C15.1459 15.8127 14.6937 16 14.2222 16H1.77778C0.791111 16 0 15.2 0 14.2222V1.77778C0 0.791111 0.791111 0 1.77778 0ZM1.77778 8V9.77778H14.2222V8H1.77778ZM1.77778 11.5556V13.3333H9.77778V11.5556H1.77778Z" fill="white"/>
                                                </svg>
                                                Notes
                                            </a>
                                            <a class="dropdown-item" href="#" title="History">
                                                <i class="bx bx-history me-2"></i> History
                                            </a>
                                            <a class="dropdown-item" href="#" title="View Documents"
                                                data-bs-toggle="offcanvas"
                                                data-bs-target="#offCanvasViewDocuments"
                                                aria-controls="offCanvasViewDocuments">
                                                <svg class="me-2" width="15" height="16" viewBox="0 0 15 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M9.66993 7.06229C11.6039 7.06229 13.1511 8.63168 13.1511 10.5934C13.1511 11.284 12.9577 11.9353 12.6173 12.4767L15 14.9093L13.9247 16L11.5111 13.591C10.9773 13.9284 10.343 14.1246 9.66993 14.1246C7.73595 14.1246 6.18876 12.5552 6.18876 10.5934C6.18876 8.63168 7.73595 7.06229 9.66993 7.06229ZM9.66993 8.63168C9.15701 8.63168 8.66509 8.83837 8.3024 9.20626C7.93971 9.57416 7.73595 10.0731 7.73595 10.5934C7.73595 11.1137 7.93971 11.6127 8.3024 11.9806C8.66509 12.3485 9.15701 12.5552 9.66993 12.5552C10.1829 12.5552 10.6748 12.3485 11.0375 11.9806C11.4002 11.6127 11.6039 11.1137 11.6039 10.5934C11.6039 10.0731 11.4002 9.57416 11.0375 9.20626C10.6748 8.83837 10.1829 8.63168 9.66993 8.63168ZM1.54719 0H12.3775C13.2362 0 13.9247 0.698382 13.9247 1.5694V7.87052C13.5379 7.24277 13.0041 6.70132 12.3775 6.27759V1.5694H1.54719V12.5552H5.02837C5.26818 13.1437 5.6163 13.6694 6.04177 14.1246H1.54719C0.688499 14.1246 0 13.4262 0 12.5552V1.5694C0 0.698382 0.688499 0 1.54719 0ZM3.09438 3.13879H10.8303V4.70819H3.09438V3.13879ZM3.09438 6.27759H6.98556C6.36668 6.66994 5.8329 7.21138 5.41516 7.84698H3.09438V6.27759ZM3.09438 9.41638H4.77308C4.68798 9.80873 4.64157 10.2011 4.64157 10.5934V10.9858H3.09438V9.41638Z" fill="white"/>
                                                </svg>
                                                View Documents
                                            </a>
                                            <a class="dropdown-item text-danger" href="#" title="Delete">
                                                <i class="bx bx-trash me-2"></i> Delete
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>135</td>
                            <td>
                                Jason Patel
                            </td>
                            <td>1Y 8M</td>
                            <td>5 Mar, 2023</td>
                            <td>jason.patel@example.com</td>
                            <td>+971 50 567 8901</td>
                            <td>Deira, Al Rigga Road, Dubai, UAE</td>
                            <td>
                                <div class="doc-status-badges">
                                    <span class="badge-outline rounded-pill badge-outline-success bg-label-success">PP</span>
                                    <span class="badge-outline rounded-pill badge-outline-warning bg-label-warning">EID</span>
                                    <span class="badge-outline rounded-pill badge-outline-danger bg-label-danger">DL</span>
                                    <span class="badge-outline rounded-pill badge-outline-success bg-label-success">DOC 1</span>
                                </div>
                            </td>
                            <td>
                                <span class="badge rounded-pill bg-label-danger">Inactive</span>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="#" class="btn btn-icon btn-outline-primary" title="View"
                                        data-bs-toggle="offcanvas"
                                        data-bs-target="#offCanvasViewProfile"
                                        aria-controls="offCanvasViewProfile">
                                        <i class="bx bx-show text-primary"></i>
                                    </a>
                                    <a href="#" class="btn btn-icon btn-outline-info" title="Edit">
                                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M12.4444 12.4444V1.55556H1.55556V12.4444H12.4444ZM12.4444 0C12.857 0 13.2527 0.163888 13.5444 0.455612C13.8361 0.747335 14 1.143 14 1.55556V12.4444C14 13.3078 13.3 14 12.4444 14H1.55556C1.143 14 0.747335 13.8361 0.455612 13.5444C0.163888 13.2527 0 12.857 0 12.4444V1.55556C0 1.143 0.163888 0.747335 0.455612 0.455612C0.747335 0.163888 1.143 0 1.55556 0H12.4444ZM10.6556 4.93889L9.87778 5.71667L8.28333 4.12222L9.06111 3.34444C9.22444 3.17333 9.49667 3.17333 9.66 3.34444L10.6556 4.34C10.8267 4.50333 10.8267 4.77556 10.6556 4.93889ZM3.11111 9.28667L7.82444 4.57333L9.42667 6.17556L4.71333 10.8889H3.11111V9.28667Z" fill="#179EF2"/>
                                        </svg>
                                    </a>
                                    <div class="dropdown">
                                        <button type="button" class="btn-icon border-0 bg-transparent p-0 dropdown-toggle hide-arrow"
                                            data-bs-toggle="dropdown">
                                            <i class="bx bx-dots-vertical-rounded"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item" href="#" title="Notes">
                                                <svg class="me-2" width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M9.77778 6.22222H14.6667L9.77778 1.33333V6.22222ZM1.77778 0H10.6667L16 5.33333V14.2222C16 14.6937 15.8127 15.1459 15.4793 15.4793C15.1459 15.8127 14.6937 16 14.2222 16H1.77778C0.791111 16 0 15.2 0 14.2222V1.77778C0 0.791111 0.791111 0 1.77778 0ZM1.77778 8V9.77778H14.2222V8H1.77778ZM1.77778 11.5556V13.3333H9.77778V11.5556H1.77778Z" fill="white"/>
                                                </svg>
                                                Notes
                                            </a>
                                            <a class="dropdown-item" href="#" title="History">
                                                <i class="bx bx-history me-2"></i> History
                                            </a>
                                            <a class="dropdown-item" href="#" title="View Documents"
                                                data-bs-toggle="offcanvas"
                                                data-bs-target="#offCanvasViewDocuments"
                                                aria-controls="offCanvasViewDocuments">
                                                <svg class="me-2" width="15" height="16" viewBox="0 0 15 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M9.66993 7.06229C11.6039 7.06229 13.1511 8.63168 13.1511 10.5934C13.1511 11.284 12.9577 11.9353 12.6173 12.4767L15 14.9093L13.9247 16L11.5111 13.591C10.9773 13.9284 10.343 14.1246 9.66993 14.1246C7.73595 14.1246 6.18876 12.5552 6.18876 10.5934C6.18876 8.63168 7.73595 7.06229 9.66993 7.06229ZM9.66993 8.63168C9.15701 8.63168 8.66509 8.83837 8.3024 9.20626C7.93971 9.57416 7.73595 10.0731 7.73595 10.5934C7.73595 11.1137 7.93971 11.6127 8.3024 11.9806C8.66509 12.3485 9.15701 12.5552 9.66993 12.5552C10.1829 12.5552 10.6748 12.3485 11.0375 11.9806C11.4002 11.6127 11.6039 11.1137 11.6039 10.5934C11.6039 10.0731 11.4002 9.57416 11.0375 9.20626C10.6748 8.83837 10.1829 8.63168 9.66993 8.63168ZM1.54719 0H12.3775C13.2362 0 13.9247 0.698382 13.9247 1.5694V7.87052C13.5379 7.24277 13.0041 6.70132 12.3775 6.27759V1.5694H1.54719V12.5552H5.02837C5.26818 13.1437 5.6163 13.6694 6.04177 14.1246H1.54719C0.688499 14.1246 0 13.4262 0 12.5552V1.5694C0 0.698382 0.688499 0 1.54719 0ZM3.09438 3.13879H10.8303V4.70819H3.09438V3.13879ZM3.09438 6.27759H6.98556C6.36668 6.66994 5.8329 7.21138 5.41516 7.84698H3.09438V6.27759ZM3.09438 9.41638H4.77308C4.68798 9.80873 4.64157 10.2011 4.64157 10.5934V10.9858H3.09438V9.41638Z" fill="white"/>
                                                </svg>
                                                View Documents
                                            </a>
                                            <a class="dropdown-item text-danger" href="#" title="Delete">
                                                <i class="bx bx-trash me-2"></i> Delete
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>135</td>
                            <td>
                                Sarah Mitchell
                            </td>
                            <td>3Y 0M</td>
                            <td>18 Nov, 2021</td>
                            <td>sarah.mitchell@example.com</td>
                            <td>+971 50 678 9012</td>
                            <td>Dubai Marina, JBR, Dubai, UAE</td>
                            <td>
                                <div class="doc-status-badges">
                                    <span class="badge-outline rounded-pill badge-outline-success bg-label-success">PP</span>
                                    <span class="badge-outline rounded-pill badge-outline-warning bg-label-warning">EID</span>
                                    <span class="badge-outline rounded-pill badge-outline-danger bg-label-danger">DL</span>
                                    <span class="badge-outline rounded-pill badge-outline-success bg-label-success">DOC 1</span>
                                </div>
                            </td>
                            <td>
                                <span class="badge rounded-pill bg-label-success">Active</span>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="#" class="btn btn-icon btn-outline-primary" title="View"
                                        data-bs-toggle="offcanvas"
                                        data-bs-target="#offCanvasViewProfile"
                                        aria-controls="offCanvasViewProfile">
                                        <i class="bx bx-show text-primary"></i>
                                    </a>
                                    <a href="#" class="btn btn-icon btn-outline-info" title="Edit">
                                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M12.4444 12.4444V1.55556H1.55556V12.4444H12.4444ZM12.4444 0C12.857 0 13.2527 0.163888 13.5444 0.455612C13.8361 0.747335 14 1.143 14 1.55556V12.4444C14 13.3078 13.3 14 12.4444 14H1.55556C1.143 14 0.747335 13.8361 0.455612 13.5444C0.163888 13.2527 0 12.857 0 12.4444V1.55556C0 1.143 0.163888 0.747335 0.455612 0.455612C0.747335 0.163888 1.143 0 1.55556 0H12.4444ZM10.6556 4.93889L9.87778 5.71667L8.28333 4.12222L9.06111 3.34444C9.22444 3.17333 9.49667 3.17333 9.66 3.34444L10.6556 4.34C10.8267 4.50333 10.8267 4.77556 10.6556 4.93889ZM3.11111 9.28667L7.82444 4.57333L9.42667 6.17556L4.71333 10.8889H3.11111V9.28667Z" fill="#179EF2"/>
                                        </svg>
                                    </a>
                                    <div class="dropdown">
                                        <button type="button" class="btn-icon border-0 bg-transparent p-0 dropdown-toggle hide-arrow"
                                            data-bs-toggle="dropdown">
                                            <i class="bx bx-dots-vertical-rounded"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item" href="#" title="Notes">
                                                <svg class="me-2" width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M9.77778 6.22222H14.6667L9.77778 1.33333V6.22222ZM1.77778 0H10.6667L16 5.33333V14.2222C16 14.6937 15.8127 15.1459 15.4793 15.4793C15.1459 15.8127 14.6937 16 14.2222 16H1.77778C0.791111 16 0 15.2 0 14.2222V1.77778C0 0.791111 0.791111 0 1.77778 0ZM1.77778 8V9.77778H14.2222V8H1.77778ZM1.77778 11.5556V13.3333H9.77778V11.5556H1.77778Z" fill="white"/>
                                                </svg>
                                                Notes
                                            </a>
                                            <a class="dropdown-item" href="#" title="History">
                                                <i class="bx bx-history me-2"></i> History
                                            </a>
                                            <a class="dropdown-item" href="#" title="View Documents"
                                                data-bs-toggle="offcanvas"
                                                data-bs-target="#offCanvasViewDocuments"
                                                aria-controls="offCanvasViewDocuments">
                                                <svg class="me-2" width="15" height="16" viewBox="0 0 15 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M9.66993 7.06229C11.6039 7.06229 13.1511 8.63168 13.1511 10.5934C13.1511 11.284 12.9577 11.9353 12.6173 12.4767L15 14.9093L13.9247 16L11.5111 13.591C10.9773 13.9284 10.343 14.1246 9.66993 14.1246C7.73595 14.1246 6.18876 12.5552 6.18876 10.5934C6.18876 8.63168 7.73595 7.06229 9.66993 7.06229ZM9.66993 8.63168C9.15701 8.63168 8.66509 8.83837 8.3024 9.20626C7.93971 9.57416 7.73595 10.0731 7.73595 10.5934C7.73595 11.1137 7.93971 11.6127 8.3024 11.9806C8.66509 12.3485 9.15701 12.5552 9.66993 12.5552C10.1829 12.5552 10.6748 12.3485 11.0375 11.9806C11.4002 11.6127 11.6039 11.1137 11.6039 10.5934C11.6039 10.0731 11.4002 9.57416 11.0375 9.20626C10.6748 8.83837 10.1829 8.63168 9.66993 8.63168ZM1.54719 0H12.3775C13.2362 0 13.9247 0.698382 13.9247 1.5694V7.87052C13.5379 7.24277 13.0041 6.70132 12.3775 6.27759V1.5694H1.54719V12.5552H5.02837C5.26818 13.1437 5.6163 13.6694 6.04177 14.1246H1.54719C0.688499 14.1246 0 13.4262 0 12.5552V1.5694C0 0.698382 0.688499 0 1.54719 0ZM3.09438 3.13879H10.8303V4.70819H3.09438V3.13879ZM3.09438 6.27759H6.98556C6.36668 6.66994 5.8329 7.21138 5.41516 7.84698H3.09438V6.27759ZM3.09438 9.41638H4.77308C4.68798 9.80873 4.64157 10.2011 4.64157 10.5934V10.9858H3.09438V9.41638Z" fill="white"/>
                                                </svg>
                                                View Documents
                                            </a>
                                            <a class="dropdown-item text-danger" href="#" title="Delete">
                                                <i class="bx bx-trash me-2"></i> Delete
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>135</td>
                            <td>
                                Michael Kumar
                            </td>
                            <td>2Y 5M</td>
                            <td>27 Oct, 2022</td>
                            <td>michael.kumar@example.com</td>
                            <td>+971 50 789 0123</td>
                            <td>Al Barsha 2, Al Khail Road, Dubai, UAE</td>
                            <td>
                                <div class="doc-status-badges">
                                    <span class="badge-outline rounded-pill badge-outline-success bg-label-success">PP</span>
                                    <span class="badge-outline rounded-pill badge-outline-warning bg-label-warning">EID</span>
                                    <span class="badge-outline rounded-pill badge-outline-danger bg-label-danger">DL</span>
                                    <span class="badge-outline rounded-pill badge-outline-success bg-label-success">DOC 1</span>
                                </div>
                            </td>
                            <td>
                                <span class="badge rounded-pill bg-label-success">Active</span>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="#" class="btn btn-icon btn-outline-primary" title="View"
                                        data-bs-toggle="offcanvas"
                                        data-bs-target="#offCanvasViewProfile"
                                        aria-controls="offCanvasViewProfile">
                                        <i class="bx bx-show text-primary"></i>
                                    </a>
                                    <a href="#" class="btn btn-icon btn-outline-info" title="Edit">
                                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M12.4444 12.4444V1.55556H1.55556V12.4444H12.4444ZM12.4444 0C12.857 0 13.2527 0.163888 13.5444 0.455612C13.8361 0.747335 14 1.143 14 1.55556V12.4444C14 13.3078 13.3 14 12.4444 14H1.55556C1.143 14 0.747335 13.8361 0.455612 13.5444C0.163888 13.2527 0 12.857 0 12.4444V1.55556C0 1.143 0.163888 0.747335 0.455612 0.455612C0.747335 0.163888 1.143 0 1.55556 0H12.4444ZM10.6556 4.93889L9.87778 5.71667L8.28333 4.12222L9.06111 3.34444C9.22444 3.17333 9.49667 3.17333 9.66 3.34444L10.6556 4.34C10.8267 4.50333 10.8267 4.77556 10.6556 4.93889ZM3.11111 9.28667L7.82444 4.57333L9.42667 6.17556L4.71333 10.8889H3.11111V9.28667Z" fill="#179EF2"/>
                                        </svg>
                                    </a>
                                    <div class="dropdown">
                                        <button type="button" class="btn-icon border-0 bg-transparent p-0 dropdown-toggle hide-arrow"
                                            data-bs-toggle="dropdown">
                                            <i class="bx bx-dots-vertical-rounded"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item" href="#" title="Notes">
                                                <svg class="me-2" class="me-2" width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M9.77778 6.22222H14.6667L9.77778 1.33333V6.22222ZM1.77778 0H10.6667L16 5.33333V14.2222C16 14.6937 15.8127 15.1459 15.4793 15.4793C15.1459 15.8127 14.6937 16 14.2222 16H1.77778C0.791111 16 0 15.2 0 14.2222V1.77778C0 0.791111 0.791111 0 1.77778 0ZM1.77778 8V9.77778H14.2222V8H1.77778ZM1.77778 11.5556V13.3333H9.77778V11.5556H1.77778Z" fill="white"/>
                                                </svg>
                                                Notes
                                            </a>
                                            <a class="dropdown-item" href="#" title="History">
                                                <i class="bx bx-history me-2"></i> History
                                            </a>
                                            <a class="dropdown-item" href="#" title="View Documents"
                                                data-bs-toggle="offcanvas"
                                                data-bs-target="#offCanvasViewDocuments"
                                                aria-controls="offCanvasViewDocuments">
                                                <svg class="me-2" width="15" height="16" viewBox="0 0 15 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M9.66993 7.06229C11.6039 7.06229 13.1511 8.63168 13.1511 10.5934C13.1511 11.284 12.9577 11.9353 12.6173 12.4767L15 14.9093L13.9247 16L11.5111 13.591C10.9773 13.9284 10.343 14.1246 9.66993 14.1246C7.73595 14.1246 6.18876 12.5552 6.18876 10.5934C6.18876 8.63168 7.73595 7.06229 9.66993 7.06229ZM9.66993 8.63168C9.15701 8.63168 8.66509 8.83837 8.3024 9.20626C7.93971 9.57416 7.73595 10.0731 7.73595 10.5934C7.73595 11.1137 7.93971 11.6127 8.3024 11.9806C8.66509 12.3485 9.15701 12.5552 9.66993 12.5552C10.1829 12.5552 10.6748 12.3485 11.0375 11.9806C11.4002 11.6127 11.6039 11.1137 11.6039 10.5934C11.6039 10.0731 11.4002 9.57416 11.0375 9.20626C10.6748 8.83837 10.1829 8.63168 9.66993 8.63168ZM1.54719 0H12.3775C13.2362 0 13.9247 0.698382 13.9247 1.5694V7.87052C13.5379 7.24277 13.0041 6.70132 12.3775 6.27759V1.5694H1.54719V12.5552H5.02837C5.26818 13.1437 5.6163 13.6694 6.04177 14.1246H1.54719C0.688499 14.1246 0 13.4262 0 12.5552V1.5694C0 0.698382 0.688499 0 1.54719 0ZM3.09438 3.13879H10.8303V4.70819H3.09438V3.13879ZM3.09438 6.27759H6.98556C6.36668 6.66994 5.8329 7.21138 5.41516 7.84698H3.09438V6.27759ZM3.09438 9.41638H4.77308C4.68798 9.80873 4.64157 10.2011 4.64157 10.5934V10.9858H3.09438V9.41638Z" fill="white"/>
                                                </svg>
                                                View Documents
                                            </a>
                                            <a class="dropdown-item text-danger" href="#" title="Delete">
                                                <i class="bx bx-trash me-2"></i> Delete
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
                    <nav aria-label="Page navigation">
                        <ul class="pagination pagination-lg justify-content-end mb-0">
                          <li class="page-item prev">
                            <a class="page-link" href="javascript:void(0);"><i class="tf-icon bx bx-chevrons-left"></i></a>
                          </li>
                          <li class="page-item">
                            <a class="page-link" href="javascript:void(0);">1</a>
                          </li>
                          <li class="page-item">
                            <a class="page-link" href="javascript:void(0);">2</a>
                          </li>
                          <li class="page-item active">
                            <a class="page-link" href="javascript:void(0);">3</a>
                          </li>
                          <li class="page-item">
                            <a class="page-link" href="javascript:void(0);">4</a>
                          </li>
                          <li class="page-item">
                            <a class="page-link" href="javascript:void(0);">5</a>
                          </li>
                          <li class="page-item next">
                            <a class="page-link" href="javascript:void(0);"><i class="tf-icon bx bx-chevrons-right"></i></a>
                          </li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>


    {{-- View Documents Modal --}}
    <div
        class="offcanvas offcanvas-end"
        tabindex="-1"
        id="offCanvasViewDocuments"
        aria-labelledby="offCanvasViewDocumentsLabel">
        <div class="offcanvas-header">
            <h5 id="offCanvasViewDocumentsLabel" class="offcanvas-title">View Documents</h5>
            <button
                type="button"
                class="btn-close text-reset"
                data-bs-dismiss="offcanvas"
                aria-label="Close"></button>
        </div>
        <div class="offcanvas-body px-4 py-3">

            {{-- Profile Info --}}
            <div class="mb-4">
                <h6 class="mb-2 border-bottom pb-2">Profile Info</h6>
                <table class="w-100" style="border-collapse: collapse;">
                    <tbody>
                        <tr>
                            <td class="py-2 fs-14" style="width: 110px;">Name</td>
                            <td class="py-2 fs-14 pe-3">:</td>
                            <td class="py-2 fs-14">Emily Thompson</td>
                        </tr>
                        <tr>
                            <td class="py-2 fs-14">HR Profile</td>
                            <td class="py-2 fs-14 pe-3">:</td>
                            <td class="py-2 fs-14">1Y 1M</td>
                        </tr>
                        <tr>
                            <td class="py-2 fs-14">DOJ</td>
                            <td class="py-2 fs-14 pe-3">:</td>
                            <td class="py-2 fs-14">15 May, 2021</td>
                        </tr>
                        <tr>
                            <td class="py-2 fs-14">Email</td>
                            <td class="py-2 fs-14 pe-3">:</td>
                            <td class="py-2 fs-14">emily.thompson@example.com</td>
                        </tr>
                        <tr>
                            <td class="py-2 fs-14">Phone</td>
                            <td class="py-2 fs-14 pe-3">:</td>
                            <td class="py-2 fs-14">+971 559137724</td>
                        </tr>
                        <tr>
                            <td class="py-2 fs-14">Address</td>
                            <td class="py-2 fs-14 pe-3">:</td>
                            <td class="py-2 fs-14">Dubai Marina, Al Marsa Street, Dubai, UAE</td>
                        </tr>
                        <tr>
                            <td class="py-2 fs-14">Status</td>
                            <td class="py-2 fs-14 pe-3">:</td>
                            <td class="py-2">
                                <span class="badge rounded-pill bg-label-success" style="font-size: 11px;">Active</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            {{-- Document Info --}}
            <div class="mb-4">
                <h6 class="mb-2 border-bottom pb-2">Document Info</h6>
                <div class="table-responsive">
                    <table class="table table-borderless document-table mb-0">
                        <thead>
                            <tr>
                                <th class="fs-12 fw-normal">DOCUMENT</th>
                                <th class="fs-12 fw-normal">UPLOAD DATE</th>
                                <th class="fs-12 fw-normal">EXPIRY DATE</th>
                                <th class="fs-12 fw-normal">ATTACHMENT</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="fs-12">Passport</td>
                                <td class="fs-12">Mar 17, 2025</td>
                                <td class="fs-12">
                                    <span class="d-flex align-items-center gap-1">
                                        <span class="badge-square bg-warning me-1"></span>
                                        <span class="fs-12">Jan 25, 2026</span>
                                    </span>
                                </td>
                                <td class="fs-12">
                                    <a href="#" class="preview-btn">
                                        <i class="bx bx-file text-black fs-12"></i> Preview
                                    </a>
                                </td>
                            </tr>
                            <tr style="border-color: rgba(255,255,255,0.06);">
                                <td class="fs-12">Emirates ID</td>
                                <td class="fs-12">Mar 17, 2025</td>
                                <td class="fs-12">
                                    <span class="d-flex align-items-center gap-1">
                                        <span class="badge-square bg-success me-1"></span>
                                        <span class="fs-12">Dec 5, 2026</span>
                                    </span>
                                </td>
                                <td class="fs-12">
                                    <a href="#" class="preview-btn">
                                        <i class="bx bx-file text-black fs-12"></i> Preview
                                    </a>
                                </td>
                            </tr>
                            <tr style="border-color: rgba(255,255,255,0.06);">
                                <td class="fs-12">Driving License</td>
                                <td class="fs-12">Mar 17, 2025</td>
                                <td class="fs-12">
                                    <span class="d-flex align-items-center gap-1">
                                        <span class="badge-square bg-success me-1"></span>
                                        <span>Jan 25, 2026</span>
                                    </span>
                                </td>
                                <td class="fs-12">
                                    <a href="#" class="preview-btn">
                                        <i class="bx bx-file text-black fs-12"></i> Preview
                                    </a>
                                </td>
                            </tr>
                            <tr>
                                <td class="fs-12">Document 1</td>
                                <td class="fs-12">Mar 17, 2025</td>
                                <td class="fs-12">
                                    <span class="d-flex align-items-center gap-1">
                                        <span class="badge-square bg-danger me-1"></span>
                                        <span>Nov 13, 2025</span>
                                    </span>
                                </td>
                                <td class="fs-12">
                                    <a href="#" class="preview-btn">
                                        <i class="bx bx-file text-black fs-12"></i> Preview
                                    </a>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Document Archive --}}
            <div class="mb-2">
                <h6 class="mb-2 border-bottom pb-2">Document Archive</h6>
                <div class="table-responsive">
                    <table class="table table-borderless document-table mb-0">
                        <thead>
                            <tr>
                                <th class="fs-12 fw-normal">DOCUMENT</th>
                                <th class="fs-12 fw-normal">UPLOAD DATE</th>
                                <th class="fs-12 fw-normal">EXPIRY DATE</th>
                                <th class="fs-12 fw-normal">ATTACHMENT</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="fs-12">Emirates ID</td>
                                <td class="fs-12">Apr 10, 2023</td>
                                <td class="fs-12">
                                    <span class="d-flex align-items-center gap-1">
                                        <span class="badge-square bg-danger me-1"></span>
                                        <span class="fs-12">Jan 25, 2025</span>
                                    </span>
                                </td>
                                <td class="fs-12">
                                    <a href="#" class="preview-btn">
                                        <i class="bx bx-file text-black fs-12"></i> Preview
                                    </a>
                                </td>
                            </tr>
                            <tr>
                                <td class="fs-12">—</td>
                                <td class="fs-12">Mar 23, 2021</td>
                                <td class="fs-12">
                                    <span class="d-flex align-items-center gap-1">
                                        <span class="badge-square bg-danger me-1"></span>
                                        <span class="fs-12">Dec 5, 2023</span>
                                    </span>
                                </td>
                                <td class="fs-12">
                                    <a href="#" class="preview-btn">
                                        <i class="bx bx-file text-black fs-12"></i> Preview
                                    </a>
                                </td>
                            </tr>
                            <tr>
                                <td class="fs-12">Passport</td>
                                <td class="fs-12">Mar 23, 2021</td>
                                <td class="fs-12">
                                    <span class="d-flex align-items-center gap-1">
                                        <span class="badge-square bg-danger me-1"></span>
                                        <span class="fs-12">Dec 5, 2023</span>
                                    </span>
                                </td>
                                <td class="fs-12">
                                    <a href="#" class="preview-btn">
                                        <i class="bx bx-file text-black fs-12"></i> Preview
                                    </a>
                                </td>
                            </tr>
                            <tr>
                                <td class="fs-12">—</td>
                                <td class="fs-12">Mar 23, 2021</td>
                                <td class="fs-12">
                                    <span class="d-flex align-items-center gap-1">
                                        <span class="badge-square bg-danger me-1"></span>
                                        <span class="fs-12">Dec 5, 2023</span>
                                    </span>
                                </td>
                                <td class="fs-12">
                                    <a href="#" class="preview-btn">
                                        <i class="bx bx-file text-black fs-12"></i> Preview
                                    </a>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    {{-- View Profile offcanvas --}}
    <div
        class="offcanvas offcanvas-end"
        tabindex="-1"
        id="offCanvasViewProfile"
        aria-labelledby="offCanvasViewProfileLabel"
        {{-- style="width: min(1200px, 95vw);" --}}
        style="width: 1523px;">
        <div class="offcanvas-header border-bottom" style="border-color: rgba(255,255,255,0.08) !important;">
            <h5 id="offCanvasViewProfileLabel" class="offcanvas-title">View Profile</h5>
            <button
                type="button"
                class="btn-close text-reset"
                data-bs-dismiss="offcanvas"
                aria-label="Close"></button>
        </div>
        <div class="offcanvas-body p-4" style="overflow-y: auto;">
            <div class="row g-4 h-100">

                {{-- LEFT: Profile Card --}}
                <div class="col-12 col-md-4 col-xl-4">
                    <div class="profile-card-panel">

                        {{-- Avatar --}}
                        <div class="profile-avatar-wrap">
                            <img src="https://i.pravatar.cc/130?img=47" alt="Emily Thompson">
                        </div>

                        {{-- Status --}}
                        <div class="text-center mb-3">
                            <span class="badge rounded-pill bg-label-success" style="font-size: 11px; padding: 5px 14px;">Active</span>
                        </div>

                        {{-- Stats --}}
                        <div class="d-flex gap-2 mb-4">
                            <div class="profile-stat-box">
                                <i class="bx bx-calendar stat-icon"></i>
                                <div>
                                    <div class="stat-days">123 <span style="font-size:11px; font-weight:400;">DAYS</span></div>
                                    <div class="stat-label">Entitlement</div>
                                </div>
                            </div>
                            <div class="profile-stat-box">
                                <i class="bx bx-calendar-check stat-icon"></i>
                                <div>
                                    <div class="stat-days">100 <span style="font-size:11px; font-weight:400;">DAYS</span></div>
                                    <div class="stat-label">Availed</div>
                                </div>
                            </div>
                            <div class="profile-stat-box">
                                <i class="bx bx-calendar-minus stat-icon"></i>
                                <div>
                                    <div class="stat-days">23 <span style="font-size:11px; font-weight:400;">DAYS</span></div>
                                    <div class="stat-label">Balance</div>
                                </div>
                            </div>
                        </div>

                        {{-- Details --}}
                        <p class="profile-section-title" style="margin-top: 0;">Details</p>
                        <hr style="border-color: rgba(255,255,255,0.08); margin: 0 0 10px 0;">
                        <table class="profile-info-table w-100">
                            <tbody>
                                <tr>
                                    <td class="info-label">Name</td>
                                    <td class="info-sep">:</td>
                                    <td class="info-value">Emily Thompson</td>
                                </tr>
                                <tr>
                                    <td class="info-label">DOJ</td>
                                    <td class="info-sep">:</td>
                                    <td class="info-value">14 May, 2021</td>
                                </tr>
                                <tr>
                                    <td class="info-label">Designation</td>
                                    <td class="info-sep">:</td>
                                    <td class="info-value">Project Manager</td>
                                </tr>
                                <tr>
                                    <td class="info-label">Department</td>
                                    <td class="info-sep">:</td>
                                    <td class="info-value">Management Team</td>
                                </tr>
                                <tr>
                                    <td class="info-label">HR Profile</td>
                                    <td class="info-sep">:</td>
                                    <td class="info-value">1Y 1M</td>
                                </tr>
                            </tbody>
                        </table>

                        {{-- Contact --}}
                        <p class="profile-section-title">Contact Information</p>
                        <hr style="border-color: rgba(255,255,255,0.08); margin: 0 0 10px 0;">
                        <table class="profile-info-table w-100">
                            <tbody>
                                <tr>
                                    <td class="info-label">Email Address</td>
                                    <td class="info-sep">:</td>
                                    <td class="info-value" style="word-break: break-all;">emily.thompson@example.com</td>
                                </tr>
                                <tr>
                                    <td class="info-label">Phone</td>
                                    <td class="info-sep">:</td>
                                    <td class="info-value">+971 559137724</td>
                                </tr>
                                <tr>
                                    <td class="info-label">Address</td>
                                    <td class="info-sep">:</td>
                                    <td class="info-value">Dubai Marina, Al Marsa Street, Dubai, UAE</td>
                                </tr>
                            </tbody>
                        </table>

                    </div>
                </div>

                {{-- RIGHT: Tabs Panel --}}
                <div class="col-12 col-md-8 col-xl-8">

                    {{-- Tabs + Export --}}
                    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
                        <ul class="nav vp-tabs" id="viewProfileTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="tab-entitlement" data-bs-toggle="tab" data-bs-target="#pane-entitlement" type="button" role="tab">
                                    Entitlement Details
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="tab-documents" data-bs-toggle="tab" data-bs-target="#pane-documents" type="button" role="tab">
                                    Documents
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="tab-audit" data-bs-toggle="tab" data-bs-target="#pane-audit" type="button" role="tab">
                                    Audit Trail
                                </button>
                            </li>
                        </ul>
                        <button class="btn btn-success btn-sm d-inline-flex align-items-center gap-1" style="font-size: 13px; padding: 7px 18px;">
                            <i class="bx bx-export"></i> Export PDF
                        </button>
                    </div>

                    {{-- Summary Stats --}}
                    <div class="d-flex gap-3 mb-4">
                        <div class="profile-stat-box" style="flex: 0 0 auto;">
                            <i class="bx bx-calendar stat-icon"></i>
                            <div>
                                <div class="stat-days">123 <span style="font-size:11px; font-weight:400;">DAYS</span></div>
                                <div class="stat-label">Entitlement</div>
                            </div>
                        </div>
                        <div class="profile-stat-box" style="flex: 0 0 auto;">
                            <i class="bx bx-calendar-check stat-icon"></i>
                            <div>
                                <div class="stat-days">100 <span style="font-size:11px; font-weight:400;">DAYS</span></div>
                                <div class="stat-label">Availed</div>
                            </div>
                        </div>
                        <div class="profile-stat-box" style="flex: 0 0 auto;">
                            <i class="bx bx-calendar-minus stat-icon"></i>
                            <div>
                                <div class="stat-days">23 <span style="font-size:11px; font-weight:400;">DAYS</span></div>
                                <div class="stat-label">Balance</div>
                            </div>
                        </div>
                    </div>

                    {{-- Tab Panes --}}
                    <div class="tab-content" id="viewProfileTabContent">

                        {{-- Entitlement Details --}}
                        <div class="tab-pane fade show active" id="pane-entitlement" role="tabpanel">

                            {{-- Year Block: 2024 - 2025 --}}
                            <div class="entitlement-year-block">
                                <div class="entitlement-year-label">14 May, 2024 – 13 May 2025</div>
                                <div class="row g-3">
                                    <div class="col-12 col-lg-5">
                                        <div class="table-responsive">
                                            <table class="table table-hover ent-summary-table mb-0">
                                                <tbody>
                                                    <tr><td style="color:rgba(255,255,255,0.6);">Total Leave</td><td style="color:var(--bs-white); font-weight:500;">45 Days</td></tr>
                                                    <tr><td style="color:rgba(255,255,255,0.6);">Availed</td><td style="color:var(--bs-white); font-weight:500;">22 Days</td></tr>
                                                    <tr class="row-carryover"><td>Carry Over</td><td>0 Days</td></tr>
                                                    <tr class="row-lapse"><td>Lapse</td><td>0 Days</td></tr>
                                                    <tr class="row-encash"><td>Encash</td><td>0 Days</td></tr>
                                                    <tr><td style="color:rgba(255,255,255,0.6);">Balance</td><td style="color:var(--bs-white); font-weight:500;">23 Days</td></tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="col-12 col-lg-7">
                                        <div class="table-responsive">
                                            <table class="table table-hover ent-availed-table mb-0">
                                                <thead>
                                                    <tr><th>FROM</th><th>TO</th><th>DAYS</th></tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td style="color:rgba(255,255,255,0.7);">Jun 10, 2024</td>
                                                        <td style="color:rgba(255,255,255,0.7);">June 14, 2024</td>
                                                        <td style="color:var(--bs-white);">5 Days</td>
                                                    </tr>
                                                    <tr>
                                                        <td style="color:rgba(255,255,255,0.7);">Dec 11, 2024</td>
                                                        <td style="color:rgba(255,255,255,0.7);">Dec 20, 2024</td>
                                                        <td style="color:var(--bs-white);">10 Days</td>
                                                    </tr>
                                                    <tr>
                                                        <td style="color:rgba(255,255,255,0.7);">Jan 03, 2025</td>
                                                        <td style="color:rgba(255,255,255,0.7);">Jan 05, 2025</td>
                                                        <td style="color:var(--bs-white);">3 Days</td>
                                                    </tr>
                                                    <tr>
                                                        <td style="color:rgba(255,255,255,0.7);">Mar 10, 2025</td>
                                                        <td style="color:rgba(255,255,255,0.7);">Mar 13, 2025</td>
                                                        <td style="color:var(--bs-white);">4 Days</td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="2" style="color:rgba(255,255,255,0.5); font-weight:600; font-size:11px; text-transform:uppercase; letter-spacing:0.05em;">Leave Availed</td>
                                                        <td style="color:var(--bs-white); font-weight:700;">22 DAYS</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <hr style="border-color: rgba(255,255,255,0.08); margin: 0 0 20px 0;">

                            {{-- Year Block: 2023 - 2024 --}}
                            <div class="entitlement-year-block">
                                <div class="entitlement-year-label">14 May, 2023 – 13 May 2024</div>
                                <div class="row g-3">
                                    <div class="col-12 col-lg-5">
                                        <div class="table-responsive">
                                            <table class="table table-hover ent-summary-table mb-0">
                                                <tbody>
                                                    <tr><td style="color:rgba(255,255,255,0.6);">Total Leave</td><td style="color:var(--bs-white); font-weight:500;">30 Days</td></tr>
                                                    <tr><td style="color:rgba(255,255,255,0.6);">Availed</td><td style="color:var(--bs-white); font-weight:500;">15 Days</td></tr>
                                                    <tr class="row-carryover"><td>Carry Over</td><td>15 Days</td></tr>
                                                    <tr class="row-lapse"><td>Lapse</td><td>0 Days</td></tr>
                                                    <tr class="row-encash"><td>Encash</td><td>0 Days</td></tr>
                                                    <tr><td style="color:rgba(255,255,255,0.6);">Balance</td><td style="color:var(--bs-white); font-weight:500;">0 Days</td></tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="col-12 col-lg-7">
                                        <div class="table-responsive">
                                            <table class="table table-hover ent-availed-table mb-0">
                                                <thead>
                                                    <tr><th>FROM</th><th>TO</th><th>DAYS</th></tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td style="color:rgba(255,255,255,0.7);">Jun 10, 2023</td>
                                                        <td style="color:rgba(255,255,255,0.7);">June 14, 2023</td>
                                                        <td style="color:var(--bs-white);">5 Days</td>
                                                    </tr>
                                                    <tr>
                                                        <td style="color:rgba(255,255,255,0.7);">Dec 11, 2023</td>
                                                        <td style="color:rgba(255,255,255,0.7);">Dec 20, 2023</td>
                                                        <td style="color:var(--bs-white);">10 Days</td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="2" style="color:rgba(255,255,255,0.5); font-weight:600; font-size:11px; text-transform:uppercase; letter-spacing:0.05em;">Leave Availed</td>
                                                        <td style="color:var(--bs-white); font-weight:700;">15 DAYS</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <hr style="border-color: rgba(255,255,255,0.08); margin: 0 0 20px 0;">

                            {{-- Year Block: 2022 - 2023 --}}
                            <div class="entitlement-year-block">
                                <div class="entitlement-year-label">14 May, 2022 – 13 May 2023</div>
                                <div class="row g-3">
                                    <div class="col-12 col-lg-5">
                                        <div class="table-responsive">
                                            <table class="table table-hover ent-summary-table mb-0">
                                                <tbody>
                                                    <tr><td style="color:rgba(255,255,255,0.6);">Total Leave</td><td style="color:var(--bs-white); font-weight:500;">30 Days</td></tr>
                                                    <tr><td style="color:rgba(255,255,255,0.6);">Availed</td><td style="color:var(--bs-white); font-weight:500;">22 Days</td></tr>
                                                    <tr class="row-carryover"><td>Carry Over</td><td>0 Days</td></tr>
                                                    <tr class="row-lapse"><td>Lapse</td><td>22 Days</td></tr>
                                                    <tr class="row-encash"><td>Encash</td><td>0 Days</td></tr>
                                                    <tr><td style="color:rgba(255,255,255,0.6);">Balance</td><td style="color:var(--bs-white); font-weight:500;">0 Days</td></tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="col-12 col-lg-7">
                                        <div class="table-responsive">
                                            <table class="table table-hover ent-availed-table mb-0">
                                                <thead>
                                                    <tr><th>FROM</th><th>TO</th><th>DAYS</th></tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td style="color:rgba(255,255,255,0.7);">Mar 10, 2023</td>
                                                        <td style="color:rgba(255,255,255,0.7);">Mar 13, 2023</td>
                                                        <td style="color:var(--bs-white);">4 Days</td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="2" style="color:rgba(255,255,255,0.5); font-weight:600; font-size:11px; text-transform:uppercase; letter-spacing:0.05em;">Leave Availed</td>
                                                        <td style="color:var(--bs-white); font-weight:700;">4 DAYS</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        {{-- Documents Tab --}}
                        <div class="tab-pane fade" id="pane-documents" role="tabpanel">
                            <p style="color: rgba(255,255,255,0.4); font-size: 13px; margin-top: 10px;">No documents to display.</p>
                        </div>

                        {{-- Audit Trail Tab --}}
                        <div class="tab-pane fade" id="pane-audit" role="tabpanel">
                            <p style="color: rgba(255,255,255,0.4); font-size: 13px; margin-top: 10px;">No audit trail entries found.</p>
                        </div>

                    </div>{{-- /.tab-content --}}
                </div>{{-- /.col right --}}

            </div>{{-- /.row --}}
        </div>
    </div>
</x-app-layout>
