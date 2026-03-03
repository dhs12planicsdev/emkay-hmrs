@php
    $isEdit = isset($user);
    $pageTitle = $isEdit ? 'Edit User' : 'Add New User';
    $formAction = $isEdit ? route('users.update', $user) : route('users.store');
@endphp

<x-app-layout :page="$pageTitle">
    <div class="card">
        <h5 class="card-header">{{ $pageTitle }}</h5>
        <div class="card-body">
            <form action="{{ $formAction }}" method="POST" enctype="multipart/form-data">
                @csrf
                @if($isEdit)
                    @method('PUT')
                @endif
                
                <div class="row mb-4">
                    <div class="col-md-12">
                        <label class="form-label" for="image">Profile Image</label>
                        <div class="d-flex align-items-center">
                            <div class="me-3">
                                <div id="imagePreview" class="rounded d-flex align-items-center justify-content-center">
                                    @if($isEdit)
                                        <img src="{{ $user->getAvatarUrl(100) }}" alt="Profile Preview" class="rounded-circle" height="100" width="100" id="previewImage">
                                    @else
                                        <img src="{{ \Avatar::create('User')->setDimension(100, 100)->setFontSize(40)->toBase64() }}" alt="Profile Preview" class="rounded-circle" height="100" width="100" id="previewImage">
                                    @endif
                                </div>
                            </div>
                            <div class="flex-grow-1">
                                <input type="file" class="form-control d-none @error('image') is-invalid @enderror" 
                                    id="image" name="image" accept="image/png,image/jpeg,image/jpg,image/gif">
                                <button type="button" class="btn btn-primary btn-sm mb-2" onclick="document.getElementById('image').click()">
                                    <i class="bx bx-upload"></i>
                                </button>
                                <button type="button" class="btn btn-label-secondary btn-sm mb-2" id="resetImage">
                                    <i class="bx bx-reset"></i>
                                </button>
                                @if($isEdit)
                                    <input type="hidden" name="remove_image" id="removeImage" value="0">
                                @endif
                                @error('image')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                                <small class="text-muted d-block">Allowed JPG, GIF or PNG. Max size of 2MB</small>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="name">Full Name</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                            id="name" name="name" value="{{ old('name', $isEdit ? $user->name : '') }}" placeholder="John Doe">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="email">Email</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" 
                            id="email" name="email" value="{{ old('email', $isEdit ? $user->email : '') }}" placeholder="john.doe@example.com">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="password">Password</label>
                        <div class="input-group input-group-merge">
                            <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                id="password" name="password" placeholder="{{ $isEdit ? 'Leave blank to keep current password' : 'Enter password' }}" >
                            <span class="input-group-text cursor-pointer password-toggle-icon" role="button" tabindex="0">
                                <i class="bx bx-hide"></i>
                            </span>
                        </div>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        @if($isEdit)
                            <small class="text-muted">Leave blank if you don't want to change the password</small>
                        @endif
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="role">Role</label>
                        <select class="form-select @error('role') is-invalid @enderror" id="role" name="role">
                            <option value="">Select Role</option>
                            @foreach($roles as $role)
                                <option value="{{ $role->name }}" 
                                    {{ old('role', $isEdit ? $user->getRoleNames()->first() : '') == $role->name ? 'selected' : '' }}>
                                    {{ $role->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('role')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Status</label>
                        <div class="form-check form-switch mt-2">
                            <input type="hidden" name="status" value="0">
                            <input class="form-check-input" type="checkbox" id="status" name="status" value="1"
                                {{ old('status', $isEdit ? $user->status : 1) == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="status">Active</label>
                        </div>
                    </div>
                </div>

                <div>
                    <button type="submit" class="btn btn-primary me-2">Save</button>
                    <a href="{{ route('users.index') }}" class="btn btn-label-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>

    @push('custom-scripts')
        <script>
            const imagePreview = document.getElementById('imagePreview');
            const resetBtn = document.getElementById('resetImage');
            @if($isEdit)
                const laravoltAvatarUrl = '{{ Avatar::create($user->name)->setDimension(100, 100)->setFontSize(40)->toBase64() }}';
                const originalImage = '<img src="{{ $user->getAvatarUrl(100) }}" alt="Profile Preview" class="rounded-circle" height="100" width="100" id="previewImage">';
            @else
                const laravoltAvatarUrl = '{{ \Avatar::create('User')->setDimension(100, 100)->setFontSize(40)->toBase64() }}';
                const originalImage = '<img src="{{ \Avatar::create('User')->setDimension(100, 100)->setFontSize(40)->toBase64() }}" alt="Profile Preview" class="rounded-circle" height="100" width="100" id="previewImage">';
            @endif
            
            document.getElementById('image').addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    const allowedTypes = ['image/png', 'image/jpeg', 'image/jpg'];

                    if (!allowedTypes.includes(file.type)) {
                        toastr.error('Please select a valid image file (PNG, JPG, or JPEG).');
                        this.value = '';
                        return;
                    }
                    
                    if (file.size > 2 * 1024 * 1024) {
                        toastr.error('Image size must be less than 2MB.');
                        this.value = '';
                        return;
                    }
                    
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const previewImg = document.getElementById('previewImage');
                        if (previewImg) {
                            previewImg.src = e.target.result;
                        } else {
                            imagePreview.innerHTML = '<img src="' + e.target.result + '" alt="Profile Preview" class="rounded-circle" style="width: 100px; height: 100px; object-fit: cover;" id="previewImage">';
                        }
                        @if($isEdit)
                            document.getElementById('removeImage').value = '0';
                        @endif
                    }
                    reader.readAsDataURL(file);
                }
            });

            resetBtn.addEventListener('click', function() {
                document.getElementById('image').value = '';
                @if($isEdit)
                    document.getElementById('removeImage').value = '1';
                @endif
                const previewImg = document.getElementById('previewImage');
                if (previewImg) {
                    previewImg.src = laravoltAvatarUrl;
                } else {
                    imagePreview.innerHTML = '<img src="' + laravoltAvatarUrl + '" alt="Profile Preview" class="rounded-circle" height="100" width="100" id="previewImage">';
                }
            });
        </script>
    @endpush
</x-app-layout>
