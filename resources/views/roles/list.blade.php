<div class="table-responsive text-nowrap">
    <table class="table table-hover mb-0">
        <thead>
            <tr>
                <th>Id</th>
                <th>Name</th>
                <th>Permissions</th>
                <th>Status</th>
                @canany(['Role Edit', 'Role Delete'])
                    <th>Actions</th>
                @endcanany
            </tr>
        </thead>
        <tbody class="table-border-bottom-0">
            @forelse ($roles as $role)
            <tr>
                <td>{{ $role->id }}</td>
                <td>
                    <span class="fw-medium">{{ $role->name }}</span>
                </td>
                <td>
                    @php
                        $permissions = $role->permissions;
                    @endphp
                    @if($permissions->count() > 0)
                        <span class="badge bg-label-info me-1">{{ $permissions->count() }} Permission(s)</span>
                    @else
                        <span class="badge bg-label-secondary">No Permissions</span>
                    @endif
                </td>
                <td>
                    <span class="badge {{ $role->status ? 'bg-label-success' : 'bg-label-danger' }} me-1">
                        {{ $role->status ? 'Active' : 'Inactive' }}
                    </span>
                </td>
                @canany(['Role Edit', 'Role Delete'])
                    <td>
                        <div class="dropdown">
                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                data-bs-toggle="dropdown">
                                <i class="bx bx-dots-vertical-rounded"></i>
                            </button>
                            <div class="dropdown-menu">
                                @can('Role Edit')
                                    <a class="dropdown-item" href="{{ route('roles.edit', $role) }}" title="Edit">
                                        <i class="bx bx-edit-alt"></i> Edit
                                    </a>
                                @endcan
                                @can('Role Delete')
                                    <form action="{{ route('roles.destroy', $role) }}" method="POST" class="delete-role-form" data-role-name="{{ $role->name }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="dropdown-item text-danger" title="Delete">
                                            <i class="bx bx-trash"></i> Delete
                                        </button>
                                    </form>
                                @endcan
                            </div>
                        </div>
                    </td>
                @endcanany
            </tr>
            @empty
            <tr>
                <td colspan="@canany(['Role Edit', 'Role Delete']) 5 @else 4 @endcanany" class="text-center py-4">
                    <p class="text-muted mb-0">No roles found.</p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($roles->hasPages())
    <div class="card-footer">
        <div class="d-flex justify-content-between align-items-center pagination-container">
            <div class="pagination-text">
                Showing {{ $roles->firstItem() ?? 0 }} to {{ $roles->lastItem() ?? 0 }} of {{ $roles->total() }} entries
            </div>
            <div>
                <nav class="navigation" aria-label="Page navigation">
                    <ul class="pagination flex-wrap mb-0">
                        {{-- Previous Page Link --}}
                        @if ($roles->onFirstPage())
                            <li class="page-item disabled">
                                <span class="page-link" aria-hidden="true">&laquo;</span>
                            </li>
                        @else
                            <li class="page-item">
                                <a class="page-link pagination-link" href="javascript:void(0);" data-page="{{ $roles->currentPage() - 1 }}" aria-label="Previous">
                                    <span aria-hidden="true">&laquo;</span>
                                </a>
                            </li>
                        @endif

                        {{-- Pagination Elements --}}
                        @php
                            $currentPage = $roles->currentPage();
                            $lastPage = $roles->lastPage();
                            $startPage = max(1, $currentPage - 2);
                            $endPage = min($lastPage, $currentPage + 2);
                            
                            // Adjust range if near start or end
                            if ($endPage - $startPage < 4) {
                                if ($startPage == 1) {
                                    $endPage = min($lastPage, $startPage + 4);
                                } else {
                                    $startPage = max(1, $endPage - 4);
                                }
                            }
                        @endphp
                        
                        @if($startPage > 1)
                            <li class="page-item">
                                <a class="page-link pagination-link" href="javascript:void(0);" data-page="1">1</a>
                            </li>
                            @if($startPage > 2)
                                <li class="page-item disabled">
                                    <span class="page-link">...</span>
                                </li>
                            @endif
                        @endif
                        
                        @for ($page = $startPage; $page <= $endPage; $page++)
                            @if ($page == $roles->currentPage())
                                <li class="page-item active">
                                    <span class="page-link">{{ $page }}</span>
                                </li>
                            @else
                                <li class="page-item">
                                    <a class="page-link pagination-link" href="javascript:void(0);" data-page="{{ $page }}">{{ $page }}</a>
                                </li>
                            @endif
                        @endfor
                        
                        @if($endPage < $lastPage)
                            @if($endPage < $lastPage - 1)
                                <li class="page-item disabled">
                                    <span class="page-link">...</span>
                                </li>
                            @endif
                            <li class="page-item">
                                <a class="page-link pagination-link" href="javascript:void(0);" data-page="{{ $lastPage }}">{{ $lastPage }}</a>
                            </li>
                        @endif

                        {{-- Next Page Link --}}
                        @if ($roles->hasMorePages())
                            <li class="page-item">
                                <a class="page-link pagination-link" href="javascript:void(0);" data-page="{{ $roles->currentPage() + 1 }}" aria-label="Next">
                                    <span aria-hidden="true">&raquo;</span>
                                </a>
                            </li>
                        @else
                            <li class="page-item disabled">
                                <span class="page-link" aria-hidden="true">&raquo;</span>
                            </li>
                        @endif
                    </ul>
                </nav>
            </div>
        </div>
    </div>
@endif
