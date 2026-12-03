<style>
    .menu-card-item {
        border-radius: 16px;
        transition: all 0.25s ease;
        cursor: pointer;
    }

    .menu-card-item:hover {
        transform: translateX(5px);
        box-shadow: 0 6px 18px rgba(25, 135, 84, 0.14) !important;
    }

    .destinasi-card {
        border: 1px solid rgba(25, 135, 84, 0.15);
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }
    .destinasi-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 28px rgba(25, 135, 84, 0.18) !important;
    }

    .destinasi-img-container {
        position: relative;
        overflow: hidden;
    }

    .overlay-zoom-hint {
        position: absolute;
        bottom: 10px;
        right: 12px;
        background: rgba(0, 0, 0, 0.72);
        color: #ffffff;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        z-index: 3;
        backdrop-filter: blur(4px);
    }

    .location-link:hover {
        text-decoration: underline;
    }
</style>

<!-- PANEL MENU WISATA, KUIS & SIMULASI -->
<div class="main-panel-card p-3 p-md-4">
    <div class="text-center mb-4">
        <h2 class="fw-bold text-success mb-1">BUMI SEBALO</h2>
        <p class="text-muted small mb-3">Pusat Informasi & Direktori Pariwisata Kabupaten Bengkayang</p>
        <span class="badge bg-success bg-opacity-10 text-success px-3 py-1 rounded-pill fw-semibold" style="font-size: 0.75rem;">
            <i class="fas fa-leaf me-1"></i> Jelajah Wisata Interaktif
        </span>
    </div>

    <div class="d-grid gap-3">
        <!-- Menu 1: Destinasi Wisata (Membuka Halaman 4 Pilihan Kategori seperti Kuis) -->
        <div onclick="bukaPilihanKategoriWisata()" class="menu-card-item p-3 bg-white shadow-sm d-flex align-items-center justify-content-between border border-success border-opacity-25">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 45px; height: 45px; font-size: 1.2rem;">🗺️</div>
                <div>
                    <h5 class="fw-bold text-dark mb-0">Destinasi Wisata Bengkayang</h5>
                    <small class="text-muted">Jelajahi 4 kategori: Wisata Pulau, Air Terjun, Pegunungan & Budaya</small>
                </div>
            </div>
            <i class="fas fa-chevron-right text-success"></i>
        </div>

        <!-- Menu 2: Kuis Wisata -->
        <div onclick="bukaKuis()" class="menu-card-item p-3 bg-light shadow-sm d-flex align-items-center justify-content-between border border-warning">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-warning text-dark rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 45px; height: 45px; font-size: 1.2rem;">🧠</div>
                <div>
                    <h5 class="fw-bold text-dark mb-0">Kuis Wisata (10 Soal)</h5>
                    <small class="text-muted">Uji wawasan seputar Kabupaten Bengkayang</small>
                </div>
            </div>
            <i class="fas fa-chevron-right text-dark"></i>
        </div>

        <!-- Menu 3: Simulasi game interaktif -->
        <div onclick="bukaSimulasi()" class="menu-card-item p-3 bg-success bg-opacity-10 shadow-sm d-flex align-items-center justify-content-between border border-success">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 45px; height: 45px; font-size: 1.2rem;">🎮</div>
                <div>
                    <h5 class="fw-bold text-success mb-0">Simulasi game interaktif</h5>
                    <small class="text-muted">Game interaktif merawat 4 destinasi wisata bersama Si Engang</small>
                </div>
            </div>
            <i class="fas fa-chevron-right text-success"></i>
        </div>
    </div>
</div>

