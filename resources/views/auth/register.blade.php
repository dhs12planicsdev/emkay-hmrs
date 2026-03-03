<x-guest-layout page="login">
    <div class="w-px-400 mx-auto ">
        <div class="app-brand mb-4">
            <a href="{{ route('dashboard') }}" class="app-brand-link gap-2">
                <span class="app-brand-logo demo">
                    <img src="{{ asset('theme-assets/assets/img/infuse.png') }}" alt="EMKAY HRMS" width="30" height="30">
                </span>
                <span class="app-brand-text demo h3 mb-0 fw-bold">EMKAY HRMS</span>
            </a>
        </div>
        <h4 class="mb-2 mt-3 fw-500">Register</h4>
        <p class="mb-4">Make your app management easy and fun! 🚀</p>

        <form id="formAuthentication" class="mb-3" action="{{ route('register.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="name" class="fw-500">Name</label>
                <input type="text" class="form-control" id="name" name="name"
                    placeholder="Enter your Name" value="{{ old('name') }}" autofocus />
                @error('name')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div class="mb-3">
                <label for="email" class="fw-500">Email</label>
                <input type="email" class="form-control" id="email" name="email"
                    placeholder="Enter your email" value="" autofocus />
                @error('email')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div class="mb-3 form-password-toggle">
                <label class="fw-500" for="password">Password</label>
                <div class="input-group input-group-merge">
                    <input type="password" id="password" class="form-control" name="password"
                        placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                        aria-describedby="password" value="{{ old('password') }}" />
                    <span class="input-group-text cursor-pointer password-toggle-icon" role="button" tabindex="0">
                        <i class="bx bx-hide"></i>
                    </span>
                </div>
                @error('password')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div class="mb-3 form-password-toggle">
                <label class="fw-500" for="password_confirmation">Password Confirmation</label>
                <div class="input-group input-group-merge">
                    <input type="password" id="password_confirmation" class="form-control" name="password_confirmation"
                        placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                        aria-describedby="password_confirmation" value="{{ old('password_confirmation') }}" />
                    <span class="input-group-text cursor-pointer password-toggle-icon" role="button" tabindex="0">
                        <i class="bx bx-hide"></i>
                    </span>
                </div>
                @error('password_confirmation')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary d-grid w-100">Sign up</button>
        </form>
        <p class="text-center">
            <span>Already have an account?</span>
            <a href="{{ route('login') }}">
                <span>Sign in instead</span>
            </a>
        </p>
    </div>
</x-guest-layout>
