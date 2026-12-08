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
<script><script>
    let audioMaskotGlobal = new Audio();
    let indexPesanBeranda = 0;
    const pesanPilihanEnggang = [
        "Halo! Aku Si Enggang. Mari menjelajahi keindahan wisata dan budaya di Bumi Sebalo bersama-sama!",
        "Tahukah kamu? Burung Enggang Gading adalah simbol keagungan dan kelestarian alam Kalimantan!",
        "Yuk, klik tombol Destinasi Wisata Bengkayang untuk melihat pesona alam dan budaya kita!",
        "Jangan lupa coba fitur Simulasi game interaktif dan Kuis Wisata untuk menguji wawasanmu!"
    ];
    function hentikanSuaraEnggang() {
        audioMaskotGlobal.pause();
        audioMaskotGlobal.currentTime = 0;
        if (window.speechSynthesis) window.speechSynthesis.cancel();
        ['maskot-beranda-img', 'maskot-gameplay-img', 'modal-maskot-img', 'maskot-pemandu-img', 'maskot-modal-img', 'maskot-simulasi-welcome-img'].forEach(id => {
            let el = document.getElementById(id);
            if (el) el.classList.remove('maskot-berbicara');
        });
    }
    function putarSuaraLokal(teks, targetImgId) {
        if (!window.speechSynthesis) { hentikanSuaraEnggang(); return; }
        window.speechSynthesis.cancel();
        let u = new SpeechSynthesisUtterance(teks);
        u.lang = 'id-ID';
        u.rate = 0.95;
        u.pitch = 1.0;
        let voices = window.speechSynthesis.getVoices();
        let vId = voices.find(v => v.lang && v.lang.toLowerCase().includes('id'));
        if (vId) u.voice = vId;
        let imgEl = document.getElementById(targetImgId);
        if (imgEl) imgEl.classList.add('maskot-berbicara');
        u.onend = () => hentikanSuaraEnggang();
        u.onerror = () => hentikanSuaraEnggang();
        window.speechSynthesis.speak(u);
    }
    function suarakanSiEnggang(teksInput, targetImgId = 'maskot-beranda-img') {
        hentikanSuaraEnggang();
        if (!teksInput) return;
        let teksBersih = teksInput.replace(/\bEngang\b/gi, 'Enggang').replace(/[\u{1F600}-\u{1F6FF}🦜🌴🏔️✨🌿ðŸŒ¿]/gu, '').trim();
        // Coba putar via tts.php dulu; jika gagal/kosong langsung bunyi via browser tanpa jeda
        audioMaskotGlobal.src = "tts.php?q=" + encodeURIComponent(teksBersih.substring(0, 190));
        let imgEl = document.getElementById(targetImgId);
        if (imgEl) imgEl.classList.add('maskot-berbicara');
        let sudahFallback = false;
        const jalankanFallback = () => {
            if (!sudahFallback) {
                sudahFallback = true;
                putarSuaraLokal(teksBersih, targetImgId);
            }
        };
        audioMaskotGlobal.onended = () => hentikanSuaraEnggang();
        audioMaskotGlobal.onerror = jalankanFallback;
        audioMaskotGlobal.play().catch(jalankanFallback);
    }
    function bacaTeksEnggangBeranda() {
        let el = document.getElementById('teks-maskot');
        let teks = el ? el.innerText : pesanPilihanEnggang[0];
        suarakanSiEnggang(teks, 'maskot-beranda-img');
    }
    function gantiPesanEnggangDanSuara() {
        indexPesanBeranda = (indexPesanBeranda + 1) % pesanPilihanEnggang.length;
        let el = document.getElementById('teks-maskot');
        if (el) el.innerText = pesanPilihanEnggang[indexPesanBeranda];
        bacaTeksEnggangBeranda();
    }
    if (window.speechSynthesis) {
        window.speechSynthesis.getVoices();
        window.speechSynthesis.onvoiceschanged = () => window.speechSynthesis.getVoices();
    }
    window.addEventListener('beforeunload', hentikanSuaraEnggang);
</script>
