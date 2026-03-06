@extends('layout')

@section('content')
<div class="container">
    <div class="step active">

        @if(session('status'))
            <div class="alert alert-success" style="color: #155724; background-color: #d4edda; border-color: #c3e6cb; padding: 10px; border-radius: 5px; text-align: center; margin-bottom: 20px;">
                {{ session('status') }}
            </div>
        @endif

        <h2>🔒 FORGOT PASSWORD</h2>

        <p style="text-align:center; color: #666; margin-bottom: 20px;">
            Enter your email address and we will send you a link to reset your password.
        </p>

        <form action="{{ route('password.email') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" class="form-control" placeholder="hello@globetrotter.com" value="{{ old('email') }}" required autofocus>

                @error('email')
                    <div class="error-msg" style="display:block; color:red; margin-top:5px; font-size: 0.9em;">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn mt-3 text-white" style="width: 100%;">SEND RESET LINK</button>
        </form>

        <div style="text-align: center; margin-top: 25px; font-size: 0.9em;">
            <a href="/login" style="color: #666; font-size: 0.9em; text-decoration: none; transition: 0.3s;" onmouseover="this.style.color='var(--primary-color)'" onmouseout="this.style.color='#666'">← Back to Login</a>
        </div>

    </div>
</div>
@endsection
