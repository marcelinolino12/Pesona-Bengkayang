<!-- CONTAINER SIMULASI INTERAKTIF PETUALANGAN ADVENTURE BENGKAYANG -->
<div id="container-simulasi" style="display: none;" class="py-3">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-success mb-1">🤠 Simulasi Game Interaktif Wisata Bengkayang</h3>
            <p class="text-muted small mb-0">Pilih karaktermu, pacu waktumu, dan selesaikan berbagai misi interaktif di destinasi wisata Bengkayang!</p>
        </div>
        <button onclick="resetTampilan()" class="btn btn-outline-success rounded-pill px-3 py-2 btn-sm fw-semibold">
            <i class="fas fa-arrow-left me-1"></i> Kembali ke Beranda
        </button>
    </div>

    <div class="card border-0 shadow-lg rounded-4 overflow-hidden bg-white position-relative">
        <!-- HEADER STAGE SIMULASI -->
        <div class="card-header bg-success text-white p-3 p-md-4 border-0 text-center position-relative" style="z-index: 3;">
            <span class="badge bg-white text-success px-3 py-1 rounded-pill fw-semibold mb-2" style="font-size: 0.75rem;">
                🎮 Multi-Mode Interactive Adventure (Tebak Gambar • Packing • Spotter • Urutan Aksi)
            </span>
            <h3 class="fw-bold mb-1"><i class="fas fa-map-marked-alt me-2"></i>Misi Jelajah Wisata Bumi Sebalo</h3>
            <p class="mb-0 text-white-50 small">Setiap destinasi menghadirkan tantangan interaktif berbeda sesuai karakter pilihanmu!</p>
        </div>

        <div class="card-body p-3 p-md-5 position-relative overflow-hidden cursor-pointer" id="sim-card-body" style="min-height: 820px;" onclick="efekKlikBackgroundSimulasi(event)">
            
            <!-- Balon Info Interaktif Saat Elemen Background Simulasi Diklik -->
            <div id="sim-bg-toast" class="sim-bg-toast">✨ Klik elemen alam di latar belakang!</div>

            <!-- ===================================================================== -->
            <!-- OVERLAY NOTIFIKASI BESAR DI TENGAH LAYAR SAAT WAKTU HABIS             -->
            <!-- ===================================================================== -->
            <div id="overlay-waktu-habis" class="waktu-habis-overlay" style="display: none;" onclick="event.stopPropagation()">
                <div class="waktu-habis-box text-center shadow-lg">
                    <div class="display-1 mb-2">⏰</div>
                    <h1 class="fw-black text-danger display-4 mb-2" style="letter-spacing: 2px;">WAKTU HABIS!</h1>
                    <p class="fs-5 text-dark fw-semibold mb-0" id="teks-sub-waktu-habis">Beralih ke misi berikutnya...</p>
                </div>
            </div>

            <!-- ===================================================================== -->
            <!-- LAYER BACKGROUND ANIMASI INTERAKTIF (BISA DIKLIK-KLIK)                -->
            <!-- ===================================================================== -->
            <div id="adventure-bg-wrapper" class="adventure-scenery-layer">
                
                <!-- 1. MATAHARI / BULAN INTERAKTIF -->
                <div class="scenery-sun" title="Klik untuk ganti suasana Siang / Malam!" onclick="klikMatahariSimulasi(event)"></div>

                <!-- 2. AWAN BERARAK INTERAKTIF -->
                <div class="scenery-cloud cloud-1" title="Klik awan!" onclick="klikAwanSimulasi(event)">☁️</div>
                <div class="scenery-cloud cloud-2" title="Klik awan!" onclick="klikAwanSimulasi(event)">☁️</div>
                <div class="scenery-cloud cloud-3" title="Klik awan!" onclick="klikAwanSimulasi(event)">☁️</div>

                <!-- 3. BURUNG ENGANG (RANGKONG) TERBANG INTERAKTIF -->
                <div class="flying-hornbill hornbill-1" id="sim-hornbill-el" title="Klik Burung Enggang!" onclick="klikEngangTerbangSimulasi(event)">
                    <svg width="110" height="65" viewBox="0 0 120 70" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path class="wing-flap" d="M55 32 C35 5, 15 10, 10 28 C28 28, 42 32, 55 35 Z" fill="#1e293b"/>
                        <path d="M5 42 L35 36 L40 42 L8 47 Z" fill="#ffffff" stroke="#0f172a" stroke-width="2"/>
                        <rect x="18" y="38" width="6" height="6" fill="#0f172a"/>
                        <ellipse cx="58" cy="36" rx="18" ry="9" fill="#0f172a"/>
                        <path d="M72 33 Q82 26 88 31 L84 39 Q75 39 72 33 Z" fill="#fef08a"/>
                        <path d="M86 28 Q112 27 118 35 Q102 39 85 37 Z" fill="#f97316"/>
                        <path d="M86 27 Q98 20 105 27 L86 29 Z" fill="#dc2626"/>
                        <path class="wing-flap-front" d="M52 34 C40 12, 22 18, 20 33 C34 32, 44 35, 52 37 Z" fill="#334155"/>
                    </svg>
                </div>

                <!-- 4. KUPU-KUPU HUTAN TROPIS INTERAKTIF -->
                <div class="scenery-butterfly butterfly-1" title="Klik Kupu-kupu!" onclick="klikKupuSimulasi(event)">🦋</div>
                <div class="scenery-butterfly butterfly-2" title="Klik Kupu-kupu!" onclick="klikKupuSimulasi(event)">🦋</div>

                <!-- 5. LANSKAP PEGUNUNGAN, AIR TERJUN, RUMAH ADAT BALUK & BETANG DAYAK -->
                <svg class="scenery-landscape-svg" viewBox="0 0 1440 460" preserveAspectRatio="xMidYMax slice" xmlns="http://www.w3.org/2000/svg">
                    <path d="M0 240 Q180 70 380 200 T780 120 T1180 160 T1440 90 L1440 460 L0 460 Z" fill="#4ade80"/>
                    <path d="M0 280 Q280 140 560 250 T1020 160 T1440 220 L1440 460 L0 460 Z" fill="#22c55e"/>
                    <path d="M705 185 Q718 240 695 295 L735 295 Q745 240 725 185 Z" fill="#e0f2fe" opacity="0.9"/>
                    <ellipse cx="715" cy="298" rx="35" ry="10" fill="#bae6fd"/>
                    <path d="M0 310 Q360 250 720 300 T1440 270 L1440 460 L0 460 Z" fill="#16a34a"/>
                    <path d="M0 365 Q480 335 960 360 T1440 345 L1440 460 L0 460 Z" fill="#15803d"/>

                    <!-- RUMAH ADAT BALUK DAYAK (KIRI) -->
                    <g transform="translate(35, 130) scale(1.45)">
                        <rect x="28" y="65" width="5" height="75" fill="#78350f"/>
                        <rect x="45" y="65" width="6" height="78" fill="#92400e"/>
                        <rect x="65" y="65" width="6" height="78" fill="#92400e"/>
                        <rect x="83" y="65" width="5" height="75" fill="#78350f"/>
                        <line x1="58" y1="68" x2="74" y2="142" stroke="#b45309" stroke-width="4.5"/>
                        <rect x="18" y="42" width="80" height="26" rx="3" fill="#b45309" stroke="#78350f" stroke-width="1.5"/>
                        <rect x="25" y="48" width="12" height="12" fill="#fef08a"/>
                        <rect x="52" y="48" width="12" height="15" fill="#451a03"/>
                        <rect x="79" y="48" width="12" height="12" fill="#fef08a"/>
                        <polygon points="58,0 6,44 110,44" fill="#78350f"/>
                        <polygon points="58,0 22,44 94,44" fill="#92400e"/>
                        <path d="M48 -7 L68 7 M68 -7 L48 7" stroke="#f59e0b" stroke-width="3.5" stroke-linecap="round"/>
                    </g>

                    <!-- RUMAH BETANG ADAT DAYAK (KANAN) -->
                    <g transform="translate(1135, 175) scale(1.35)">
                        <rect x="15" y="55" width="6" height="58" fill="#78350f"/>
                        <rect x="55" y="55" width="6" height="58" fill="#78350f"/>
                        <rect x="95" y="55" width="6" height="58" fill="#78350f"/>
                        <rect x="135" y="55" width="6" height="58" fill="#78350f"/>
                        <rect x="175" y="55" width="6" height="58" fill="#78350f"/>
                        <rect x="10" y="32" width="175" height="25" fill="#b45309" stroke="#78350f" stroke-width="1.5"/>
                        <rect x="25" y="38" width="14" height="10" fill="#fef08a"/>
                        <rect x="65" y="38" width="14" height="10" fill="#fef08a"/>
                        <rect x="105" y="38" width="14" height="10" fill="#fef08a"/>
                        <rect x="145" y="38" width="14" height="10" fill="#fef08a"/>
                        <polygon points="0,32 22,8 173,8 195,32" fill="#78350f"/>
                        <path d="M18 8 L10 -1 M177 8 L185 -1" stroke="#f59e0b" stroke-width="3.5" stroke-linecap="round"/>
                    </g>

                    <!-- Pepohonan -->
                    <g>
                        <rect x="18" y="290" width="12" height="55" fill="#78350f"/>
                        <circle cx="24" cy="275" r="34" fill="#166534"/>
                        <circle cx="52" cy="285" r="26" fill="#15803d"/>
                        <rect x="245" y="300" width="10" height="50" fill="#78350f"/>
                        <circle cx="250" cy="285" r="28" fill="#166534"/>
                        <rect x="1090" y="295" width="12" height="55" fill="#78350f"/>
                        <circle cx="1096" cy="280" r="32" fill="#166534"/>
                        <rect x="1400" y="285" width="14" height="60" fill="#78350f"/>
                        <circle cx="1407" cy="268" r="36" fill="#166534"/>
                    </g>
                </svg>

                <!-- HOTSPOT KLIK RUMAH ADAT BALUK (KIRI) & BETANG (KANAN) -->
                <div class="sim-hotspot-baluk" title="Klik Rumah Adat Baluk Dayak!" onclick="klikRumahBalukSimulasi(event)"></div>
                <div class="sim-hotspot-betang" title="Klik Rumah Betang Adat Dayak!" onclick="klikRumahBetangSimulasi(event)"></div>

                <!-- 6. SATWA ANIMASI INTERAKTIF -->
                <div class="scenery-animal animal-deer" title="Klik Rusa Hutan Kalimantan!" onclick="klikSatwaSimulasi(event, this, '🦌 Rusa Hutan Kalimantan: Satwa dilindungi di hutan tropis Bengkayang!')">🦌</div>
                <div class="scenery-animal animal-orangutan" title="Klik Orangutan Borneo!" onclick="klikSatwaSimulasi(event, this, '🦧 Orangutan Borneo: Primata cerdas kebanggaan rimba Kalimantan!')">🦧</div>
            </div>
            <!-- ===================================================================== -->


            <!-- 1. PEMILIHAN KARAKTER WISATAWAN + SAMBUTAN MASKOT SI ENGGANG -->
            <div id="sim-stage-karakter" class="sim-stage position-relative mx-auto" style="z-index: 4; max-width: 820px;" onclick="event.stopPropagation()">
                <div class="glass-panel p-4 rounded-4 shadow-sm mb-3">
                    
                    <!-- BANNER MASKOT SI ENGGANG MENYAMBUT PENGGUNA -->
                    <div class="card border-0 bg-white rounded-4 p-3 mb-4 border-start border-success border-4 shadow-sm">
                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                            <div class="d-flex align-items-center gap-3">
                                <img src="<?= base_url('assets/images/maskot_engang_bersih.png'); ?>" 
                                     id="maskot-simulasi-welcome-img"
                                     style="max-height: 75px; cursor: pointer;" 
                                     alt="Si Enggang" 
                                     class="interactive-maskot-click"
                                     onclick="putarSambutanSimulasi()"
                                     title="Klik Si Enggang untuk mendengar sambutan!">
                                <div>
                                    <span class="badge bg-success bg-opacity-10 text-success px-2 py-1 rounded-pill fw-bold mb-1" style="font-size: 0.72rem;">
                                        🦜 Pemandu Petualangan: Si Enggang
                                    </span>
                                    <p id="teks-sambutan-simulasi" class="text-dark fw-medium small mb-0" style="line-height: 1.5;">
                                        Selamat datang di simulasi interaktif! Pilih karaktermu untuk memulai berbagai tantangan seru mulai dari persiapan perlengkapan, berburu objek foto, menyusun rute, hingga tebak gambar!
                                    </p>
                                </div>
                            </div>
                            <button type="button" onclick="putarSambutanSimulasi()" class="btn btn-sm btn-success rounded-pill px-3 py-1 fw-semibold shadow-sm">
                                <i class="fas fa-volume-up me-1"></i> Dengar Sambutan
                            </button>
                        </div>
                    </div>

                    <h4 class="fw-bold text-center text-success mb-2">Langkah 1: Pilih Karakter Wisatawan Anda</h4>
                    <p class="text-muted text-center small mb-4">Setiap karakter memiliki kombinasi misi interaktif yang berbeda dan diacak otomatis!</p>
                    
                    <div class="row g-3 justify-content-center">
                        <div class="col-6 col-md-3">
                            <div class="card card-karakter h-100 border-2 border-light shadow-sm text-center p-3 rounded-4 cursor-pointer bg-white" onclick="pilihKarakter('Fotografer', '📸')" id="char-Fotografer">
                                <div class="display-3 mb-2">📸</div>
                                <h6 class="fw-bold text-dark mb-1">Fotografer Bahari</h6>
                                <small class="text-muted" style="font-size: 0.75rem;">Berburu spot foto, bidik objek terumbu karang & sunset.</small>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="card card-karakter h-100 border-2 border-light shadow-sm text-center p-3 rounded-4 cursor-pointer bg-white" onclick="pilihKarakter('Backpacker', '🎒')" id="char-Backpacker">
                                <div class="display-3 mb-2">🎒</div>
                                <h6 class="fw-bold text-dark mb-1">Backpacker Rimba</h6>
                                <small class="text-muted" style="font-size: 0.75rem;">Packing ransel, susun rute penyeberangan & jelajah riam.</small>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="card card-karakter h-100 border-2 border-light shadow-sm text-center p-3 rounded-4 cursor-pointer bg-white" onclick="pilihKarakter('Penjelajah', '🧗‍♂️')" id="char-Penjelajah">
                                <div class="display-3 mb-2">🧗‍♂️</div>
                                <h6 class="fw-bold text-dark mb-1">Penjelajah Alam</h6>
                                <small class="text-muted" style="font-size: 0.75rem;">Persiapan pendakian, navigasi puncak & konservasi.</small>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="card card-karakter h-100 border-2 border-light shadow-sm text-center p-3 rounded-4 cursor-pointer bg-white" onclick="pilihKarakter('PecintaBudaya', '🎭')" id="char-PecintaBudaya">
                                <div class="display-3 mb-2">🎭</div>
                                <h6 class="fw-bold text-dark mb-1">Pecinta Budaya</h6>
                                <small class="text-muted" style="font-size: 0.75rem;">Identifikasi arsitektur adat, tata krama & ritual Nyobeng.</small>
                            </div>
                        </div>
                    </div>

                    <div class="text-center mt-4">
                        <button id="btn-mulai-petualangan" class="btn btn-success rounded-pill px-5 py-2 fw-bold shadow" disabled onclick="mulaiAdventureMap()">
                            🚀 Mulai Petualangan ➡️
                        </button>
                    </div>
                </div>
            </div>

            <!-- 2. PETA PETUALANGAN STAGE BY STAGE -->
            <div id="sim-stage-map" class="sim-stage position-relative mx-auto" style="display: none; z-index: 4; max-width: 850px;" onclick="event.stopPropagation()">
                <div class="d-flex justify-content-between align-items-center mb-3 p-3 glass-panel rounded-4 border shadow-sm">
                    <div>
                        <span class="badge bg-success px-3 py-2 rounded-pill fs-6" id="badge-karakter-aktif">Karakter: -</span>
                    </div>
                    <div>
                        <span class="badge bg-dark fs-6 rounded-pill px-3 py-2">Poin Adventure: <span id="text-skor-adventure" class="text-warning">0</span> 🏆</span>
                    </div>
                </div>

                <div class="glass-panel p-3 rounded-4 mb-3 text-center shadow-sm">
                    <h4 class="fw-bold text-success mb-1">Peta Jalur Misi Wisata Bengkayang</h4>
                    <p class="text-dark small mb-0">Selesaikan setiap jenis tantangan interaktif untuk membuka lokasi wisata berikutnya!</p>
                </div>

                <div class="row g-3 text-center mb-4 justify-content-center" id="container-stage-list"></div>

                <div id="box-finish-adventure" class="text-center mt-4" style="display: none;">
                    <div class="alert alert-success rounded-4 d-inline-block px-4 py-3 shadow-sm mb-3">
                        <i class="fas fa-trophy text-warning me-2 fs-5"></i>
                        <strong>Selamat!</strong> Kamu berhasil menyelesaikan seluruh misi interaktif destinasi wisata Bengkayang!
                    </div>
                    <br>
                    <button onclick="tampilkanHasilPetualangan()" class="btn btn-success btn-lg rounded-pill px-5 fw-bold shadow">
                        🎓 Lihat Rekap Poin & Sertifikat
                    </button>
                </div>
            </div>

            <!-- 3. ARENA RINTANGAN INTERAKTIF PER STAGE (MULTI-MODE) -->
            <div id="sim-stage-gameplay" class="sim-stage position-relative mx-auto my-1" style="display: none; z-index: 4; max-width: 820px;" onclick="event.stopPropagation()">
                <div class="d-flex justify-content-between align-items-center mb-2 glass-panel p-2 px-3 rounded-pill shadow-sm">
                    <span class="badge bg-success px-3 py-2 rounded-pill" id="badge-stage-title">Stage 1</span>
                    <div id="sim-timer-badge" class="fw-bold text-danger bg-white px-3 py-1 rounded-pill border border-danger">
                        ⏱️ Sisa Waktu: <span id="text-timer-countdown">50</span> dtk
                    </div>
                    <button class="btn btn-sm btn-outline-secondary bg-white rounded-pill" onclick="kembaliKePetaMap()">
                        <i class="fas fa-map me-1"></i> Peta Jalur
                    </button>
                </div>

                <!-- BOX EDUKASI DESTINASI & MASKOT SI ENGANG -->
                <div class="card border-0 glass-panel rounded-4 p-3 mb-3 border-start border-success border-4 shadow-sm">
                    <div class="d-flex align-items-center gap-3">
                        <img src="<?= base_url('assets/images/maskot_engang_bersih.png'); ?>" 
                             id="maskot-gameplay-img"
                             style="max-height: 60px; cursor: pointer;" 
                             alt="Engang" 
                             class="interactive-maskot-click"
                             onclick="ulangSuaraSoalSimulasi()"
                             title="Klik Si Enggang untuk mendengarkan suaranya kembali!">
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <h6 class="fw-bold text-success mb-0" id="game-nama-lokasi">Nama Destinasi</h6>
                                <button onclick="ulangSuaraSoalSimulasi()" class="btn btn-sm btn-outline-success bg-white rounded-pill px-2 py-0 fw-semibold" style="font-size: 0.7rem;">
                                    <i class="fas fa-volume-up me-1"></i> Dengar Suara Engang
                                </button>
                            </div>
                            <p class="text-dark small mb-0" id="game-deskripsi-lokasi">Deskripsi lokasi...</p>
                        </div>
                    </div>
                </div>

                <!-- PANEL TANTANGAN INTERAKTIF DINAMIS -->
                <div class="card border-0 glass-panel rounded-4 shadow-sm border p-3 p-md-4 text-center">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h5 class="fw-bold text-success mb-0" id="game-mode-judul"><i class="fas fa-gamepad me-2"></i>Misi Interaktif</h5>
                        <button class="btn btn-sm btn-warning rounded-pill fw-bold" id="btn-minta-hint" onclick="mintaHintEngang()">
                            💡 Petunjuk Engang (-5 Poin)
                        </button>
                    </div>
                    <p class="text-dark fw-semibold mb-3" id="game-petunjuk-soal">Instruksi misi...</p>

                    <!-- BOX PETUNJUK ENGANG -->
                    <div id="box-hint-engang" class="alert alert-warning small rounded-3 mb-3 text-start" style="display: none;">
                        <i class="fas fa-lightbulb me-1"></i> <strong>Petunjuk Si Engang:</strong> <span id="text-hint-content"></span>
                    </div>

                    <!-- WIDGET VISUAL GAMBAR UTAMA + TARGET KLIK (MODE SPOTTER) -->
                    <div id="wrapper-gambar-tantangan" class="position-relative mx-auto mb-4 overflow-hidden rounded-4 shadow-lg bg-dark" style="width: 100%; border: 4px solid #198754;">
                        <img id="game-foto-tantangan" 
                             src="" 
                             class="w-100 d-block" 
                             style="max-height: 400px; min-height: 280px; object-fit: cover; background-color: #0f172a;" 
                             onclick="handleKlikGambarUtama(event)"
                             alt="Gambar Tantangan">
                        
                        <!-- Penanda lingkaran target saat mode Spotter diklik -->
                        <div id="spotter-click-marker" style="display: none;"></div>

                        <button type="button" 
                                id="btn-zoom-foto"
                                onclick="bukaZoomGambarTantangan()" 
                                class="btn btn-sm btn-light bg-opacity-90 position-absolute top-0 end-0 m-2 rounded-pill fw-bold shadow-sm"
                                style="font-size: 0.75rem;">
                            🔍 Perbesar Full
                        </button>
                        <div class="position-absolute bottom-0 start-0 w-100 p-2 text-white bg-dark bg-opacity-75 fw-bold" id="game-caption-foto">
                            Misi Wisata
                        </div>
                    </div>

                    <!-- ========================================================= -->
                    <!-- ARENA 1: PILIHAN GANDA (TEBAK GAMBAR)                     -->
                    <!-- ========================================================= -->
                    <div id="arena-mode-quiz" class="row g-2 justify-content-center" style="display: none;"></div>

                    <!-- ========================================================= -->
                    <!-- ARENA 2: PACKING RANSEL (PILIH 3 PERLENGKAPAN TEPAT)      -->
                    <!-- ========================================================= -->
                    <div id="arena-mode-packing" style="display: none;">
                        <div class="mb-2">
                            <span class="badge bg-dark px-3 py-2 rounded-pill">
                                Terpilih di Ransel: <span id="packing-count-text" class="text-warning">0 / 3</span> Item
                            </span>
                        </div>
                        <div id="packing-items-grid" class="row g-2 justify-content-center mb-3"></div>
                        <button type="button" id="btn-submit-packing" class="btn btn-success rounded-pill px-4 py-2 fw-bold shadow-sm" disabled onclick="periksaJawabanPacking()">
                            🎒 Kunci & Cek Isi Ransel
                        </button>
                    </div>

                    <!-- ========================================================= -->
                    <!-- ARENA 3: SUSUN URUTAN LANGKAH / RUTE PERJALANAN           -->
                    <!-- ========================================================= -->
                    <div id="arena-mode-urutan" style="display: none;">
                        <div class="p-3 bg-white rounded-4 border border-success mb-3 text-start">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <small class="fw-bold text-success text-uppercase">📋 Urutan Rencana Kamu:</small>
                                <button type="button" id="btn-reset-urutan" class="btn btn-xs btn-outline-danger rounded-pill px-2 py-0" style="font-size: 0.72rem;" onclick="resetSusunanUrutan()">
                                    🔄 Ulangi Susunan
                                </button>
                            </div>
                            <div id="urutan-terpilih-list" class="d-flex flex-column gap-2">
                                <span class="text-muted small fst-italic">Klik kartu langkah di bawah secara berurutan dari langkah 1 sampai 3...</span>
                            </div>
                        </div>
                        <div id="urutan-pilihan-grid" class="row g-2 justify-content-center mb-3"></div>
                        <button type="button" id="btn-submit-urutan" class="btn btn-success rounded-pill px-4 py-2 fw-bold shadow-sm" disabled onclick="periksaJawabanUrutan()">
                            ✅ Konfirmasi Urutan Langkah
                        </button>
                    </div>

                    <!-- NOTIFIKASI HASIL MISI -->
                    <div id="box-feedback-tebakan" class="mt-3 p-3 rounded-4 text-center" style="display: none;">
                        <h6 class="fw-bold mb-1" id="feedback-judul-tebakan"></h6>
                        <p class="small mb-3" id="feedback-teks-tebakan"></p>
                        <button type="button" class="btn btn-sm btn-success rounded-pill px-4 fw-bold shadow-sm" id="btn-lanjut-stage-berikutnya" onclick="prosesLanjutStage()">
                            Lanjut Ke Stage Berikutnya ➡️
                        </button>
                    </div>
                </div>
            </div>

            <!-- 4. HASIL AKHIR & REKAPITULASI POIN -->
            <div id="sim-stage-hasil" class="sim-stage text-center py-4 position-relative mx-auto" style="display: none; z-index: 4; max-width: 720px;" onclick="event.stopPropagation()">
                <div class="glass-panel p-4 rounded-4 shadow-sm">
                    <div class="display-1 mb-2">🏆</div>
                    <h2 class="fw-bold text-success mb-1">Simulasi Selesai!</h2>
                    <p class="text-dark mb-4">Kamu berhasil menuntaskan seluruh rangkaian simulasi interaktif wisata Bengkayang!</p>

                    <div class="row justify-content-center mb-4">
                        <div class="col-md-8">
                            <div class="card border-2 border-success bg-white rounded-4 p-4 shadow-sm text-center">
                                <h6 class="text-muted text-uppercase fw-bold mb-2">Sertifikat Penjelajah</h6>
                                <hr class="my-2">
                                <p class="mb-1">Karakter Wisatawan: <strong id="hasil-karakter-nama" class="text-success">-</strong></p>
                                <p class="mb-1">Stage Dijejaki: <strong class="text-success" id="hasil-stage-count">0 / 0 Destinasi</strong></p>
                                <h3 class="fw-bold text-dark mt-3 mb-0">Total Poin: <span id="hasil-total-poin" class="text-warning">0</span> 🏆</h3>
                                <small class="text-muted d-block mt-2 fw-semibold" id="hasil-predikat-text">Predikat: Penjelajah Alam & Budaya</small>
                            </div>
                        </div>
                    </div>

                    <button onclick="ulangAdventureSimulasi()" class="btn btn-outline-success rounded-pill px-4 py-2 fw-bold bg-white">
                        🔄 Mainkan Ulang Simulasi
                    </button>
                </div>
            </div>

            <!-- Petunjuk Interaktif di Bagian Bawah Background Simulasi -->
            <div class="position-absolute bottom-0 start-50 translate-middle-x mb-2 px-3 py-1 rounded-pill bg-dark bg-opacity-75 text-white fw-semibold" style="z-index: 4; font-size: 0.75rem; pointer-events: none;">
                ✨ Tips: Klik matahari, awan, burung, rumah adat, atau satwa di latar belakang!
            </div>

        </div>
    </div>
