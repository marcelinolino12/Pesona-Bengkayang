<!-- ===================================================================== -->
<!-- FILE KHUSUS KOMPONEN MASKOT & MESIN SUARA SI ENGGANG (EDGE & CHROME)  -->
<!-- ===================================================================== -->
<style>
    .maskot-bubble-img {
        cursor: pointer;
        transition: transform 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
    }
    .maskot-bubble-img:hover {
        transform: scale(1.03);
    }
    @keyframes engangBicaraSmooth {
        0%, 100% { transform: translateY(0) scale(1); }
        50% { transform: translateY(-4px) scale(1.015); }
    }
    .maskot-berbicara {
        animation: engangBicaraSmooth 1.4s ease-in-out infinite;
    }
</style>

<div class="p-3 d-flex flex-column align-items-center">
    <div class="mb-2" title="Klik Si Enggang untuk cerita lainnya!">
        <img src="<?= function_exists('base_url') ? base_url('assets/images/maskot_engang_bersih.png') : 'assets/images/maskot_engang_bersih.png'; ?>" 
             id="maskot-beranda-img" 
             class="img-fluid maskot-bubble-img" 
             alt="Maskot Si Enggang" 
             onclick="gantiPesanEnggangDanSuara()">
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
    let indexPesanBeranda = 0;
    let voiceTerbaikCache = null;
    // Menyimpan referensi utterance secara global agar tidak terhapus Garbage Collector Edge/Chrome
    window.utteranceAktifEnggang = null;

    const pesanPilihanEnggang = [
        "Halo! Aku Si Enggang. Mari menjelajahi keindahan wisata dan budaya di Bumi Sebalo bersama-sama! 🌿",
        "Tahukah kamu? Burung Enggang Gading adalah simbol keagungan dan kelestarian alam Kalimantan! 🦜",
        "Yuk, klik tombol Destinasi Wisata Bengkayang untuk melihat pesona alam dan budaya kita! 🏔️",
        "Jangan lupa coba fitur Simulasi game interaktif dan Kuis Wisata untuk menguji wawasanmu! ✨"
    ];

    function pilihSuaraTerbaik() {
        if (!('speechSynthesis' in window)) return null;
        const voices = window.speechSynthesis.getVoices();
        if (!voices || !voices.length) return null;

        // Prioritas suara natural terbaik untuk Microsoft Edge (Gadis/Ardi Online) & Chrome (Google)
        const prioritas = [
            v => v.lang.toLowerCase().includes('id') && (v.name.includes('Gadis') || v.name.includes('Ardi')),
            v => v.lang.toLowerCase().includes('id') && v.name.includes('Google'),
            v => v.lang.toLowerCase().includes('id') && (v.name.includes('Natural') || v.name.includes('Online')),
            v => v.lang.toLowerCase().includes('id')
        ];

        for (let cek of prioritas) {
            const ketemu = voices.find(cek);
            if (ketemu) {
                voiceTerbaikCache = ketemu;
                return ketemu;
            }
        }
        return null;
    }

    function hentikanSuaraEnggang() {
        audioMaskotGlobal.pause();
        audioMaskotGlobal.currentTime = 0;
        if ('speechSynthesis' in window) {
            window.speechSynthesis.cancel();
        }
        window.utteranceAktifEnggang = null;

        ['maskot-beranda-img', 'maskot-gameplay-img', 'modal-maskot-img', 'maskot-pemandu-img', 'maskot-modal-img', 'maskot-simulasi-welcome-img'].forEach(id => {
            let el = document.getElementById(id);
            if (el) el.classList.remove('maskot-berbicara');
        });
    }

    function eksekusiSpeakEdgeSafe(teksNatural, targetImgId) {
        if (!('speechSynthesis' in window)) {
            hentikanSuaraEnggang();
            return;
        }

        // Khusus Microsoft Edge: pastikan state synthesis tidak dalam keadaan paused/macet
        if (window.speechSynthesis.paused) {
            window.speechSynthesis.resume();
        }
        window.speechSynthesis.cancel();

        let u = new SpeechSynthesisUtterance(teksNatural);
        u.lang = 'id-ID';
        u.rate = 0.92;
        u.pitch = 0.98;
        u.volume = 1.0;

        let vId = voiceTerbaikCache || pilihSuaraTerbaik();
        if (vId) u.voice = vId;

        let imgEl = document.getElementById(targetImgId);
        if (imgEl) imgEl.classList.add('maskot-berbicara');

        u.onend = () => hentikanSuaraEnggang();
        u.onerror = () => hentikanSuaraEnggang();

        window.utteranceAktifEnggang = u;
        
        // Jeda mikro 50ms mencegah bug cancel-speak beruntun di Microsoft Edge
        setTimeout(() => {
            window.speechSynthesis.speak(u);
        }, 50);
    }

    function putarSuaraLokal(teks, targetImgId) {
        let teksNatural = teks
            .replace(/!/g, '.')
            .replace(/,/g, ', ');

        // Jika di Edge/Chrome daftar suara belum termuat saat klik pertama, tunggu sebentar
        if ('speechSynthesis' in window && window.speechSynthesis.getVoices().length === 0) {
            window.speechSynthesis.onvoiceschanged = () => {
                pilihSuaraTerbaik();
                eksekusiSpeakEdgeSafe(teksNatural, targetImgId);
                window.speechSynthesis.onvoiceschanged = pilihSuaraTerbaik;
            };
        } else {
            eksekusiSpeakEdgeSafe(teksNatural, targetImgId);
        }
    }

    function suarakanSiEnggang(teksInput, targetImgId = 'maskot-beranda-img') {
        hentikanSuaraEnggang();
        if (!teksInput) return;

        let teksBersih = teksInput
            .replace(/\bEngang\b/gi, 'Enggang')
            .replace(/[\u{1F600}-\u{1F6FF}🦜🌴🏔️✨🌿ðŸŒ¿]/gu, '')
            .trim();

        const isCloudHost = window.location.hostname.includes('github.io') || window.location.hostname.includes('vercel.app');
        if (isCloudHost) {
            putarSuaraLokal(teksBersih, targetImgId);
            return;
        }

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

    if ('speechSynthesis' in window) {
        pilihSuaraTerbaik();
        window.speechSynthesis.onvoiceschanged = pilihSuaraTerbaik;
    }
    window.addEventListener('beforeunload', hentikanSuaraEnggang);
</script>