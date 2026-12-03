<!-- ===================================================================== -->
<!-- FILE KHUSUS KOMPONEN MASKOT & MESIN SUARA SI ENGGANG                  -->
<!-- ===================================================================== -->
<div class="p-3 d-flex flex-column align-items-center">
    <div class="mb-2" title="Klik Si Enggang untuk cerita lainnya!">
        <img src="<?= base_url('assets/images/maskot_engang_bersih.png'); ?>" id="maskot-beranda-img" class="img-fluid maskot-bubble-img" alt="Maskot Si Enggang" onclick="gantiPesanEnggangDanSuara()">
    </div>
    <small class="text-success fw-semibold mb-2" style="font-size: 0.8rem;">
        <i class="fas fa-hand-pointer me-1"></i> Klik Si Enggang untuk cerita lainnya!
    </small>
    
    <div class="mb-3">
        <button onclick="bacaTeksEnggangBeranda()" class="btn btn-sm btn-success rounded-pill px-3 py-1 fw-semibold shadow-sm me-1" style="font-size: 0.75rem;">
            <i class="fas fa-volume-up me-1"></i> Putar Suara
        </button>
        <button onclick="hentikanSuaraEnggang()" class="btn btn-sm btn-outline-danger rounded-pill px-3 py-1 fw-semibold shadow-sm bg-white" style="font-size: 0.75rem;">
            <i class="fas fa-stop me-1"></i> Berhenti
        </button>
    </div>

    <div class="speech-bubble mt-1">
        <p id="teks-maskot" class="mb-0 text-dark fw-medium small">
            Halo! Aku Si Enggang. Mari menjelajahi keindahan wisata dan budaya di Bumi Sebalo bersama-sama! 🌿
        </p>
    </div>
</div>

<script>
    const synthMaskot = window.speechSynthesis;
    let utteranceMaskot = null;

    const pesanPilihanEnggang = [
        "Halo! Aku Si Enggang. Mari menjelajahi keindahan wisata dan budaya di Bumi Sebalo bersama-sama! 🌿",
        "Tahukah kamu? Kabupaten Bengkayang memiliki pulau eksotis hingga air terjun yang asri lho!",
        "Jangan lupa cicipi pengalaman seru naik perahu ke Pulau Lemukutan dan saksikan indahnya bawah laut!",
        "Semangat menjelajahi pariwisata Bumi Sebalo ini ya!"
    ];
    let indexPesanBeranda = 0;

    function hentikanSuaraEnggang() {
        if (synthMaskot && synthMaskot.speaking) {
            synthMaskot.cancel();
        }
        ['maskot-beranda-img', 'maskot-gameplay-img', 'modal-maskot-img'].forEach(id => {
            let el = document.getElementById(id);
            if (el) el.classList.remove('maskot-animasi-aktif');
        });
    }

    // Alias kompatibilitas jika file lain masih memanggil nama lama
    function hentikanSuaraEngang() {
        hentikanSuaraEnggang();
    }

    function pilihSuaraIndonesiaNormal() {
        let voices = synthMaskot.getVoices();
        return voices.find(v => v.lang === 'id-ID' || v.lang === 'id_ID') || null;
    }

    function suarakanSiEnggang(teksInput, targetImgId = 'maskot-beranda-img') {
        if (!synthMaskot || !teksInput) return;
        hentikanSuaraEnggang();

        if (synthMaskot.getVoices().length === 0) {
            setTimeout(() => suarakanSiEnggang(teksInput, targetImgId), 100);
            return;
        }

        // Ubah otomatis "Engang" menjadi "Enggang" & bersihkan emoji sebelum dibacakan
        let teksBersih = teksInput.replace(/\bEngang\b/gi, 'Enggang').replace(/[\u{1F300}-\u{1FAFF}]/gu, '');

        utteranceMaskot = new SpeechSynthesisUtterance(teksBersih);
        utteranceMaskot.lang = 'id-ID';
        utteranceMaskot.pitch = 1.0;
        utteranceMaskot.rate = 1.0;

        let voicePilihan = typeof dapatkanSuaraPemanduWanita === 'function' 
            ? dapatkanSuaraPemanduWanita() 
            : pilihSuaraIndonesiaNormal();

        if (voicePilihan) {
            utteranceMaskot.voice = voicePilihan;
        }

        let imgMaskot = document.getElementById(targetImgId);
        utteranceMaskot.onstart = () => { if (imgMaskot) imgMaskot.classList.add('maskot-animasi-aktif'); };
        utteranceMaskot.onend = () => { if (imgMaskot) imgMaskot.classList.remove('maskot-animasi-aktif'); };
        utteranceMaskot.onerror = () => { if (imgMaskot) imgMaskot.classList.remove('maskot-animasi-aktif'); };

        synthMaskot.speak(utteranceMaskot);
    }

    function bacaTeksEnggangBeranda() {
        let teks = document.getElementById('teks-maskot').innerText;
        suarakanSiEnggang(teks, 'maskot-beranda-img');
    }

    function gantiPesanEnggangDanSuara() {
        indexPesanBeranda = (indexPesanBeranda + 1) % pesanPilihanEnggang.length;
        document.getElementById('teks-maskot').innerText = pesanPilihanEnggang[indexPesanBeranda];
        bacaTeksEnggangBeranda();
    }

    window.addEventListener('beforeunload', hentikanSuaraEnggang);
</script>