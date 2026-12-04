<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $wisata->nama_wisata; ?> - Pesona Wisata Bengkayang</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #e4efe9 100%);
            min-height: 100vh;
        }
        .detail-card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        }
    </style>
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
<style id="mobile-responsive-override">
/* Hanya aktif di layar HP (<= 768px), tampilan Laptop tetap 100% sama */
@media only screen and (max-width: 768px) {
  html, body {
    padding: 0 !important;
    margin: 0 !important;
    width: 100% !important;
    overflow-x: hidden !important;
  }
  /* Hilangkan ruang kosong kiri-kanan agar kotak utama penuh memenuhi layar HP */
  body > div, .main-wrapper, .container, .card-container, .page-wrapper, main, section {
    width: 100% !important;
    max-width: 100% !important;
    margin: 0 !important;
    border-radius: 0 !important;
    box-shadow: none !important;
  }
  /* Kecilkan hiasan awan/matahari di atas atau rapatkan jarak atasnya */
  body {
    padding-top: 12px !important;
    padding-left: 10px !important;
    padding-right: 10px !important;
  }
  /* Buat kotak kartu hijau & isi menjadi lebar dan lega di HP */
  div[style*="max-width"], div[class*="container"], div[class*="wrapper"], div[class*="box"] {
    width: 100% !important;
    max-width: 100% !important;
    margin-left: 0 !important;
    margin-right: 0 !important;
    padding-left: 14px !important;
    padding-right: 14px !important;
    border-radius: 16px !important;
  }
  /* Rapikan kartu kategori wisata (ikon di kiri, judul & deskripsi sejajar di kanan) */
  .card, .destinasi-card, .wisata-card, .kategori-card, a[class*="card"] {
    width: 100% !important;
    max-width: 100% !important;
    padding: 16px !important;
    margin: 0 0 12px 0 !important;
    box-sizing: border-box !important;
  }
  /* Ukuran judul & teks yang pas untuk layar HP */
  h1 { font-size: 1.4rem !important; line-height: 1.3 !important; }
  h2 { font-size: 1.2rem !important; line-height: 1.3 !important; }
  h3 { font-size: 1.1rem !important; }
  p { font-size: 0.9rem !important; line-height: 1.45 !important; }
}
</style>
</head>
<body>

    <div class="container my-5">
        <!-- Tombol Kembali ke Beranda -->
        <div class="mb-4">
            <a href="<?= base_url(); ?>" class="btn btn-outline-success rounded-pill px-4 shadow-sm">
                <i class="fas fa-arrow-left me-2"></i> Kembali ke Beranda
            </a>
        </div>

        <div class="card detail-card overflow-hidden bg-white">
            <div class="row g-0">
                <!-- Kolom Gambar Utuh -->
                <div class="col-md-6 bg-light d-flex align-items-center justify-content-center p-4">
                    <img src="<?= base_url('assets/images/' . $wisata->gambar); ?>" class="img-fluid rounded-4 shadow-sm w-100" alt="<?= $wisata->nama_wisata; ?>" style="max-height: 450px; object-fit: contain;" onerror="this.src='https://via.placeholder.com/600x400?text=Gambar+Tidak+Ditemukan'">
                </div>

                <!-- Kolom Informasi Lengkap -->
                <div class="col-md-6 p-4 p-md-5 d-flex flex-column justify-content-between">
                    <div>
                        <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill mb-3 fw-semibold fs-6"><?= $wisata->kategori; ?></span>
                        <h1 class="fw-bold text-dark mb-3"><?= $wisata->nama_wisata; ?></h1>
                        <p class="text-muted mb-4" style="line-height: 1.8;"><?= $wisata->deskripsi; ?></p>
                        
                        <p class="mb-4">
                            <i class="fas fa-map-marker-alt text-danger me-2 fs-5"></i> 
                            <strong class="text-dark">Lokasi:</strong> <span class="text-muted"><?= $wisata->lokasi; ?></span>
                        </p>
                    </div>

                    <div class="d-grid gap-2">
                        <a href="https://wa.me/?text=Yuk%20kunjungi%20<?= urlencode($wisata->nama_wisata); ?>%20di%20Kabupaten%20Bengkayang!" target="_blank" class="btn btn-success py-3 rounded-pill fw-semibold shadow-sm">
                            <i class="fab fa-whatsapp me-2"></i> Bagikan Destinasi Ini
                        </a>
                    </div>
                </div>
            </div>

            <!-- Bagian Peta Interaktif (Google Maps Embed) -->
            <div class="card-footer bg-white border-0 p-4 p-md-5 pt-0">
                <hr class="text-muted opacity-25 mb-4">
                <h4 class="fw-bold text-dark mb-3">
                    <i class="fas fa-map-marked-alt text-success me-2"></i> Peta & Rute Lokasi
                </h4>
                <p class="text-muted small mb-3">Berikut adalah titik koordinat dan peta lokasi wilayah tujuan di Kabupaten Bengkayang.</p>
                
                <div class="ratio ratio-21x9 rounded-4 overflow-hidden shadow-sm border">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d127670.15832791443!2d109.4795!3d1.0189!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31b8161578f2445b%3A0x3039d80b220cc70!2sKabupaten%20Bengkayang%2C%20Kalimantan%20Barat!5e0!3m2!1sid!2sid!4v1650000000000!5m2!1sid!2sid" width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>