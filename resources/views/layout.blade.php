<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test</title>
    <link rel="stylesheet" href="{{asset('assets/css/bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/mystyle.css')}}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>
    <div class="hatter">
        <nav class="navbar navbar-expand-md navbar-light bg-light border-bottom mb-3">
            <div class="container-fluid">
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="mainNavbar">

                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a href="/" class="nav-custom-pill">Start Page</a>
                        </li>
                        <li class="nav-item">
                            <a href="/map" class="nav-custom-pill">Plan your Trip</a>
                        </li>
                        <li class="nav-item">
                            <a href="/" class="nav-custom-pill">Contact</a>
                        </li>
                    </ul>


                    @auth
                        <ul class="navbar-nav ms-auto align-items-center">
                            <li class="nav-item">
                                <a href="/mainscreen" class="nav-custom-pill">Main screen</a>
                            </li>
                            <li class="nav-item">
                                <form action="{{ route('logout') }}" method="POST" class="nav-custom-pill">
                                    @csrf
                                    <button type="submit" class="logout-pill-btn">
                                        Logout
                                    </button>
                                </form>
                            </li>


                            <li class="nav-item ps-md-2 border-start-md">
                                <a href="/profile/edit" class="nav-profile-card">
                                    <span class="nav-profile-name">{{ auth()->user()->username }}</span>

                                    @php
                                        $userProfile = auth()->user()->profile;
                                        $imagePath = ($userProfile && $userProfile->profile_picture_path)
                                                    ? Storage::url($userProfile->profile_picture_path)
                                                    : 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->username) . '&background=0D6EFD&color=fff';
                                    @endphp

                                    <div class="nav-profile-img-wrapper">
                                        <img src="{{ $imagePath }}" alt="Avatar" class="nav-profile-img">
                                    </div>
                                </a>
                            </li>
                        </ul>
                    @endauth

                    {{-- Vendég állapot --}}
                    @guest
                        <ul class="navbar-nav ms-auto">
                            <li class="nav-item">
                                <a href="/login" class="nav-custom-pill">Login</a>
                            </li>
                            <li class="nav-item">
                                <a href="/register" class="nav-custom-pill">Register</a>
                            </li>
                        </ul>
                    @endguest
                </div>
            </div>
        </nav> @yield('content')
    </div>

    <script src="{{ asset('assets/js/bootstrap.bundle.js') }}"></script>
    <script src="{{ asset('assets/js/script.js') }}"></script>
</body>
</html>