<!-- DATA DESTINASI & FUNGSI RENDER CAROUSEL SLIDE -->
<script>
    const dataDestinasi = {
        'Pulau': [
            {
                ratingKey: 'lemukutan',
                nama: 'Pulau Lemukutan',
                gambar: [
                    '<?= base_url("assets/images/pulau lemukutan.jpg"); ?>',
                    '<?= base_url("assets/images/pulau lemukutan (2).jpg"); ?>',
                    '<?= base_url("assets/images/pulau lemukutan (3).jpg"); ?>'
                ],
                deskripsi: 'Pulau Lemukutan adalah surga bahari di Kabupaten Bengkayang yang terkenal dengan keindahan terumbu karang dan air laut jernih.',
                lokasi: 'Kecamatan Sungai Raya Kepulauan, Kabupaten Bengkayang',
                tiket: 'Kapal Reguler PP: Rp 50.000 - Rp 100.000 / orang.',
                rute: 'Dari Pontianak menuju pelabuhan Teluk Suak (sekitar 2,5 - 3 jam), lalu naik motor air/speedboat ± 45 menit.',
                tipeKunjungan: 'paket',
                aksesAtauPenyeberanganLabel: 'Penyeberangan',
                aksesAtauPenyeberanganTeks: 'Waktu penyeberangan reguler dari Pelabuhan Teluk Suak tersedia pagi pukul 08.00 - 10.00 WIB dan siang pukul 14.00 WIB.',
                paket: '• Paket Staycation Hemat (2D1N Non-AC): Mulai Rp 250.000 - Rp 350.000/orang (termasuk kapal PP, homestay, & makan 3x).<br>• Paket Staycation AC Pantai (2D1N): Mulai Rp 375.000 - Rp 500.000/orang.<br>• Paket Combined (3D2M Lemukutan + Randayan): Rp 600.000 - Rp 1.000.000/orang.<br>• Sewa Alat Snorkeling + Pelampung: Rp 40.000/orang.',
                fasilitas: 'Penginapan/homestay (Fan/AC), warung makan seafood, sewa alat snorkeling, gazebo pantai, fasilitas BBQ, dan toilet umum.'
            },
            {
                ratingKey: 'randayan',
                nama: 'Pulau Randayan',
                gambar: [
                    '<?= base_url("assets/images/Pulau_Randayan.jpg"); ?>',
                    '<?= base_url("assets/images/Pulau_Randayan (2).jpg"); ?>',
                    '<?= base_url("assets/images/Pulau_Randayan (3).jpg"); ?>'
                ],
                deskripsi: 'Pulau Randayan merupakan pulau eksotis dengan hamparan pasir putih bersih, spot ayunan laut kayu, dermaga panjang, serta Randayan Island Resort yang mewah.',
                lokasi: 'Kecamatan Sungai Raya Kepulauan, Kabupaten Bengkayang',
                tiket: 'Penyeberangan Speedboat PP: Rp 100.000 - Rp 150.000 / orang.',
                rute: 'Berangkat dari Pelabuhan Teluk Suak menggunakan speedboat cepat dengan waktu tempuh sekitar 30 menit.',
                tipeKunjungan: 'paket',
                aksesAtauPenyeberanganLabel: 'Penyeberangan',
                aksesAtauPenyeberanganTeks: 'Penyeberangan cepat via Teluk Suak menggunakan speedboat dengan durasi 30 menit perjalanan laut.',
                paket: '• Paket Villa Kayu (2D1N): Mulai Rp 1.350.000 - Rp 1.980.000/malam.<br>• Paket Sunrise Villa: Mulai Rp 1.700.000 - Rp 2.475.000/malam.<br>• Snorkeling + Foto Underwater: Rp 150.000/orang.<br>• Water Sport (Jetski/Banana Boat): Rp 150.000 - Rp 400.000.',
                fasilitas: 'Randayan Island Resort & Villa, spot ayunan kayu tepi pantai, wahana water sport, restoran pantai, dermaga kayu, dan spot diving/snorkeling.'
            }
        ],
        'Air Terjun': [
            {
                ratingKey: 'berawant',
                nama: 'Riam Berawant',
                gambar: [
                    '<?= base_url("assets/images/riam_berawant.jpg"); ?>',
                    '<?= base_url("assets/images/riam_berawant (2).jpg"); ?>',
                    '<?= base_url("assets/images/riam_berawant (3).jpg"); ?>'
                ],
                deskripsi: 'Riam Berawant adalah objek wisata air terjun yang menyuguhkan panorama alam pegunungan yang masih sangat asri dan alami.',
                lokasi: 'Kecamatan Dawar, Kabupaten Bengkayang',
                tiket: 'Tiket masuk mandiri Rp 5.000 per orang.',
                rute: 'Menggunakan kendaraan dari pusat Kabupaten Bengkayang menuju kawasan pedesaan kaki pegunungan.',
                tipeKunjungan: 'mandiri',
                aksesAtauPenyeberanganLabel: 'Akses Jalan',
                aksesAtauPenyeberanganTeks: 'Akses jalan dapat ditempuh menggunakan motor atau mobil hingga area parkir desa, dilanjutkan trekking ringan jalan setapak.',
                panduanAtauGuide: 'Pengunjung dapat datang sendiri secara mandiri (tiket Rp 5.000). Jasa guide lokal opsional Rp 50.000 per rombongan.',
                fasilitas: 'Area parkir kendaraan, pondok istirahat/gazebo, dan spot pemandian alam.'
            },
            {
                ratingKey: 'ampang',
                nama: 'Riam Ampang',
                gambar: [
                    '<?= base_url("assets/images/foto_riam_ampang.jpg"); ?>',
                    '<?= base_url("assets/images/foto_riam_ampang (2).jpg"); ?>',
                    '<?= base_url("assets/images/foto_riam_ampang (3).jpg"); ?>'
                ],
                deskripsi: 'Riam Ampang menawarkan aliran air terjun bertingkat dengan bebatuan alami yang besar di tengah hutan hijau yang menenangkan.',
                lokasi: 'Kecamatan Seluas, Kabupaten Bengkayang',
                tiket: 'Tiket masuk mandiri Rp 5.000 per orang.',
                rute: 'Perjalanan darat menuju Kecamatan Seluas, dilanjutkan akses jalan pedesaan.',
                tipeKunjungan: 'mandiri',
                aksesAtauPenyeberanganLabel: 'Akses Jalan',
                aksesAtauPenyeberanganTeks: 'Akses jalan sangat baik dan mulus, bisa dilalui mobil maupun sepeda motor langsung dekat lokasi.',
                panduanAtauGuide: 'Dapat dikunjungi secara mandiri dengan tiket Rp 5.000 per orang. Pemandu lokal opsional jika diperlukan.',
                fasilitas: 'Kawasan hutan alami, area swafoto, dan tempat ganti pakaian.'
            }
        ],
        'Pegunungan': [
            {
                ratingKey: 'sepancong',
                nama: 'Bukit Sepancong',
                gambar: [
                    '<?= base_url("assets/images/bukit_sepancong.jpg"); ?>',
                    '<?= base_url("assets/images/Bukit_Sepancong (2).jpg"); ?>',
                    '<?= base_url("assets/images/bukit_sepancong (3).jpg"); ?>'
                ],
                deskripsi: 'Bukit Sepancong terkenal sebagai destinasi "negeri di atas awan" dengan panorama matahari terbit yang memukau.',
                lokasi: 'Desa Cipta Karya, Kecamatan Sungai Betung, Kabupaten Bengkayang',
                tiket: 'Tiket masuk mandiri Rp 10.000 per orang.',
                rute: 'Dari kota Bengkayang menuju Desa Cipta Karya, dilanjutkan trekking mendaki bukit.',
                tipeKunjungan: 'mandiri',
                aksesAtauPenyeberanganLabel: 'Akses Jalan',
                aksesAtauPenyeberanganTeks: 'Motor dan mobil bisa sampai di kaki bukit Desa Cipta Karya. Selanjutnya dilanjutkan pendakian jalan setapak.',
                panduanAtauGuide: 'Pendakian mandiri cukup bayar tiket Rp 10.000. Tersedia guide lokal puncak dengan tarif Rp 75.000 - Rp 100.000.',
                fasilitas: 'Area camping ground, pos pantau sunrise, warung kopi lokal, dan toilet.'
            },
            {
                ratingKey: 'gunung_bawang',
                nama: 'Gunung Bawang',
                gambar: [
                    '<?= base_url("assets/images/gunung_bawang.jpg"); ?>',
                    '<?= base_url("assets/images/gunung_bawang (2).jpg"); ?>',
                    '<?= base_url("assets/images/gunung_bawang (3).jpg"); ?>'
                ],
                deskripsi: 'Gunung Bawang menawarkan pesona pegunungan megah dengan puncak berlapis empat serta keanekaragaman hayati pedalaman Kalimantan.',
                lokasi: 'Kecamatan Luhak, Kabupaten Bengkayang',
                tiket: 'Tiket masuk mandiri Rp 15.000 per orang.',
                rute: 'Dari kota Bengkayang menuju basecamp pendakian kaki Gunung Bawang, dilanjutkan trekking hutan tropis.',
                tipeKunjungan: 'mandiri',
                aksesAtauPenyeberanganLabel: 'Akses Jalan',
                aksesAtauPenyeberanganTeks: 'Akses kendaraan dapat mencapai basecamp awal pendakian, lalu dilanjutkan berjalan kaki mendaki.',
                panduanAtauGuide: 'Registrasi pos pendakian Rp 15.000. Sangat disarankan memakai guide lokal (Rp 100.000 - Rp 150.000 per rombongan).',
                fasilitas: 'Pos pendaftaran/basecamp, area perkemahan (camping ground), sumber air alami, dan spot foto puncak.'
            }
        ],
        'Budaya': [
            {
                ratingKey: 'nyobeng',
                nama: 'Gawai Adat Nyobeng',
                gambar: [
                    '<?= base_url("assets/images/gawai_adat_nyobeng.jpg"); ?>',
                    '<?= base_url("assets/images/gawai_adat_nyobeng (2).jpg"); ?>',
                    '<?= base_url("assets/images/gawai_adat_nyobeng (3).jpg"); ?>'
                ],
                deskripsi: 'Gawai Adat Nyobeng adalah ritual sakral suku Dayak Bidayuh sebagai wujud syukur atas hasil panen dan penghormatan pada leluhur.',
                lokasi: 'Desa Hli Buei, Kecamatan Siding, Kabupaten Bengkayang',
                tiket: 'Agenda Budaya Tahunan (Terbuka untuk Umum / Gratis).',
                rute: 'Perjalanan darat dari ibu kota kabupaten menuju Kecamatan Siding hingga rumah adat Desa Hli Buei.',
                tipeKunjungan: 'mandiri',
                aksesAtauPenyeberanganLabel: 'Akses Jalan',
                aksesAtauPenyeberanganTeks: 'Akses jalan darat lintas kecamatan dapat ditempuh menggunakan mobil maupun sepeda motor langsung ke lokasi.',
                panduanAtauGuide: 'Dapat dikunjungi secara gratis dan terbuka untuk umum. Tersedia pemandu adat desa jika ingin penjelasan ritual.',
                fasilitas: 'Balai adat (Babo), area pementasan seni budaya, dan pemandu wisata adat lokal.'
            },
            {
                ratingKey: 'bung_kapuak',
                nama: 'Kampung Adat Bung Kapuak (Bung Kapor)',
                gambar: [
                    '<?= base_url("assets/images/Bung_Kapuek(3).jpg"); ?>',
                    '<?= base_url("assets/images/Bung_Kapuak.jpg"); ?>',
                    '<?= base_url("assets/images/Bung_Kapuek(2).jpg"); ?>'
                ],
                deskripsi: 'Kampung Adat Bung Kapuak adalah pemukiman bersejarah dan pusat kebudayaan suku Dayak Bekati yang dihiasi dengan rumah adat bundar (Baluk) serta jembatan kayu tradisional yang dikelilingi alam asri.',
                lokasi: 'Desa Jagoi, Kecamatan Jagoi Babang, Kabupaten Bengkayang',
                tiket: 'Tiket masuk wisata adat Rp 10.000 per orang.',
                rute: 'Dari pusat Kabupaten Bengkayang berkendara menuju Kecamatan Jagoi Babang (sekitar 2 jam perjalanan darat).',
                tipeKunjungan: 'mandiri',
                aksesAtauPenyeberanganLabel: 'Akses Jalan',
                aksesAtauPenyeberanganTeks: 'Akses jalan darat sangat memadai dan beraspal mulus, mudah dijangkau oleh kendaraan roda dua maupun roda empat.',
                panduanAtauGuide: 'Dapat dikunjungi secara mandiri dengan tiket masuk Rp 10.000. Jasa pemandu adat lokal tersedia untuk menjelaskan nilai sejarah Bung Kapuak.',
                fasilitas: 'Rumah adat Baluk, jembatan papan kayu perbatasan, penginapan homestay tradisional, spot foto budaya, dan toilet.'
            }
        ]
    };

    function renderDaftarDestinasiCard(kategori) {
        let listContainer = document.getElementById('list-card-destinasi');
        if(!listContainer) return;
        
        listContainer.innerHTML = '';
        let data = dataDestinasi[kategori] || [];

        data.forEach((item, index) => {
            let ulasanList = getUlasanData(item.ratingKey);
            let totalUlasan = ulasanList.length;
            
            // Hitung rata-rata rating
            let rataRata = '0.0';
            if (totalUlasan > 0) {
                let totalBintang = ulasanList.reduce((acc, curr) => acc + curr.bintang, 0);
                rataRata = (totalBintang / totalUlasan).toFixed(1);
            }

            // Tampilan Bintang Rata-rata
            let htmlBintang = '';
            let nilaiInt = Math.round(parseFloat(rataRata));
            for (let i = 1; i <= 5; i++) {
                let warna = i <= nilaiInt ? 'text-warning' : 'text-muted';
                htmlBintang += `<i class="fas fa-star ${warna}"></i>`;
            }

            // Render Daftar Komentar & Foto + Tombol Hapus
            let htmlKomentarList = '';
            if (totalUlasan === 0) {
                htmlKomentarList = `<p class="text-muted small fst-italic mb-0">Belum ada ulasan. Jadilah yang pertama memberikan ulasan!</p>`;
            } else {
                ulasanList.forEach((u, uIndex) => {
                    let bintangUser = '';
                    for (let b = 1; b <= 5; b++) {
                        bintangUser += `<i class="fas fa-star ${b <= u.bintang ? 'text-warning' : 'text-muted'}" style="font-size:0.75rem;"></i>`;
                    }

                    let fotoHtml = u.foto ? `<div class="mt-2"><img src="${u.foto}" class="rounded-3 border" style="max-height: 120px; object-fit: cover;"></div>` : '';

                    htmlKomentarList += `
                        <div class="p-2 mb-2 bg-white rounded-3 border small">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <strong class="text-dark"><i class="fas fa-user-circle me-1 text-success"></i>${u.nama}</strong>
                                <div class="d-flex align-items-center gap-2">
                                    <div>${bintangUser} <span class="text-muted ms-1" style="font-size:0.7rem;">${u.tanggal}</span></div>
                                    <button class="btn btn-link text-danger p-0 ms-1 border-0" 
                                            title="Hapus Ulasan Ini" 
                                            onclick="event.stopPropagation(); hapusUlasan('${item.ratingKey}', ${uIndex}, '${kategori}')">
                                        <i class="fas fa-trash-alt" style="font-size: 0.8rem;"></i>
                                    </button>
                                </div>
                            </div>
                            <p class="text-dark mb-1" style="line-height:1.4;">${u.komentar}</p>
                            ${fotoHtml}
                        </div>
                    `;
                });
            }

            // Dapatkan array gambar
            let gambarArray = Array.isArray(item.gambar) ? item.gambar : [item.gambar];
            let carouselId = `carousel-${item.ratingKey}`;

            // Item Slide Carousel
            let carouselItemsHtml = gambarArray.map((imgUrl, imgIndex) => `
                <div class="carousel-item ${imgIndex === 0 ? 'active' : ''}">
                    <img src="${imgUrl}" 
                         class="d-block w-100" 
                         alt="${item.nama}" 
                         style="height: 260px; object-fit: cover; cursor: pointer;" 
                         onerror="this.src='https://via.placeholder.com/600x400?text=Foto+Belum+Tersedia'"
                         onclick="bukaDestinasiFull(${index}, '${kategori}')">
                </div>
            `).join('');

            // Indicator Bintik
            let carouselIndicatorsHtml = gambarArray.length > 1 ? gambarArray.map((_, imgIndex) => `
                <button type="button" data-bs-target="#${carouselId}" data-bs-slide-to="${imgIndex}" class="${imgIndex === 0 ? 'active' : ''}" aria-current="${imgIndex === 0 ? 'true' : 'false'}" onclick="event.stopPropagation();"></button>
            `).join('') : '';

            // Tombol Navigasi Panah
            let carouselControlsHtml = gambarArray.length > 1 ? `
                <button class="carousel-control-prev" type="button" data-bs-target="#${carouselId}" data-bs-slide="prev" onclick="event.stopPropagation();">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#${carouselId}" data-bs-slide="next" onclick="event.stopPropagation();">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            ` : '';

            let htmlCard = `
                <div class="col-lg-6 mb-4">
                    <div class="card h-100 destinasi-card rounded-4 overflow-hidden shadow-sm">
                        
                        <!-- SLIDER GAMBAR CAROUSEL OTOMATIS -->
                        <div id="${carouselId}" class="carousel slide destinasi-img-container" data-bs-ride="carousel" data-bs-interval="3500">
                            ${gambarArray.length > 1 ? `<div class="carousel-indicators">${carouselIndicatorsHtml}</div>` : ''}
                            <div class="carousel-inner">
                                ${carouselItemsHtml}
                            </div>
                            ${carouselControlsHtml}
                            <div class="overlay-zoom-hint" onclick="bukaDestinasiFull(${index}, '${kategori}')" style="cursor: pointer;"><i class="fas fa-search-plus me-1"></i> Klik Panel Interaktif Detail</div>
                        </div>

                        <div class="card-body p-4 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge bg-success bg-opacity-10 text-success px-3 py-1 rounded-pill fw-semibold" style="font-size: 0.75rem;">${kategori}</span>
                                <small class="text-muted"><i class="fas fa-map-marker-alt text-danger me-1"></i> ${item.lokasi.split(',')[0]}</small>
                            </div>
                            <h4 class="fw-bold text-dark mb-2">${item.nama}</h4>
                            
                            <!-- SUMMARY RATING & TOMBOL ULASAN -->
                            <div class="bg-light p-3 rounded-3 mb-3 border">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center gap-1">
                                        ${htmlBintang}
                                        <span class="fw-bold ms-2 text-dark small">${rataRata}</span>
                                        <small class="text-muted" style="font-size: 0.75rem;">(${totalUlasan} ulasan)</small>
                                    </div>
                                    <button class="btn btn-sm btn-success rounded-pill px-3 py-1 font-weight-bold" 
                                            onclick="event.stopPropagation(); bukaModalTambahUlasan('${item.ratingKey}', '${item.nama}', '${kategori}')">
                                        <i class="fas fa-pen me-1"></i> Tulis Ulasan
                                    </button>
                                </div>
                                
                                <!-- DAFTAR KOMENTAR WISATAWAN -->
                                <div class="mt-3 pt-2 border-top" style="max-height: 200px; overflow-y: auto;">
                                    <h6 class="fw-bold text-success mb-2" style="font-size: 0.8rem;"><i class="fas fa-comments me-1"></i> Ulasan Wisatawan:</h6>
                                    ${htmlKomentarList}
                                </div>
                            </div>

                            <p class="text-muted small mb-3 flex-grow-1" style="line-height: 1.6;">${item.deskripsi}</p>
                            <div class="bg-light p-3 rounded-3 mt-auto border-start border-success border-4">
                                <div class="small text-dark mb-1">
                                    <strong>📍 Lokasi:</strong> 
                                    <span onclick="event.stopPropagation(); bukaPetaDestinasi('${item.nama} ${item.lokasi}')" class="text-success fw-semibold location-link" style="cursor: pointer;" title="Klik untuk buka di Google Maps">
                                        ${item.lokasi} <i class="fas fa-external-link-alt ms-1 small"></i>
                                    </span>
                                </div>
                                <div class="small text-success fw-semibold"><strong>🎟️ Tiket/Masuk/Paket:</strong><br>${item.tiket}</div>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            listContainer.innerHTML += htmlCard;
        });

        // Inisialisasi Ulang Carousel Bootstrap agar berjalan otomatis
        let carousels = document.querySelectorAll('#list-card-destinasi .carousel');
        carousels.forEach(c => {
            new bootstrap.Carousel(c, {
                interval: 3500,
                ride: 'carousel'
            });
        });
    }

    function bukaPetaDestinasi(keywordPencarian) {
        let urlMaps = "https://www.google.com/maps/search/?api=1&query=" + encodeURIComponent(keywordPencarian);
        window.open(urlMaps, '_blank');
    }
</script>