<x-guest-layout page="reset password">
    <div class="w-px-400 mx-auto">
        <div class="app-brand mb-4">
            <a href="{{ route('dashboard') }}" class="app-brand-link gap-2">
                <span class="app-brand-logo demo">
                    <img src="{{ asset('theme-assets/assets/img/infuse.png') }}" alt="EMKAY HRMS" width="30" height="30">
                </span>
                <span class="app-brand-text demo h3 mb-0 fw-bold">EMKAY HRMS</span>
            </a>
        </div>

        <h4 class="mb-2 mt-3">Reset Password 🔒</h4>
        <p class="mb-4"></p>
        <form id="formAuthentication" class="mb-3" method="POST" action="{{ route('password.store') }}">
            @csrf
            <input type="hidden" name="token" value="{{  request()->route('token') }}">
            <div class="mb-3">
                <label for="email" class="fw-500">Email</label>
                <input type="email" class="form-control" id="email" name="email" value="{{ request()->route('email') }}" placeholder="Enter your email" readonly />
            </div>
            @error('email')
                <small class="text-danger">{{ $message }}</small>
            @enderror
            <div class="mb-3 form-password-toggle">
                <label class="fw-500" for="password">Password</label>
                <div class="input-group input-group-merge">
                    <input type="password" id="password" class="form-control" name="password"
                        placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                        aria-describedby="password" />
                    <span class="input-group-text cursor-pointer password-toggle-icon" role="button" tabindex="0">
                        <i class="bx bx-hide"></i>
                    </span>
                </div>
                @error('password')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div class="mb-3 form-password-toggle">
                <label class="fw-500" for="confirm-password">Confirm Password</label>
                <div class="input-group input-group-merge">
                    <input type="password" id="confirm-password" class="form-control" name="password_confirmation"
                        placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                        aria-describedby="password" />
                    <span class="input-group-text cursor-pointer password-toggle-icon" role="button" tabindex="0">
                        <i class="bx bx-hide"></i>
                    </span>
                </div>
            </div>
            <button class="btn btn-primary d-grid w-100 mb-3">Reset Password</button>
            <div class="text-center">
                <a href="{{ route('login') }}">
                    <i class="bx bx-chevron-left scaleX-n1-rtl"></i>
                    Back to login
                </a>
            </div>
        </form>
    </div>
</x-guest-layout>
