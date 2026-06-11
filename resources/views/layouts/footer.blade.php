<footer class="footer">
    <div class="container">
        <div class="row gy-4">
            <div class="col-md-4">
                <h5 class="footer-brand">WanderLust</h5>
                <p class="mb-0">Membantu menjelajahi destinasi impian Anda dengan mudah, cepat, dan penuh gaya.</p>
            </div>
            <div class="col-md-4">
                <h6>Menu</h6>
                <ul class="list-unstyled footer-links">
                    <li><a href="/">Home</a></li>
                    <li><a href="{{ route('destinations.index') }}">Destinasi</a></li>
                    <li><a href="{{ route('trips.index') }}">Paket Trip</a></li>
                    <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
                </ul>
            </div>
            <div class="col-md-4">
                <h6>Kontak</h6>
                <p class="mb-1">Email: rasyagantengkatamama@wanderlust.com</p>
                <p class="mb-1">Telepon: +62 8953-3356-02434</p>
                <p class="mb-0">Alamat: Ds, Kedung peluk, Candi, Sidoarjo</p>
            </div>
        </div>
        <div class="footer-note text-center mt-4">
            &copy; {{ date('Y') }} WanderLust. Semua hak cipta dilindungi.
        </div>
    </div>
</footer>
