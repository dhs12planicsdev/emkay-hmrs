@php
    $isEdit = isset($role);
    $pageTitle = $isEdit ? 'Edit Role' : 'Add New Role';
    $formAction = $isEdit ? route('roles.update', $role) : route('roles.store');
@endphp

<x-app-layout :page="$pageTitle">
    <div class="card">
        <h5 class="card-header">{{ $pageTitle }}</h5>
        <div class="card-body">
            <form action="{{ $formAction }}" method="POST">
                @csrf
                @if($isEdit)
                    @method('PUT')
                @endif
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="name">Role Name</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                            id="name" name="name" value="{{ old('name', $isEdit ? $role->name : '') }}" placeholder="Enter role name">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Status</label>
                        <div class="form-check form-switch mt-2">
                            <input type="hidden" name="status" value="0">
                            <input class="form-check-input" type="checkbox" id="status" name="status" value="1"
                                {{ old('status', $isEdit ? $role->status : 1) == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="status">Active</label>
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">Role Permissions</label>
                    <div class="card">
                        <div class="card-body">
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" id="selectAll">
                                <label class="form-check-label fw-bold" for="selectAll">
                                    Select All
                                </label>
                            </div>
                            <hr>
                            @foreach($permissions as $module => $modulePermissions)
                                <div class="mb-3">
                                    <div class="form-check mb-2">
                                        <input class="form-check-input module-checkbox" 
                                            type="checkbox" 
                                            id="module_{{ $module }}"
                                            data-module="{{ $module }}">
                                        <label class="form-check-label fw-bold" for="module_{{ $module }}">
                                            {{ $module }}
                                        </label>
                                    </div>
                                    <div class="row ms-3">
                                        @foreach($modulePermissions as $permission)
                                            <div class="col-md-3 mb-2">
                                                <div class="form-check">
                                                    <input class="form-check-input permission-checkbox module-{{ $module }}" 
                                                        type="checkbox" 
                                                        name="permissions[]" 
                                                        value="{{ $permission->id }}" 
                                                        id="permission_{{ $permission->id }}"
                                                        {{ in_array($permission->id, old('permissions', $isEdit ? ($rolePermissions ?? []) : [])) ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="permission_{{ $permission->id }}">
                                                        {{ str_replace($module . ' ', '', $permission->name) }}
                                                    </label>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                    <hr>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary me-2">Save</button>
                    <a href="{{ route('roles.index') }}" class="btn btn-label-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
    
    @push('custom-scripts')
        <script src="{{ asset('js/pages/roles.js') }}"></script>
    @endpush
</x-app-layout>
