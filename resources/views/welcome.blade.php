@extends('layouts.app')

@section('content')
   <section class="auth-section py-5">
    <div class="container ps-5 my-5 py-5">
        <div class="row  g-6">
            <div class="col-md-6 mb-4 mb-md-0 ">
                <div class="mb-4">
                <h1 class="fw-bold text-white">Jelajahi dengan WanderLust</h1>
                </div>
                <p class="lead text-white fw-normal">WanderLust adalah platform perjalanan yang membantu Anda menemukan destinasi impian dan paket trip terbaik. Dengan berbagai pilihan destinasi, akomodasi, dan aktivitas, kami siap membantu Anda merencanakan perjalanan yang tak terlupakan.</p>
                <a href="{{ route('destinations.index') }}" class="btn btn-Lihatdestinasi btn-lg mt-3 text-white fw-med">Lihat Destinasi</a>
            </div>
            <div class="col-md-6 justify-content-center d-flex align-items-center">
                <img src="{{ asset('assets/image/logowanderlust.svg') }}" alt="Travel Image" class="img-fluid" style="max-width: 70%; height: auto;">
            </div>
        </div>
    </div>
    </section>
@endsection
