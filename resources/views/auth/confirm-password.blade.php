<x-guest-layout page="confirm password">
    <div class="w-px-400 mx-auto">
        <div class="app-brand mb-4">
            <a href="{{ route('dashboard') }}" class="app-brand-link gap-2">
                <span class="app-brand-logo demo">
                    <img src="{{ asset('theme-assets/assets/img/infuse.png') }}" alt="EMKAY HRMS" width="30" height="30">
                </span>
                <span class="app-brand-text demo h3 mb-0 fw-bold">EMKAY HRMS</span>
            </a>
        </div>
        <h4 class="mb-2 mt-3">Confirm Password 🔒</h4>
        <p class="mb-4">This is a secure area of the application. <br />
            Please confirm your password before continuing.</p>
        <form id="formAuthentication" class="mb-3" method="POST" action="">
            @csrf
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
            </div>
            <button class="btn btn-primary d-grid w-100 mb-3">Confirm</button>
            <div class="text-center">
                <a href="{{ route('login') }}">
                    <i class="bx bx-chevron-left scaleX-n1-rtl"></i>
                    Back to login
                </a>
            </div>
        </form>
    </div>
</x-guest-layout>
