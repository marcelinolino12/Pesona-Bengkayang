<!-- ===================================================================== -->
<!-- FILE KHUSUS KOMPONEN MASKOT & MESIN SUARA SI ENGGANG (TANPA FOLDER)   -->
<!-- ===================================================================== -->
<style>
    /* Animasi Maskot Smooth & Tidak Lebay */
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

    const pesanPilihanEnggang = [
        "Halo! Aku Si Enggang. Mari menjelajahi keindahan wisata dan budaya di Bumi Sebalo bersama-sama! 🌿",
        "Tahukah kamu? Burung Enggang Gading adalah simbol keagungan dan kelestarian alam Kalimantan! 🦜",
        "Yuk, klik tombol Destinasi Wisata Bengkayang untuk melihat pesona alam dan budaya kita! 🏔️",
        "Jangan lupa coba fitur Simulasi game interaktif dan Kuis Wisata untuk menguji wawasanmu! ✨"
    ];

    // Memilih profil suara terbaik yang paling natural & konsisten di tiap device
    function pilihSuaraTerbaik() {
        if (!window.speechSynthesis) return null;
        const voices = window.speechSynthesis.getVoices();
        if (!voices.length) return null;

        // Urutan prioritas suara Indonesia yang paling halus (Chrome/Edge/Android/iOS)
        const prioritas = [
            v => v.lang === 'id-ID' && v.name.includes('Google'),
            v => v.lang === 'id-ID' && (v.name.includes('Gadis') || v.name.includes('Ardi') || v.name.includes('Natural')),
            v => v.lang === 'id-ID' && (v.name.includes('Damayanti') || v.name.includes('Siri')),
            v => v.lang && v.lang.toLowerCase().includes('id')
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
        if (window.speechSynthesis) window.speechSynthesis.cancel();
        
        ['maskot-beranda-img', 'maskot-gameplay-img', 'modal-maskot-img', 'maskot-pemandu-img', 'maskot-modal-img', 'maskot-simulasi-welcome-img'].forEach(id => {
            let el = document.getElementById(id);
            if (el) el.classList.remove('maskot-berbicara');
        });
    }

    function putarSuaraLokal(teks, targetImgId) {
        if (!window.speechSynthesis) { 
            hentikanSuaraEnggang(); 
            return; 
        }
        window.speechSynthesis.cancel();

        // Beri jeda alami pada tanda baca agar intonasi terdengar lebih smooth & tidak terburu-buru
        let teksNatural = teks
            .replace(/!/g, '.')
            .replace(/,/g, ', ');

        let u = new SpeechSynthesisUtterance(teksNatural);
        u.lang = 'id-ID';
        
        // Pengaturan kecepatan & nada yang lebih halus, ramah, dan tidak melengking/lebay
        u.rate = 0.90;   // Tempo santai dan jelas
        u.pitch = 0.97;  // Nada hangat, tidak cempreng/robotik
        u.volume = 0.95;

        let vId = voiceTerbaikCache || pilihSuaraTerbaik();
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

        let teksBersih = teksInput
            .replace(/\bEngang\b/gi, 'Enggang')
            .replace(/[\u{1F600}-\u{1F6FF}🦜🌴🏔️✨🌿ðŸŒ¿]/gu, '')
            .trim();

        // Deteksi otomatis: jika dibuka di GitHub Pages (statis), langsung pakai suara smooth tanpa error 404 tts.php
        const isGitHubPages = window.location.hostname.includes('github.io');
        if (isGitHubPages) {
            putarSuaraLokal(teksBersih, targetImgId);
            return;
        }

        // Jika di server PHP (localhost/hosting), coba tts.php dulu, lalu fallback halus ke browser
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
        pilihSuaraTerbaik();
        window.speechSynthesis.onvoiceschanged = pilihSuaraTerbaik;
    }
    window.addEventListener('beforeunload', hentikanSuaraEnggang);
</script>