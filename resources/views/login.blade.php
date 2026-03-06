@extends('layout')

@section('content')
<div class="container">
    <div class="step active">

        @if(session('status'))
            <div class="alert alert-success" style="color: #155724; background-color: #d4edda; border-color: #c3e6cb; padding: 10px; border-radius: 5px; text-align: center; margin-bottom: 20px;">
                {{ session('status') }}
            </div>
        @endif

        <div id="login-section" style="{{ ($errors->has('email') || session('status')) ? 'display: none;' : 'display: block;' }}">
            <h2>🌍 LOG IN</h2>

            <p style="text-align:center; color: #666; margin-bottom: 20px;">
                Continue your journey by logging into your account!
            </p>

            <form action="/login" method="POST">
                @csrf
                <div class="form-group mb-3">
                    <label>Email Address or Username</label>
                    <input type="text" name="login" class="form-control" placeholder="hello@globetrotter.com or username" value="{{ old('login') }}">

                    @error('login')
                        <div class="error-msg" style="display:block; color:red; margin-top:5px; font-size: 0.9em;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group mb-3">
                    <label>Password</label>
                    <div class="position-relative">
                        <input type="password" name="password" id="login-pass" class="form-control pe-5" placeholder="••••••">
                        <span class="position-absolute" style="top: 50%; right: 15px; transform: translateY(-50%); cursor: pointer; color: #6c757d;" onclick="togglePass('login-pass', 'eye-icon-login')">
                            <svg id="eye-icon-login" xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="bi bi-eye" viewBox="0 0 16 16"><path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8zM1.173 8a13.133 13.133 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13.133 13.133 0 0 1 14.828 8c-.058.087-.122.183-.195.288-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5c-2.12 0-3.879-1.168-5.168-2.457A13.134 13.134 0 0 1 1.172 8z"/><path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5zM4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0z"/></svg>
                        </span>
                    </div>

                    @error('password')
                        <div class="error-msg" style="display:block; color:red; margin-top:5px; font-size: 0.9em;">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn mt-3">LOG IN</button>
            </form>

            <div style="text-align: center; margin-top: 15px;">
                <a href="javascript:void(0);" onclick="toggleForms()" style="color: #666; font-size: 0.9em; text-decoration: none; transition: 0.3s;" onmouseover="this.style.color='var(--primary-color)'" onmouseout="this.style.color='#666'">Forgot my password?</a>
            </div>

            <div style="text-align: center; margin-top: 25px; font-size: 0.9em;">
                <p>Don't have an account yet? <a href="/register" style="color: var(--primary-color); font-weight: 600; text-decoration: none;">Register here!</a></p>
            </div>
        </div>

        <div id="forgot-password-section" style="{{ ($errors->has('email') || session('status')) ? 'display: block;' : 'display: none;' }}">
            <h2>🔒 RESET PASSWORD</h2>

            <p style="text-align:center; color: #666; margin-bottom: 20px;">
                Enter your email address and we will send you a link to reset your password.
            </p>

            <form action="/forgot-password" method="POST">
                @csrf
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" class="form-control" placeholder="hello@globetrotter.com" value="{{ old('email') }}" required>

                    @error('email')
                        <div class="error-msg" style="display:block; color:red; margin-top:5px; font-size: 0.9em;">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn mt-3">SEND RESET LINK</button>
            </form>

            <div style="text-align: center; margin-top: 20px;">
                <a href="javascript:void(0);" onclick="toggleForms()" style="color: #666; font-size: 0.9em; text-decoration: none; transition: 0.3s;" onmouseover="this.style.color='var(--primary-color)'" onmouseout="this.style.color='#666'">← Back to Login</a>
            </div>
        </div>

    </div>
</div>

<script>
    // Új SVG-s jelszó mutató szkript
    function togglePass(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);

        const eyeOpen = '<path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8zM1.173 8a13.133 13.133 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13.133 13.133 0 0 1 14.828 8c-.058.087-.122.183-.195.288-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5c-2.12 0-3.879-1.168-5.168-2.457A13.134 13.134 0 0 1 1.172 8z"/><path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5zM4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0z"/>';
        const eyeClosed = '<path d="M13.359 11.238C15.06 9.72 16 8 16 8s-3-5.5-8-5.5a7.028 7.028 0 0 0-2.79.588l.77.771A5.944 5.944 0 0 1 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13.134 13.134 0 0 1 14.828 8c-.058.087-.122.183-.195.288-.335.48-.83 1.12-1.465 1.755-.165.165-.337.328-.517.486l-.708-.709z"/><path d="M11.297 9.176a3.5 3.5 0 0 0-4.474-4.474l.823.823a2.5 2.5 0 0 1 2.829 2.829l.822.822zm-2.943 1.299.822.822a3.5 3.5 0 0 1-4.474-4.474l.823.823a2.5 2.5 0 0 0 2.829 2.829z"/><path d="M3.35 5.47c-.18.16-.353.322-.518.487A13.134 13.134 0 0 0 1.172 8l.195.288c.335.48.83 1.12 1.465 1.755C4.121 11.332 5.881 12.5 8 12.5c.716 0 1.39-.133 2.02-.36l.77.772A7.029 7.029 0 0 1 8 13.5C3 13.5 0 8 0 8s.939-1.721 2.641-3.238l.708.709zm10.296 8.884-12-12 .708-.708 12 12-.708.708z"/>';

        if (input.type === "password") {
            input.type = "text";
            icon.innerHTML = eyeClosed;
        } else {
            input.type = "password";
            icon.innerHTML = eyeOpen;
        }
    }

    function toggleForms() {
        const loginSection = document.getElementById('login-section');
        const forgotSection = document.getElementById('forgot-password-section');

        if (loginSection.style.display === 'none') {
            loginSection.style.display = 'block';
            forgotSection.style.display = 'none';
        } else {
            loginSection.style.display = 'none';
            forgotSection.style.display = 'block';
        }
    }
</script>
@endsection
