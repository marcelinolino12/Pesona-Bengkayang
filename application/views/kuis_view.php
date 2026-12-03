<!-- OVERLAY NOTIFIKASI BESAR DI TENGAH LAYAR (WAKTU HABIS / JAWABAN SALAH) -->
<div id="kuis-overlay-notif" class="kuis-notif-overlay" style="display: none;">
    <div id="kuis-overlay-box" class="kuis-notif-box text-center shadow-lg">
        <div id="kuis-overlay-icon" class="display-1 mb-2">⏰</div>
        <h1 id="kuis-overlay-judul" class="fw-black text-danger display-5 mb-2" style="letter-spacing: 1.5px;">WAKTU HABIS!</h1>
        <p id="kuis-overlay-pesan" class="fs-6 text-dark fw-semibold mb-2">Waktu menjawab untuk soal ini telah berakhir.</p>
        <small id="kuis-overlay-sub" class="text-muted fw-semibold d-block">Otomatis lanjut ke soal berikutnya...</small>
    </div>
</div>

<!-- CONTAINER KUIS INTERAKTIF -->
<div class="card border-0 shadow-lg rounded-4 overflow-hidden bg-white">
    <div class="card-header bg-success text-white p-4 border-0 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <span class="badge bg-warning text-dark px-3 py-1 rounded-pill fw-bold mb-2" style="font-size: 0.75rem;">
                🎯 Tantangan Wawasan Bumi Sebalo
            </span>
            <h3 class="fw-bold mb-0">Kuis Interaktif Pariwisata Bengkayang</h3>
        </div>
        <div class="d-flex align-items-center gap-2">
            <!-- INDIKATOR TIMER -->
            <span id="kuis-timer-badge" class="badge bg-warning text-dark fs-6 rounded-pill px-3 py-2 fw-bold shadow-sm">
                ⏱️ <span id="kuis-timer-val">20</span> dtk
            </span>
            <span class="badge bg-white text-success fs-6 rounded-pill px-3 py-2 fw-bold shadow-sm">
                🏆 Skor: <span id="kuis-skor-val">0</span>
            </span>
            <button onclick="keluarDariKuis()" class="btn btn-outline-light btn-sm rounded-pill px-3">
                <i class="fas fa-times me-1"></i> Keluar Kuis
            </button>
        </div>
    </div>

    <div class="card-body p-4 p-md-5">
        <!-- AREA PERTANYAAN KUIS -->
        <div id="kuis-box-pertanyaan">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="badge bg-success bg-opacity-10 text-success fw-bold px-3 py-2 rounded-pill" id="kuis-nomor-soal">
                    Soal 1 dari 10
                </span>
                <span class="text-muted small fw-semibold" id="kuis-kategori-soal">
                    Kategori: Wisata Alam
                </span>
            </div>

            <!-- PROGRES BAR SOAL -->
            <div class="progress mb-4" style="height: 8px;">
                <div id="kuis-progress-bar" class="progress-bar bg-success" role="progressbar" style="width: 10%;"></div>
            </div>

            <!-- TEKS SOAL -->
            <h4 id="kuis-teks-soal" class="fw-bold text-dark mb-4" style="line-height: 1.5;">
                Memuat pertanyaan...
            </h4>

            <!-- PILIHAN JAWABAN -->
            <div id="kuis-container-jawaban" class="d-grid gap-3 mb-4"></div>

            <!-- UMPAN BALIK JAWABAN (KHUSUS JIKA BENAR) -->
            <div id="kuis-feedback" class="alert alert-success rounded-3 p-3 text-center fw-semibold mb-3" style="display: none;"></div>

            <!-- TOMBOL SOAL SELANJUTNYA (KHUSUS JIKA BENAR) -->
            <div class="text-end">
                <button id="btn-next-soal" onclick="lanjutSoalKuis()" class="btn btn-success rounded-pill px-4 py-2 fw-semibold" style="display: none;">
                    Soal Selanjutnya <i class="fas fa-arrow-right ms-1"></i>
                </button>
            </div>
        </div>

        <!-- TAMPILAN HASIL AKHIR KUIS -->
        <div id="kuis-box-hasil" class="text-center py-4" style="display: none;">
            <div class="mb-3 fs-1" id="kuis-icon-hasil">🎉</div>
            <h3 class="fw-bold text-success mb-2">Kuis Selesai!</h3>
            <p class="text-muted mb-4">Terima kasih sudah menguji wawasanmu tentang pariwisata Kabupaten Bengkayang!</p>
            
            <div class="card bg-light border-0 rounded-4 p-4 mx-auto mb-4" style="max-width: 350px;">
                <span class="text-muted small fw-bold">SKOR AKHIR KAMU</span>
                <h1 class="display-3 fw-bold text-success mb-0" id="kuis-skor-akhir">0</h1>
                <small class="text-success fw-semibold" id="kuis-predikat-text">Luar Biasa!</small>
            </div>

            <div class="d-flex justify-content-center gap-2">
                <button onclick="mulaiUlangKuis()" class="btn btn-success rounded-pill px-4 py-2 fw-semibold">
                    <i class="fas fa-redo me-1"></i> Coba Lagi
                </button>
                <button onclick="keluarDariKuis()" class="btn btn-outline-secondary rounded-pill px-4 py-2 fw-semibold">
                    <i class="fas fa-home me-1"></i> Beranda Utama
                </button>
            </div>
        </div>
    </div>
