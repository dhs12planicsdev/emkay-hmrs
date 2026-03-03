<div class="table-responsive text-nowrap">
    <table class="table table-hover">
        <thead>
            <tr>
                <th>Id</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Status</th>
                @canany(['User Edit', 'User Delete'])
                    <th>Actions</th>
                @endcanany
            </tr>
        </thead>
        <tbody class="table-border-bottom-0">
            @forelse ($users as $user)
                <tr>
                    <td>{{ $user->id }}</td>
                    <td>
                        <div class="d-flex gap-2 align-items-center">
                            <div class="avatar avatar-xs">
                                <img src="{{ $user->getAvatarUrl(40) }}" alt="{{ $user->name }}" class="rounded-circle" />
                            </div>
                            <span class="fw-medium">{{ $user->name }}</span>
                        </div>
                    </td>
                    <td>{{ $user->email }}</td>
                    <td>
                        <span class="badge bg-label-info">{{ $user->getRoleNames()->first() ?? 'No Role' }}</span>
                    </td>
                    <td>
                        <span class="badge {{ $user->status ? 'bg-label-success' : 'bg-label-danger' }} me-1">
                            {{ $user->status ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    @canany(['User Edit', 'User Delete'])
                        <td>
                            <div class="dropdown">
                                <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                    data-bs-toggle="dropdown">
                                    <i class="bx bx-dots-vertical-rounded"></i>
                                </button>
                                <div class="dropdown-menu">
                                    @can('User Edit')
                                        <a class="dropdown-item" href="{{ route('users.edit', $user) }}" title="Edit">
                                            <i class="bx bx-edit-alt"></i> Edit
                                        </a>
                                    @endcan
                                    @can('User Delete')
                                        <form action="{{ route('users.destroy', $user) }}" method="POST" class="delete-user-form" data-user-name="{{ $user->name }}">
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
                    <td colspan="@canany(['User Edit', 'User Delete']) 6 @else 5 @endcanany" class="text-center py-4">
                        <p class="text-muted mb-0">No users found.</p>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($users->hasPages())
    <div class="card-footer">
        <div class="d-flex justify-content-between align-items-center">
            <div class="pagination-text">
                Showing {{ $users->firstItem() ?? 0 }} to {{ $users->lastItem() ?? 0 }} of {{ $users->total() }} entries
            </div>
            <div>
                <nav class="navigation" aria-label="Page navigation">
                    <ul class="pagination flex-wrap mb-0">
                        @if ($users->onFirstPage())
                            <li class="page-item disabled">
                                <span class="page-link" aria-hidden="true">&laquo;</span>
                            </li>
                        @else
                            <li class="page-item">
                                <a class="page-link pagination-link" href="javascript:void(0);" data-page="{{ $users->currentPage() - 1 }}" aria-label="Previous">
                                    <span aria-hidden="true">&laquo;</span>
                                </a>
                            </li>
                        @endif

                        @php
                            $currentPage = $users->currentPage();
                            $lastPage = $users->lastPage();
                            $startPage = max(1, $currentPage - 2);
                            $endPage = min($lastPage, $currentPage + 2);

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
                            @if ($page == $users->currentPage())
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

                        @if ($users->hasMorePages())
                            <li class="page-item">
                                <a class="page-link pagination-link" href="javascript:void(0);" data-page="{{ $users->currentPage() + 1 }}" aria-label="Next">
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
