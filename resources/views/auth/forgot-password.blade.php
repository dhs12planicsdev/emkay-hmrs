<x-guest-layout page="forgot password">
    <div class="w-px-400 mx-auto">
        @if (Session::has('message'))
            <div class="alert alert-success alert-dismissible d-flex align-items-center" role="alert">
                <i class="bx bx-xs bx-desktop me-2"></i>
                {{ Session::get('message') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        <div class="app-brand mb-4">
            <a href="{{ route('dashboard') }}" class="app-brand-link gap-2">
                <span class="app-brand-logo demo">
                    <img src="{{ asset('theme-assets/assets/img/infuse.png') }}" alt="EMKAY HRMS" width="30" height="30">
                </span>
                <span class="app-brand-text demo h3 mb-0 fw-bold">EMKAY HRMS</span>
            </a>
        </div>

        <h4 class="mb-2 mt-3">Forgot Password? 🔒</h4>
        <p class="mb-4">Enter your email and we'll send you instructions to reset your password</p>
        <form id="formAuthentication" class="mb-3" method="POST" action="{{ route('password.email') }}">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="text" class="form-control" id="email" name="email" value="{{ old('email') }}" placeholder="Enter your email" autofocus />
            </div>
            @error('email')
                <small class="text-danger">{{ $message }}</small>
            @enderror
            <button type="submit" class="btn btn-primary d-grid w-100">Send Reset Link</button>
        </form>
        <div class="text-center">
            <a href="{{ route('login') }}" class="d-flex align-items-center justify-content-center">
                <i class="bx bx-chevron-left scaleX-n1-rtl"></i>
                Back to login
            </a>
        </div>
    </div>
</x-guest-layout>
