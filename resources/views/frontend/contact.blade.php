@extends('layout.app')

@section('title', 'Kontak Kami - Rzen Pancing')

@section('content')
<section class="page-header">
    <div class="container">
        <h1>Kontak Kami</h1>
        <p>Hubungi kami untuk informasi lebih lanjut atau bantuan</p>
    </div>
</section>

<section class="contact-content">
    <div class="container">
        <div class="contact-grid">
            <div class="contact-info fade-in">
                <h2>Informasi Kontak</h2>

                <div class="contact-item">
                    <div class="contact-icon">📍</div>
                    <div>
                        <h3>Alamat</h3>
                        <p>Jl. Slamet Riyadi No.99<br>Solo, Jawa Tengah 57111</p>
                    </div>
                </div>

                <div class="contact-item">
                    <div class="contact-icon">📞</div>
                    <div>
                        <h3>Telepon</h3>
                        <p>0821 383 01234</p>
                    </div>
                </div>

                <div class="contact-item">
                    <div class="contact-icon">📧</div>
                    <div>
                        <h3>Email</h3>
                        <p>info@rzenpancing.com</p>
                    </div>
                </div>

                <div class="contact-item">
                    <div class="contact-icon">🕒</div>
                    <div>
                        <h3>Jam Operasional</h3>
                        <p>Senin - Minggu: 08.00 - 20.00 WIB</p>
                    </div>
                </div>
            </div>

            <div class="contact-form fade-up">
                <h2>Kirim Pesan</h2>
                <form action="#" method="POST">
                    <div class="form-group">
                        <label for="name">Nama Lengkap</label>
                        <input type="text" id="name" name="name" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" required>
                    </div>

                    <div class="form-group">
                        <label for="phone">No. Telepon</label>
                        <input type="tel" id="phone" name="phone">
                    </div>

                    <div class="form-group">
                        <label for="subject">Subjek</label>
                        <input type="text" id="subject" name="subject" required>
                    </div>

                    <div class="form-group">
                        <label for="message">Pesan</label>
                        <textarea id="message" name="message" rows="5" required></textarea>
                    </div>

                    <button type="submit" class="btn-submit">Kirim Pesan</button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
