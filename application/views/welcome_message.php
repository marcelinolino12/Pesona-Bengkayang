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
<style id="mobile-responsive-override">
/* Hanya aktif di layar HP & Tablet (<= 768px), tampilan Laptop/Desktop 100% tidak berubah */
@media only screen and (max-width: 768px) {
  html, body {
    width: 100% !important;
    max-width: 100vw !important;
    overflow-x: hidden !important;
    font-size: 14px !important;
  }
  /* Mencegah semua elemen & pembungkus meluber keluar layar HP */
  *, *::before, *::after {
    box-sizing: border-box !important;
  }
  header, nav, section, footer, main, aside, .container, .wrapper, .content, div {
    max-width: 100% !important;
  }
  img, video, iframe, canvas, svg, table {
    max-width: 100% !important;
    height: auto !important;
  }
  /* Merapikan Navbar / Menu Atas agar tombol tidak bertumpuk berantakan */
  nav, .navbar, header .menu, .nav-links, .menu-container {
    display: flex !important;
    flex-wrap: wrap !important;
    justify-content: center !important;
    align-items: center !important;
    gap: 8px !important;
    padding: 10px 8px !important;
    height: auto !important;
  }
  nav a, nav button, .navbar a, .navbar button, .nav-btn, .menu-btn {
    font-size: 13px !important;
    padding: 8px 12px !important;
    margin: 2px !important;
    width: auto !important;
  }
  /* Menyesuaikan Hero Banner Utama agar proporsional di HP */
  #hero-banner-wrapper, .hero, .hero-section, .banner {
    min-height: 240px !important;
    height: auto !important;
    padding: 24px 16px !important;
    text-align: center !important;
  }
  h1, .hero h1, .hero-title {
    font-size: 1.65rem !important;
    line-height: 1.3 !important;
    margin-bottom: 10px !important;
  }
  h2, .section-title {
    font-size: 1.35rem !important;
    line-height: 1.35 !important;
  }
  h3 {
    font-size: 1.15rem !important;
  }
  p, li, span, label {
    font-size: 0.95rem !important;
    line-height: 1.5 !important;
  }
  /* Mengubah layout kartu wisata, grid, & kolom menjadi 1 kolom rapi ke bawah */
  .row, .grid, .cards, .card-grid, .destinasi-grid, .menu-grid, .info-grid, .flex-container {
    display: flex !important;
    flex-direction: column !important;
    align-items: stretch !important;
    gap: 16px !important;
    padding-left: 12px !important;
    padding-right: 12px !important;
    margin-left: 0 !important;
    margin-right: 0 !important;
  }
  .card, .destinasi-card, .wisata-card, .box, .col, [class*="col-"] {
    width: 100% !important;
    min-width: 100% !important;
    max-width: 100% !important;
    margin: 0 0 14px 0 !important;
  }
  /* Merapikan tampilan Kuis & Simulasi Game Interaktif di HP */
  .quiz-container, .game-container, .simulasi-container, #quiz-box, #game-box {
    width: 95% !important;
    padding: 16px 12px !important;
    margin: 10px auto !important;
  }
  .option-btn, .quiz-option, .btn-pilihan {
    width: 100% !important;
    text-align: left !important;
    padding: 12px !important;
    font-size: 14px !important;
    margin-bottom: 8px !important;
  }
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

</body>
</html>