</div>

<style>
    /* OVERLAY NOTIFIKASI TENGAH LAYAR UNTUK KUIS */
    .kuis-notif-overlay {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.72);
        backdrop-filter: blur(5px);
        z-index: 9998;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        animation: fadeInKuisOverlay 0.2s ease-out;
    }

    .kuis-notif-box {
        background: #ffffff;
        border: 5px solid #dc3545;
        border-radius: 28px;
        padding: 32px 42px;
        max-width: 460px;
        width: 100%;
        animation: popBounceKuis 0.35s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    @keyframes fadeInKuisOverlay {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    @keyframes popBounceKuis {
        0%   { transform: scale(0.65); opacity: 0; }
        70%  { transform: scale(1.05); opacity: 1; }
        100% { transform: scale(1); opacity: 1; }
    }

    @keyframes pulseUrgentTimer {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.1); }
    }
    .timer-urgent {
        animation: pulseUrgentTimer 0.6s infinite;
    }
</style>

<!-- SCRIPT LOGIKA KUIS 10 SOAL, TIMER + SOUND DETIK & OTOMATIS LANJUT -->
<script>
    const DURASI_SOAL_KUIS = 20; // Waktu menjawab 20 detik per soal

    const dataBankSoal = [
        {
            soal: "1. Kabupaten Bengkayang terkenal dengan julukan apakah dalam kebudayaan lokalnya?",
            kategori: "Budaya & Geografi",
            pilihan: ["Bumi Sebalo", "Kota Khatulistiwa", "Bumi Serasi", "Kota Amoy"],
            jawabanBenar: 0,
            penjelasan: "Kabupaten Bengkayang dijuluki sebagai 'Bumi Sebalo' yang mencerminkan kearifan lokal masyarakatnya."
        },
        {
            soal: "2. Destinasi wisata pulau eksotis di Bengkayang yang terkenal dengan keindahan terumbu karang & bawah lautnya adalah...",
            kategori: "Wisata Bahari",
            pilihan: ["Pulau Randayan", "Pulau Lemukutan", "Pulau Kabung", "Pulau Sepadan"],
            jawabanBenar: 1,
            penjelasan: "Pulau Lemukutan adalah destinasi favorit untuk snorkeling dan spot foto bawah laut yang asri."
        },
        {
            soal: "3. Air terjun tertinggi dan megah yang berada di kawasan hutan asri Kabupaten Bengkayang bernama...",
            kategori: "Wisata Alam",
            pilihan: ["Riam Merasap", "Riam Berawant", "Riam Solok", "Riam Pangar"],
            jawabanBenar: 1,
            penjelasan: "Riam Berawant merupakan salah satu air terjun tertinggi di Kalimantan Barat yang berada di Bengkayang."
        },
        {
            soal: "4. Bukit tempat favorit pendaki untuk menikmati lanskap pegunungan dan lautan awan adalah...",
            kategori: "Petualangan",
            pilihan: ["Bukit Sepancong", "Bukit Jamur", "Bukit Vandering", "Bukit Keker"],
            jawabanBenar: 0,
            penjelasan: "Bukit Sepancong menyuguhkan pemandangan lautan awan dan lanskap perbukitan yang sangat eksotis."
        },
        {
            soal: "5. Kecamatan di Bengkayang yang berbatasan darat langsung dengan wilayah Sarawak, Malaysia adalah...",
            kategori: "Geografi Perbatasan",
            pilihan: ["Jagoi Babang", "Samalantan", "Sungai Raya", "Ledo"],
            jawabanBenar: 0,
            penjelasan: "Jagoi Babang merupakan pintu gerbang perbatasan darat negara Indonesia (Bengkayang) dan Malaysia."
        },
        {
            soal: "6. Rumah adat tradisional khas suku Dayak Bidayuh yang berdiri kokoh di Bengkayang terletak di daerah...",
            kategori: "Wisata Budaya",
            pilihan: ["Siding", "Monterado", "Capkala", "Suti Semarang"],
            jawabanBenar: 0,
            penjelasan: "Rumah Adat Dayak Bidayuh di Siding menyimpan sejarah kebudayaan leluhur yang sangat tinggi nilainya."
        },
        {
            soal: "7. Burung langka yang dilindungi dan menjadi ikon maskot kebanggaan masyarakat Kabupaten Bengkayang adalah...",
            kategori: "Fauna Khas",
            pilihan: ["Burung Cendrawasih", "Burung Enggang Gading", "Burung Elang Jawa", "Burung Jalak Bali"],
            jawabanBenar: 1,
            penjelasan: "Burung Enggang Gading merupakan simbol keagungan dan kelestarian alam kebanggaan Bumi Sebalo."
        },
        {
            soal: "8. Ritual adat ucapan syukur atas hasil panen padi yang rutin diselenggarakan oleh masyarakat Dayak Bengkayang adalah...",
            kategori: "Tradisi & Budaya",
            pilihan: ["Cap Go Meh", "Gawai Nyobeng / Gawai Dayak", "Tari Kebudayaan", "Festival Barongsai"],
            jawabanBenar: 1,
            penjelasan: "Gawai Nyobeng / Gawai Dayak diadakan sebagai wujud rasa syukur atas kelimpahan hasil bumi & panen."
        },
        {
            soal: "9. Air terjun unik yang dijuluki miniatur 'Niagara' karena lebarnya hamparan alirannya di Bengkayang adalah...",
            kategori: "Wisata Alam",
            pilihan: ["Riam Merasap", "Riam Ampang", "Riam Kawat", "Riam Boni"],
            jawabanBenar: 0,
            penjelasan: "Riam Merasap memiliki tirai aliran air terjun yang lebar menakjubkan mirip miniatur air terjun Niagara."
        },
        {
            soal: "10. Kebiasaan penting yang disimulasikan oleh Si Enggang saat mengunjungi tempat wisata Bengkayang adalah...",
            kategori: "Edukasi Lingkungan",
            pilihan: ["Membuang sampah di sungai", "Menjaga kebersihan & tidak merusak fasilitas", "Mencoret-coret bebatuan", "Menebang pohon sembarangan"],
            jawabanBenar: 1,
            penjelasan: "Menjaga kebersihan dan kelestarian alam adalah kewajiban setiap pengunjung wisata Bumi Sebalo!"
        }
    ];

    let indexSoalKuis = 0;
    let skorKuis = 0;
    let sudahMenjawab = false;
    let kuisTimerInterval = null;
    let kuisSisaWaktu = DURASI_SOAL_KUIS;
    let kuisAutoNextTimeout = null;
    let kuisAudioCtx = null;

    function getAudioCtxKuis() {
        if (!kuisAudioCtx) {
            let AudioCtx = window.AudioContext || window.webkitAudioContext;
            if (AudioCtx) kuisAudioCtx = new AudioCtx();
        }
        if (kuisAudioCtx && kuisAudioCtx.state === 'suspended') {
            kuisAudioCtx.resume();
        }
        return kuisAudioCtx;
    }

    // SUARA DETIK TIMER (TIK-TOK / BEEP SAAT WAKTU BERKURANG)
    function mainkanSuaraDetikTimer(isUrgent = false) {
        try {
            let ctx = getAudioCtxKuis();
            if (!ctx) return;

            let osc = ctx.createOscillator();
            let gain = ctx.createGain();

            osc.type = isUrgent ? 'square' : 'sine';
            // Nada lebih tinggi & tegas saat sisa waktu <= 5 detik
            osc.frequency.setValueAtTime(isUrgent ? 980 : 660, ctx.currentTime);

            gain.gain.setValueAtTime(isUrgent ? 0.14 : 0.06, ctx.currentTime);
            gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + (isUrgent ? 0.12 : 0.07));

            osc.connect(gain);
            gain.connect(ctx.destination);
            osc.start();
            osc.stop(ctx.currentTime + (isUrgent ? 0.12 : 0.07));
        } catch(e) {}
    }

    function mainkanSuaraBenar() {
        try {
            let ctx = getAudioCtxKuis();
            if (!ctx) return;
            let osc = ctx.createOscillator();
            let gain = ctx.createGain();

            osc.type = 'triangle';
            osc.frequency.setValueAtTime(523.25, ctx.currentTime);
            osc.frequency.setValueAtTime(659.25, ctx.currentTime + 0.1);
            osc.frequency.setValueAtTime(783.99, ctx.currentTime + 0.2);

            gain.gain.setValueAtTime(0.3, ctx.currentTime);
            gain.gain.exponentialRampToValueAtTime(0.01, ctx.currentTime + 0.35);

            osc.connect(gain);
            gain.connect(ctx.destination);
            osc.start();
            osc.stop(ctx.currentTime + 0.35);
        } catch(e) {}
    }

    function mainkanSuaraSalah() {
        try {
            let ctx = getAudioCtxKuis();
            if (!ctx) return;
            let osc = ctx.createOscillator();
            let gain = ctx.createGain();

            osc.type = 'sawtooth';
            osc.frequency.setValueAtTime(220, ctx.currentTime);
            osc.frequency.setValueAtTime(140, ctx.currentTime + 0.15);

            gain.gain.setValueAtTime(0.3, ctx.currentTime);
            gain.gain.exponentialRampToValueAtTime(0.01, ctx.currentTime + 0.35);

            osc.connect(gain);
            gain.connect(ctx.destination);
            osc.start();
            osc.stop(ctx.currentTime + 0.35);
        } catch(e) {}
    }

    function tampilkanNotifDanLanjutOtomatis(ikon, judul, pesan) {
        clearTimeout(kuisAutoNextTimeout);
        let isSoalTerakhir = (indexSoalKuis + 1 >= dataBankSoal.length);

        document.getElementById('kuis-overlay-icon').innerText = ikon;
        document.getElementById('kuis-overlay-judul').innerText = judul;
        document.getElementById('kuis-overlay-pesan').innerText = pesan;
        document.getElementById('kuis-overlay-sub').innerText = isSoalTerakhir
            ? 'Menampilkan hasil akhir kuis...'
            : 'Otomatis lanjut ke soal berikutnya...';
        document.getElementById('kuis-overlay-notif').style.display = 'flex';

        kuisAutoNextTimeout = setTimeout(() => {
            tutupNotifKuis();
            lanjutSoalKuis();
        }, 1600);
    }

    function tutupNotifKuis() {
        clearTimeout(kuisAutoNextTimeout);
        document.getElementById('kuis-overlay-notif').style.display = 'none';
    }

    function hentikanTimerKuis() {
        clearInterval(kuisTimerInterval);
        let badge = document.getElementById('kuis-timer-badge');
        if (badge) badge.classList.remove('timer-urgent');
    }

    function mulaiTimerSoalKuis() {
        hentikanTimerKuis();
        kuisSisaWaktu = DURASI_SOAL_KUIS;
        let timerValEl = document.getElementById('kuis-timer-val');
        let timerBadgeEl = document.getElementById('kuis-timer-badge');

        timerValEl.innerText = kuisSisaWaktu;
        timerBadgeEl.classList.remove('bg-danger', 'text-white', 'timer-urgent');
        timerBadgeEl.classList.add('bg-warning', 'text-dark');

        kuisTimerInterval = setInterval(() => {
            kuisSisaWaktu--;
            timerValEl.innerText = Math.max(0, kuisSisaWaktu);

            if (kuisSisaWaktu > 5) {
                // Suara tik timer normal tiap detik berkurang
                mainkanSuaraDetikTimer(false);
            } else if (kuisSisaWaktu <= 5 && kuisSisaWaktu > 0) {
                // Berubah merah berkedip + bunyi beep timer cepat di 5 detik terakhir
                timerBadgeEl.classList.remove('bg-warning', 'text-dark');
                timerBadgeEl.classList.add('bg-danger', 'text-white', 'timer-urgent');
                mainkanSuaraDetikTimer(true);
                setTimeout(() => mainkanSuaraDetikTimer(true), 250);
            }

            if (kuisSisaWaktu <= 0) {
                hentikanTimerKuis();
                tanganiWaktuHabisKuis();
            }
        }, 1000);
    }

    function tanganiWaktuHabisKuis() {
        if (sudahMenjawab) return;
        sudahMenjawab = true;

        let data = dataBankSoal[indexSoalKuis];
        let buttons = document.querySelectorAll('.btn-opsi-jawaban');

        buttons.forEach((btn, idx) => {
            btn.disabled = true;
            if (idx === data.jawabanBenar) {
                btn.classList.remove('btn-outline-success');
                btn.classList.add('btn-success', 'text-white');
            }
        });

        mainkanSuaraSalah();
        tampilkanNotifDanLanjutOtomatis(
            '⏰',
            'WAKTU HABIS!',
            `Jawaban benar: ${String.fromCharCode(65 + data.jawabanBenar)}. ${data.pilihan[data.jawabanBenar]}`
        );
    }

    function renderSoalKuis() {
        sudahMenjawab = false;
        tutupNotifKuis();
        let data = dataBankSoal[indexSoalKuis];

        document.getElementById('kuis-nomor-soal').innerText = `Soal ${indexSoalKuis + 1} dari ${dataBankSoal.length}`;
        document.getElementById('kuis-kategori-soal').innerText = `Kategori: ${data.kategori}`;
        document.getElementById('kuis-teks-soal').innerText = data.soal;
        
        let persenProgress = ((indexSoalKuis + 1) / dataBankSoal.length) * 100;
        document.getElementById('kuis-progress-bar').style.width = persenProgress + '%';

        let containerJawaban = document.getElementById('kuis-container-jawaban');
        containerJawaban.innerHTML = '';

        document.getElementById('kuis-feedback').style.display = 'none';
        document.getElementById('btn-next-soal').style.display = 'none';

        data.pilihan.forEach((teksPilihan, idx) => {
            let btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'btn btn-outline-success text-start p-3 rounded-3 fw-medium btn-opsi-jawaban';
            btn.innerHTML = `<span class="fw-bold me-2">${String.fromCharCode(65 + idx)}.</span> ${teksPilihan}`;
            btn.onclick = () => pilihJawabanKuis(idx);
            containerJawaban.appendChild(btn);
        });

        // Jalankan timer hanya jika container kuis sedang tampil di layar
        let containerKuis = document.getElementById('container-kuis');
        if (containerKuis && containerKuis.style.display !== 'none') {
            mulaiTimerSoalKuis();
        }
    }

    function pilihJawabanKuis(indexTerpilih) {
        if (sudahMenjawab) return;
        sudahMenjawab = true;
        hentikanTimerKuis();

        let data = dataBankSoal[indexSoalKuis];
        let buttons = document.querySelectorAll('.btn-opsi-jawaban');
        let feedback = document.getElementById('kuis-feedback');

        buttons.forEach((btn, idx) => {
            btn.disabled = true;
            if (idx === data.jawabanBenar) {
                btn.classList.remove('btn-outline-success');
                btn.classList.add('btn-success', 'text-white');
            } else if (idx === indexTerpilih) {
                btn.classList.remove('btn-outline-success');
                btn.classList.add('btn-danger', 'text-white');
            }
        });

        if (indexTerpilih === data.jawabanBenar) {
            skorKuis += 10;
            document.getElementById('kuis-skor-val').innerText = skorKuis;
            feedback.className = 'alert alert-success rounded-3 p-3 text-center fw-semibold mb-3';
            feedback.innerHTML = `<i class="fas fa-check-circle me-1"></i> <strong>Benar!</strong> ${data.penjelasan}`;
            feedback.style.display = 'block';
            document.getElementById('btn-next-soal').style.display = 'inline-block';
            mainkanSuaraBenar();
        } else {
            mainkanSuaraSalah();
            tampilkanNotifDanLanjutOtomatis(
                '❌',
                'JAWABAN SALAH!',
                `Jawaban benar: ${String.fromCharCode(65 + data.jawabanBenar)}. ${data.pilihan[data.jawabanBenar]}`
            );
        }
    }

    function lanjutSoalKuis() {
        tutupNotifKuis();
        indexSoalKuis++;
        if (indexSoalKuis < dataBankSoal.length) {
            renderSoalKuis();
        } else {
            tampilkanHasilKuis();
        }
    }

    function tampilkanHasilKuis() {
        hentikanTimerKuis();
        tutupNotifKuis();
        document.getElementById('kuis-box-pertanyaan').style.display = 'none';
        document.getElementById('kuis-box-hasil').style.display = 'block';
        document.getElementById('kuis-skor-akhir').innerText = skorKuis;

        let predikat = "Tetap Semangat Belajar!";
        let icon = "😊";

        if (skorKuis === 100) {
            predikat = "Sempurna! Kamu Pakar Kebudayaan & Wisata Bengkayang! 🏆";
            icon = "🎉";
            mainkanSuaraBenar();
        } else if (skorKuis >= 70) {
            predikat = "Hebat! Wawasan Pariwisatamu Sangat Baik! 🌿";
            icon = "🌟";
        }

        document.getElementById('kuis-icon-hasil').innerText = icon;
        document.getElementById('kuis-predikat-text').innerText = predikat;
    }

    function mulaiUlangKuis() {
        hentikanTimerKuis();
        tutupNotifKuis();
        indexSoalKuis = 0;
        skorKuis = 0;
        document.getElementById('kuis-skor-val').innerText = '0';
        document.getElementById('kuis-box-pertanyaan').style.display = 'block';
        document.getElementById('kuis-box-hasil').style.display = 'none';
        renderSoalKuis();
    }

    function keluarDariKuis() {
        hentikanTimerKuis();
        tutupNotifKuis();
        if (typeof resetTampilan === 'function') {
            resetTampilan();
        }
    }
</script>