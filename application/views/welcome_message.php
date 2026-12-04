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
<meta name="viewport" content="width=device-width, initial-scale=1.0">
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
    word-break: normal !important;
    overflow-wrap: break-word !important;
  }
  /* Jangan ubah properti display pada section/halaman utama agar navigasi antar menu tetap normal */
  body > div, main, .container, .wrapper, .main-content, .page-container {
    width: 100% !important;
    max-width: 100% !important;
    margin-left: 0 !important;
    margin-right: 0 !important;
    padding-left: 10px !important;
    padding-right: 10px !important;
  }
  /* Susun kartu karakter & kartu kategori menjadi 1 kolom penuh agar teks lega dan tidak terpotong per huruf */
  .character-grid, .role-grid, .karakter-grid, .destinasi-grid, .kategori-grid,
  div[style*="grid-template-columns"] {
    grid-template-columns: 1fr !important;
    gap: 12px !important;
  }
  /* Rapikan kotak Pemandu Petualangan (Maskot Enggang) */
  .mascot-box, .guide-box, .dialog-box, .speech-bubble {
    width: 100% !important;
    max-width: 100% !important;
  }
  /* Rapikan area rating & tombol ulasan/kuis */
  .rating-box, .review-header, .ulasan-header, .quiz-header-stats {
    flex-wrap: wrap !important;
    justify-content: center !important;
    gap: 10px !important;
  }
  button, .btn, a[class*="btn"] {
    max-width: 100% !important;
    white-space: normal !important;
    height: auto !important;
  }
  h1 { font-size: 1.35rem !important; line-height: 1.3 !important; }
  h2 { font-size: 1.15rem !important; line-height: 1.3 !important; }
  h3 { font-size: 1.05rem !important; }
}
</style>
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

<script id="mobile-tips-fix">
(function() {
  function rapikanTipsHP() {
    if (window.innerWidth > 768) return; // Laptop/Desktop 100% tidak diubah
    document.querySelectorAll('div, p, span').forEach(function(el) {
      if (el.children.length <= 2 && el.textContent && el.textContent.indexOf('Tips: Klik matahari') !== -1) {
        el.style.setProperty('position', 'relative', 'important');
        el.style.setProperty('bottom', 'auto', 'important');
        el.style.setProperty('top', 'auto', 'important');
        el.style.setProperty('left', 'auto', 'important');
        el.style.setProperty('right', 'auto', 'important');
        el.style.setProperty('transform', 'none', 'important');
        el.style.setProperty('display', 'block', 'important');
        el.style.setProperty('width', '92%', 'important');
        el.style.setProperty('max-width', '92%', 'important');
        el.style.setProperty('margin', '16px auto 6px auto', 'important');
        el.style.setProperty('padding', '10px 14px', 'important');
        el.style.setProperty('font-size', '12px', 'important');
        el.style.setProperty('line-height', '1.4', 'important');
        el.style.setProperty('text-align', 'center', 'important');
        el.style.setProperty('z-index', '5', 'important');
        if (el.parentElement) {
          el.parentElement.appendChild(el);
          el.parentElement.style.setProperty('height', 'auto', 'important');
          el.parentElement.style.setProperty('padding-bottom', '16px', 'important');
        }
      }
    });
  }
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', rapikanTipsHP);
  } else {
    rapikanTipsHP();
  }
  window.addEventListener('resize', rapikanTipsHP);
})();
</script>
</body>
</html>
