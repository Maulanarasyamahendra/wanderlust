@extends('layouts.app')

@section('content')
   <section id="hero" class="keyframes py-5">
    <div class="container ps-5 my-5 py-5">
        <div class="row  g-6">
            <div class="col-md-6 mt-5 mb-md-0 ">
                <div class="mb-4">
                <h1 class="fw-bold text-black">Jelajahi dengan</h1>
                <h1 class="fw-bold text-wanderlust">WanderLust</h1>
                </div>
                <p class="lead text-black fw-normal">WanderLust adalah platform perjalanan yang membantu Anda menemukan destinasi impian dan paket trip terbaik. Dengan berbagai pilihan destinasi, akomodasi, dan aktivitas, kami siap membantu Anda merencanakan perjalanan yang tak terlupakan.</p>
                <div class="d-flex flex-wrap gap-3 mt-3">
                    <a href="{{ route('login') }}" class="btn btn-Lihatdestinasi btn-lg text-white fw-med">Lihat Destinasi</a>
                </div>
            </div>
            <div class="col-md-6 justify-content-center d-flex align-items-center">
                <img src="{{ asset('assets/image/hero.svg') }}" alt="Travel Image" class="img-fluid mt-5 ms-5 pt-2" style="max-width: 100%; height: auto;">
            </div>
            <p class="text-center text-wanderlust">-         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -         -</p>
        </div>
    </div>
    </section>
    <section id="features" class="auth-section mt-5 py-5">
        <div class="container ps-5 my-5 py-5">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Destinasi Terpopuler</h2>
                <p class="text-muted">Jelajahi keindahan destinasi wisata terbaik di Indonesia</p>
            </div>
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4 justify-content-center">
                <div class="col">
                    <div class="card h-100 shadow-sm hover-shadow d-flex flex-column" style="width: 100%;">
                        <img src="{{ asset('assets/image/labuan-bajo.jpg') }}" class="card-img-top" alt="..." style="height:250px; object-fit:cover; width:100%;">
                        <div class="card-body d-flex flex-column flex-grow-1">
                            <h5 class="card-title">Labuan Bajo</h5>
                            <p class="card-text mb-3">Labuan Bajo adalah kota nelayan sekaligus Destinasi Super Prioritas yang terletak di ujung barat Pulau Flores, Nusa Tenggara Timur..</p>
                            <div class="mt-auto">
                                <a href="#" class="btn btn-login text-white w-100">Go somewhere</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card h-100 shadow-sm hover-shadow d-flex flex-column" style="width: 100%;">
                        <img src="{{ asset('assets/image/fotoo.jpg') }}" class="card-img-top" alt="..." style="height:250px; object-fit:cover; width:100%;">
                        <div class="card-body d-flex flex-column flex-grow-1">
                            <h5 class="card-title">Raja Ampat</h5>
                            <p class="card-text mb-3">Kepulauan Raja Ampat adalah gugusan surga tropis di Provinsi Papua Barat Daya, Indonesia, yang terkenal dengan keanekaragaman hayati.</p>
                            <div class="mt-auto">
                                <a href="#" class="btn btn-login text-white w-100">Go somewhere</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card h-100 shadow-sm hover-shadow d-flex flex-column" style="width: 100%;">
                        <img src="{{ asset('assets/image/tanah-lot.jpg') }}" class="card-img-top" alt="..." style="height:250px; object-fit:cover; width:100%;">
                        <div class="card-body d-flex flex-column flex-grow-1">
                            <h5 class="card-title">Tanah Lot</h5>
                            <p class="card-text mb-3">Tanah Lot adalah sebuah kuil di atas batu yang terletak di ujung barat Pulau Bali, Indonesia.</p>
                            <div class="mt-auto">
                                <a href="#" class="btn btn-login text-white w-100">Go somewhere</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card h-100 shadow-sm hover-shadow d-flex flex-column" style="width: 100%;">
                        <img src="{{ asset('assets/image/candi-borobudur.jpg') }}" class="card-img-top" alt="..." style="height:250px; object-fit:cover; width:100%;">
                        <div class="card-body d-flex flex-column flex-grow-1">
                            <h5 class="card-title">Candi Borobudur</h5>
                            <p class="card-text mb-3">Candi Borobudur adalah candi Buddha terbesar di dunia yang terletak di Jawa Tengah, Indonesia.</p>
                            <div class="mt-auto">
                                <a href="#" class="btn btn-login text-white w-100">Go somewhere</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
    <section id="cta" class="py-5">
        <div class="container ps-5 my-5 py-5">
            <div class="row g-6 align-items-center">
                <div class="col-md-6 mb-md-0">
                    <img src="{{ asset('assets/image/petualang.svg') }}" alt="CTA Image" class="img-fluid mb-4" style="max-width: 100%; height: auto;">
                </div>
                <div class="col-md-6">
                    <h2 class="fw-bold">Siap untuk Petualangan Selanjutnya?</h2>
                    <p class="text-muted">Jelajahi berbagai destinasi dan paket trip yang kami tawarkan. Mulai rencanakan perjalanan impian Anda hari ini!</p>
                    <a href="{{ route('destinations.index') }}" class="btn btn-login btn-lg mt-3 text-white fw-med">Lihat Destinasi</a>
                </div>
            </div>
        </div>
    </section>
    <section id="reviews" class="py-5 bg-light">
        <div class="container ps-5 my-5 py-5">
            <div class="text-center mb-4">
                <h2 class="fw-bold">Apa Kata Mereka?</h2>
                <p class="text-muted">Dengarkan pengalaman dari pelanggan kami yang telah menjelajahi dunia bersama WanderLust.</p>
            </div>
            <div class="row g-6">
                <div class="col-md-4 text-center mt-5">
                    <img src="{{ asset('assets/image/testinominal1.jpg') }}" alt="Testimonial 1" class="rounded-circle mb-3" style="width: 80px; height: 80px; object-fit: cover;">
                    <h5 class="fw-bold">Andi</h5>
                    <p class="text-muted">"WanderLust membantu saya menemukan destinasi impian saya dengan mudah. Pelayanan yang luar biasa!"</p>
                </div>
                <div class="col-md-4 text-center mt-5">
                    <img src="{{ asset('assets/image/testinominal2.jpg') }}" alt="Testimonial 2" class="rounded-circle mb-3" style="width: 80px; height: 80px; object-fit: cover;">
                    <h5 class="fw-bold">Sari</h5>
                    <p class="text-muted">"Paket trip yang lengkap dan harga yang terjangkau membuat perjalanan saya menjadi lebih menyenangkan."</p>
                </div>
                <div class="col-md-4 text-center mt-5">
                    <img src="{{ asset('assets/image/testinominal3.jpg') }}" alt="Testimonial 3" class="rounded-circle mb-3" style="width: 80px; height: 80px; object-fit: cover;">
                    <h5 class="fw-bold">Budi</h5>
                    <p class="text-muted">"Layanan pelanggan yang responsif membuat saya merasa dihargai sebagai pelanggan."</p>
                </div>
            </div>
        </div>
    </section>
@endsection
