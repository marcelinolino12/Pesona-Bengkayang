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
    let audioMaskotGlobal = new Audio();
    let antreanTeksMaskot = [];
    let indexPesanBeranda = 0;
    const pesanPilihanEnggang = [
        "Halo! Aku Si Enggang. Mari menjelajahi keindahan wisata dan budaya di Bumi Sebalo bersama-sama!",
        "Tahukah kamu? Burung Enggang Gading adalah simbol keagungan dan kelestarian alam Kalimantan!",
        "Yuk, klik tombol Destinasi Wisata Bengkayang untuk melihat pesona alam dan budaya kita!",
        "Jangan lupa coba fitur Simulasi game interaktif dan Kuis Wisata untuk menguji wawasanmu!"
    ];
    function hentikanSuaraEnggang() {
        antreanTeksMaskot = [];
        audioMaskotGlobal.pause();
        audioMaskotGlobal.currentTime = 0;
        if (window.speechSynthesis) window.speechSynthesis.cancel();
        ['maskot-beranda-img', 'maskot-gameplay-img', 'modal-maskot-img', 'maskot-pemandu-img', 'maskot-modal-img', 'maskot-simulasi-welcome-img'].forEach(id => {
            let el = document.getElementById(id);
            if (el) el.classList.remove('maskot-berbicara');
        });
    }
    function pecahTeksMaksimal(teks, maxLen = 170) {
        let kalimat = teks.match(/[^.!?]+[.!?]*/g) || [teks];
        let hasil = [], sementara = "";
        for (let k of kalimat) {
            if ((sementara + k).length <= maxLen) sementara += k;
            else {
                if (sementara.trim()) hasil.push(sementara.trim());
                sementara = k;
            }
        }
        if (sementara.trim()) hasil.push(sementara.trim());
        return hasil;
    }
    function fallbackSuaraBrowser(teks, targetImgId) {
        if (!window.speechSynthesis) { hentikanSuaraEnggang(); return; }
        let u = new SpeechSynthesisUtterance(teks);
        u.lang = 'id-ID';
        let voices = window.speechSynthesis.getVoices();
        let vId = voices.find(v => v.lang.includes('id'));
        if (vId) u.voice = vId;
        u.onend = () => hentikanSuaraEnggang();
        window.speechSynthesis.speak(u);
    }
    function putarAntreanBerikutnya(targetImgId, teksUtuhFallback) {
        if (antreanTeksMaskot.length === 0) { hentikanSuaraEnggang(); return; }
        let potongan = antreanTeksMaskot.shift();
        audioMaskotGlobal.src = "https://translate.googleapis.com/translate_tts?ie=UTF-8&client=gtx&tl=id&q=" + encodeURIComponent(potongan);
        let imgEl = document.getElementById(targetImgId);
        if (imgEl) imgEl.classList.add('maskot-berbicara');
        audioMaskotGlobal.onended = () => putarAntreanBerikutnya(targetImgId, teksUtuhFallback);
        audioMaskotGlobal.onerror = () => fallbackSuaraBrowser(teksUtuhFallback, targetImgId);
        audioMaskotGlobal.play().catch(() => fallbackSuaraBrowser(teksUtuhFallback, targetImgId));
    }
    function suarakanSiEnggang(teksInput, targetImgId = 'maskot-beranda-img') {
        hentikanSuaraEnggang();
        if (!teksInput) return;
        let teksBersih = teksInput.replace(/\bEngang\b/gi, 'Enggang').replace(/[\u{1F600}-\u{1F6FF}🦜🌴🏔️✨🌿ðŸŒ¿]/gu, '').trim();
        antreanTeksMaskot = pecahTeksMaksimal(teksBersih);
        putarAntreanBerikutnya(targetImgId, teksBersih);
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
    window.addEventListener('beforeunload', hentikanSuaraEnggang);
</script>
