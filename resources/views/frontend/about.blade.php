@extends('layout.app')

@section('title', 'Tentang Kami - Rzen Pancing')

@section('content')
<section class="page-header">
    <div class="container">
        <h1>Tentang Kami</h1>
        <p>Kenali lebih dalam tentang toko alat pancing terpercaya kami</p>
    </div>
</section>

<section class="about-content">
    <div class="container">
        <div class="about-grid">
            <div class="about-text fade-in">
                <h2>Selamat Datang di Rzen Pancing</h2>
                <p>Kami adalah toko spesialis alat pancing yang telah melayani para pemancing di Indonesia sejak 2010. Dengan pengalaman bertahun-tahun, kami berkomitmen untuk menyediakan produk berkualitas tinggi dengan harga terjangkau.</p>

                <h3>Visi Kami</h3>
                <p>Menjadi toko alat pancing terdepan di Indonesia yang memberikan pengalaman berbelanja terbaik dan membantu Anda mendapatkan tangkapan impian.</p>

                <h3>Misi Kami</h3>
                <ul>
                    <li>Menyediakan produk alat pancing berkualitas dari brand terpercaya</li>
                    <li>Memberikan konsultasi dan saran yang tepat untuk kebutuhan pancing Anda</li>
                    <li>Menawarkan harga kompetitif dengan garansi keaslian produk</li>
                    <li>Melayani pelanggan dengan ramah dan profesional</li>
                </ul>
            </div>

            <div class="about-image fade-up">
                <img src="{{ asset('images/about-fishing.jpg') }}" alt="Fishing" style="width: 100%; border-radius: 10px;">
            </div>
        </div>

        <div class="features-grid">
            <div class="feature-card fade-up">
                <div class="feature-icon">🎣</div>
                <h3>Produk Berkualitas</h3>
                <p>Kami hanya menjual produk dari brand terpercaya dengan garansi keaslian.</p>
            </div>

            <div class="feature-card fade-up">
                <div class="feature-icon">🚚</div>
                <h3>Pengiriman Cepat</h3>
                <p>Layanan pengiriman ke seluruh Indonesia dengan packaging aman.</p>
            </div>

            <div class="feature-card fade-up">
                <div class="feature-icon">💬</div>
                <h3>Konsultasi Gratis</h3>
                <p>Tim ahli kami siap memberikan saran untuk kebutuhan pancing Anda.</p>
            </div>

            <div class="feature-card fade-up">
                <div class="feature-icon">⭐</div>
                <h3>Pelayanan Terbaik</h3>
                <p>Kepuasan pelanggan adalah prioritas utama kami.</p>
            </div>
        </div>
    </div>
</section>
@endsection
