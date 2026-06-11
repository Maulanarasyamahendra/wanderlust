<x-dashboard-layout>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-2 text-gray-800"><i class="bi bi-question-circle text-primary me-2"></i> Pusat Bantuan & FAQ</h1>
            <p class="text-muted">Temukan jawaban atas pertanyaan yang paling sering diajukan pelanggan.</p>
        </div>
    </div>

    <!-- Search Section -->
    <div class="card shadow-sm border-0 rounded-4 mb-4 bg-primary bg-opacity-10">
        <div class="card-body p-4 p-md-5 text-center">
            <h4 class="fw-bold mb-3">Bagaimana kami bisa membantu Anda?</h4>
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="input-group input-group-lg shadow-sm rounded-pill overflow-hidden">
                        <span class="input-group-text bg-white border-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" id="faqSearch" class="form-control border-0" placeholder="Ketik kata kunci pertanyaan Anda...">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 rounded-4 mb-4">
                <div class="card-body p-4 p-md-5">
                    
                    <div id="faqContainer">
                        <!-- Category: Pemesanan -->
                        <h5 class="fw-bold text-primary mb-3 mt-2 faq-category"><i class="bi bi-ticket-perforated me-2"></i> Pemesanan & Tiket</h5>
                        <div class="accordion mb-4 faq-group" id="faqPemesanan">
                            <div class="accordion-item border-0 bg-light mb-3 rounded-4 overflow-hidden faq-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button bg-light fw-bold text-dark shadow-none collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">
                                        Bagaimana cara memesan paket perjalanan?
                                    </button>
                                </h2>
                                <div id="collapseOne" class="accordion-collapse collapse" data-bs-parent="#faqPemesanan">
                                    <div class="accordion-body text-muted bg-white border-top border-light pt-4">
                                        Anda dapat memesan paket perjalanan melalui menu <strong>Jelajahi Destinasi</strong>. Pilih paket yang Anda inginkan, lalu klik tombol "Pesan". Setelah itu, Anda akan diarahkan ke halaman formulir pemesanan.
                                    </div>
                                </div>
                            </div>
                            
                            <div class="accordion-item border-0 bg-light mb-3 rounded-4 overflow-hidden faq-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button bg-light fw-bold text-dark shadow-none collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo">
                                        Mengapa status pesanan saya masih "Menunggu"?
                                    </button>
                                </h2>
                                <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#faqPemesanan">
                                    <div class="accordion-body text-muted bg-white border-top border-light pt-4">
                                        Status "Menunggu" menandakan bahwa pembayaran Anda belum kami verifikasi atau Anda belum melakukan pembayaran. Setelah Anda melakukan pembayaran, status akan diubah menjadi "Terkonfirmasi".
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Category: Pembayaran -->
                        <h5 class="fw-bold text-primary mb-3 mt-4 faq-category"><i class="bi bi-wallet2 me-2"></i> Pembayaran & Refund</h5>
                        <div class="accordion mb-4 faq-group" id="faqPembayaran">
                            <div class="accordion-item border-0 bg-light mb-3 rounded-4 overflow-hidden faq-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button bg-light fw-bold text-dark shadow-none collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree">
                                        Apa saja metode pembayaran yang tersedia?
                                    </button>
                                </h2>
                                <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#faqPembayaran">
                                    <div class="accordion-body text-muted bg-white border-top border-light pt-4">
                                        Saat ini kami menerima pembayaran melalui Transfer Bank (BCA, Mandiri, BNI, BRI), Kartu Kredit (Visa/Mastercard), dan E-Wallet (GoPay, OVO, Dana).
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item border-0 bg-light mb-3 rounded-4 overflow-hidden faq-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button bg-light fw-bold text-dark shadow-none collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour">
                                        Apakah saya bisa membatalkan pemesanan dan mendapatkan refund?
                                    </button>
                                </h2>
                                <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#faqPembayaran">
                                    <div class="accordion-body text-muted bg-white border-top border-light pt-4">
                                        Ya, pembatalan pesanan dapat dilakukan maksimal <strong>7 hari</strong> sebelum tanggal keberangkatan untuk menerima <em>refund</em> 100%. Untuk pengajuan pembatalan, silakan hubungi tim Customer Service kami.
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Category: Lainnya -->
                        <h5 class="fw-bold text-primary mb-3 mt-4 faq-category"><i class="bi bi-info-circle me-2"></i> Informasi Lainnya</h5>
                        <div class="accordion faq-group" id="faqLainnya">
                            <div class="accordion-item border-0 bg-light mb-3 rounded-4 overflow-hidden faq-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button bg-light fw-bold text-dark shadow-none collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive">
                                        Bagaimana cara memberikan ulasan (Review)?
                                    </button>
                                </h2>
                                <div id="collapseFive" class="accordion-collapse collapse" data-bs-parent="#faqLainnya">
                                    <div class="accordion-body text-muted bg-white border-top border-light pt-4">
                                        Anda baru bisa memberikan ulasan setelah perjalanan wisata Anda selesai. Kunjungi menu <strong>Ulasan Saya</strong> pada sidebar akun Anda.
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- No Results Message -->
                        <div id="noResults" class="text-center py-5 d-none">
                            <i class="bi bi-search text-muted" style="font-size: 3rem;"></i>
                            <h5 class="mt-3 fw-bold text-dark">Tidak Ditemukan</h5>
                            <p class="text-muted">Maaf, kami tidak menemukan jawaban untuk pencarian Anda.</p>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <!-- Contact Support Side Panel -->
        <div class="col-lg-4">
            <div class="card shadow-sm border-0 rounded-4 bg-white text-center p-4 mb-4">
                <div class="card-body">
                    <img src="https://images.unsplash.com/photo-1596524430615-b46475ddff6e?auto=format&fit=crop&q=80&w=200&h=200" alt="Customer Service" class="rounded-circle mb-3 border border-3 border-primary" style="width: 100px; height: 100px; object-fit: cover;">
                    <h4 class="fw-bold mb-2">Butuh Bantuan Langsung?</h4>
                    <p class="text-muted mb-4 small">Tim Customer Service kami siap melayani Anda 24/7. Hubungi kami melalui salah satu kontak di bawah ini.</p>
                    
                    <a href="https://wa.me/6281234567890" target="_blank" class="btn btn-success rounded-pill w-100 fw-bold py-2 mb-3 shadow-sm d-flex align-items-center justify-content-center">
                        <i class="bi bi-whatsapp me-2 fs-5"></i> Chat via WhatsApp
                    </a>
                    
                    <a href="mailto:support@wanderlust.com" class="btn btn-outline-primary rounded-pill w-100 fw-bold py-2 mb-3 d-flex align-items-center justify-content-center">
                        <i class="bi bi-envelope-fill me-2 fs-5"></i> Kirim Email
                    </a>
                    
                    <button type="button" class="btn btn-primary rounded-pill w-100 fw-bold py-2 shadow-sm d-flex align-items-center justify-content-center" onclick="alert('Fitur Live Chat saat ini sedang dalam pengembangan.')">
                        <i class="bi bi-chat-dots me-2 fs-5"></i> Mulai Live Chat
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Custom CSS -->
    <style>
        .accordion-button:not(.collapsed) {
            background-color: var(--primary-light) !important;
            color: var(--primary-color) !important;
            box-shadow: none;
        }
        .accordion-button:focus {
            border-color: transparent;
            box-shadow: none;
        }
        .form-control:focus {
            box-shadow: none !important;
        }
    </style>

    <!-- Search JavaScript -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('faqSearch');
            const faqItems = document.querySelectorAll('.faq-item');
            const faqCategories = document.querySelectorAll('.faq-category');
            const faqGroups = document.querySelectorAll('.faq-group');
            const noResults = document.getElementById('noResults');

            searchInput.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase().trim();
                let hasResults = false;

                faqItems.forEach(item => {
                    const question = item.querySelector('.accordion-button').textContent.toLowerCase();
                    const answer = item.querySelector('.accordion-body').textContent.toLowerCase();

                    if (question.includes(searchTerm) || answer.includes(searchTerm)) {
                        item.style.display = 'block';
                        hasResults = true;
                    } else {
                        item.style.display = 'none';
                    }
                });

                // Hide empty categories
                faqGroups.forEach((group, index) => {
                    const visibleItems = Array.from(group.querySelectorAll('.faq-item')).filter(item => item.style.display !== 'none');
                    if (visibleItems.length === 0) {
                        group.style.display = 'none';
                        faqCategories[index].style.display = 'none';
                    } else {
                        group.style.display = 'block';
                        faqCategories[index].style.display = 'block';
                    }
                });

                if (hasResults) {
                    noResults.classList.add('d-none');
                } else {
                    noResults.classList.remove('d-none');
                }
            });
        });
    </script>
</x-dashboard-layout>
