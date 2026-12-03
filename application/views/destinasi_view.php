<style>
    .destinasi-speech-container {
        background: linear-gradient(135deg, #f0fdf4 0%, #e6f4ea 100%);
        border: 2px solid rgba(25, 135, 84, 0.25);
        border-radius: 25px;
        box-shadow: 0 10px 30px rgba(25, 135, 84, 0.08);
        margin-bottom: 35px;
    }

    .btn-topic-interactive {
        background-color: #f0fdf4;
        border: 1px solid #198754;
        color: #198754;
        font-size: 0.75rem;
        font-weight: 600;
        transition: all 0.2s ease;
    }
    .btn-topic-interactive:hover, .btn-topic-interactive.active {
        background-color: #198754;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(25, 135, 84, 0.3);
    }

    .star-rating i {
        cursor: pointer;
        font-size: 1.5rem;
        color: #ccc;
        transition: color 0.2s ease;
    }
    .star-rating i.active {
        color: #ffc107;
    }
</style>

<!-- AREA TAMPILAN KARTU DESTINASI WISATA DENGAN BACKGROUND INTERAKTIF -->
<div id="container-destinasi" style="display: none;">
    <div class="bengkayang-bg-wrapper">
        <div class="bg-foreground-content">
            <div class="row justify-content-center">
                <div class="col-12">
                    <div class="card border-0 rounded-4 p-4 destinasi-speech-container" onclick="event.stopPropagation()">
                        <div class="row align-items-center">
                            <div class="col-md-3 text-center mb-3 mb-md-0">
                                <img src="<?= base_url('assets/images/maskot_engang_bersih.png'); ?>" 
                                     id="maskot-pemandu-img"
                                     class="img-fluid interactive-maskot-click" 
                                     style="max-height: 150px;" 
                                     alt="Si Enggang Pemandu"
                                     onclick="bacaTeksRekomendasi()"
                                     title="Klik Si Enggang untuk memutar suara rekomendasi!">
                                <div class="mt-2">
                                    <small class="text-success fw-bold" style="font-size: 0.75rem;"><i class="fas fa-volume-up me-1"></i> Putar Suara Rekomendasi</small>
                                </div>
                            </div>
                            <div class="col-md-9">
                                <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
                                    <span class="badge bg-success text-white px-3 py-1 rounded-pill fw-semibold" style="font-size: 0.85rem;">
                                        <i class="fas fa-leaf me-1"></i> Rekomendasi Wisata: <span id="label-kategori-header">Kategori</span>
                                    </span>
                                    <div>
                                        <button onclick="bacaTeksRekomendasi()" class="btn btn-sm btn-success rounded-pill px-3 py-1 fw-semibold shadow-sm me-1">
                                            <i class="fas fa-play me-1"></i> Putar Suara
                                        </button>
                                        <button onclick="hentikanSuaraEnggang()" class="btn btn-sm btn-outline-danger rounded-pill px-3 py-1 fw-semibold shadow-sm bg-white">
                                            <i class="fas fa-stop me-1"></i> Berhenti
                                        </button>
                                    </div>
                                </div>
                                <div class="p-3 bg-white rounded-3 border shadow-sm">
                                    <p id="teks-pemandu" class="mb-0 text-dark fw-medium" style="font-size: 0.95rem; line-height: 1.5;">
                                        Ini adalah beberapa rekomendasi wisata pilihannya. Silakan pilih dan klik foto destinasi untuk melihat penjelasan lengkap mengenai harga tiket, rute perjalanan, dan fasilitasnya!
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="home-glass-card mb-4 d-flex justify-content-between align-items-center flex-wrap gap-2" onclick="event.stopPropagation()">
                <div>
                    <h3 id="judul-kategori" class="fw-bold text-success mb-1">Daftar Destinasi Wisata</h3>
                    <p class="text-muted small mb-0">Klik pada foto destinasi untuk melihat penjelasan lengkap atau berikan ulasan & foto pengalaman Anda!</p>
                </div>
                <div class="d-flex gap-2">
                    <button onclick="bukaPilihanKategoriWisata()" class="btn btn-success rounded-pill px-3 py-2 btn-sm fw-semibold shadow-sm">
                        <i class="fas fa-th-large me-1"></i> Pilih Kategori Lain
                    </button>
                    <button onclick="resetTampilan()" class="btn btn-outline-success bg-white rounded-pill px-3 py-2 btn-sm fw-semibold shadow-sm">
                        <i class="fas fa-home me-1"></i> Beranda
                    </button>
                </div>
            </div>

            <!-- Tempat Render Kartu Destinasi -->
            <div id="list-card-destinasi" class="row justify-content-center" onclick="event.stopPropagation()"></div>
        </div>
    </div>
</div>

<!-- MODAL POPUP TAMBAH ULASAN & FOTO -->
<div class="modal fade" id="modalTambahUlasan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow-lg">
            <div class="modal-header bg-success text-white rounded-top-4">
                <h5 class="modal-title fw-bold" id="modalUlasanJudul">Tulis Ulasan & Rating</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form id="formUlasan">
                    <input type="hidden" id="ulasanRatingKey">
                    <input type="hidden" id="ulasanKategori">
                    <input type="hidden" id="ulasanNilaiBintang" value="5">

                    <div class="mb-3">
                        <label class="form-label fw-semibold text-dark">Nama Anda</label>
                        <input type="text" id="ulasanNama" class="form-control rounded-3" placeholder="Contoh: Budi Santoso" required>
                    </div>

                    <div class="mb-3 text-center">
                        <label class="form-label fw-semibold text-dark d-block">Beri Rating Bintang</label>
                        <div class="star-rating d-inline-flex gap-2" id="starContainer">
                            <i class="fas fa-star active" data-value="1"></i>
                            <i class="fas fa-star active" data-value="2"></i>
                            <i class="fas fa-star active" data-value="3"></i>
                            <i class="fas fa-star active" data-value="4"></i>
                            <i class="fas fa-star active" data-value="5"></i>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold text-dark">Komentar / Pengalaman Anda</label>
                        <textarea id="ulasanKomentar" class="form-control rounded-3" rows="3" placeholder="Ceritakan keseruan Anda berkunjung ke tempat ini..." required></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold text-dark">Unggah Foto Pengalaman (Opsional)</label>
                        <input type="file" id="ulasanFoto" class="form-control rounded-3" accept="image/*">
                        <small class="text-muted" style="font-size: 0.75rem;">Pilih foto terbaik saat Anda berkunjung ke tempat wisata ini.</small>
                    </div>

                    <button type="button" onclick="simpanUlasanLengkap()" class="btn btn-success w-100 rounded-pill py-2 fw-bold shadow-sm">
                        <i class="fas fa-paper-plane me-1"></i> Kirim Ulasan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- MODAL TAMPILAN GAMBAR FULLSCREEN & CAROUSEL INTERAKTIF -->
<div class="modal fade" id="modalDestinasiFull" tabindex="-1" aria-labelledby="modalDestinasiFullLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content bg-dark border-0 rounded-4 overflow-hidden shadow-lg">
            <div class="modal-header border-bottom border-secondary px-4 py-3">
                <div>
                    <span class="badge bg-success mb-1" id="modal-kategori-badge">Kategori</span>
                    <h5 class="modal-title text-white fw-bold mb-0" id="modalDestinasiFullLabel">Nama Destinasi</h5>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close" onclick="hentikanSuaraModal()"></button>
            </div>
            <div class="modal-body p-0 bg-black">
                <div class="row g-0 align-items-center">
                    <div class="col-lg-7 text-center bg-black p-3 position-relative">
                        <div id="modalCarouselFull" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000">
                            <div class="carousel-indicators" id="modal-carousel-indicators"></div>
                            <div class="carousel-inner" id="modal-carousel-inner"></div>
                            <button class="carousel-control-prev" type="button" data-bs-target="#modalCarouselFull" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Sebelumnya</span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#modalCarouselFull" data-bs-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Selanjutnya</span>
                            </button>
                        </div>
                    </div>

                    <div class="col-lg-5 p-4 bg-light d-flex flex-column justify-content-center">
                        <div class="text-center mb-2">
                            <img src="<?= base_url('assets/images/maskot_engang_bersih.png'); ?>" 
                                 id="maskot-modal-img"
                                 class="img-fluid interactive-maskot-click" 
                                 style="max-height: 110px;" 
                                 alt="Si Enggang"
                                 onclick="bacaTeksModal()"
                                 title="Klik Si Enggang untuk memutar suara penjelasannya!">
                            <div class="mt-1">
                                <small class="text-success fw-bold" style="font-size: 0.75rem;"><i class="fas fa-volume-up me-1"></i> Si Enggang (Pemandu Wisata)</small>
                            </div>
                        </div>

                        <div class="mb-2">
                            <div class="small text-muted fw-bold mb-1 text-center" style="font-size: 0.7rem;">👇 Klik tombol topik untuk penjelasan detail:</div>
                            <div class="d-flex flex-wrap gap-1 justify-content-center" id="container-tombol-topik"></div>
                        </div>

                        <div class="card border-success border-2 shadow-sm rounded-4 p-3 bg-white">
                            <h6 class="fw-bold text-success mb-1" style="font-size: 0.85rem;"><i class="fas fa-feather-alt me-1"></i> Penjelasan Si Enggang:</h6>
                            <p id="modal-teks-penjelasan" class="text-dark small mb-3" style="line-height: 1.5; font-size: 0.85rem;"></p>
                            <div class="d-flex gap-2">
                                <button onclick="bacaTeksModal()" class="btn btn-sm btn-success rounded-pill px-3 py-1 fw-semibold w-100 shadow-sm" style="font-size: 0.75rem;">
                                    <i class="fas fa-play me-1"></i> Putar Suara
                                </button>
                                <button onclick="hentikanSuaraModal()" class="btn btn-sm btn-outline-danger rounded-pill px-3 py-1 fw-semibold w-100 shadow-sm bg-white" style="font-size: 0.75rem;">
                                    <i class="fas fa-stop me-1"></i> Berhenti
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-top border-secondary px-4 py-2 bg-dark">
                <button type="button" class="btn btn-outline-light rounded-pill px-4 btn-sm" data-bs-dismiss="modal" onclick="hentikanSuaraModal()">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- SCRIPT KHUSUS DESTINASI, MODAL INTERAKTIF & ULASAN -->
<script>
    let kategoriAktif = '';
    let destinasiTerpilihAktif = null;

    function tampilkanWisata(kategori) {
        kategoriAktif = kategori;

        if (typeof sembunyikanSemuaContainer === 'function') {
            sembunyikanSemuaContainer();
        }
        
        document.getElementById('container-destinasi').style.display = 'block';

        document.getElementById('judul-kategori').innerText = 'Daftar Destinasi: ' + kategori;
        document.getElementById('label-kategori-header').innerText = kategori;
        
        let teksRekomendasi = `Ini adalah beberapa rekomendasi wisata ${kategori} terbaik di Kabupaten Bengkayang. Silakan klik foto destinasinya untuk membuka panel interaktif bersama Si Enggang!`;
        document.getElementById('teks-pemandu').innerText = teksRekomendasi;

        if(typeof renderDaftarDestinasiCard === 'function') {
            renderDaftarDestinasiCard(kategori);
        }
        
        window.scrollTo({ top: 0, behavior: 'smooth' });

        setTimeout(() => {
            bacaTeksRekomendasi();
        }, 400);
    }

    function bacaTeksRekomendasi() {
        let teks = document.getElementById('teks-pemandu').innerText;
        if (typeof suarakanSiEnggang === 'function') {
            suarakanSiEnggang(teks, 'maskot-pemandu-img');
        }
    }

    function bukaDestinasiFull(indexData, kategori) {
        hentikanSuaraEnggang();
        let data = (typeof dataDestinasi !== 'undefined') ? (dataDestinasi[kategori] || []) : [];
        destinasiTerpilihAktif = data[indexData];
        if(!destinasiTerpilihAktif) return;

        document.getElementById('modalDestinasiFullLabel').innerText = destinasiTerpilihAktif.nama;
        document.getElementById('modal-kategori-badge').innerText = kategori;
        
        let gambarArray = Array.isArray(destinasiTerpilihAktif.gambar) ? destinasiTerpilihAktif.gambar : [destinasiTerpilihAktif.gambar];

        let modalCarouselInner = document.getElementById('modal-carousel-inner');
        let modalCarouselIndicators = document.getElementById('modal-carousel-indicators');

        modalCarouselIndicators.innerHTML = gambarArray.map((_, idx) => `
            <button type="button" data-bs-target="#modalCarouselFull" data-bs-slide-to="${idx}" class="${idx === 0 ? 'active' : ''}" aria-label="Slide ${idx + 1}"></button>
        `).join('');
        
        modalCarouselInner.innerHTML = gambarArray.map((imgUrl, idx) => `
            <div class="carousel-item ${idx === 0 ? 'active' : ''}" data-bs-interval="3000">
                <img src="${imgUrl}" 
                     class="img-fluid rounded-3" 
                     style="max-height: 65vh; object-fit: contain; width: 100%;" 
                     alt="${destinasiTerpilihAktif.nama}">
            </div>
        `).join('');

        let containerTombol = document.getElementById('container-tombol-topik');
        let labelTombolAkses = destinasiTerpilihAktif.aksesAtauPenyeberanganLabel || 'Akses Jalan'; 
        let ikonTombolAkses = (labelTombolAkses === 'Penyeberangan') ? 'fa-ship' : 'fa-road';

        let tombolKetigaHtml = '';
        if(destinasiTerpilihAktif.tipeKunjungan === 'mandiri') {
            tombolKetigaHtml = `
                <button type="button" class="btn btn-topic-interactive btn-sm rounded-pill px-3 py-1" onclick="pilihTopikModal('mandiri')">
                    <i class="fas fa-user-check me-1"></i> Tiket & Guide
                </button>
            `;
        } else {
            tombolKetigaHtml = `
                <button type="button" class="btn btn-topic-interactive btn-sm rounded-pill px-3 py-1" onclick="pilihTopikModal('paket')">
                    <i class="fas fa-box-open me-1"></i> Paket & Harga
                </button>
            `;
        }

        containerTombol.innerHTML = `
            <button type="button" class="btn btn-topic-interactive btn-sm rounded-pill px-3 py-1" onclick="pilihTopikModal('umum')">
                <i class="fas fa-info-circle me-1"></i> Umum
            </button>
            <button type="button" class="btn btn-topic-interactive btn-sm rounded-pill px-3 py-1" onclick="pilihTopikModal('akses')">
                <i class="fas ${ikonTombolAkses} me-1"></i> ${labelTombolAkses}
            </button>
            ${tombolKetigaHtml}
            <button type="button" class="btn btn-topic-interactive btn-sm rounded-pill px-3 py-1" onclick="pilihTopikModal('fasilitas')">
                <i class="fas fa-concierge-bell me-1"></i> Fasilitas
            </button>
        `;

        let teksUmum = `Halo! Saya Si Enggang. Ini adalah ${destinasiTerpilihAktif.nama}. ${destinasiTerpilihAktif.deskripsi} Silakan klik tombol topik di atas untuk melihat detail ${labelTombolAkses.toLowerCase()}, informasi kunjungan mandiri atau paket, serta fasilitasnya!`;
        document.getElementById('modal-teks-penjelasan').innerText = teksUmum;

        let modalEl = document.getElementById('modalDestinasiFull');
        let myModal = bootstrap.Modal.getOrCreateInstance(modalEl);

        modalEl.addEventListener('shown.bs.modal', function handler() {
            let modalCarouselEl = document.getElementById('modalCarouselFull');
            if (modalCarouselEl) {
                let carouselInstance = bootstrap.Carousel.getOrCreateInstance(modalCarouselEl, {
                    interval: 3000,
                    ride: 'carousel',
                    touch: true
                });
                carouselInstance.to(0);
                carouselInstance.cycle();
            }
            modalEl.removeEventListener('shown.bs.modal', handler);
        });

        myModal.show();

        setTimeout(() => {
            bacaTeksModal();
        }, 500);
    }

    function pilihTopikModal(topik) {
        if(!destinasiTerpilihAktif) return;
        hentikanSuaraModal();

        let teksPesan = "";
        if(topik === 'umum') {
            teksPesan = `Halo! Saya Si Enggang. Ini adalah ${destinasiTerpilihAktif.nama}. ${destinasiTerpilihAktif.deskripsi} Info tiket: ${destinasiTerpilihAktif.tiket}`;
        } else if(topik === 'akses') {
            let jenisAkses = destinasiTerpilihAktif.aksesAtauPenyeberanganLabel;
            teksPesan = `Informasi ${jenisAkses} menuju ${destinasiTerpilihAktif.nama}: ${destinasiTerpilihAktif.aksesAtauPenyeberanganTeks}`;
        } else if(topik === 'paket') {
            teksPesan = `Informasi paket wisata dan total harga untuk ${destinasiTerpilihAktif.nama}: ${destinasiTerpilihAktif.paket}`;
        } else if(topik === 'mandiri') {
            teksPesan = `Kunjungan ke ${destinasiTerpilihAktif.nama}: ${destinasiTerpilihAktif.panduanAtauGuide}`;
        } else if(topik === 'fasilitas') {
            teksPesan = `Fasilitas lengkap yang tersedia di ${destinasiTerpilihAktif.nama} meliputi: ${destinasiTerpilihAktif.fasilitas}`;
        }

        document.getElementById('modal-teks-penjelasan').innerText = teksPesan;
        bacaTeksModal();
    }

    function bacaTeksModal() {
        let teks = document.getElementById('modal-teks-penjelasan').innerText;
        if (typeof suarakanSiEnggang === 'function') {
            suarakanSiEnggang(teks, 'maskot-modal-img');
        }
    }

    function hentikanSuaraModal() {
        if (typeof hentikanSuaraEnggang === 'function') {
            hentikanSuaraEnggang();
        }
    }

    /* --- LOGIKA ULASAN & LOCALSTORAGE --- */
    function getUlasanData(ratingKey) {
        let stored = localStorage.getItem('comments_' + ratingKey);
        return stored ? JSON.parse(stored) : [];
    }

    function bukaModalTambahUlasan(ratingKey, namaWisata, kategori) {
        document.getElementById('ulasanRatingKey').value = ratingKey;
        document.getElementById('ulasanKategori').value = kategori;
        document.getElementById('modalUlasanJudul').innerText = 'Ulasan: ' + namaWisata;
        document.getElementById('formUlasan').reset();
        setBintangRating(5);

        let myModal = new bootstrap.Modal(document.getElementById('modalTambahUlasan'));
        myModal.show();
    }

    document.querySelectorAll('#starContainer i').forEach(star => {
        star.addEventListener('click', function() {
            let val = parseInt(this.getAttribute('data-value'));
            setBintangRating(val);
        });
    });

    function setBintangRating(nilai) {
        document.getElementById('ulasanNilaiBintang').value = nilai;
        document.querySelectorAll('#starContainer i').forEach(star => {
            let v = parseInt(star.getAttribute('data-value'));
            if (v <= nilai) {
                star.classList.add('active');
            } else {
                star.classList.remove('active');
            }
        });
    }

    function simpanUlasanLengkap() {
        let key = document.getElementById('ulasanRatingKey').value;
        let kategori = document.getElementById('ulasanKategori').value;
        let nama = document.getElementById('ulasanNama').value.trim();
        let bintang = parseInt(document.getElementById('ulasanNilaiBintang').value);
        let komentar = document.getElementById('ulasanKomentar').value.trim();
        let fotoInput = document.getElementById('ulasanFoto');

        if (!nama || !komentar) {
            alert('Harap isi nama dan komentar Anda!');
            return;
        }

        let tanggal = new Date().toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' });

        let simpanUlasanKeStorage = (fotoBase64) => {
            let ulasanList = getUlasanData(key);
            ulasanList.unshift({
                nama: nama,
                bintang: bintang,
                komentar: komentar,
                foto: fotoBase64,
                tanggal: tanggal
            });

            localStorage.setItem('comments_' + key, JSON.stringify(ulasanList));

            let modalEl = document.getElementById('modalTambahUlasan');
            let modalInstance = bootstrap.Modal.getInstance(modalEl);
            if (modalInstance) modalInstance.hide();

            if (typeof renderDaftarDestinasiCard === 'function') {
                renderDaftarDestinasiCard(kategori);
            }
        };

        if (fotoInput.files && fotoInput.files[0]) {
            let reader = new FileReader();
            reader.onload = function(e) {
                simpanUlasanKeStorage(e.target.result);
            };
            reader.readAsDataURL(fotoInput.files[0]);
        } else {
            simpanUlasanKeStorage('');
        }
    }

    function hapusUlasan(key, index, kategori) {
        if (confirm('Apakah Anda yakin ingin menghapus ulasan ini?')) {
            let ulasanList = getUlasanData(key);
            ulasanList.splice(index, 1);
            localStorage.setItem('comments_' + key, JSON.stringify(ulasanList));

            if (typeof renderDaftarDestinasiCard === 'function') {
                renderDaftarDestinasiCard(kategori);
            }
        }
    }
</script>