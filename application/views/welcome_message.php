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
