<x-guest-layout page="login">
    <div class="w-px-400 mx-auto">
        <div class="app-brand mb-4">
            <a href="{{ route('dashboard') }}" class="app-brand-link gap-2">
                <span class="app-brand-logo demo">
                    <img src="{{ asset('theme-assets/assets/img/infuse.png') }}" alt="EMKAY HRMS" width="30" height="30">
                </span>
                <span class="app-brand-text demo h3 mb-0 fw-bold">EMKAY HRMS</span>
            </a>
        </div>

        <h4 class="mb-2 mt-3 fw-500">Login</h4>
        <p class="mb-4">Please sign-in to your account and start the adventure</p>

        <form id="formAuthentication" class="mb-3" action="{{ route('login.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="email" class="fw-500">Email</label>
                <input type="text" class="form-control" id="email" name="email"
                    placeholder="Enter your email" value="{{ Cookie::has('email') ? Cookie::get('email') : '' }}" autofocus />
                @error('email')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div class="mb-3 form-password-toggle">
                <div class="d-flex justify-content-between">
                    <label class="fw-500" for="password">Password</label>
                    <a href="{{ route('forgot.password') }}">
                        <small class="text-primary">Forgot Password?</small>
                    </a>
                </div>
                <div class="input-group input-group-merge">
                    <input type="password" id="password" class="form-control" name="password"
                        placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                        aria-describedby="password" value="{{ Cookie::has('password') ? Cookie::get('password') : '' }}" />
                    <span class="input-group-text cursor-pointer password-toggle-icon" role="button" tabindex="0">
                        <i class="bx bx-hide"></i>
                    </span>
                </div>
                @error('password')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div class="mb-3">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember_me" id="remember-me" {{ Cookie::get('email') && Cookie::get('password') ? 'checked' : '' }}/>
                    <label class="form-check-label" for="remember-me"> Remember Me </label>
                </div>
            </div>
            <button type="submit" class="btn btn-primary d-grid w-100">Sign in</button>
        </form>
        <p class="text-center">
            <span>New on our platform?</span>
            <a href="{{ route('register') }}">
                <span>Create an account</span>
            </a>
        </p>
    </div>
</x-guest-layout>
