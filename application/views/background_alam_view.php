<style>
    /* ===================================================================== */
    /* BACKGROUND INTERAKTIF ALAM & BUDAYA BENGKAYANG (REUSABLE)             */
    /* ===================================================================== */
    .bengkayang-bg-wrapper {
        position: relative;
        border-radius: 32px;
        overflow: hidden;
        background: linear-gradient(180deg, #7dd3fc 0%, #bae6fd 35%, #e0f2fe 65%, #bbf7d0 100%);
        box-shadow: 0 12px 35px rgba(25, 135, 84, 0.14);
        border: 2px solid rgba(25, 135, 84, 0.2);
        /* Ruang langit di atas (95px) agar matahari & awan tidak menimpa kartu tulisan */
        padding: 95px 24px 75px 24px;
        cursor: pointer;
    }

    .bengkayang-bg-wrapper.night-mode {
        background: linear-gradient(180deg, #0f172a 0%, #1e293b 45%, #1e3a2f 80%, #14532d 100%);
    }

    /* Lapisan konten berada di depan matahari/awan, namun area kosongnya tembus klik */
    .bg-foreground-content {
        position: relative;
        z-index: 4;
        pointer-events: none;
    }

    /* Aktifkan kembali klik khusus pada kartu konten, tombol, dan elemen interaktif di depan */
    .bg-foreground-content .home-glass-card,
    .bg-foreground-content .destinasi-speech-container,
    .bg-foreground-content .card,
    .bg-foreground-content button,
    .bg-foreground-content a,
    .bg-foreground-content input,
    .bg-foreground-content textarea,
    .bg-foreground-content .menu-card-item,
    .bg-foreground-content .sub-destinasi-card,
    .bg-foreground-content .kategori-pilihan-card,
    .bg-foreground-content .btn-opsi-jawaban,
    .bg-foreground-content .carousel-control-prev,
    .bg-foreground-content .carousel-control-next,
    .bg-foreground-content .carousel-indicators {
        pointer-events: auto;
    }

    .home-glass-card {
        background: rgba(255, 255, 255, 0.85) !important;
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        border-radius: 26px;
        padding: 22px;
        border: 1px solid rgba(255, 255, 255, 0.9);
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.06);
        cursor: default;
    }

    /* MATAHARI / BULAN (DI BELAKANG KARTU KONTEN, DI AREA LANGIT ATAS) */
    .home-sun {
        position: absolute;
        top: 14px;
        right: 32px;
        width: 72px;
        height: 72px;
        border-radius: 50%;
        background: radial-gradient(circle, #fef08a 30%, #facc15 65%, rgba(250, 204, 21, 0) 80%);
        box-shadow: 0 0 38px 14px rgba(253, 224, 71, 0.7);
        z-index: 2;
        cursor: pointer;
        pointer-events: auto;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        animation: homeSunPulse 5s ease-in-out infinite alternate;
    }
    .home-sun:hover {
        transform: scale(1.15);
        box-shadow: 0 0 55px 20px rgba(253, 224, 71, 0.95);
    }
    .bengkayang-bg-wrapper.night-mode .home-sun {
        background: radial-gradient(circle, #f8fafc 35%, #cbd5e1 70%, rgba(203, 213, 225, 0) 85%);
        box-shadow: 0 0 35px 12px rgba(248, 250, 252, 0.55);
    }

    @keyframes homeSunPulse {
        0% { transform: scale(1); }
        100% { transform: scale(1.08); }
    }

    /* AWAN BERARAK */
    .home-cloud {
        position: absolute;
        font-size: 3.2rem;
        opacity: 0.9;
        z-index: 2;
        cursor: pointer;
        pointer-events: auto;
        user-select: none;
        filter: drop-shadow(0 4px 8px rgba(255,255,255,0.8));
        transition: transform 0.25s ease;
        animation: homeCloudDrift linear infinite;
    }
    .home-cloud:hover { transform: scale(1.2) !important; }
    .home-cloud-1 { top: 12px; left: -100px; animation-duration: 38s; }
    .home-cloud-2 { top: 24px; left: -140px; font-size: 2.6rem; animation-duration: 50s; animation-delay: -16s; }
    .home-cloud-3 { top: 18px; left: -110px; font-size: 2.8rem; animation-duration: 44s; animation-delay: -28s; }

    @keyframes homeCloudDrift {
        0% { transform: translateX(-120px); }
        100% { transform: translateX(1450px); }
    }

    /* BURUNG ENGANG TERBANG */
    .home-hornbill {
        position: absolute;
        top: 22px;
        left: -120px;
        z-index: 3;
        cursor: pointer;
        pointer-events: auto;
        animation: homeHornbillFly 22s linear infinite;
        filter: drop-shadow(0 6px 6px rgba(0, 0, 0, 0.22));
        transition: filter 0.2s ease;
    }
    .home-hornbill:hover { filter: drop-shadow(0 0 14px rgba(250, 204, 21, 0.95)); }
    .home-hornbill.boost-speed { animation-duration: 7s !important; }

    @keyframes homeHornbillFly {
        0%   { transform: translate(-120px, 10px) scale(0.9); }
        25%  { transform: translate(320px, -10px) scale(0.95); }
        50%  { transform: translate(720px, 10px) scale(1); }
        75%  { transform: translate(1100px, -8px) scale(0.95); }
        100% { transform: translate(1520px, 5px) scale(0.9); }
    }

    .home-wing-flap {
        transform-origin: 55px 34px;
        animation: homeFlapWing 0.55s ease-in-out infinite alternate;
    }
    .home-wing-flap-front {
        transform-origin: 52px 35px;
        animation: homeFlapWing 0.55s ease-in-out infinite alternate-reverse;
    }

    @keyframes homeFlapWing {
        0% { transform: rotate(-20deg) scaleY(0.85); }
        100% { transform: rotate(24deg) scaleY(1.1); }
    }

    /* KUPU-KUPU */
    .home-butterfly {
        position: absolute;
        font-size: 1.9rem;
        z-index: 3;
        cursor: pointer;
        pointer-events: auto;
        user-select: none;
        animation: homeButterflyFlutter 11s ease-in-out infinite alternate;
    }
    .home-butterfly:hover { transform: scale(1.4) rotate(20deg) !important; }
    .home-butterfly-1 { bottom: 230px; left: 5%; }
    .home-butterfly-2 { bottom: 260px; right: 6%; animation-delay: -4s; }

    @keyframes homeButterflyFlutter {
        0%   { transform: translate(0, 0) rotate(-10deg); }
        33%  { transform: translate(40px, -30px) rotate(12deg); }
        66%  { transform: translate(-20px, -55px) rotate(-15deg); }
        100% { transform: translate(50px, -18px) rotate(10deg); }
    }

    /* LANSKAP SVG */
    .home-landscape-svg {
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 360px;
        z-index: 1;
        pointer-events: none;
    }

    /* HOTSPOT RUMAH ADAT */
    .home-hotspot-baluk {
        position: absolute;
        bottom: 45px;
        left: 2%;
        width: 140px;
        height: 170px;
        z-index: 3;
        cursor: pointer;
        pointer-events: auto;
        border-radius: 16px;
        transition: background 0.2s ease;
    }
    .home-hotspot-baluk:hover { background: rgba(255, 255, 255, 0.18); }

    .home-hotspot-betang {
        position: absolute;
        bottom: 45px;
        right: 2%;
        width: 210px;
        height: 145px;
        z-index: 3;
        cursor: pointer;
        pointer-events: auto;
        border-radius: 16px;
        transition: background 0.2s ease;
    }
    .home-hotspot-betang:hover { background: rgba(255, 255, 255, 0.18); }

    /* SATWA BORNEO */
    .home-animal {
        position: absolute;
        bottom: 18px;
        font-size: 2.6rem;
        z-index: 3;
        cursor: pointer;
        pointer-events: auto;
        user-select: none;
        filter: drop-shadow(0 4px 5px rgba(0,0,0,0.3));
        transition: transform 0.2s ease;
    }
    .home-animal:hover { filter: drop-shadow(0 0 12px rgba(255, 255, 255, 0.95)); }

    .home-deer {
        left: 11%;
        animation: homeDeerWalk 14s ease-in-out infinite alternate;
    }
    @keyframes homeDeerWalk {
        0%   { transform: translateX(0) translateY(0) scaleX(-1); }
        25%  { transform: translateX(35px) translateY(-8px) scaleX(-1); }
        50%  { transform: translateX(70px) translateY(0) scaleX(-1); }
        51%  { transform: translateX(70px) translateY(0) scaleX(1); }
        75%  { transform: translateX(35px) translateY(-8px) scaleX(1); }
        100% { transform: translateX(0) translateY(0) scaleX(1); }
    }

    .home-orangutan {
        right: 12%;
        bottom: 32px;
        font-size: 2.7rem;
        transform-origin: top center;
        animation: homeOrangutanSwing 3.2s ease-in-out infinite alternate;
    }
    @keyframes homeOrangutanSwing {
        0%   { transform: rotate(-14deg) translateY(0); }
        50%  { transform: rotate(0deg) translateY(-8px); }
        100% { transform: rotate(14deg) translateY(0); }
    }

    .animal-jump-active { animation: animalJumpPop 0.55s ease !important; }
    @keyframes animalJumpPop {
        0%   { transform: translateY(0) scale(1); }
        40%  { transform: translateY(-35px) scale(1.3) rotate(-10deg); }
        70%  { transform: translateY(-10px) scale(1.15) rotate(8deg); }
        100% { transform: translateY(0) scale(1); }
    }

    /* TOAST NOTIFIKASI DI DALAM CONTAINER */
    .home-bg-toast {
        position: absolute;
        top: 16px;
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
    .home-bg-toast.show { opacity: 1; transform: translateX(-50%) translateY(4px); }

    /* PARTIKEL KLIK */
    .click-sparkle-particle {
        position: absolute;
        pointer-events: none;
        z-index: 9;
        font-size: 1.5rem;
        animation: floatUpFade 1.1s ease-out forwards;
    }
    @keyframes floatUpFade {
        0%   { opacity: 1; transform: translate(-50%, -50%) scale(0.5) rotate(0deg); }
        50%  { opacity: 1; transform: translate(-50%, -95%) scale(1.25) rotate(25deg); }
        100% { opacity: 0; transform: translate(-50%, -145%) scale(0.9) rotate(-20deg); }
    }
</style>

<!-- TEMPLATE HTML BACKGROUND YANG OTOMATIS DIPAKAI DI HOME, DESTINASI, & KUIS -->
<template id="template-bengkayang-bg">
    <div class="home-bg-toast">✨ Klik elemen alam di latar belakang!</div>

    <!-- 1. MATAHARI / BULAN -->
    <div class="home-sun" title="Klik untuk ubah suasana Siang / Malam!" onclick="klikMatahariBg(event, this)"></div>

    <!-- 2. AWAN BERARAK -->
    <div class="home-cloud home-cloud-1" title="Klik awan!" onclick="klikAwanBg(event, this)">☁️</div>
    <div class="home-cloud home-cloud-2" title="Klik awan!" onclick="klikAwanBg(event, this)">☁️</div>
    <div class="home-cloud home-cloud-3" title="Klik awan!" onclick="klikAwanBg(event, this)">☁️</div>

    <!-- 3. BURUNG ENGANG TERBANG -->
    <div class="home-hornbill" title="Klik Burung Engang!" onclick="klikEngangTerbangBg(event, this)">
        <svg width="105" height="62" viewBox="0 0 120 70" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path class="home-wing-flap" d="M55 32 C35 5, 15 10, 10 28 C28 28, 42 32, 55 35 Z" fill="#1e293b"/>
            <path d="M5 42 L35 36 L40 42 L8 47 Z" fill="#ffffff" stroke="#0f172a" stroke-width="2"/>
            <rect x="18" y="38" width="6" height="6" fill="#0f172a"/>
            <ellipse cx="58" cy="36" rx="18" ry="9" fill="#0f172a"/>
            <path d="M72 33 Q82 26 88 31 L84 39 Q75 39 72 33 Z" fill="#fef08a"/>
            <path d="M86 28 Q112 27 118 35 Q102 39 85 37 Z" fill="#f97316"/>
            <path d="M86 27 Q98 20 105 27 L86 29 Z" fill="#dc2626"/>
            <path class="home-wing-flap-front" d="M52 34 C40 12, 22 18, 20 33 C34 32, 44 35, 52 37 Z" fill="#334155"/>
        </svg>
    </div>

    <!-- 4. KUPU-KUPU INTERAKTIF -->
    <div class="home-butterfly home-butterfly-1" title="Klik Kupu-kupu!" onclick="klikKupuBg(event, this)">🦋</div>
    <div class="home-butterfly home-butterfly-2" title="Klik Kupu-kupu!" onclick="klikKupuBg(event, this)">🦋</div>

    <!-- 5. HOTSPOT KLIK RUMAH ADAT -->
    <div class="home-hotspot-baluk" title="Klik Rumah Adat Baluk Dayak!" onclick="klikRumahBalukBg(event, this)"></div>
    <div class="home-hotspot-betang" title="Klik Rumah Betang Adat Dayak!" onclick="klikRumahBetangBg(event, this)"></div>

    <!-- 6. SATWA BORNEO INTERAKTIF -->
    <div class="home-animal home-deer" title="Klik Rusa Hutan!" onclick="klikSatwaBg(event, this, '🦌 Rusa Hutan Kalimantan: Satwa dilindungi di rimba hijau Bengkayang!')">🦌</div>
    <div class="home-animal home-orangutan" title="Klik Orangutan!" onclick="klikSatwaBg(event, this, '🦧 Orangutan Borneo: Primata cerdas kebanggaan hutan Kalimantan!')">🦧</div>

    <!-- 7. LANSKAP PEGUNUNGAN, AIR TERJUN & RUMAH ADAT DAYAK -->
    <svg class="home-landscape-svg" viewBox="0 0 1440 360" preserveAspectRatio="xMidYMax slice" xmlns="http://www.w3.org/2000/svg">
        <path d="M0 170 Q180 40 380 140 T780 80 T1180 110 T1440 60 L1440 360 L0 360 Z" fill="#4ade80"/>
        <path d="M0 205 Q280 95 560 185 T1020 115 T1440 165 L1440 360 L0 360 Z" fill="#22c55e"/>
        <path d="M705 130 Q718 180 695 225 L735 225 Q745 180 725 130 Z" fill="#e0f2fe" opacity="0.9"/>
        <ellipse cx="715" cy="228" rx="35" ry="9" fill="#bae6fd"/>
        <path d="M0 235 Q360 185 720 225 T1440 205 L1440 360 L0 360 Z" fill="#16a34a"/>
        <path d="M0 280 Q480 255 960 275 T1440 265 L1440 360 L0 360 Z" fill="#15803d"/>

        <!-- RUMAH ADAT BALUK DAYAK (KIRI) -->
        <g transform="translate(28, 85) scale(1.25)">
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
        <g transform="translate(1155, 125) scale(1.2)">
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
    </svg>

    <!-- PETUNJUK BAWAH -->
    <style>
        @media (max-width: 768px) {
            .bengkayang-bg-wrapper,
            .sim-stage {
                padding-bottom: 65px !important;
            }
            .bengkayang-tips-pill {
                width: 92% !important;
                max-width: 360px !important;
                white-space: normal !important;
                text-align: center !important;
                line-height: 1.3 !important;
                font-size: 0.68rem !important;
                padding: 5px 12px !important;
                border-radius: 14px !important;
            }
        }
    </style>
    <div class="bengkayang-tips-pill position-absolute bottom-0 start-50 translate-middle-x mb-2 px-3 py-1 rounded-pill bg-dark bg-opacity-75 text-white fw-semibold" style="z-index: 4; font-size: 0.75rem; pointer-events: none; white-space: nowrap;">
        &#10024; Tips: Klik matahari, awan, burung, rumah adat, atau satwa di latar belakang!
    </div>
</template>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const tpl = document.getElementById('template-bengkayang-bg');
        if (!tpl) return;

        document.querySelectorAll('.bengkayang-bg-wrapper').forEach(wrapper => {
            wrapper.insertBefore(tpl.content.cloneNode(true), wrapper.firstChild);
            wrapper.addEventListener('click', function(event) {
                efekKlikBackgroundBengkayang(event, wrapper);
            });
        });
    });

    function tampilkanInfoBg(wrapper, pesan) {
        if (!wrapper) return;
        const toast = wrapper.querySelector('.home-bg-toast');
        if (!toast) return;
        toast.innerText = pesan;
        toast.classList.add('show');
        clearTimeout(wrapper._toastTimeout);
        wrapper._toastTimeout = setTimeout(() => {
            toast.classList.remove('show');
        }, 3000);
    }

    function munculkanPartikelKlikBg(wrapper, x, y, emojiList) {
        if (!wrapper) return;
        const rect = wrapper.getBoundingClientRect();
        const relX = x - rect.left;
        const relY = y - rect.top;

        for (let i = 0; i < 4; i++) {
            const span = document.createElement('span');
            span.className = 'click-sparkle-particle';
            span.innerText = emojiList[Math.floor(Math.random() * emojiList.length)];
            const offsetX = (Math.random() - 0.5) * 60;
            const offsetY = (Math.random() - 0.5) * 40;
            span.style.left = (relX + offsetX) + 'px';
            span.style.top = (relY + offsetY) + 'px';
            wrapper.appendChild(span);

            setTimeout(() => span.remove(), 1100);
        }
    }

    function efekKlikBackgroundBengkayang(event, wrapper) {
        munculkanPartikelKlikBg(wrapper, event.clientX, event.clientY, ['🍃', '🌿', '🌺', '✨', '🌱']);
    }

    function klikMatahariBg(event, el) {
        event.stopPropagation();
        const wrapper = el.closest('.bengkayang-bg-wrapper');
        wrapper.classList.toggle('night-mode');
        const isNight = wrapper.classList.contains('night-mode');
        munculkanPartikelKlikBg(wrapper, event.clientX, event.clientY, isNight ? ['🌙', '⭐', '✨'] : ['☀️', '✨', '🌻']);
        tampilkanInfoBg(
            wrapper,
            isNight
                ? '🌙 Suasana Malam di Bumi Sebalo: Langit berbintang nan sejuk!'
                : '☀️ Suasana Pagi Cerah: Sinar matahari menyinari perbukitan Bengkayang!'
        );
    }

    function klikAwanBg(event, el) {
        event.stopPropagation();
        const wrapper = el.closest('.bengkayang-bg-wrapper');
        munculkanPartikelKlikBg(wrapper, event.clientX, event.clientY, ['💧', '🌈', '☁️', '💦']);
        tampilkanInfoBg(wrapper, '🌈 Hujan tropis menyegarkan hutan & air terjun Riam Ampang!');
    }

    function klikEngangTerbangBg(event, el) {
        event.stopPropagation();
        const wrapper = el.closest('.bengkayang-bg-wrapper');
        el.classList.add('boost-speed');
        munculkanPartikelKlikBg(wrapper, event.clientX, event.clientY, ['🪶', '✨', '🦅']);
        tampilkanInfoBg(wrapper, '🦅 Burung Engang (Rangkong): Maskot kebanggaan & penjaga rimba Kalimantan!');
        setTimeout(() => el.classList.remove('boost-speed'), 3500);
    }

    function klikKupuBg(event, el) {
        event.stopPropagation();
        const wrapper = el.closest('.bengkayang-bg-wrapper');
        munculkanPartikelKlikBg(wrapper, event.clientX, event.clientY, ['🦋', '🌸', '🌺']);
        tampilkanInfoBg(wrapper, '🦋 Kupu-kupu Hutan Tropis Bengkayang menari di antara bunga!');
    }

    function klikRumahBalukBg(event, el) {
        event.stopPropagation();
        const wrapper = el.closest('.bengkayang-bg-wrapper');
        munculkanPartikelKlikBg(wrapper, event.clientX, event.clientY, ['🏛️', '✨', '🪵']);
        tampilkanInfoBg(wrapper, '🏛️ Rumah Adat Baluk: Arsitektur sakral bertiang tinggi di Kampung Adat Bung Kapuak!');
    }

    function klikRumahBetangBg(event, el) {
        event.stopPropagation();
        const wrapper = el.closest('.bengkayang-bg-wrapper');
        munculkanPartikelKlikBg(wrapper, event.clientX, event.clientY, ['🏡', '✨', '🎭']);
        tampilkanInfoBg(wrapper, '🏡 Rumah Betang Dayak: Simbol kebersamaan & kerukunan masyarakat adat Bengkayang!');
    }

    function klikSatwaBg(event, el, pesan) {
        event.stopPropagation();
        const wrapper = el.closest('.bengkayang-bg-wrapper');
        el.classList.remove('animal-jump-active');
        void el.offsetWidth;
        el.classList.add('animal-jump-active');
        munculkanPartikelKlikBg(wrapper, event.clientX, event.clientY, ['💚', '🍃', '✨']);
        tampilkanInfoBg(wrapper, pesan);
    }
</script>