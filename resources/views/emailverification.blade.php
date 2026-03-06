@extends('layout')

@section('content')
<div class="container">
    <div>
        <h2>📧 Email Ellenőrzése</h2>
        <p style="text-align:center; font-size: 0.9em;">
            Küldtünk egy kódot az email címedre. Írd be a folytatáshoz!
        </p>


        @if(session('success'))
            <div class="alert alert-success text-center">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger text-center">{{ session('error') }}</div>
        @endif

        {{-- KÓD BEKÜLDÉSE FORM --}}
        <form action="{{ route('email.verify.post') }}" method="POST">
            @csrf
            <div class="form-group text-center">
                <label>Verifikációs kód</label>
                <input type="text" name="code" class="form-control w-50 mx-auto" placeholder="Írd be a kódot" style="text-align: center; letter-spacing: 3px;">
                @error('code')
                    <div class="error-msg text-danger" style="display:block; margin-top:10px;">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" class="btn btn-success mt-3">Kód Beküldése</button>
        </form>


        <hr class="mt-4">
        <div class="text-center mt-3">
            <p>Nem kaptad meg a kódot?</p>
            <form action="{{ route('email.resend') }}" method="POST">
                @csrf
                <button type="submit" id="resendBtn" class="btn btn-secondary" disabled>
                    Új kód küldése (<span id="countdown">02:00</span>)
                </button>
            </form>
        </div>

    </div>
</div>

@php
    // Kiszámoljuk PHP-ban, hány másodperc telt el a kód generálása óta
    $generatedAt = session('code_generated_at', 0);
    $timePassed = now()->timestamp - $generatedAt;
    $remainingSeconds = max(0, 120 - $timePassed); // Maximum 120, de ha eltelt, akkor 0
@endphp

<script>

    let timeLeft = {{ $remainingSeconds }};
    const resendBtn = document.getElementById('resendBtn');
    const countdownSpan = document.getElementById('countdown');

    function updateTimer() {
        if (timeLeft <= 0) {
            resendBtn.disabled = false;
            resendBtn.classList.remove('btn-secondary');
            resendBtn.classList.add('btn-primary'); // Gomb kék lesz
            resendBtn.innerHTML = "Új kód küldése";
            return; // Megállítjuk a számlálót
        }

        let minutes = Math.floor(timeLeft / 60);
        let seconds = timeLeft % 60;

        // Szép formázás, pl. 02:05
        seconds = seconds < 10 ? '0' + seconds : seconds;
        minutes = minutes < 10 ? '0' + minutes : minutes;

        countdownSpan.innerText = minutes + ":" + seconds;
        timeLeft--;
        setTimeout(updateTimer, 1000); // 1 másodperc múlva újra lefut
    }


    updateTimer();

</script>
@endsection
