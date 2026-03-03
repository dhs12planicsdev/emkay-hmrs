<x-guest-layout page="verify email">
    <div class="w-px-400 mx-auto">
        <div class="app-brand mb-4">
            <div class="app-brand mb-4">
                <a href="{{ route('dashboard') }}" class="app-brand-link gap-2">
                    <span class="app-brand-logo demo">
                        <img src="{{ asset('theme-assets/assets/img/infuse.png') }}" alt="EMKAY HRMS" width="30" height="30">
                    </span>
                    <span class="app-brand-text demo h3 mb-0 fw-bold">EMKAY HRMS</span>
                </a>
            </div>
        </div>

        @if (session('status') == 'verification-link-sent')
            <div class="mb-4 fw-bold text-success">
                A new verification link has been sent to the email address you provided during registration.
            </div>
        @endif
        <h4 class="mb-2 mt-1">Verify your email ✉️</h4>
        <p class="text-start">
            Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn\'t receive the email, we will gladly send you another.
        </p>
        <form id="formAuthentication" method="POST" action="">
            @csrf
            <button class="btn btn-primary w-100 my-3" type="submit">Resend Verification Email</button>
        </form>
        <form method="POST" action="">
            @csrf
            <button class="btn btn-primary w-100" type="submit"> Log Out</button>
        </form>
    </div>
</x-guest-layout>
