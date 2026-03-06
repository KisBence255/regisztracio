@extends('layout')
@section('content')
    <main class="d-flex align-items-center mt-n5">
            <div class="container text-center">
                <div class="row justify-content-center">
                    <div class="col-lg-8 col-xl-7">
                        <h1 class="display-4 fw-bold text-dark mb-3">Explore the World</h1>

                        <p class="text-secondary mb-5">
                            Discover new destinations and create unforgettable memories.
                        </p>

                        <a href="/map" class="btn btn-primary btn-lg px-4 py-3 btn-rounded fw-bold mb-5">
                            Start Journey
                        </a>

                        <div class="mt-4 mb-3">
                            <img src="{{ asset('globe.png') }}" alt="globe.png" class="img-fluid w-50">
                        </div>
                    </div>
                </div>
            </div>
        </main>

    </div>
@endsection
