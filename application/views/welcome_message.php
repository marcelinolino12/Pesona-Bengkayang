<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?><!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<title>Welcome to CodeIgniter</title>

	<style type="text/css">

	::selection { background-color: #E13300; color: white; }
	::-moz-selection { background-color: #E13300; color: white; }

	body {
		background-color: #fff;
		margin: 40px;
		font: 13px/20px normal Helvetica, Arial, sans-serif;
		color: #4F5155;
	}

	a {
		color: #003399;
		background-color: transparent;
		font-weight: normal;
		text-decoration: none;
	}

	a:hover {
		color: #97310e;
	}

	h1 {
		color: #444;
		background-color: transparent;
		border-bottom: 1px solid #D0D0D0;
		font-size: 19px;
		font-weight: normal;
		margin: 0 0 14px 0;
		padding: 14px 15px 10px 15px;
	}

	code {
		font-family: Consolas, Monaco, Courier New, Courier, monospace;
		font-size: 12px;
		background-color: #f9f9f9;
		border: 1px solid #D0D0D0;
		color: #002166;
		display: block;
		margin: 14px 0 14px 0;
		padding: 12px 10px 12px 10px;
	}

	#body {
		margin: 0 15px 0 15px;
		min-height: 96px;
	}

	p {
		margin: 0 0 10px;
		padding:0;
	}

	p.footer {
		text-align: right;
		font-size: 11px;
		border-top: 1px solid #D0D0D0;
		line-height: 32px;
		padding: 0 10px 0 10px;
		margin: 20px 0 0 0;
	}

	#container {
		margin: 10px;
		border: 1px solid #D0D0D0;
		box-shadow: 0 0 8px #D0D0D0;
	}
	</style>
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style id="mobile-responsive-override">
/* Hanya aktif di layar HP (<= 768px). Tidak mengubah properti display section/halaman SPA */
@media only screen and (max-width: 768px) {
  html, body {
    max-width: 100vw !important;
    overflow-x: hidden !important;
  }
  /* Mencegah teks keluar dari kolom tanpa memotong kata di tengah huruf */
  * {
    box-sizing: border-box;
    word-break: normal !important;
    overflow-wrap: break-word !important;
  }
  /* Susun kartu karakter & kategori menjadi 1 kolom agar tulisan lega di dalam kotak */
  .character-grid, .role-grid, .karakter-grid, .destinasi-grid, .kategori-grid,
  [style*="grid-template-columns"] {
    grid-template-columns: 1fr !important;
  }
  /* Kotak Pemandu Petualangan (Si Enggang) menumpuk atas-bawah agar teks tidak terpotong ke kanan */
  .mascot-flex-mobile {
    flex-direction: column !important;
    align-items: center !important;
    text-align: center !important;
  }
  .mascot-flex-mobile > div {
    width: 100% !important;
    max-width: 100% !important;
  }
  /* Tombol bulat (Keluar Kuis & Tulis Ulasan) turun baris jika sempit agar tidak terpotong di tepi kanan */
  .wrap-header-mobile {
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
      // 1. Rapikan balon hitam 'Tips: Klik matahari...' agar di paling bawah wadah dan tidak menimpa tombol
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
      // 3. Rapikan baris header Kuis & Ulasan agar tombol tidak terpotong di kanan
      if (el.textContent && (el.textContent.indexOf('Keluar Kuis') !== -1 || el.textContent.indexOf('Tulis Ulasan') !== -1)) {
        var rowBox = el.closest('[style*="display: flex"], [style*="display:flex"]');
        if (rowBox) rowBox.classList.add('wrap-header-mobile');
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

<div id="container">
	<h1>Welcome to CodeIgniter!</h1>

	<div id="body">
		<p>The page you are looking at is being generated dynamically by CodeIgniter.</p>

		<p>If you would like to edit this page you'll find it located at:</p>
		<code>application/views/welcome_message.php</code>

		<p>The corresponding controller for this page is found at:</p>
		<code>application/controllers/Welcome.php</code>

		<p>If you are exploring CodeIgniter for the very first time, you should start by reading the <a href="userguide3/">User Guide</a>.</p>
	</div>

	<p class="footer">Page rendered in <strong>{elapsed_time}</strong> seconds. <?php echo  (ENVIRONMENT === 'development') ?  'CodeIgniter Version <strong>' . CI_VERSION . '</strong>' : '' ?></p>
</div>

</body>
</html>