</div>

<!-- MODAL LIGHTBOX ZOOM GAMBAR FULLSCREEN -->
<div id="modal-zoom-gambar-game" onclick="tutupZoomGambarTantangan()" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.88); z-index: 9999; align-items: center; justify-content: center; padding: 20px; cursor: zoom-out;">
    <div class="position-relative text-center" style="max-width: 95vw; max-height: 92vh;">
        <img id="img-zoom-fullscreen" src="" class="img-fluid rounded-4 shadow-lg border border-3 border-white" style="max-height: 85vh; object-fit: contain;" alt="Zoom Gambar">
        <div class="text-white fw-bold mt-2" id="caption-zoom-fullscreen"></div>
        <button type="button" onclick="tutupZoomGambarTantangan()" class="btn btn-danger btn-sm rounded-pill px-3 mt-2 fw-bold">✖ Tutup</button>
    </div>
</div>

<style>
    /* OVERLAY TULISAN WAKTU HABIS DI TENGAH LAYAR */
    .waktu-habis-overlay {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.72);
        backdrop-filter: blur(5px);
        z-index: 9998;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        animation: fadeInOverlay 0.25s ease-out;
    }

    .waktu-habis-box {
        background: #ffffff;
        border: 5px solid #dc3545;
        border-radius: 28px;
        padding: 36px 48px;
        max-width: 480px;
        width: 100%;
        animation: popBounceWaktuHabis 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    @keyframes fadeInOverlay {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    @keyframes popBounceWaktuHabis {
        0%   { transform: scale(0.6); opacity: 0; }
        70%  { transform: scale(1.06); opacity: 1; }
        100% { transform: scale(1); opacity: 1; }
    }

    @keyframes pulseSimTimerUrgent {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.1); }
    }
    .sim-timer-urgent {
        background-color: #dc3545 !important;
        color: #ffffff !important;
        animation: pulseSimTimerUrgent 0.6s infinite;
    }

    .adventure-scenery-layer {
        position: absolute;
        inset: 0;
        z-index: 1;
        overflow: hidden;
        background: linear-gradient(180deg, #7dd3fc 0%, #bae6fd 35%, #e0f2fe 65%, #bbf7d0 100%);
        transition: background 0.5s ease;
    }

    .adventure-scenery-layer.night-mode {
        background: linear-gradient(180deg, #0f172a 0%, #1e293b 45%, #1e3a2f 80%, #14532d 100%);
    }

    .glass-panel {
        background-color: rgba(255, 255, 255, 0.68) !important;
        backdrop-filter: blur(5px);
        -webkit-backdrop-filter: blur(5px);
        border: 1px solid rgba(255, 255, 255, 0.85) !important;
    }

    .scenery-sun {
        position: absolute;
        top: 22px;
        right: 8%;
        width: 85px;
        height: 85px;
        border-radius: 50%;
        background: radial-gradient(circle, #fef08a 30%, #facc15 65%, rgba(250, 204, 21, 0) 80%);
        box-shadow: 0 0 50px 18px rgba(253, 224, 71, 0.65);
        z-index: 2;
        cursor: pointer;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        animation: sunPulse 5s ease-in-out infinite alternate;
    }
    .scenery-sun:hover {
        transform: scale(1.18);
        box-shadow: 0 0 65px 25px rgba(253, 224, 71, 0.95);
    }
    .adventure-scenery-layer.night-mode .scenery-sun {
        background: radial-gradient(circle, #f8fafc 35%, #cbd5e1 70%, rgba(203, 213, 225, 0) 85%);
        box-shadow: 0 0 40px 14px rgba(248, 250, 252, 0.55);
    }

    @keyframes sunPulse {
        0% { transform: scale(1); opacity: 0.9; }
        100% { transform: scale(1.12); opacity: 1; }
    }

    .scenery-cloud {
        position: absolute;
        font-size: 3.6rem;
        opacity: 0.85;
        z-index: 2;
        cursor: pointer;
        user-select: none;
        filter: drop-shadow(0 4px 8px rgba(255,255,255,0.8));
        transition: transform 0.25s ease;
        animation: cloudDrift linear infinite;
    }
    .scenery-cloud:hover {
        transform: scale(1.25) !important;
    }
    .cloud-1 { top: 18px; left: -100px; animation-duration: 36s; }
    .cloud-2 { top: 75px; left: -140px; font-size: 2.8rem; animation-duration: 48s; animation-delay: -15s; }
    .cloud-3 { top: 130px; left: -110px; font-size: 3.1rem; animation-duration: 42s; animation-delay: -26s; }

    @keyframes cloudDrift {
        0% { transform: translateX(-120px); }
        100% { transform: translateX(1450px); }
    }

    .flying-hornbill {
        position: absolute;
        top: 45px;
        left: -120px;
        z-index: 3;
        cursor: pointer;
        animation: hornbillFly 20s linear infinite;
        filter: drop-shadow(0 6px 6px rgba(0, 0, 0, 0.2));
        transition: filter 0.2s ease;
    }
    .flying-hornbill:hover {
        filter: drop-shadow(0 0 14px rgba(250, 204, 21, 0.95));
    }
    .flying-hornbill.boost-speed {
        animation-duration: 6.5s !important;
    }

    @keyframes hornbillFly {
        0%   { transform: translate(-120px, 15px) scale(0.95); }
        25%  { transform: translate(320px, -20px) scale(1); }
        50%  { transform: translate(720px, 15px) scale(1.05); }
        75%  { transform: translate(1100px, -15px) scale(1); }
        100% { transform: translate(1520px, 5px) scale(0.95); }
    }

    .wing-flap {
        transform-origin: 55px 34px;
        animation: flapWing 0.6s ease-in-out infinite alternate;
    }
    .wing-flap-front {
        transform-origin: 52px 35px;
        animation: flapWing 0.6s ease-in-out infinite alternate-reverse;
    }

    @keyframes flapWing {
        0% { transform: rotate(-20deg) scaleY(0.85); }
        100% { transform: rotate(24deg) scaleY(1.1); }
    }

    .scenery-butterfly {
        position: absolute;
        font-size: 1.8rem;
        z-index: 3;
        cursor: pointer;
        user-select: none;
        animation: butterflyFlutter 12s ease-in-out infinite alternate;
    }
    .scenery-butterfly:hover {
        transform: scale(1.4) rotate(20deg) !important;
    }
    .butterfly-1 { bottom: 260px; left: 7%; }
    .butterfly-2 { bottom: 290px; right: 8%; animation-delay: -5s; font-size: 1.6rem; }

    @keyframes butterflyFlutter {
        0%   { transform: translate(0, 0) rotate(-10deg); }
        33%  { transform: translate(45px, -35px) rotate(12deg); }
        66%  { transform: translate(-25px, -65px) rotate(-15deg); }
        100% { transform: translate(55px, -20px) rotate(10deg); }
    }

    .scenery-landscape-svg {
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 460px;
        pointer-events: none;
    }

    .sim-hotspot-baluk {
        position: absolute;
        bottom: 85px;
        left: 2.5%;
        width: 155px;
        height: 210px;
        z-index: 3;
        cursor: pointer;
        border-radius: 18px;
        transition: background 0.2s ease;
    }
    .sim-hotspot-baluk:hover {
        background: rgba(255, 255, 255, 0.18);
    }

    .sim-hotspot-betang {
        position: absolute;
        bottom: 85px;
        right: 2.5%;
        width: 245px;
        height: 170px;
        z-index: 3;
        cursor: pointer;
        border-radius: 18px;
        transition: background 0.2s ease;
    }
    .sim-hotspot-betang:hover {
        background: rgba(255, 255, 255, 0.18);
    }

    .scenery-animal {
        position: absolute;
        bottom: 24px;
        font-size: 2.7rem;
        z-index: 3;
        cursor: pointer;
        user-select: none;
        filter: drop-shadow(0 4px 5px rgba(0,0,0,0.3));
    }
    .scenery-animal:hover {
        filter: drop-shadow(0 0 12px rgba(255, 255, 255, 0.95));
    }

    .animal-deer {
        left: 10%;
        animation: deerWalk 14s ease-in-out infinite alternate;
    }

    @keyframes deerWalk {
        0%   { transform: translateX(0) translateY(0) scaleX(-1); }
        25%  { transform: translateX(35px) translateY(-8px) scaleX(-1); }
        50%  { transform: translateX(70px) translateY(0) scaleX(-1); }
        51%  { transform: translateX(70px) translateY(0) scaleX(1); }
        75%  { transform: translateX(35px) translateY(-8px) scaleX(1); }
        100% { transform: translateX(0) translateY(0) scaleX(1); }
    }

    .animal-orangutan {
        right: 11%;
        bottom: 42px;
        font-size: 2.8rem;
        transform-origin: top center;
        animation: orangutanSwing 3.2s ease-in-out infinite alternate;
    }

    @keyframes orangutanSwing {
        0%   { transform: rotate(-14deg) translateY(0); }
        50%  { transform: rotate(0deg) translateY(-8px); }
        100% { transform: rotate(14deg) translateY(0); }
    }

    .sim-animal-jump {
        animation: simAnimalJumpPop 0.55s ease !important;
    }
    @keyframes simAnimalJumpPop {
        0%   { transform: translateY(0) scale(1); }
        40%  { transform: translateY(-35px) scale(1.3) rotate(-10deg); }
        70%  { transform: translateY(-10px) scale(1.15) rotate(8deg); }
        100% { transform: translateY(0) scale(1); }
    }

    .sim-bg-toast {
        position: absolute;
        top: 14px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 10;
        background: rgba(15, 23, 42, 0.88);
        color: #ffffff;
        padding: 8px 20px;
        border-radius: 50px;
        font-size: 0.85rem;
        font-weight: 600;
        box-shadow: 0 8px 20px rgba(0,0,0,0.25);
        border: 1px solid rgba(255,255,255,0.25);
        pointer-events: none;
        opacity: 0;
        transition: opacity 0.3s ease, transform 0.3s ease;
    }
    .sim-bg-toast.show {
        opacity: 1;
        transform: translateX(-50%) translateY(4px);
    }

    .sim-sparkle-particle {
        position: absolute;
        pointer-events: none;
        z-index: 9;
        font-size: 1.5rem;
        animation: simFloatUpFade 1.1s ease-out forwards;
    }
    @keyframes simFloatUpFade {
        0%   { opacity: 1; transform: translate(-50%, -50%) scale(0.5) rotate(0deg); }
        50%  { opacity: 1; transform: translate(-50%, -95%) scale(1.25) rotate(25deg); }
        100% { opacity: 0; transform: translate(-50%, -145%) scale(0.9) rotate(-20deg); }
    }

    .card-karakter { transition: all 0.25s ease; }
    .card-karakter:hover {
        transform: translateY(-5px);
        border-color: #198754 !important;
        box-shadow: 0 8px 20px rgba(25, 135, 84, 0.2) !important;
    }
    .card-karakter.terpilih {
        border-color: #198754 !important;
        background-color: #f0fdf4 !important;
    }
    .stage-card { transition: transform 0.25s ease; }
    .stage-card.stage-aktif {
        border-color: #198754 !important;
        box-shadow: 0 8px 18px rgba(25, 135, 84, 0.25) !important;
    }
    .btn-opsi-tebak {
        text-align: left;
        transition: all 0.2s ease;
        background-color: rgba(255, 255, 255, 0.92) !important;
        font-weight: 500;
    }
    .btn-opsi-tebak:hover:not(:disabled) {
        transform: translateY(-2px);
        background-color: #f0fdf4 !important;
    }
    .btn-opsi-tebak.jawaban-benar {
        background-color: #198754 !important;
        color: white !important;
        border-color: #198754 !important;
    }
    .btn-opsi-tebak.jawaban-salah {
        background-color: #dc3545 !important;
        color: white !important;
        border-color: #dc3545 !important;
    }

    /* STYLING KHUSUS MODE PACKING RANSEL */
    .packing-card {
        background: rgba(255, 255, 255, 0.92);
        border: 2px solid #dee2e6;
        border-radius: 14px;
        padding: 12px 10px;
        cursor: pointer;
        transition: all 0.2s ease;
        user-select: none;
    }
    .packing-card:hover {
        transform: translateY(-2px);
        border-color: #198754;
    }
    .packing-card.selected {
        background: #dcfce7;
        border-color: #198754;
        box-shadow: 0 4px 12px rgba(25, 135, 84, 0.25);
    }
    .packing-card.item-benar {
        background: #198754 !important;
        color: #fff !important;
        border-color: #198754 !important;
    }
    .packing-card.item-salah {
        background: #dc3545 !important;
        color: #fff !important;
        border-color: #dc3545 !important;
    }

    /* STYLING KHUSUS MODE SPOTTER (BIDIK TARGET DI GAMBAR) */
    .spotter-cursor {
        cursor: crosshair !important;
    }
    #spotter-click-marker {
        position: absolute;
        width: 46px;
        height: 46px;
        border-radius: 50%;
        border: 4px solid #facc15;
        background: rgba(250, 204, 21, 0.35);
        transform: translate(-50%, -50%);
        pointer-events: none;
        box-shadow: 0 0 15px rgba(0, 0, 0, 0.6);
        animation: pulseSpotter 0.8s infinite alternate;
    }
    @keyframes pulseSpotter {
        from { transform: translate(-50%, -50%) scale(0.9); }
        to   { transform: translate(-50%, -50%) scale(1.15); }
    }

    .cursor-pointer { cursor: pointer; }
</style>

<script>
    /* ===================================================================== */
    /* SOUND EFFECT TIMER & SAMBUTAN MASKOT SI ENGGANG SIMULASI              */
    /* ===================================================================== */
    let simAudioCtx = null;
    let sudahSambutSimulasi = false;

    function getAudioCtxSimulasi() {
        if (!simAudioCtx) {
            let AudioCtx = window.AudioContext || window.webkitAudioContext;
            if (AudioCtx) simAudioCtx = new AudioCtx();
        }
        if (simAudioCtx && simAudioCtx.state === 'suspended') {
            simAudioCtx.resume();
        }
        return simAudioCtx;
    }

    function mainkanSuaraDetikTimerSimulasi(isUrgent = false) {
        try {
            let ctx = getAudioCtxSimulasi();
            if (!ctx) return;

            let osc = ctx.createOscillator();
            let gain = ctx.createGain();

            osc.type = isUrgent ? 'square' : 'sine';
            osc.frequency.setValueAtTime(isUrgent ? 980 : 660, ctx.currentTime);

            gain.gain.setValueAtTime(isUrgent ? 0.14 : 0.06, ctx.currentTime);
            gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + (isUrgent ? 0.12 : 0.07));

            osc.connect(gain);
            gain.connect(ctx.destination);
            osc.start();
            osc.stop(ctx.currentTime + (isUrgent ? 0.12 : 0.07));
        } catch(e) {}
    }

    function putarSambutanSimulasi() {
        let kalimatSambutan = "Selamat datang di simulasi interaktif wisata Bengkayang! Pilih karakter wisatawan Anda untuk memulai berbagai misi seru!";
        let imgMaskot = document.getElementById('maskot-simulasi-welcome-img');

        if (typeof suarakanSiEnggang === 'function') {
            suarakanSiEnggang(kalimatSambutan, 'maskot-simulasi-welcome-img');
            return;
        }

        if (!window.speechSynthesis) return;
        window.speechSynthesis.cancel();

        let utterance = new SpeechSynthesisUtterance(kalimatSambutan);
        utterance.lang = 'id-ID';
        utterance.pitch = 1.0;
        utterance.rate = 1.0;

        if (typeof dapatkanSuaraPemanduWanita === 'function') {
            let voicePilihan = dapatkanSuaraPemanduWanita();
            if (voicePilihan) utterance.voice = voicePilihan;
        }

        utterance.onstart = () => {
            if (imgMaskot) imgMaskot.classList.add('maskot-animasi-aktif');
        };
        utterance.onend = () => {
            if (imgMaskot) imgMaskot.classList.remove('maskot-animasi-aktif');
        };

        suarakanSiEnggang(utterance.text, "maskot-gameplay-img");
    }

    document.addEventListener('DOMContentLoaded', () => {
        const containerSim = document.getElementById('container-simulasi');
        if (containerSim) {
            const observerSim = new MutationObserver(() => {
                if (containerSim.style.display !== 'none') {
                    if (!sudahSambutSimulasi) {
                        sudahSambutSimulasi = true;
                        setTimeout(() => {
                            putarSambutanSimulasi();
                        }, 300);
                    }
                } else {
                    sudahSambutSimulasi = false;
                    clearInterval(adventureState.timerInterval);
                }
            });
            observerSim.observe(containerSim, { attributes: true, attributeFilter: ['style'] });
        }
    });

    /* ===================================================================== */
    /* SCRIPT INTERAKSI KLIK-KLIK BACKGROUND SIMULASI                        */
    /* ===================================================================== */
    let toastSimTimeout = null;

    function tampilkanInfoBackgroundSimulasi(pesan) {
        const toast = document.getElementById('sim-bg-toast');
        if (!toast) return;
        toast.innerText = pesan;
        toast.classList.add('show');
        clearTimeout(toastSimTimeout);
        toastSimTimeout = setTimeout(() => {
            toast.classList.remove('show');
        }, 3000);
    }

    function munculkanPartikelSimulasi(x, y, emojiList) {
        const wrapper = document.getElementById('sim-card-body');
        if (!wrapper) return;
        const rect = wrapper.getBoundingClientRect();
        const relX = x - rect.left;
        const relY = y - rect.top;

        for (let i = 0; i < 4; i++) {
            const span = document.createElement('span');
            span.className = 'sim-sparkle-particle';
            span.innerText = emojiList[Math.floor(Math.random() * emojiList.length)];
            const offsetX = (Math.random() - 0.5) * 60;
            const offsetY = (Math.random() - 0.5) * 40;
            span.style.left = (relX + offsetX) + 'px';
            span.style.top = (relY + offsetY) + 'px';
            wrapper.appendChild(span);

            setTimeout(() => span.remove(), 1100);
        }
    }

    function efekKlikBackgroundSimulasi(event) {
        munculkanPartikelSimulasi(event.clientX, event.clientY, ['🍃', '🌿', '🌺', '✨', '🌱']);
    }

    function klikMatahariSimulasi(event) {
        event.stopPropagation();
        const bgLayer = document.getElementById('adventure-bg-wrapper');
        bgLayer.classList.toggle('night-mode');
        const isNight = bgLayer.classList.contains('night-mode');
        munculkanPartikelSimulasi(event.clientX, event.clientY, isNight ? ['🌙', '⭐', '✨'] : ['☀️', '✨', '🌻']);
        tampilkanInfoBackgroundSimulasi(
            isNight
                ? '🌙 Suasana Malam di Bumi Sebalo: Langit berbintang nan sejuk!'
                : '☀️ Suasana Pagi Cerah: Sinar matahari menyinari perbukitan Bengkayang!'
        );
    }

    function klikAwanSimulasi(event) {
        event.stopPropagation();
        munculkanPartikelSimulasi(event.clientX, event.clientY, ['💧', '🌈', '☁️', '💦']);
        tampilkanInfoBackgroundSimulasi('🌈 Hujan tropis menyegarkan hutan & air terjun Riam Ampang!');
    }

    function klikEngangTerbangSimulasi(event) {
        event.stopPropagation();
        const bird = document.getElementById('sim-hornbill-el');
        bird.classList.add('boost-speed');
        munculkanPartikelSimulasi(event.clientX, event.clientY, ['🪶', '✨', '🦅']);
        tampilkanInfoBackgroundSimulasi('🦅 Burung Engang (Rangkong): Maskot kebanggaan & penjaga rimba Kalimantan!');
        setTimeout(() => bird.classList.remove('boost-speed'), 3500);
    }

    function klikKupuSimulasi(event) {
        event.stopPropagation();
        munculkanPartikelSimulasi(event.clientX, event.clientY, ['🦋', '🌸', '🌺']);
        tampilkanInfoBackgroundSimulasi('🦋 Kupu-kupu Hutan Tropis Bengkayang menari di antara bunga!');
    }

    function klikRumahBalukSimulasi(event) {
        event.stopPropagation();
        munculkanPartikelSimulasi(event.clientX, event.clientY, ['🏛️', '✨', '🪵']);
        tampilkanInfoBackgroundSimulasi('🏛️ Rumah Adat Baluk: Arsitektur sakral bertiang tinggi di Kampung Adat Bung Kapuak!');
    }

    function klikRumahBetangSimulasi(event) {
        event.stopPropagation();
        munculkanPartikelSimulasi(event.clientX, event.clientY, ['🏡', '✨', '🎭']);
        tampilkanInfoBackgroundSimulasi('🏡 Rumah Betang Dayak: Simbol kebersamaan & kerukunan masyarakat adat Bengkayang!');
    }

    function klikSatwaSimulasi(event, el, pesan) {
        event.stopPropagation();
        el.classList.remove('sim-animal-jump');
        void el.offsetWidth;
        el.classList.add('sim-animal-jump');
        munculkanPartikelSimulasi(event.clientX, event.clientY, ['💚', '🍃', '✨']);
        tampilkanInfoBackgroundSimulasi(pesan);
    }

    /* ===================================================================== */
    /* MULTI-MODE SIMULASI INTERAKTIF (PER KARAKTER & ACAK OTOMATIS)         */
    /* ===================================================================== */
    const DURASI_TEBAK_DETIK = 50;

    let adventureState = {
        karakter: null,
        poin: 0,
        currentStageIndex: 0,
        unlockedStages: [],
        completedStages: [],
        timerInterval: null,
        autoNextTimeout: null,
        timeLeft: DURASI_TEBAK_DETIK,
        hintUsed: false,
        stageSelesai: false,
        packingSelected: [],
        urutanSelected: []
    };

    let stagesAktif = [];

    function acakArray(array) {
        let hasil = [...array];
        for (let i = hasil.length - 1; i > 0; i--) {
            const j = Math.floor(Math.random() * (i + 1));
            [hasil[i], hasil[j]] = [hasil[j], hasil[i]];
        }
        return hasil;
    }

    const bankSoalKarakter = {
        'Fotografer': [
            {
                tipe: 'packing',
                nama: 'Persiapan Tas Kamera Bahari',
                kategori: 'Simulasi Packing Gear',
                ikon: '🎒',
                edukasi: 'Memotret di Pulau Lemukutan dan Randayan membutuhkan perlindungan ekstra terhadap air laut dan sinar matahari terik.',
                foto: '<?= base_url("assets/images/pulau lemukutan.jpg"); ?>',
                caption: 'Misi 1: Siapkan 3 Perlengkapan Fotografi Bahari',
                petunjuk: 'Pilih TEPAT 3 perlengkapan yang wajib dibawa Fotografer Bahari sebelum naik kapal ke Pulau Lemukutan!',
                hint: 'Pilih kamera tahan air/housing, pelindung barang dari cipratan ombak, dan baterai cadangan.',
                items: [
                    { id: 'f1', ikon: '📷', nama: 'Kamera + Underwater Case', benar: true },
                    { id: 'f2', ikon: '🎒', nama: 'Dry Bag Anti-Air', benar: true },
                    { id: 'f3', ikon: '🔋', nama: 'Baterai & Memory Cadangan', benar: true },
                    { id: 'f4', ikon: '🧥', nama: 'Jaket Bulu Tebal Kutub', benar: false },
                    { id: 'f5', ikon: '⛸️', nama: 'Sepatu Seluncur Es', benar: false },
                    { id: 'f6', ikon: '🖨️', nama: 'Mesin Printer Kantor Besar', benar: false }
                ],
                penjelasanBenar: 'Sempurna! Underwater case, dry bag, dan baterai cadangan adalah perlengkapan wajib fotografer pulau!',
                penjelasanSalah: 'Masih ada perlengkapan yang kurang pas untuk memotret di pulau tropis.'
            },
            {
                tipe: 'spotter',
                nama: 'Pulau Randayan (Spot Foto)',
                kategori: 'Simulasi Bidik Objek Foto',
                ikon: '🎯',
                edukasi: 'Pulau Randayan memiliki perairan tepi pantai yang jernih dan dermaga kayu estetik untuk komposisi foto.',
                foto: '<?= base_url("assets/images/Pulau_Randayan.jpg"); ?>',
                caption: 'Misi 2: Klik Langsung Area Perairan / Pesisir pada Foto!',
                petunjuk: 'Arahkan bidikan kameramu! Klik langsung pada area PERAIRAN / PANTAI pada gambar di atas untuk mengambil foto!',
                hint: 'Arahkan kursor dan klik bagian air laut / pesisir pada foto Pulau Randayan.',
                targetArea: { xMin: 5, xMax: 95, yMin: 35, yMax: 95 },
                penjelasanBenar: 'Jepretan sempurna! Komposisi pencahayaan perairan Pulau Randayan berhasil ditangkap dengan tajam!',
                penjelasanSalah: 'Bidikan meleset dari area perairan pantai! Coba klik pada bagian laut atau pesisir gambar.'
            },
            {
                tipe: 'urutan',
                nama: 'Alur Hunting Foto Sunset',
                kategori: 'Simulasi Rencana Pemotretan',
                ikon: '🌅',
                edukasi: 'Pemotretan golden hour di tepi laut membutuhkan persiapan waktu dan pengaturan kamera sebelum matahari tenggelam.',
                foto: '<?= base_url("assets/images/pemandangan_bengkayang.jpg"); ?>',
                caption: 'Misi 3: Susun 3 Langkah Hunting Foto Sunset',
                petunjuk: 'Klik 3 kartu langkah di bawah ini secara BERURUTAN dari awal hingga selesai memotret!',
                hint: 'Mulai dari menyiapkan kamera, membidik saat sunset, lalu mengamankan kartu memori.',
                langkah: [
                    { urutan: 1, teks: 'Siapkan kamera & tripod' },
                    { urutan: 2, teks: 'Bidik foto saat Sunset' },
                    { urutan: 3, teks: 'Simpan kartu memori ke Dry Bag' }
                ],
                penjelasanBenar: 'Alur kerja fotografer profesional! Singkat, rapi, dan tepat waktu!',
                penjelasanSalah: 'Urutan langkah belum tepat. Awali dari persiapan alat sebelum memotret.'
            },
            {
                tipe: 'quiz',
                nama: 'Pulau Lemukutan',
                kategori: 'Identifikasi Visual Bawah Laut',
                ikon: '🐠',
                edukasi: 'Pulau Lemukutan terkenal dengan keindahan ekosistem terumbu karangnya yang mudah dijangkau dari tepi pantai.',
                foto: '<?= base_url("assets/images/pulau lemukutan.jpg"); ?>',
                caption: 'Misi 4: Tebak Objek Unggulan Lemukutan',
                petunjuk: 'Berdasarkan kejernihan air pada gambar, objek wisata bawah laut apa yang paling ikonik di Pulau Lemukutan?',
                hint: 'Ekosistem laut berwarna-warni tempat hidup berbagai ikan hias.',
                opsi: [
                    { teks: 'Taman Terumbu Karang & Biota Laut Tropis', benar: true, poin: 25, penjelasan: 'Tepat sekali! Lemukutan adalah destinasi unggulan konservasi terumbu karang di Bengkayang.' },
                    { teks: 'Bangkai Kapal Selam Nuklir', benar: false, poin: 0, penjelasan: 'Kurang tepat! Perairan Lemukutan adalah habitat terumbu karang alami.' },
                    { teks: 'Gua Es Bawah Laut', benar: false, poin: 0, penjelasan: 'Salah! Perairan Bengkayang beriklim tropis hangat.' }
                ]
            }
        ],

        'Backpacker': [
            {
                tipe: 'packing',
                nama: 'Packing Ransel Rimba & Riam',
                kategori: 'Simulasi Packing Backpacker',
                ikon: '🎒',
                edukasi: 'Menjelajah air terjun Riam Ampang dan hutan tropis Bengkayang membutuhkan barang ringkas, ringan, dan tahan basah.',
                foto: '<?= base_url("assets/images/foto_riam_ampang (2).jpg"); ?>',
                caption: 'Misi 1: Pilih 3 Barang Wajib di Ransel Backpacker',
                petunjuk: 'Pilih TEPAT 3 perlengkapan yang paling dibutuhkan Backpacker Rimba saat trekking ke Riam Ampang!',
                hint: 'Pilih alas kaki anti-selip, botol minum, dan tas anti-air untuk melewati bebatuan sungai.',
                items: [
                    { id: 'b1', ikon: '🥾', nama: 'Sandal Gunung Anti-Selip', benar: true },
                    { id: 'b2', ikon: '💧', nama: 'Botol Minum Isi Ulang', benar: true },
                    { id: 'b3', ikon: '🎒', nama: 'Cover Bag / Dry Bag', benar: true },
                    { id: 'b4', ikon: '🧳', nama: 'Koper Roda Keras Ukuran XL', benar: false },
                    { id: 'b5', ikon: '👠', nama: 'Sepatu Hak Tinggi Pesta', benar: false },
                    { id: 'b6', ikon: '🛋️', nama: 'Sofa Lipat Ruang Tamu', benar: false }
                ],
                penjelasanBenar: 'Mantap! Ranselmu ringan, ringkas, dan siap menaklukkan jalur trekking hutan dan riam!',
                penjelasanSalah: 'Ada barang yang menyulitkan perjalanan trekking di hutan! Pilih ulang barang yang praktis.'
            },
            {
                tipe: 'urutan',
                nama: 'Rute Penyeberangan ke Pulau',
                kategori: 'Simulasi Navigasi Rute',
                ikon: '🚤',
                edukasi: 'Perjalanan backpacker menuju gugusan pulau di Bengkayang dimulai dari jalur darat menuju dermaga penyeberangan.',
                foto: '<?= base_url("assets/images/pulau lemukutan.jpg"); ?>',
                caption: 'Misi 2: Susun 3 Langkah Rute ke Pulau',
                petunjuk: 'Susun 3 urutan perjalanan yang benar menuju penginapan warga di Pulau Lemukutan!',
                hint: 'Mulai dari naik kapal di dermaga, menyeberang laut, lalu check-in homestay.',
                langkah: [
                    { urutan: 1, teks: 'Naik kapal di Dermaga Teluk Suak' },
                    { urutan: 2, teks: 'Menyeberang laut ke pulau' },
                    { urutan: 3, teks: 'Check-in di homestay warga' }
                ],
                penjelasanBenar: 'Navigasi rute akurat! Kamu berhasil tiba di pulau dengan aman dan hemat biaya.',
                penjelasanSalah: 'Urutan rute perjalanan belum pas. Awali dari dermaga keberangkatan.'
            },
            {
                tipe: 'spotter',
                nama: 'Riam Ampang (Titik Aman)',
                kategori: 'Simulasi Observasi Lokasi',
                ikon: '💧',
                edukasi: 'Riam Ampang memiliki aliran air bertingkat dan bebatuan alami yang dikelilingi pepohonan rindang.',
                foto: '<?= base_url("assets/images/foto_riam_ampang (2).jpg"); ?>',
                caption: 'Misi 3: Klik Area Aliran Air Terjun pada Gambar!',
                petunjuk: 'Amati foto Riam Ampang! Klik langsung pada bagian ALIRAN AIR TERJUN untuk mengecek kejernihan airnya!',
                hint: 'Klik pada bagian curahan air yang mengalir di tengah gambar.',
                targetArea: { xMin: 15, xMax: 85, yMin: 15, yMax: 90 },
                penjelasanBenar: 'Tepat sekali! Aliran air Riam Ampang sangat jernih dan segar langsung dari pegunungan!',
                penjelasanSalah: 'Klik tepat pada bagian aliran air terjun di gambar.'
            },
            {
                tipe: 'quiz',
                nama: 'Etika Backpacker Rimba',
                kategori: 'Konservasi Alam',
                ikon: '🌿',
                edukasi: 'Kelestarian hutan dan riam Bengkayang bergantung pada kesadaran pengunjung menjaga kebersihan.',
                foto: '<?= base_url("assets/images/pemandangan_bengkayang.jpg"); ?>',
                caption: 'Misi 4: Prinsip Utama Wisata Alam',
                petunjuk: 'Apa aturan utama "Leave No Trace" yang wajib dipatuhi backpacker saat berkemah di alam terbuka?',
                hint: 'Jangan tinggalkan apapun selain jejak kaki.',
                opsi: [
                    { teks: 'Membawa Pulang Kembali Seluruh Sampah Pribadi', benar: true, poin: 25, penjelasan: 'Hebat! Alam Bengkayang tetap bersih berkat kepedulian wisatawan.' },
                    { teks: 'Mengubur Sampah Plastik di Tanah Hutan', benar: false, poin: 0, penjelasan: 'Salah! Plastik tidak dapat terurai oleh tanah hutan.' },
                    { teks: 'Meninggalkan Sisa Api Unggun Menyala', benar: false, poin: 0, penjelasan: 'Sangat berbahaya karena dapat memicu kebakaran hutan!' }
                ]
            }
        ],

        'Penjelajah': [
            {
                tipe: 'packing',
                nama: 'Logistik Pendakian Gunung Bawang',
                kategori: 'Simulasi Survival & Pendakian',
                ikon: '🧗‍♂️',
                edukasi: 'Gunung Bawang memiliki ketinggian lebih dari 1.400 mdpl dengan suhu dingin berkabut dan hutan lumut yang lebat.',
                foto: '<?= base_url("assets/images/gunung_bawang (3).jpg"); ?>',
                caption: 'Misi 1: Pilih 3 Perlengkapan Wajib Pendakian Puncak',
                petunjuk: 'Pilih TEPAT 3 perlengkapan keselamatan yang wajib disiapkan Penjelajah Alam sebelum mendaki Gunung Bawang!',
                hint: 'Pilih penerangan malam, pelindung suhu dingin, dan alat navigasi/P3K.',
                items: [
                    { id: 'p1', ikon: '🔦', nama: 'Headlamp / Senter Kepala', benar: true },
                    { id: 'p2', ikon: '🧥', nama: 'Jaket Gunung Tahan Angin', benar: true },
                    { id: 'p3', ikon: '🩹', nama: 'Kotak P3K & Kompas', benar: true },
                    { id: 'p4', ikon: '🩴', nama: 'Sandal Jepit Tipis Kamar Mandi', benar: false },
                    { id: 'p5', ikon: '📺', nama: 'Televisi Tabung 21 Inch', benar: false },
                    { id: 'p6', ikon: '🎱', nama: 'Bola Biliar Satu Set', benar: false }
                ],
                penjelasanBenar: 'Persiapan pendaki tangguh! Headlamp, jaket gunung, dan P3K sangat krusial di jalur Gunung Bawang.',
                penjelasanSalah: 'Periksa kembali barang bawaanmu! Hindari membawa barang berat yang tidak berguna untuk mendaki.'
            },
            {
                tipe: 'urutan',
                nama: 'Prosedur Keselamatan Pendakian',
                kategori: 'Simulasi SOP Pendakian',
                ikon: '🧭',
                edukasi: 'Setiap pendakian ke Bukit Sepancong maupun Gunung Bawang wajib mengikuti prosedur keselamatan standar.',
                foto: '<?= base_url("assets/images/bukit_sepancong.jpg"); ?>',
                caption: 'Misi 2: Susun 3 Langkah Pendakian Aman',
                petunjuk: 'Susun 3 urutan langkah pendakian dari registrasi hingga turun kembali dengan selamat!',
                hint: 'Mulai dari lapor di posko, mendaki bersama pemandu, lalu turun dan lapor pulang.',
                langkah: [
                    { urutan: 1, teks: 'Lapor registrasi di Posko Pendakian' },
                    { urutan: 2, teks: 'Mendaki jalur puncak bersama pemandu' },
                    { urutan: 3, teks: 'Turun gunung & lapor pulang' }
                ],
                penjelasanBenar: 'SOP pendakian sempurna! Keselamatan tim selalu menjadi prioritas utama penjelajah alam.',
                penjelasanSalah: 'Urutan keselamatan masih tertukar. Selalu awali dengan registrasi di posko.'
            },
            {
                tipe: 'spotter',
                nama: 'Bukit Sepancong (Puncak Awan)',
                kategori: 'Simulasi Identifikasi Lanskap',
                ikon: '⛰️',
                edukasi: 'Bukit Sepancong menyajikan hamparan perbukitan hijau yang diselimuti lautan awan pada pagi hari.',
                foto: '<?= base_url("assets/images/bukit_sepancong.jpg"); ?>',
                caption: 'Misi 3: Klik Area Puncak / Langit Awan Bukit Sepancong!',
                petunjuk: 'Amati panorama Bukit Sepancong! Klik pada bagian PUNCAK BUKIT atau HAMPARAN AWAN di bagian atas foto!',
                hint: 'Klik pada area puncak perbukitan atau gumpalan awan di bagian atas gambar.',
                targetArea: { xMin: 5, xMax: 95, yMin: 5, yMax: 65 },
                penjelasanBenar: 'Luar biasa! Dari titik puncak inilah penjelajah dapat menyaksikan samudra awan Bengkayang!',
                penjelasanSalah: 'Arahkan klik ke bagian atas foto tempat puncak bukit dan hamparan awan berada.'
            },
            {
                tipe: 'quiz',
                nama: 'Keanekaragaman Hayati Bengkayang',
                kategori: 'Wawasan Rimba Kalimantan',
                ikon: '🦧',
                edukasi: 'Hutan pegunungan Bengkayang merupakan rumah bagi berbagai flora dan fauna endemik Pulau Kalimantan.',
                foto: '<?= base_url("assets/images/gunung_bawang (3).jpg"); ?>',
                caption: 'Misi 4: Pengetahuan Ekosistem Pegunungan',
                petunjuk: 'Mengapa kawasan Gunung Bawang disebut sebagai paru-paru hijau penting bagi Kabupaten Bengkayang?',
                hint: 'Berkaitan dengan sumber air bersih, oksigen, dan habitat satwa.',
                opsi: [
                    { teks: 'Menjadi Daerah Resapan Air & Habitat Satwa Langka', benar: true, poin: 25, penjelasan: 'Tepat sekali! Hutan Gunung Bawang menjaga ketersediaan air sungai dan kelestarian satwa.' },
                    { teks: 'Menjadi Pusat Pertambangan Pasir Laut', benar: false, poin: 0, penjelasan: 'Salah! Gunung Bawang adalah kawasan hutan pegunungan.' },
                    { teks: 'Menjadi Lahan Parkir Kendaraan Berat', benar: false, poin: 0, penjelasan: 'Bukan! Kawasan ini merupakan benteng konservasi alam.' }
                ]
            }
        ],

        'PecintaBudaya': [
            {
                tipe: 'spotter',
                nama: 'Kampung Adat Bung Kapuak',
                kategori: 'Simulasi Observasi Arsitektur',
                ikon: '🏛️',
                edukasi: 'Rumah Adat Baluk memiliki struktur tiang tinggi yang menjulang sebagai simbol kedekatan dengan Sang Pencipta dan leluhur.',
                foto: '<?= base_url("assets/images/Bung_Kapuak.jpg"); ?>',
                caption: 'Misi 1: Klik Langsung Bangunan Rumah Adat Baluk pada Foto!',
                petunjuk: 'Perhatikan foto Kampung Adat Bung Kapuak! Klik langsung pada bangunan RUMAH ADAT BALUK di foto tersebut!',
                hint: 'Klik pada bagian atap atau badan bangunan rumah adat kayu di tengah foto.',
                targetArea: { xMin: 15, xMax: 85, yMin: 10, yMax: 90 },
                penjelasanBenar: 'Tepat sekali! Arsitektur Rumah Baluk yang megah ini menjadi kebanggaan warisan budaya Bengkayang!',
                penjelasanSalah: 'Coba klik langsung tepat di bagian bangunan rumah adat pada gambar.'
            },
            {
                tipe: 'urutan',
                nama: 'Tata Krama Berkunjung ke Kampung Adat',
                kategori: 'Simulasi Etika Budaya',
                ikon: '🙏',
                edukasi: 'Setiap pengunjung yang datang ke situs budaya wajib menghormati tata krama dan aturan adat masyarakat setempat.',
                foto: '<?= base_url("assets/images/Bung_Kapuak.jpg"); ?>',
                caption: 'Misi 2: Susun 3 Langkah Tata Krama Adat',
                petunjuk: 'Susun 3 urutan sikap sopan santun wisatawan saat berkunjung ke Kampung Adat Bung Kapuak!',
                hint: 'Mulai dari meminta izin kepada Tetua Adat, mematuhi aturan lokal, lalu berpamitan pulang.',
                langkah: [
                    { urutan: 1, teks: 'Minta izin kepada Tetua Adat' },
                    { urutan: 2, teks: 'Patuhi aturan & pantangan lokal' },
                    { urutan: 3, teks: 'Berpamitan sopan sebelum pulang' }
                ],
                penjelasanBenar: 'Sangat berbudaya! Etika berkunjung yang baik membuat wisatawan dihormati oleh masyarakat lokal.',
                penjelasanSalah: 'Urutan etika berkunjung belum tepat. Selalu awali dengan meminta izin kepada Tetua Adat.'
            },
            {
                tipe: 'packing',
                nama: 'Bekal Kunjungan Festival Budaya',
                kategori: 'Simulasi Persiapan Kunjungan',
                ikon: '🎭',
                edukasi: 'Menghadiri upacara adat seperti Gawai Nyobeng membutuhkan kesiapan pakaian yang sopan dan catatan budaya.',
                foto: '<?= base_url("assets/images/gawai_adat_nyobeng.jpg"); ?>',
                caption: 'Misi 3: Pilih 3 Barang yang Tepat Dibawa ke Festival Adat',
                petunjuk: 'Pilih TEPAT 3 barang yang sopan dan bermanfaat dibawa saat menghadiri ritual Gawai Adat Nyobeng!',
                hint: 'Pilih pakaian sopan, buku catatan/kamera, dan botol minum pribadi.',
                items: [
                    { id: 'c1', ikon: '👕', nama: 'Pakaian Sopan & Rapi', benar: true },
                    { id: 'c2', ikon: '📓', nama: 'Buku Catatan & Kamera', benar: true },
                    { id: 'c3', ikon: '🍶', nama: 'Botol Minum Pribadi', benar: true },
                    { id: 'c4', ikon: '🩳', nama: 'Pakaian Renang Pantai', benar: false },
                    { id: 'c5', ikon: '📢', nama: 'Toa / Pengeras Suara Pribadi', benar: false },
                    { id: 'c6', ikon: '🎨', nama: 'Cat Semprot Grafiti', benar: false }
                ],
                penjelasanBenar: 'Tepat sekali! Berpakaian sopan dan menjaga ketenangan adalah wujud penghormatan pada upacara sakral.',
                penjelasanSalah: 'Ada barang yang tidak pantas dibawa ke upacara adat yang sakral! Pilih ulang barang yang sopan.'
            },
            {
                tipe: 'quiz',
                nama: 'Gawai Adat Nyobeng',
                kategori: 'Makna Tradisi Leluhur',
                ikon: '🌾',
                edukasi: 'Gawai Adat Nyobeng di Sebujit rutin digelar setiap bulan Juni dan menjadi daya tarik wisata budaya mancanegara.',
                foto: '<?= base_url("assets/images/gawai_adat_nyobeng.jpg"); ?>',
                caption: 'Misi 4: Filosofi Ritual Nyobeng',
                petunjuk: 'Apa tujuan utama pelaksanaan upacara sakral Gawai Adat Nyobeng oleh masyarakat Dayak Bidayuh?',
                hint: 'Berkaitan dengan rasa syukur atas hasil panen dan doa keselamatan.',
                opsi: [
                    { teks: 'Wujud Syukur Atas Panen, Perdamaian & Tolak Bala', benar: true, poin: 25, penjelasan: 'Luar biasa! Nyobeng adalah warisan budaya takbenda yang sarat makna syukur dan persaudaraan.' },
                    { teks: 'Kompetisi Balap Perahu Motor Modern', benar: false, poin: 0, penjelasan: 'Salah! Nyobeng adalah ritual adat ucapan syukur.' },
                    { teks: 'Pameran Teknologi Robotika', benar: false, poin: 0, penjelasan: 'Kurang tepat! Ini merupakan tradisi sakral leluhur.' }
                ]
            }
        ]
    };

    const dataStagesAdventure = bankSoalKarakter['Fotografer'];

    function bukaZoomGambarTantangan() {
        const src = document.getElementById('game-foto-tantangan').src;
        const caption = document.getElementById('game-caption-foto').innerText;
        document.getElementById('img-zoom-fullscreen').src = src;
        document.getElementById('caption-zoom-fullscreen').innerText = caption;
        document.getElementById('modal-zoom-gambar-game').style.display = 'flex';
    }

    function tutupZoomGambarTantangan() {
        document.getElementById('modal-zoom-gambar-game').style.display = 'none';
    }

    function bacaTeksSoalSimulasi(teksSoal) {
        if (!window.speechSynthesis) return;

        if (typeof hentikanSuaraEngang === 'function') {
            hentikanSuaraEngang();
        } else {
            window.speechSynthesis.cancel();
        }

        let utterance = new SpeechSynthesisUtterance(teksSoal || "");
        utterance.lang = 'id-ID';
        utterance.pitch = 1.0;
        utterance.rate = 1.0;

        if (typeof dapatkanSuaraPemanduWanita === 'function') {
            let voicePilihan = dapatkanSuaraPemanduWanita();
            if (voicePilihan) utterance.voice = voicePilihan;
        }

        let imgMaskot = document.getElementById('maskot-gameplay-img');
        utterance.onstart = () => {
            if (imgMaskot) imgMaskot.classList.add('maskot-animasi-aktif');
        };
        utterance.onend = () => {
            if (imgMaskot) imgMaskot.classList.remove('maskot-animasi-aktif');
        };

        suarakanSiEnggang(utterance.text, "maskot-gameplay-img");
    }

    function ulangSuaraSoalSimulasi() {
        let curData = stagesAktif[adventureState.currentStageIndex];
        if (curData) {
            bacaTeksSoalSimulasi(curData.petunjuk);
        }
    }

    function pilihKarakter(nama, ikon) {
        adventureState.karakter = { nama, ikon };
        document.querySelectorAll('.card-karakter').forEach(el => el.classList.remove('terpilih'));
        let cardEl = document.getElementById('char-' + nama);
        if (cardEl) cardEl.classList.add('terpilih');
        document.getElementById('btn-mulai-petualangan').disabled = false;
    }

    function siapkanSoalUntukKarakter(namaKarakter) {
        let soalKarakter = bankSoalKarakter[namaKarakter] || bankSoalKarakter['Fotografer'];
        stagesAktif = acakArray(soalKarakter).map(stage => {
            let salinan = { ...stage };
            if (salinan.opsi) salinan.opsi = acakArray(salinan.opsi);
            if (salinan.items) salinan.items = acakArray(salinan.items);
            if (salinan.langkah) salinan.langkah = acakArray(salinan.langkah);
            return salinan;
        });

        let total = stagesAktif.length;
        adventureState.poin = 0;
        adventureState.currentStageIndex = 0;
        adventureState.unlockedStages = new Array(total).fill(false);
        adventureState.unlockedStages[0] = true;
        adventureState.completedStages = new Array(total).fill(false);
    }

    function mulaiAdventureMap() {
        if (!adventureState.karakter) return;
        if (typeof hentikanSuaraEngang === 'function') hentikanSuaraEngang();

        siapkanSoalUntukKarakter(adventureState.karakter.nama);

        document.getElementById('box-finish-adventure').style.display = 'none';
        document.getElementById('sim-stage-karakter').style.display = 'none';
        document.getElementById('sim-stage-gameplay').style.display = 'none';
        document.getElementById('sim-stage-hasil').style.display = 'none';
        document.getElementById('sim-stage-map').style.display = 'block';

        document.getElementById('badge-karakter-aktif').innerText = `Petualang: ${adventureState.karakter.ikon} ${adventureState.karakter.nama}`;
        renderStatusMapUI();
    }

    function renderStatusMapUI() {
        if (!stagesAktif || stagesAktif.length === 0) {
            if (!adventureState.karakter) adventureState.karakter = { nama: 'Fotografer', ikon: '📸' };
            siapkanSoalUntukKarakter(adventureState.karakter.nama);
        }

        document.getElementById('text-skor-adventure').innerText = adventureState.poin;
        let container = document.getElementById('container-stage-list');
        container.innerHTML = '';
        let semuaStageDone = true;

        const labelMode = {
            'packing': '🎒 Packing Gear',
            'spotter': '🎯 Bidik Objek',
            'urutan':  '📋 Susun Rute',
            'quiz':    '🖼️ Tebak Gambar'
        };

        stagesAktif.forEach((stg, i) => {
            let isUnlocked = adventureState.unlockedStages[i];
            let isCompleted = adventureState.completedStages[i];
            if (!isCompleted) semuaStageDone = false;

            let cardClass = 'card border-2 p-3 rounded-4 shadow-sm stage-card text-center glass-panel ';
            let badgeHtml = '';
            let btnHtml = '';

            if (isCompleted) {
                badgeHtml = `<span class="badge bg-success position-absolute top-0 start-50 translate-middle px-3 py-1 rounded-pill">✓ Selesai</span>`;
                btnHtml = `<button class="btn btn-sm btn-outline-success bg-white w-100 rounded-pill fw-bold" onclick="masukKeStage(${i})">🔄 Main Lagi</button>`;
            } else if (isUnlocked) {
                cardClass += 'stage-aktif ';
                badgeHtml = `<span class="badge bg-warning text-dark position-absolute top-0 start-50 translate-middle px-3 py-1 rounded-pill">⭐ Stage Aktif</span>`;
                btnHtml = `<button class="btn btn-sm btn-success w-100 rounded-pill fw-bold shadow-sm" onclick="masukKeStage(${i})">🎮 Mulai Misi</button>`;
            } else {
                cardClass += 'opacity-75 ';
                badgeHtml = `<span class="badge bg-secondary position-absolute top-0 start-50 translate-middle px-3 py-1 rounded-pill">🔒 Terkunci</span>`;
                btnHtml = `<button class="btn btn-sm btn-secondary w-100 rounded-pill fw-bold" disabled>🔒 Terkunci</button>`;
            }

            let col = document.createElement('div');
            col.className = 'col-6 col-md-3';
            col.innerHTML = `
                <div class="${cardClass}" id="card-stage-${i}">
                    ${badgeHtml}
                    <div class="fs-1 my-2">${stg.ikon}</div>
                    <span class="badge bg-success bg-opacity-10 text-success mb-1" style="font-size: 0.68rem;">${labelMode[stg.tipe] || 'Misi'}</span>
                    <h6 class="fw-bold text-dark mb-1">${stg.nama}</h6>
                    <small class="text-dark d-block mb-3" style="font-size: 0.7rem;">${stg.kategori}</small>
                    ${btnHtml}
                </div>
            `;
            container.appendChild(col);
        });

        if (semuaStageDone && stagesAktif.length > 0) {
            document.getElementById('box-finish-adventure').style.display = 'block';
        }
    }

    function masukKeStage(indexStage) {
        clearTimeout(adventureState.autoNextTimeout);
        tutupZoomGambarTantangan();
        document.getElementById('overlay-waktu-habis').style.display = 'none';

        if (!stagesAktif || stagesAktif.length === 0) {
            if (!adventureState.karakter) {
                adventureState.karakter = { nama: 'Fotografer', ikon: '📸' };
            }
            siapkanSoalUntukKarakter(adventureState.karakter.nama);
        }

        if (indexStage < 0 || indexStage >= stagesAktif.length) {
            indexStage = 0;
        }

        adventureState.currentStageIndex = indexStage;
        adventureState.hintUsed = false;
        adventureState.stageSelesai = false;
        adventureState.packingSelected = [];
        adventureState.urutanSelected = [];

        let data = stagesAktif[indexStage];

        document.getElementById('sim-stage-karakter').style.display = 'none';
        document.getElementById('sim-stage-map').style.display = 'none';
        document.getElementById('sim-stage-hasil').style.display = 'none';
        document.getElementById('sim-stage-gameplay').style.display = 'block';

        document.getElementById('badge-stage-title').innerText = `Stage ${indexStage + 1} dari ${stagesAktif.length}`;
        document.getElementById('game-nama-lokasi').innerText = `${data.nama} (${data.kategori})`;
        document.getElementById('game-deskripsi-lokasi').innerText = data.edukasi;

        const imgEl = document.getElementById('game-foto-tantangan');
        imgEl.src = data.foto;
        document.getElementById('game-caption-foto').innerText = data.caption;
        document.getElementById('game-petunjuk-soal').innerText = data.petunjuk;

        document.getElementById('box-hint-engang').style.display = 'none';
        document.getElementById('text-hint-content').innerText = data.hint;
        document.getElementById('btn-minta-hint').disabled = false;
        document.getElementById('box-feedback-tebakan').style.display = 'none';

        document.getElementById('arena-mode-quiz').style.display = 'none';
        document.getElementById('arena-mode-packing').style.display = 'none';
        document.getElementById('arena-mode-urutan').style.display = 'none';
        document.getElementById('spotter-click-marker').style.display = 'none';
        imgEl.classList.remove('spotter-cursor');
        document.getElementById('btn-zoom-foto').style.display = 'inline-block';

        const judulModeEl = document.getElementById('game-mode-judul');

        if (data.tipe === 'packing') {
            judulModeEl.innerHTML = `<i class="fas fa-suitcase-rolling me-2"></i>Simulasi Packing Perlengkapan`;
            renderArenaPacking(data);
        } else if (data.tipe === 'spotter') {
            judulModeEl.innerHTML = `<i class="fas fa-crosshairs me-2"></i>Simulasi Bidik Objek pada Gambar`;
            imgEl.classList.add('spotter-cursor');
            document.getElementById('btn-zoom-foto').style.display = 'none';
        } else if (data.tipe === 'urutan') {
            judulModeEl.innerHTML = `<i class="fas fa-sort-numeric-down me-2"></i>Simulasi Susun Urutan Aksi`;
            renderArenaUrutan(data);
        } else {
            judulModeEl.innerHTML = `<i class="fas fa-question-circle me-2"></i>Tebak Gambar Wisata`;
            renderArenaQuiz(data);
        }

        mulaiTimerStage();

        setTimeout(() => {
            bacaTeksSoalSimulasi(data.petunjuk);
        }, 400);
    }

    /* ===================================================================== */
    /* RENDER & LOGIKA 4 MODE MINI-GAME                                      */
    /* ===================================================================== */

    function renderArenaQuiz(data) {
        let container = document.getElementById('arena-mode-quiz');
        container.innerHTML = '';
        container.style.display = 'flex';
        const hurufOpsi = ['A', 'B', 'C', 'D'];

        data.opsi.forEach((opsi, idx) => {
            let col = document.createElement('div');
            col.className = 'col-12';
            col.innerHTML = `
                <button type="button" class="btn btn-outline-dark w-100 p-3 rounded-3 btn-opsi-tebak" id="btn-opsi-${idx}" onclick="eksekusiTebakanQuiz(${idx})">
                    <i class="fas fa-image me-2 text-success"></i> <strong>${hurufOpsi[idx]}.</strong> ${opsi.teks}
                </button>
            `;
            container.appendChild(col);
        });
    }

    function eksekusiTebakanQuiz(indexOpsi) {
        if (adventureState.stageSelesai) return;
        let data = stagesAktif[adventureState.currentStageIndex];
        let pilihan = data.opsi[indexOpsi];

        document.querySelectorAll('.btn-opsi-tebak').forEach(btn => btn.disabled = true);
        let chosenBtn = document.getElementById('btn-opsi-' + indexOpsi);

        if (pilihan.benar) {
            chosenBtn.classList.add('jawaban-benar');
            selesaikanStageDenganHasil(true, pilihan.poin || 25, pilihan.penjelasan);
        } else {
            chosenBtn.classList.add('jawaban-salah');
            selesaikanStageDenganHasil(false, 0, pilihan.penjelasan);
        }
    }

    function renderArenaPacking(data) {
        document.getElementById('arena-mode-packing').style.display = 'block';
        document.getElementById('packing-count-text').innerText = '0 / 3';
        document.getElementById('btn-submit-packing').disabled = true;

        let grid = document.getElementById('packing-items-grid');
        grid.innerHTML = '';

        data.items.forEach(item => {
            let col = document.createElement('div');
            col.className = 'col-6 col-md-4';
            col.innerHTML = `
                <div class="packing-card text-center h-100" id="pack-item-${item.id}" onclick="toggleItemPacking('${item.id}')">
                    <div class="fs-2 mb-1">${item.ikon}</div>
                    <div class="fw-semibold small">${item.nama}</div>
                </div>
            `;
            grid.appendChild(col);
        });
    }

    function toggleItemPacking(itemId) {
        if (adventureState.stageSelesai) return;
        const idx = adventureState.packingSelected.indexOf(itemId);
        const card = document.getElementById('pack-item-' + itemId);

        if (idx > -1) {
            adventureState.packingSelected.splice(idx, 1);
            card.classList.remove('selected');
        } else {
            if (adventureState.packingSelected.length >= 3) {
                tampilkanInfoBackgroundSimulasi('⚠️ Maksimal 3 perlengkapan yang bisa dimasukkan ke ransel!');
                return;
            }
            adventureState.packingSelected.push(itemId);
            card.classList.add('selected');
        }

        const jumlah = adventureState.packingSelected.length;
        document.getElementById('packing-count-text').innerText = `${jumlah} / 3`;
        document.getElementById('btn-submit-packing').disabled = (jumlah !== 3);
    }

    function periksaJawabanPacking() {
        if (adventureState.stageSelesai) return;
        let data = stagesAktif[adventureState.currentStageIndex];
        document.getElementById('btn-submit-packing').disabled = true;

        let jumlahBenar = 0;
        data.items.forEach(item => {
            let el = document.getElementById('pack-item-' + item.id);
            let dipilih = adventureState.packingSelected.includes(item.id);
            if (dipilih && item.benar) {
                jumlahBenar++;
                el.classList.add('item-benar');
            } else if (dipilih && !item.benar) {
                el.classList.add('item-salah');
            }
        });

        if (jumlahBenar === 3) {
            selesaikanStageDenganHasil(true, 25, data.penjelasanBenar);
        } else {
            selesaikanStageDenganHasil(false, 0, `${data.penjelasanSalah} (Kamu memilih ${jumlahBenar} dari 3 item tepat).`);
        }
    }

    function handleKlikGambarUtama(event) {
        let data = stagesAktif[adventureState.currentStageIndex];
        if (!data || data.tipe !== 'spotter') {
            bukaZoomGambarTantangan();
            return;
        }
        if (adventureState.stageSelesai) return;

        const img = event.target;
        const rect = img.getBoundingClientRect();
        const persenX = ((event.clientX - rect.left) / rect.width) * 100;
        const persenY = ((event.clientY - rect.top) / rect.height) * 100;

        const marker = document.getElementById('spotter-click-marker');
        marker.style.left = persenX + '%';
        marker.style.top = persenY + '%';
        marker.style.display = 'block';

        const area = data.targetArea;
        const kenaTarget = (persenX >= area.xMin && persenX <= area.xMax && persenY >= area.yMin && persenY <= area.yMax);

        if (kenaTarget) {
            marker.style.borderColor = '#22c55e';
            selesaikanStageDenganHasil(true, 25, data.penjelasanBenar);
        } else {
            marker.style.borderColor = '#ef4444';
            selesaikanStageDenganHasil(false, 0, data.penjelasanSalah);
        }
    }

    function renderArenaUrutan(data) {
        document.getElementById('arena-mode-urutan').style.display = 'block';
        document.getElementById('btn-submit-urutan').disabled = true;
        document.getElementById('btn-reset-urutan').disabled = false;
        renderDaftarUrutanUI(data);
    }

    function renderDaftarUrutanUI(data) {
        const listTerpilih = document.getElementById('urutan-terpilih-list');
        const gridPilihan = document.getElementById('urutan-pilihan-grid');

        if (adventureState.urutanSelected.length === 0) {
            listTerpilih.innerHTML = `<span class="text-muted small fst-italic">Klik kartu langkah di bawah secara berurutan dari langkah 1 sampai ${data.langkah.length}...</span>`;
        } else {
            listTerpilih.innerHTML = adventureState.urutanSelected.map((item, idx) => `
                <div class="p-2 px-3 rounded-3 bg-success bg-opacity-10 border border-success d-flex align-items-center gap-2">
                    <span class="badge bg-success rounded-circle">${idx + 1}</span>
                    <span class="small fw-semibold text-dark">${item.teks}</span>
                </div>
            `).join('');
        }

        gridPilihan.innerHTML = '';
        data.langkah.forEach((item, idx) => {
            const sudahDipilih = adventureState.urutanSelected.some(s => s.urutan === item.urutan);
            if (!sudahDipilih) {
                let col = document.createElement('div');
                col.className = 'col-12';
                col.innerHTML = `
                    <button type="button" class="btn btn-outline-dark w-100 p-2 px-3 rounded-3 btn-opsi-tebak" onclick="pilihLangkahUrutan(${idx})">
                        <i class="fas fa-plus-circle text-success me-2"></i> ${item.teks}
                    </button>
                `;
                gridPilihan.appendChild(col);
            }
        });

        document.getElementById('btn-submit-urutan').disabled = (adventureState.urutanSelected.length !== data.langkah.length);
    }

    function pilihLangkahUrutan(idx) {
        if (adventureState.stageSelesai) return;
        let data = stagesAktif[adventureState.currentStageIndex];
        adventureState.urutanSelected.push(data.langkah[idx]);
        renderDaftarUrutanUI(data);
    }

    function resetSusunanUrutan() {
        if (adventureState.stageSelesai) return;
        let data = stagesAktif[adventureState.currentStageIndex];
        adventureState.urutanSelected = [];
        renderDaftarUrutanUI(data);
    }

    function periksaJawabanUrutan() {
        if (adventureState.stageSelesai) return;
        let data = stagesAktif[adventureState.currentStageIndex];
        document.getElementById('btn-submit-urutan').disabled = true;
        document.getElementById('btn-reset-urutan').disabled = true;

        let semuaUrut = true;
        adventureState.urutanSelected.forEach((item, idx) => {
            if (item.urutan !== idx + 1) semuaUrut = false;
        });

        if (semuaUrut) {
            selesaikanStageDenganHasil(true, 25, data.penjelasanBenar);
        } else {
            selesaikanStageDenganHasil(false, 0, data.penjelasanSalah);
        }
    }

    /* ===================================================================== */
    /* PENYELESAIAN STAGE, TIMER 50 DETIK & NAVIGASI                         */
    /* ===================================================================== */
    function selesaikanStageDenganHasil(isBenar, poinDidapat, teksPenjelasan) {
        adventureState.stageSelesai = true;
        clearInterval(adventureState.timerInterval);
        clearTimeout(adventureState.autoNextTimeout);

        let timerBadge = document.getElementById('sim-timer-badge');
        if (timerBadge) timerBadge.classList.remove('sim-timer-urgent');
        document.getElementById('overlay-waktu-habis').style.display = 'none';

        let curIndex = adventureState.currentStageIndex;
        let totalStages = stagesAktif.length;

        let feedbackBox = document.getElementById('box-feedback-tebakan');
        let titleEl = document.getElementById('feedback-judul-tebakan');
        let textEl = document.getElementById('feedback-teks-tebakan');
        let btnLanjut = document.getElementById('btn-lanjut-stage-berikutnya');
        btnLanjut.style.display = 'inline-block';

        if (isBenar) {
            if (!adventureState.completedStages[curIndex]) {
                adventureState.poin += poinDidapat;
                adventureState.completedStages[curIndex] = true;
                if (curIndex + 1 < totalStages) {
                    adventureState.unlockedStages[curIndex + 1] = true;
                }
            }
            feedbackBox.className = 'mt-3 p-3 rounded-4 text-center alert alert-success border-success';
            titleEl.innerText = `🎉 Misi Berhasil! (+${poinDidapat} Poin)`;
            textEl.innerText = teksPenjelasan;
            bacaTeksSoalSimulasi("Hore! Misi berhasil! " + teksPenjelasan);
        } else {
            feedbackBox.className = 'mt-3 p-3 rounded-4 text-center alert alert-danger border-danger';
            titleEl.innerText = '❌ Misi Kurang Tepat (0 Poin)';
            textEl.innerText = teksPenjelasan;
            bacaTeksSoalSimulasi("Waduh, belum tepat. " + teksPenjelasan);
        }

        setTeksLanjutButton();
        feedbackBox.style.display = 'block';
    }

    function mulaiTimerStage() {
        clearInterval(adventureState.timerInterval);
        adventureState.timeLeft = DURASI_TEBAK_DETIK;
        let timerBadge = document.getElementById('sim-timer-badge');
        if (timerBadge) timerBadge.classList.remove('sim-timer-urgent');
        document.getElementById('text-timer-countdown').innerText = adventureState.timeLeft;

        adventureState.timerInterval = setInterval(() => {
            adventureState.timeLeft--;
            document.getElementById('text-timer-countdown').innerText = Math.max(0, adventureState.timeLeft);

            if (adventureState.timeLeft > 5) {
                mainkanSuaraDetikTimerSimulasi(false);
            } else if (adventureState.timeLeft <= 5 && adventureState.timeLeft > 0) {
                if (timerBadge) timerBadge.classList.add('sim-timer-urgent');
                mainkanSuaraDetikTimerSimulasi(true);
                setTimeout(() => mainkanSuaraDetikTimerSimulasi(true), 250);
            }

            if (adventureState.timeLeft <= 0) {
                clearInterval(adventureState.timerInterval);
                if (timerBadge) timerBadge.classList.remove('sim-timer-urgent');
                waktuHabisTebakan();
            }
        }, 1000);
    }

    function mintaHintEngang() {
        if (adventureState.hintUsed) return;
        adventureState.hintUsed = true;
        adventureState.poin = Math.max(0, adventureState.poin - 5);
        document.getElementById('text-skor-adventure').innerText = adventureState.poin;

        document.getElementById('box-hint-engang').style.display = 'block';
        document.getElementById('btn-minta-hint').disabled = true;

        if (typeof hentikanSuaraEngang === 'function') hentikanSuaraEngang();
        let hintData = stagesAktif[adventureState.currentStageIndex].hint;
        bacaTeksSoalSimulasi("Ini petunjuknya: " + hintData);
    }

    function waktuHabisTebakan() {
        adventureState.stageSelesai = true;
        tutupZoomGambarTantangan();

        let curIndex = adventureState.currentStageIndex;
        let totalStages = stagesAktif.length;

        if (curIndex + 1 < totalStages) {
            adventureState.unlockedStages[curIndex + 1] = true;
        }

        const overlay = document.getElementById('overlay-waktu-habis');
        const subText = document.getElementById('teks-sub-waktu-habis');
        subText.innerText = curIndex + 1 < totalStages
            ? 'Beralih ke misi berikutnya...'
            : 'Menampilkan hasil akhir petualangan...';
        overlay.style.display = 'flex';

        bacaTeksSoalSimulasi("Waktu habis!");

        adventureState.autoNextTimeout = setTimeout(() => {
            overlay.style.display = 'none';
            if (curIndex + 1 < totalStages) {
                masukKeStage(curIndex + 1);
            } else {
                document.getElementById('sim-stage-gameplay').style.display = 'none';
                tampilkanHasilPetualangan();
            }
        }, 1500);
    }

    function setTeksLanjutButton() {
        let btnLanjut = document.getElementById('btn-lanjut-stage-berikutnya');
        let curIndex = adventureState.currentStageIndex;
        let totalStages = stagesAktif.length;

        if (curIndex + 1 < totalStages) {
            btnLanjut.innerText = `Buka & Lanjut ke Stage ${curIndex + 2} ➡️`;
        } else {
            btnLanjut.innerText = '🏆 Lihat Rekap Poin Akhir ➡️';
        }
    }

    function prosesLanjutStage() {
        clearTimeout(adventureState.autoNextTimeout);
        document.getElementById('overlay-waktu-habis').style.display = 'none';
        if (typeof hentikanSuaraEngang === 'function') hentikanSuaraEngang();
        let curIndex = adventureState.currentStageIndex;
        let totalStages = stagesAktif.length;

        if (curIndex + 1 < totalStages) {
            masukKeStage(curIndex + 1);
        } else {
            document.getElementById('sim-stage-gameplay').style.display = 'none';
            document.getElementById('sim-stage-map').style.display = 'block';
            renderStatusMapUI();
        }
    }

    function kembaliKePetaMap() {
        if (typeof hentikanSuaraEngang === 'function') hentikanSuaraEngang();
        clearInterval(adventureState.timerInterval);
        clearTimeout(adventureState.autoNextTimeout);
        document.getElementById('overlay-waktu-habis').style.display = 'none';
        document.getElementById('sim-stage-gameplay').style.display = 'none';
        document.getElementById('sim-stage-map').style.display = 'block';
        renderStatusMapUI();
    }

    function tampilkanHasilPetualangan() {
        if (typeof hentikanSuaraEngang === 'function') hentikanSuaraEngang();
        clearInterval(adventureState.timerInterval);
        clearTimeout(adventureState.autoNextTimeout);
        document.getElementById('overlay-waktu-habis').style.display = 'none';
        let totalStages = stagesAktif.length;

        document.getElementById('sim-stage-map').style.display = 'none';
        document.getElementById('sim-stage-gameplay').style.display = 'none';
        document.getElementById('sim-stage-hasil').style.display = 'block';

        let namaKar = adventureState.karakter ? `${adventureState.karakter.ikon} ${adventureState.karakter.nama}` : '📸 Fotografer';
        document.getElementById('hasil-karakter-nama').innerText = namaKar;
        document.getElementById('hasil-stage-count').innerText = `${totalStages} / ${totalStages} Destinasi`;
        document.getElementById('hasil-total-poin').innerText = adventureState.poin;

        let maxPoin = totalStages * 25;
        let predikat = 'Wisatawan Pengamat Alam & Budaya';
        if (adventureState.poin >= maxPoin - 10) predikat = '🏆 Duta Utama Penjelajah Bengkayang (Skor Sempurna!)';
        else if (adventureState.poin >= maxPoin * 0.6) predikat = '🌟 Wisatawan Cerdas Berwawasan Budaya & Alam';

        document.getElementById('hasil-predikat-text').innerText = 'Predikat: ' + predikat;
    }

    function ulangAdventureSimulasi() {
        if (typeof hentikanSuaraEngang === 'function') hentikanSuaraEngang();
        clearInterval(adventureState.timerInterval);
        clearTimeout(adventureState.autoNextTimeout);
        document.getElementById('overlay-waktu-habis').style.display = 'none';

        adventureState = {
            karakter: null,
            poin: 0,
            currentStageIndex: 0,
            unlockedStages: [],
            completedStages: [],
            timerInterval: null,
            autoNextTimeout: null,
            timeLeft: DURASI_TEBAK_DETIK,
            hintUsed: false,
            stageSelesai: false,
            packingSelected: [],
            urutanSelected: []
        };
        stagesAktif = [];

        document.getElementById('btn-mulai-petualangan').disabled = true;
        document.querySelectorAll('.card-karakter').forEach(el => el.classList.remove('terpilih'));

        document.getElementById('sim-stage-hasil').style.display = 'none';
        document.getElementById('sim-stage-gameplay').style.display = 'none';
        document.getElementById('sim-stage-map').style.display = 'none';
        document.getElementById('sim-stage-karakter').style.display = 'block';
        putarSambutanSimulasi();
    }
</script>
