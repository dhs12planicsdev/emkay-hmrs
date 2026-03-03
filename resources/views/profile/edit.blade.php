<x-app-layout page="Profile">
    <div class="row">
        <div class="col-12 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Profile Information</h5>
                    <p class="text-muted mb-0">Update your account's profile information and email address.</p>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <div class="d-flex flex-column align-items-center">
                                    <div class="mb-3">
                                        <img src="{{ $user->getAvatarUrl(150) }}" alt="{{ $user->name }}" class="rounded-circle" height="100" width="100" id="profileImagePreview" />
                                    </div>
                                    <div class="d-flex gap-2">
                                        <label for="image" class="btn btn-primary mb-0" style="cursor: pointer;">
                                            <i class="bx bx-upload"></i>
                                        </label>
                                        <input type="file" id="image" name="image" accept="image/png,image/jpeg,image/jpg" class="d-none" onchange="previewImage(this)">
                                        <button type="button" class="btn btn-label-secondary mb-0" onclick="resetImage()">
                                            <i class="bx bx-reset"></i>
                                        </button>
                                    </div>
                                    <small class="text-muted mt-2 text-center">Allowed JPG, JPEG, or PNG. Max size of 2MB</small>
                                    <input type="hidden" name="remove_image" id="remove_image" value="0">
                                </div>
                            </div>
                            <div class="col-md-9">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Name</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $user->name) }}">
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $user->email) }}" readonly>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mt-4">
                                    <button type="submit" class="btn btn-primary">Save</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-12 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Update Password</h5>
                    <p class="text-muted mb-0">Ensure your account is using a long, random password to stay secure.</p>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('password.update') }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="current_password" class="form-label">Current Password</label>
                            <div class="input-group input-group-merge">
                                <input type="password" class="form-control @error('current_password') is-invalid @enderror" id="current_password" name="current_password" placeholder="Enter Current Password">
                                <span class="input-group-text cursor-pointer password-toggle-icon" role="button" tabindex="0">
                                    <i class="bx bx-hide"></i>
                                </span>
                                @error('current_password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">New Password</label>
                            <div class="input-group input-group-merge">
                                <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" placeholder="Enter New Password">
                                <span class="input-group-text cursor-pointer password-toggle-icon" role="button" tabindex="0">
                                    <i class="bx bx-hide"></i>
                                </span>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label">Confirm Password</label>
                            <div class="input-group input-group-merge">
                                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Enter Confirm Password">
                                <span class="input-group-text cursor-pointer password-toggle-icon" role="button" tabindex="0">
                                    <i class="bx bx-hide"></i>
                                </span>
                            </div>
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-12 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Delete Account</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted">Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.</p>
                    
                    <form method="POST" action="{{ route('profile.destroy') }}" id="deleteAccountForm">
                        @csrf
                        @method('DELETE')

                        <div class="mt-4">
                            <button type="submit" class="btn btn-danger">DELETE ACCOUNT</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('custom-scripts')
        <script>
            function previewImage(input) {
                if (input.files && input.files[0]) {
                    const file = input.files[0];
                    const allowedTypes = ['image/png', 'image/jpeg', 'image/jpg'];
                    
                    if (!allowedTypes.includes(file.type)) {
                        toastr.error('Please select a valid image file (PNG, JPG, or JPEG).');
                        input.value = '';
                        return;
                    }
                    
                    if (file.size > 2 * 1024 * 1024) {
                        toastr.error('Image size must be less than 2MB.');
                        input.value = '';
                        return;
                    }
                    
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const preview = document.getElementById('profileImagePreview');
                        if (preview) {
                            preview.src = e.target.result;
                        }
                    };
                    reader.readAsDataURL(file);
                    document.getElementById('remove_image').value = '0';
                }
            }

            function resetImage() {
                document.getElementById('remove_image').value = '1';
                const preview = document.getElementById('profileImagePreview');
                const imageInput = document.getElementById('image');
                
                if (preview) {
                    preview.src = '{{ $user->getAvatarUrl(150) }}';
                }
                
                if (imageInput) {
                    imageInput.value = '';
                }
            }

            document.getElementById('deleteAccountForm').addEventListener('submit', function(e) {
                e.preventDefault();
                const form = this;
                
                Swal.fire({
                    title: 'Are you sure?',
                    text: 'Once your account is deleted, all of its resources and data will be permanently deleted. This action cannot be undone.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, delete my account',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        </script>
    @endpush
</x-app-layout>
