<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesona Pariwisata Kabupaten Bengkayang</title>
    <!-- Favicon / Ikon Logo Tab Browser -->
    <link rel="icon" type="image/png" href="<?= base_url('assets/images/maskot_engang_bersih.png'); ?>">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        body {
            background-color: #f4f7f6 !important;
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            position: relative;
            overflow-x: hidden;
        }
        
        /* --- SPLASH SCREEN FULLSCREEN --- */
        #splash-screen {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(rgba(20, 40, 20, 0.85), rgba(20, 40, 20, 0.9)), 
                        url('<?= base_url('assets/images/pemandangan_bengkayang.jpg'); ?>') no-repeat center center;
            background-size: cover;
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            transition: opacity 0.8s ease, visibility 0.8s ease;
        }

        .splash-content {
            max-width: 600px;
            width: 100%;
            text-align: center;
            padding: 30px;
            animation: fadeInSplash 1s cubic-bezier(0.165, 0.84, 0.44, 1) forwards;
        }

        .splash-icon-wrapper {
            width: 70px;
            height: 70px;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.25);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px auto;
            font-size: 1.8rem;
            color: #a3e4d7;
            box-shadow: 0 8px 20px rgba(0,0,0,0.3);
            animation: bounceIcon 2s infinite ease-in-out;
        }

        @keyframes bounceIcon {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-6px); }
        }

        .splash-loading-container {
            width: 260px;
            height: 6px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 10px;
            margin: 25px auto 0 auto;
            overflow: hidden;
            position: relative;
        }

        .splash-loading-bar {
            position: absolute;
            top: 0;
            left: 0;
            height: 100%;
            width: 0%;
            background: linear-gradient(90deg, #2ecc71, #a3e4d7);
            border-radius: 10px;
            animation: loadingProgress 1.5s cubic-bezier(0.25, 1, 0.5, 1) forwards;
        }

        @keyframes loadingProgress {
            0% { width: 0%; }
            100% { width: 100%; }
        }

        @keyframes fadeInSplash {
            0% { opacity: 0; transform: translateY(15px); }
            100% { opacity: 1; transform: translateY(0); }
        }

        /* --- STYLING HERO BANNER --- */
        .hero-banner-carousel {
            position: relative;
            border-radius: 0 0 40px 40px;
            overflow: hidden;
            box-shadow: 0 15px 35px rgba(0,0,0,0.25);
            background-color: #0a180c;
            z-index: 5;
        }

        .hero-slide-item {
            height: 520px;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .hero-bg-blur {
            position: absolute;
            top: -10%;
            left: -10%;
            width: 120%;
            height: 120%;
            background-size: cover;
            background-position: center;
            filter: blur(25px) brightness(0.45);
            z-index: 1;
        }

        .hero-img-full {
            position: absolute;
            right: 5%;
            top: 0;
            height: 100%;
            width: auto;
            max-width: 55%;
            object-fit: contain;
            z-index: 2;
            filter: drop-shadow(0 10px 20px rgba(0,0,0,0.6));
        }

        .hero-slide-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, rgba(8, 20, 10, 0.9) 0%, rgba(8, 20, 10, 0.75) 45%, rgba(8, 20, 10, 0.1) 100%);
            display: flex;
            align-items: center;
            padding: 0 80px;
            z-index: 3;
        }

        .hero-banner-caption {
            max-width: 580px;
            text-align: left;
            color: #ffffff;
        }

        .hero-subtitle-tag {
            font-size: 1.1rem;
            font-family: 'Georgia', serif;
            font-style: italic;
            color: #a3e4d7;
            letter-spacing: 1px;
        }

        .hero-title-main {
            font-size: 2.8rem;
            font-weight: 800;
            line-height: 1.1;
            text-transform: uppercase;
            letter-spacing: 1px;
            text-shadow: 0 3px 10px rgba(0,0,0,0.7);
        }

        .hero-title-sub {
            font-size: 1.2rem;
            font-weight: 700;
            color: #2ecc71;
            margin-bottom: 12px;
        }

        .hero-desc-text {
            font-size: 0.95rem;
            color: #e0e0e0;
            line-height: 1.6;
            margin-bottom: 22px;
            text-shadow: 0 2px 5px rgba(0,0,0,0.8);
        }

        .btn-hero-action {
            background-color: #198754;
            color: #ffffff;
            font-weight: 600;
            padding: 10px 24px;
            border-radius: 30px;
            border: none;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(25, 135, 84, 0.4);
        }
        .btn-hero-action:hover {
            background-color: #145c32;
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(25, 135, 84, 0.6);
        }

        .carousel-control-prev, .carousel-control-next {
            width: 60px;
            z-index: 4;
            opacity: 0.8;
        }
        .carousel-control-prev-icon, .carousel-control-next-icon {
            width: 45px;
            height: 45px;
            background-color: rgba(0,0,0,0.5);
            border-radius: 50%;
            background-size: 50%;
            border: 1px solid rgba(255,255,255,0.3);
        }

        @media (max-width: 991px) {
            .hero-slide-item { height: 450px; }
            .hero-slide-overlay { padding: 0 30px; background: rgba(8, 20, 10, 0.75); }
            .hero-img-full { opacity: 0.35; width: 100%; max-width: 100%; right: 0; object-fit: cover; }
            .hero-title-main { font-size: 2rem; }
            .hero-title-sub { font-size: 1rem; }
            .hero-desc-text { font-size: 0.85rem; }
        }

        /* --- ANIMASI MASKOT BENGKAYANG --- */
        @keyframes gerakStandby {
            0%, 100% { transform: translateY(0px) rotate(0deg) scale(1); filter: drop-shadow(0 8px 16px rgba(0,0,0,0.12)); }
            50% { transform: translateY(-8px) rotate(-1.5deg) scale(1.01); filter: drop-shadow(0 14px 22px rgba(25, 135, 84, 0.25)); }
        }

        @keyframes maskotKartunNgomong {
            0% { transform: translateY(0px) rotate(0deg) scale(1); filter: drop-shadow(0 8px 16px rgba(0,0,0,0.12)); }
            15% { transform: translateY(-12px) rotate(-4deg) scale(1.08); filter: drop-shadow(0 18px 28px rgba(25, 135, 84, 0.45)); }
            30% { transform: translateY(-4px) rotate(3deg) scale(1.03); filter: drop-shadow(0 12px 20px rgba(25, 135, 84, 0.3)); }
            45% { transform: translateY(-14px) rotate(-5deg) scale(1.1); filter: drop-shadow(0 20px 30px rgba(25, 135, 84, 0.5)); }
            60% { transform: translateY(-4px) rotate(2deg) scale(1.03); filter: drop-shadow(0 12px 20px rgba(25, 135, 84, 0.3)); }
            75% { transform: translateY(-10px) rotate(-3deg) scale(1.06); filter: drop-shadow(0 16px 26px rgba(25, 135, 84, 0.4)); }
            100% { transform: translateY(0px) rotate(0deg) scale(1); filter: drop-shadow(0 8px 16px rgba(0,0,0,0.12)); }
        }

        .maskot-animasi-aktif { animation: maskotKartunNgomong 0.7s ease-in-out infinite !important; }

        .interactive-maskot-click {
            cursor: pointer;
            animation: gerakStandby 3.5s ease-in-out infinite;
            transition: transform 0.2s ease, filter 0.2s ease;
        }
        .interactive-maskot-click:hover {
            transform: scale(1.08) translateY(-5px);
            filter: drop-shadow(0 14px 22px rgba(25, 135, 84, 0.35));
        }

        /* Kartu Pilihan 4 Kategori Wisata */
        .kategori-pilihan-card {
            border-radius: 20px;
            border: 2px solid rgba(25, 135, 84, 0.16);
            transition: all 0.25s ease;
            cursor: pointer;
        }
        .kategori-pilihan-card:hover {
            transform: translateY(-6px);
            border-color: #198754;
            box-shadow: 0 12px 26px rgba(25, 135, 84, 0.2) !important;
        }
    </style>
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
<style id="mobile-responsive-override">
/* Khusus layar HP & Tablet (<= 768px), tampilan Laptop/Desktop 100% TETAP SAMA */
@media only screen and (max-width: 768px) {
  html, body {
    width: 100% !important;
    max-width: 100vw !important;
    overflow-x: hidden !important;
    margin: 0 !important;
    padding: 0 !important;
  }
  *, *::before, *::after {
    box-sizing: border-box !important;
    max-width: 100% !important;
  }
  /* Kurangi padding berlapis-lapis pada pembungkus luar agar area konten HP lega */
  body > div, main, section, .container, .wrapper, .main-content, .page-container {
    width: 100% !important;
    margin-left: 0 !important;
    margin-right: 0 !important;
    padding-left: 8px !important;
    padding-right: 8px !important;
  }
  /* Perbaiki kotak Pemandu Petualangan (Maskot Enggang) agar maskot di atas & teks penuh di bawah */
  div[style*="display: flex"], div[style*="display:flex"], .flex, .d-flex, .row {
    flex-wrap: wrap !important;
  }
  /* Pastikan blok teks di samping maskot / ikon mengambil lebar 100% dan tidak terpotong */
  div[style*="display: flex"] > div,
  div[style*="display:flex"] > div,
  .mascot-box, .guide-box, .dialog-box, .speech-bubble {
    width: 100% !important;
    min-width: 0 !important;
    flex: 1 1 100% !important;
    word-wrap: break-word !important;
    overflow-wrap: break-word !important;
    white-space: normal !important;
  }
  /* Perbaiki tombol bulat 'Tulis Ulasan' & 'Keluar Kuis' agar tidak terpotong di tepi kanan */
  button, .btn, a[class*="btn"] {
    max-width: 100% !important;
    white-space: normal !important;
    height: auto !important;
  }
  /* Rapikan area rating & tombol Tulis Ulasan agar tersusun rapi */
  .rating-box, .review-header, .ulasan-header, .quiz-header-stats {
    display: flex !important;
    flex-wrap: wrap !important;
    justify-content: center !important;
    align-items: center !important;
    gap: 10px !important;
    padding: 12px !important;
  }
  /* Ubah semua grid multi-kolom menjadi 1 kolom penuh di HP */
  div[style*="grid-template-columns"], .grid {
    display: flex !important;
    flex-direction: column !important;
    gap: 12px !important;
  }
  /* Sesuaikan ukuran teks agar proporsional di layar HP */
  h1 { font-size: 1.35rem !important; line-height: 1.3 !important; }
  h2 { font-size: 1.15rem !important; line-height: 1.3 !important; }
  h3 { font-size: 1.05rem !important; }
  p, span, div { word-break: break-word !important; }
}
</style>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style id="mobile-responsive-override">
/* Hanya aktif di layar HP (<= 768px). Laptop/Desktop 100% tetap seperti semula */
@media only screen and (max-width: 768px) {
  html, body {
    max-width: 100vw !important;
    overflow-x: hidden !important;
  }
  /* Pastikan kata tidak pernah terpotong di tengah huruf */
  * {
    box-sizing: border-box;
    word-break: normal !important;
    overflow-wrap: break-word;
  }
  /* Susun kartu karakter & kartu kategori menjadi 1 kolom penuh di HP agar lega */
  .character-grid, .role-grid, .karakter-grid, .destinasi-grid, .kategori-grid,
  [style*="grid-template-columns"] {
    grid-template-columns: 1fr !important;
  }
  /* Rapikan kotak Pemandu Petualangan (Si Enggang) agar menumpuk vertikal di HP */
  .mascot-flex-mobile {
    flex-direction: column !important;
    align-items: center !important;
    text-align: center !important;
  }
  .mascot-flex-mobile > div {
    width: 100% !important;
    max-width: 100% !important;
  }
  /* Rapikan tombol bulat Keluar Kuis & Tulis Ulasan agar tidak terpotong di tepi layar */
  .quiz-header-mobile, .rating-header-mobile {
    flex-wrap: wrap !important;
    justify-content: center !important;
    gap: 8px !important;
  }
}
</style>
<script id="mobile-tips-fix">
(function() {
  function rapikanHP() {
    if (window.innerWidth > 768) return; // Laptop 100% tidak disentuh
    document.querySelectorAll('div, p, span').forEach(function(el) {
      // 1. Pindahkan balon hitam 'Tips: Klik matahari...' ke paling bawah wadah agar tidak menimpa tombol
      if (el.children.length <= 2 && el.textContent && el.textContent.indexOf('Tips: Klik matahari') !== -1) {
        el.style.setProperty('position', 'relative', 'important');
        el.style.setProperty('bottom', 'auto', 'important');
        el.style.setProperty('top', 'auto', 'important');
        el.style.setProperty('left', 'auto', 'important');
        el.style.setProperty('right', 'auto', 'important');
        el.style.setProperty('transform', 'none', 'important');
        el.style.setProperty('display', 'block', 'important');
        el.style.setProperty('width', '92%', 'important');
        el.style.setProperty('margin', '14px auto 4px auto', 'important');
        el.style.setProperty('padding', '8px 12px', 'important');
        el.style.setProperty('font-size', '12px', 'important');
        el.style.setProperty('text-align', 'center', 'important');
        if (el.parentElement) {
          el.parentElement.appendChild(el);
          el.parentElement.style.setProperty('height', 'auto', 'important');
          el.parentElement.style.setProperty('padding-bottom', '14px', 'important');
        }
      }
      // 2. Rapikan kotak Pemandu Petualangan (Si Enggang)
      if (el.textContent && el.textContent.indexOf('Pemandu Petualangan') !== -1) {
        var flexBox = el.closest('[style*="display: flex"], [style*="display:flex"]');
        if (flexBox) flexBox.classList.add('mascot-flex-mobile');
      }
    });
  }
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', rapikanHP);
  } else {
    rapikanHP();
  }
  window.addEventListener('resize', rapikanHP);
})();
</script>
</head>
<body>

    <!-- SPLASH SCREEN FULLSCREEN -->
    <div id="splash-screen">
        <div class="splash-content">
            <div class="splash-icon-wrapper">
                <i class="fas fa-leaf"></i>
            </div>
            <h2 class="fw-bold tracking-wide text-white mb-2" style="letter-spacing: 1px;">PESONA BENGKAYANG</h2>
            <p class="text-light small mb-0" style="opacity: 0.9; font-size: 0.95rem;">Jelajahi Keindahan Alam & Budaya Bumi Sebalo</p>
            <div class="splash-loading-container">
                <div class="splash-loading-bar"></div>
            </div>
            <div class="mt-2" style="font-size: 0.75rem; color: rgba(255,255,255,0.7); letter-spacing: 0.5px;">
                Memuat Sistem Wisata...
            </div>
        </div>
    </div>

    <!-- HEADER / BANNER SLIDER (HANYA TAMPIL DI BERANDA UTAMA) -->
    <div id="hero-banner-wrapper" class="container-fluid p-0 mb-4">
        <div id="heroBgCarousel" class="carousel slide carousel-fade hero-banner-carousel" data-bs-ride="carousel" data-bs-interval="3500" data-bs-pause="false">
            <div class="carousel-indicators mb-3" style="z-index: 5;">
                <button type="button" data-bs-target="#heroBgCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                <button type="button" data-bs-target="#heroBgCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
                <button type="button" data-bs-target="#heroBgCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
                <button type="button" data-bs-target="#heroBgCarousel" data-bs-slide-to="3" aria-label="Slide 4"></button>
                <button type="button" data-bs-target="#heroBgCarousel" data-bs-slide-to="4" aria-label="Slide 5"></button>
                <button type="button" data-bs-target="#heroBgCarousel" data-bs-slide-to="5" aria-label="Slide 6"></button>
                <button type="button" data-bs-target="#heroBgCarousel" data-bs-slide-to="6" aria-label="Slide 7"></button>
                <button type="button" data-bs-target="#heroBgCarousel" data-bs-slide-to="7" aria-label="Slide 8"></button>
            </div>

            <div class="carousel-inner">
                <!-- SLIDE 1: BUKIT SEPANCONG -->
                <div class="carousel-item active">
                    <div class="hero-slide-item">
                        <div class="hero-bg-blur" style="background-image: url('<?= base_url('assets/images/bukit_sepancong.jpg'); ?>');"></div>
                        <img src="<?= base_url('assets/images/bukit_sepancong.jpg'); ?>" class="hero-img-full" alt="Bukit Sepancong">
                        <div class="hero-slide-overlay">
                            <div class="hero-banner-caption">
                                <div class="hero-subtitle-tag mb-1">Selamat Datang di</div>
                                <h1 class="hero-title-main">PESONA BENGKAYANG</h1>
                                <div class="hero-title-sub"><i class="fas fa-mountain me-2"></i>Bukit Sepancong - Lautan Awan</div>
                                <p class="hero-desc-text">
                                    Nikmati panorama pemandangan lautan awan yang memukau dan pesona matahari terbit spektakuler dari atas ketinggian bukit Bengkayang.
                                </p>
                                <button onclick="tampilkanWisata('Pegunungan')" class="btn btn-hero-action">
                                    Jelajahi Sekarang <i class="fas fa-arrow-right ms-2"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- SLIDE 2: PULAU RANDAYAN -->
                <div class="carousel-item">
                    <div class="hero-slide-item">
                        <div class="hero-bg-blur" style="background-image: url('<?= base_url('assets/images/Pulau_Randayan.jpg'); ?>');"></div>
                        <img src="<?= base_url('assets/images/Pulau_Randayan.jpg'); ?>" class="hero-img-full" alt="Pulau Randayan">
                        <div class="hero-slide-overlay">
                            <div class="hero-banner-caption">
                                <div class="hero-subtitle-tag mb-1">Surga Tropis Eksotis</div>
                                <h1 class="hero-title-main">PULAU RANDAYAN</h1>
                                <div class="hero-title-sub"><i class="fas fa-umbrella-beach me-2"></i>Resort Pantai & Ayunan Laut</div>
                                <p class="hero-desc-text">
                                    Nikmati suasana pantai tropis yang tenang dengan ayunan tepi laut, pepohonan kelapa, dan air laut biru jernih yang menenangkan.
                                </p>
                                <button onclick="tampilkanWisata('Pulau')" class="btn btn-hero-action">
                                    Lihat Pulau Randayan <i class="fas fa-arrow-right ms-2"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- SLIDE 3: RIAM AMPANG -->
                <div class="carousel-item">
                    <div class="hero-slide-item">
                        <div class="hero-bg-blur" style="background-image: url('<?= base_url('assets/images/foto_riam_ampang (2).jpg'); ?>');"></div>
                        <img src="<?= base_url('assets/images/foto_riam_ampang (2).jpg'); ?>" class="hero-img-full" alt="Riam Ampang">
                        <div class="hero-slide-overlay">
                            <div class="hero-banner-caption">
                                <div class="hero-subtitle-tag mb-1">Jelajahi Keindahan Alam</div>
                                <h1 class="hero-title-main">RIAM AMPANG</h1>
                                <div class="hero-title-sub"><i class="fas fa-water me-2"></i>Air Terjun Alami & Kesegaran Hutan</div>
                                <p class="hero-desc-text">
                                    Rasakan kesegaran gemericik air terjun yang jernih berpadu dengan suasana asri rindangnya pepohonan hutan tropis Kabupaten Bengkayang.
                                </p>
                                <button onclick="tampilkanWisata('Air Terjun')" class="btn btn-hero-action">
                                    Lihat Air Terjun <i class="fas fa-arrow-right ms-2"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- SLIDE 4: GUNUNG BAWANG -->
                <div class="carousel-item">
                    <div class="hero-slide-item">
                        <div class="hero-bg-blur" style="background-image: url('<?= base_url('assets/images/gunung_bawang (3).jpg'); ?>');"></div>
                        <img src="<?= base_url('assets/images/gunung_bawang (3).jpg'); ?>" class="hero-img-full" alt="Gunung Bawang">
                        <div class="hero-slide-overlay">
                            <div class="hero-banner-caption">
                                <div class="hero-subtitle-tag mb-1">Petualangan Seru</div>
                                <h1 class="hero-title-main">GUNUNG BAWANG</h1>
                                <div class="hero-title-sub"><i class="fas fa-campground me-2"></i>Puncak Megah Bumi Sebalo</div>
                                <p class="hero-desc-text">
                                    Tantang adrenalin Anda menelusuri jalur pendakian Gunung Bawang dan saksikan pemandangan samudra awan indah di puncak.
                                </p>
                                <button onclick="tampilkanWisata('Pegunungan')" class="btn btn-hero-action">
                                    Info Pendakian <i class="fas fa-arrow-right ms-2"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- SLIDE 5: GAWAI ADAT NYOBENG -->
                <div class="carousel-item">
                    <div class="hero-slide-item">
                        <div class="hero-bg-blur" style="background-image: url('<?= base_url('assets/images/gawai_adat_nyobeng.jpg'); ?>');"></div>
                        <img src="<?= base_url('assets/images/gawai_adat_nyobeng.jpg'); ?>" class="hero-img-full" alt="Gawai Adat Nyobeng">
                        <div class="hero-slide-overlay">
                            <div class="hero-banner-caption">
                                <div class="hero-subtitle-tag mb-1">Kearifan Lokal</div>
                                <h1 class="hero-title-main">GAWAI ADAT NYOBENG</h1>
                                <div class="hero-title-sub"><i class="fas fa-landmark me-2"></i>Tradisi & Budaya Dayak Bidayuh</div>
                                <p class="hero-desc-text">
                                    Saksikan kehangatan festival budaya tradisional khas suku Dayak Bidayuh di Sebujit sebagai wujud rasa syukur dan penghormatan leluhur.
                                </p>
                                <button onclick="tampilkanWisata('Budaya')" class="btn btn-hero-action">
                                    Jelajahi Budaya <i class="fas fa-arrow-right ms-2"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- SLIDE 6: PULAU LEMUKUTAN -->
                <div class="carousel-item">
                    <div class="hero-slide-item">
                        <div class="hero-bg-blur" style="background-image: url('<?= base_url('assets/images/pulau lemukutan.jpg'); ?>');"></div>
                        <img src="<?= base_url('assets/images/pulau lemukutan.jpg'); ?>" class="hero-img-full" alt="Pulau Lemukutan">
                        <div class="hero-slide-overlay">
                            <div class="hero-banner-caption">
                                <div class="hero-subtitle-tag mb-1">Wisata Bahari</div>
                                <h1 class="hero-title-main">PULAU LEMUKUTAN</h1>
                                <div class="hero-title-sub"><i class="fas fa-umbrella-beach me-2"></i>Surga Bahari & Terumbu Karang</div>
                                <p class="hero-desc-text">
                                    Nikmati pesona pantai berpasir putih, laut biru yang jernih, serta keindahan pemandangan bawah laut terumbu karang eksotis.
                                </p>
                                <button onclick="tampilkanWisata('Pulau')" class="btn btn-hero-action">
                                    Lihat Pulau Lemukutan <i class="fas fa-arrow-right ms-2"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- SLIDE 7: RIAM BERAWANT -->
                <div class="carousel-item">
                    <div class="hero-slide-item">
                        <div class="hero-bg-blur" style="background-image: url('<?= base_url('assets/images/riam_berawant.jpg'); ?>');"></div>
                        <img src="<?= base_url('assets/images/riam_berawant.jpg'); ?>" class="hero-img-full" alt="Riam Berawant">
                        <div class="hero-slide-overlay">
                            <div class="hero-banner-caption">
                                <div class="hero-subtitle-tag mb-1">Pesona Air Terjun</div>
                                <h1 class="hero-title-main">RIAM BERAWANT</h1>
                                <div class="hero-title-sub"><i class="fas fa-water me-2"></i>Keindahan Curug & Rimba Tropis</div>
                                <p class="hero-desc-text">
                                    Kagumi megahnya aliran air terjun Riam Berawant yang dikelilingi tebing alami dan sejuknya pepohonan hutan hujan Kalimantan.
                                </p>
                                <button onclick="tampilkanWisata('Air Terjun')" class="btn btn-hero-action">
                                    Lihat Riam Berawant <i class="fas fa-arrow-right ms-2"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- SLIDE 8: KAMPUNG ADAT BUNG KAPUAK -->
                <div class="carousel-item">
                    <div class="hero-slide-item">
                        <div class="hero-bg-blur" style="background-image: url('<?= base_url('assets/images/Bung_Kapuak.jpg'); ?>');"></div>
                        <img src="<?= base_url('assets/images/Bung_Kapuak.jpg'); ?>" class="hero-img-full" alt="Kampung Adat Bung Kapuak">
                        <div class="hero-slide-overlay">
                            <div class="hero-banner-caption">
                                <div class="hero-subtitle-tag mb-1">Warisan Sejarah & Adat</div>
                                <h1 class="hero-title-main">KAMPUNG ADAT BUNG KAPUAK</h1>
                                <div class="hero-title-sub"><i class="fas fa-landmark me-2"></i>Rumah Adat Baluk Dayak</div>
                                <p class="hero-desc-text">
                                    Telusuri keunikan arsitektur sakral Rumah Adat Baluk bertiang tinggi dan kearifan tradisi masyarakat adat di Kabupaten Bengkayang.
                                </p>
                                <button onclick="tampilkanWisata('Budaya')" class="btn btn-hero-action">
                                    Jelajahi Bung Kapuak <i class="fas fa-arrow-right ms-2"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <button class="carousel-control-prev" type="button" data-bs-target="#heroBgCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Sebelumnya</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#heroBgCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Selanjutnya</span>
            </button>
        </div>
    </div>

    <div class="container my-5">
        <!-- LOAD KOMPONEN BACKGROUND ALAM INTERAKTIF -->
        <?php $this->load->view('background_alam_view'); ?>

        <!-- KONTEN UTAMA HOME MENGGUNAKAN BACKGROUND INTERAKTIF -->
        <div class="bengkayang-bg-wrapper mb-5" id="section-utama">
            <div class="row justify-content-center align-items-center bg-foreground-content">
                <div class="col-lg-5 text-center mb-4 mb-lg-0">
                    <div class="home-glass-card" onclick="event.stopPropagation()">
                        <?php $this->load->view('maskot_engang_view'); ?>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="home-glass-card" onclick="event.stopPropagation()">
                        <?php $this->load->view('menu_wisata_view'); ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- HALAMAN PILIHAN 4 KATEGORI WISATA -->
        <div id="container-pilih-kategori" style="display: none;" class="py-3">
            <div class="bengkayang-bg-wrapper">
                <div class="row justify-content-center bg-foreground-content">
                    <div class="col-lg-10">
                        <div class="card border-0 shadow-lg rounded-4 overflow-hidden bg-white bg-opacity-95" onclick="event.stopPropagation()">
                            <div class="card-header bg-success text-white p-4 border-0 d-flex justify-content-between align-items-center flex-wrap gap-2">
                                <div>
                                    <span class="badge bg-warning text-dark px-3 py-1 rounded-pill fw-bold mb-2" style="font-size: 0.75rem;">
                                        🗺️ Direktori Pariwisata Bumi Sebalo
                                    </span>
                                    <h3 class="fw-bold mb-0">Pilih Kategori Destinasi Wisata</h3>
                                </div>
                                <button onclick="resetTampilan()" class="btn btn-outline-light btn-sm rounded-pill px-3 fw-semibold">
                                    <i class="fas fa-arrow-left me-1"></i> Kembali ke Beranda
                                </button>
                            </div>

                            <div class="card-body p-4 p-md-5">
                                <p class="text-muted text-center mb-4">
                                    Silakan pilih salah satu dari <strong>4 kategori destinasi wisata</strong> Kabupaten Bengkayang di bawah ini:
                                </p>

                                <div class="row g-4">
                                    <!-- Pilihan 1: Wisata Pulau -->
                                    <div class="col-md-6">
                                        <div onclick="tampilkanWisata('Pulau')" class="card h-100 kategori-pilihan-card p-4 bg-white shadow-sm">
                                            <div class="d-flex align-items-center gap-3 mb-3">
                                                <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 55px; height: 55px; font-size: 1.6rem;">🌴</div>
                                                <div>
                                                    <h4 class="fw-bold text-dark mb-1">Wisata Pulau</h4>
                                                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill">2 Destinasi Bahari</span>
                                                </div>
                                            </div>
                                            <p class="text-muted small mb-3">Eksotisme bahari Pulau Lemukutan & Pulau Randayan dengan air laut jernih dan pasir putih.</p>
                                            <div class="mt-auto text-success fw-bold small">
                                                Lihat Destinasi <i class="fas fa-arrow-right ms-1"></i>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Pilihan 2: Air Terjun (Riam) -->
                                    <div class="col-md-6">
                                        <div onclick="tampilkanWisata('Air Terjun')" class="card h-100 kategori-pilihan-card p-4 bg-white shadow-sm">
                                            <div class="d-flex align-items-center gap-3 mb-3">
                                                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 55px; height: 55px; font-size: 1.6rem;">💧</div>
                                                <div>
                                                    <h4 class="fw-bold text-dark mb-1">Air Terjun (Riam)</h4>
                                                    <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill">2 Destinasi Alam</span>
                                                </div>
                                            </div>
                                            <p class="text-muted small mb-3">Kesegaran air jernih Riam Berawant & Riam Ampang di tengah rimba tropis yang asri.</p>
                                            <div class="mt-auto text-primary fw-bold small">
                                                Lihat Destinasi <i class="fas fa-arrow-right ms-1"></i>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Pilihan 3: Pegunungan & Dataran Tinggi -->
                                    <div class="col-md-6">
                                        <div onclick="tampilkanWisata('Pegunungan')" class="card h-100 kategori-pilihan-card p-4 bg-white shadow-sm">
                                            <div class="d-flex align-items-center gap-3 mb-3">
                                                <div class="bg-warning text-dark rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 55px; height: 55px; font-size: 1.6rem;">⛰️</div>
                                                <div>
                                                    <h4 class="fw-bold text-dark mb-1">Pegunungan & Dataran Tinggi</h4>
                                                    <span class="badge bg-warning bg-opacity-25 text-dark rounded-pill">2 Destinasi Pendakian</span>
                                                </div>
                                            </div>
                                            <p class="text-muted small mb-3">Panorama negeri di atas awan Bukit Sepancong & puncak megah Gunung Bawang.</p>
                                            <div class="mt-auto text-warning fw-bold small" style="color: #b45309 !important;">
                                                Lihat Destinasi <i class="fas fa-arrow-right ms-1"></i>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Pilihan 4: Budaya & Tradisi -->
                                    <div class="col-md-6">
                                        <div onclick="tampilkanWisata('Budaya')" class="card h-100 kategori-pilihan-card p-4 bg-white shadow-sm">
                                            <div class="d-flex align-items-center gap-3 mb-3">
                                                <div class="bg-danger text-white rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 55px; height: 55px; font-size: 1.6rem;">🎭</div>
                                                <div>
                                                    <h4 class="fw-bold text-dark mb-1">Budaya & Tradisi</h4>
                                                    <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill">2 Destinasi Adat</span>
                                                </div>
                                            </div>
                                            <p class="text-muted small mb-3">Situs sakral, Gawai Adat Nyobeng & Kampung Adat Bung Kapuak warisan leluhur Dayak.</p>
                                            <div class="mt-auto text-danger fw-bold small">
                                                Lihat Destinasi <i class="fas fa-arrow-right ms-1"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 1. SEKILAS INFORMASI KABUPATEN BENGKAYANG -->
        <div id="container-sekilas-info">
            <?php $this->load->view('sekilas_info_view'); ?>
        </div>

        <!-- 2. SIMULASI ADVENTURE & TEBAK GAMBAR -->
        <?php $this->load->view('simulasi_wisata_view'); ?>

        <!-- 3. AREA TAMPILAN DESTINASI, MODAL DETAIL & ULASAN -->
        <?php $this->load->view('destinasi_view'); ?>

        <!-- 4. PARSIAL KUIS WISATA -->
        <div id="container-kuis" style="display: none;" class="py-3">
            <?php $this->load->view('kuis_view'); ?>
        </div>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- SCRIPT NAVIGASI UTAMA & SUARA GLOBAL -->
    <script>
        let synth = window.speechSynthesis;
        let currentUtterance = null;

        function dapatkanSuaraPemanduWanita() {
            if (!synth) return null;
            let voices = synth.getVoices();
            if (voices.length === 0) return null;

            let suaraWanita = voices.find(v => v.lang.includes('id') && (
                v.name.includes('Google') || 
                v.name.includes('Gadis') || 
                v.name.includes('Natural') || 
                v.name.includes('Female')
            ));

            if (!suaraWanita) {
                suaraWanita = voices.find(v => v.lang.includes('id') || v.lang.includes('ID'));
            }
            return suaraWanita;
        }

        if (synth && typeof synth.addEventListener === 'function') {
            synth.addEventListener('voiceschanged', function() {
                dapatkanSuaraPemanduWanita();
            });
        }

        function jalankanHeroSliderOtomatis() {
            let heroCarouselEl = document.getElementById('heroBgCarousel');
            if (heroCarouselEl && typeof bootstrap !== 'undefined') {
                let heroCarousel = bootstrap.Carousel.getOrCreateInstance(heroCarouselEl, {
                    interval: 3500,
                    ride: 'carousel',
                    pause: false,
                    wrap: true,
                    touch: true
                });
                heroCarousel.cycle();
            }
        }

        document.addEventListener('DOMContentLoaded', jalankanHeroSliderOtomatis);

        window.addEventListener('load', function() {
            if ('scrollRestoration' in history) {
                history.scrollRestoration = 'manual';
            }
            window.scrollTo(0, 0);

            jalankanHeroSliderOtomatis();

            setTimeout(function() {
                let splash = document.getElementById('splash-screen');
                if(splash) {
                    splash.style.opacity = '0';
                    splash.style.visibility = 'hidden';
                }
            }, 1200);
        });

        function sembunyikanSemuaContainer() {
            hentikanSuaraEngang();
            if (typeof hentikanTimerKuis === 'function') hentikanTimerKuis();
            if (typeof tutupNotifKuis === 'function') tutupNotifKuis();

            // Sembunyikan banner atas saat membuka Kuis, Simulasi, Kategori, maupun Destinasi
            let heroBanner = document.getElementById('hero-banner-wrapper');
            if (heroBanner) heroBanner.style.display = 'none';

            document.getElementById('section-utama').style.display = 'none';
            document.getElementById('container-sekilas-info').style.display = 'none';
            document.getElementById('container-pilih-kategori').style.display = 'none';
            document.getElementById('container-destinasi').style.display = 'none';
            document.getElementById('container-kuis').style.display = 'none';

            let containerSimulasi = document.getElementById('container-simulasi');
            if(containerSimulasi) containerSimulasi.style.display = 'none';
        }

        function resetTampilan() {
            sembunyikanSemuaContainer();
            // Tampilkan kembali banner atas khusus di Beranda Utama
            let heroBanner = document.getElementById('hero-banner-wrapper');
            if (heroBanner) heroBanner.style.display = 'block';

            document.getElementById('section-utama').style.display = 'block';
            document.getElementById('container-sekilas-info').style.display = 'block';
            jalankanHeroSliderOtomatis();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        // Membuka halaman khusus pilihan 4 kategori wisata (tanpa banner atas)
        function bukaPilihanKategoriWisata() {
            sembunyikanSemuaContainer();
            document.getElementById('container-pilih-kategori').style.display = 'block';
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function bukaSimulasi() {
            sembunyikanSemuaContainer();
            let containerSimulasi = document.getElementById('container-simulasi');
            if(containerSimulasi) {
                containerSimulasi.style.display = 'block';
                if (typeof ulangAdventureSimulasi === 'function') {
                    ulangAdventureSimulasi();
                }
            }
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function bukaKuis() {
            sembunyikanSemuaContainer();
            document.getElementById('container-kuis').style.display = 'block';
            if (typeof mulaiUlangKuis === 'function') {
                mulaiUlangKuis();
            }
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function hentikanSuaraEngang() {
            if(synth && synth.speaking) {
                synth.cancel();
            }
            let img1 = document.getElementById('maskot-pemandu-img');
            let img2 = document.getElementById('maskot-beranda-img');
            let img3 = document.getElementById('maskot-modal-img');
            if(img1) img1.classList.remove('maskot-animasi-aktif');
            if(img2) img2.classList.remove('maskot-animasi-aktif');
            if(img3) img3.classList.remove('maskot-animasi-aktif');
        }
    </script>
</body>
</html>