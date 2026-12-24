@extends('layouts.app')

@section('title', "About Amber's Roots – 100% Natural Slow-Cooked Herbal Hair Care in Pakistan")
@section('meta_description', "Discover Amber's Roots story: 15 natural oils & 20+ powerful herbs slow-cooked to perfection with zero chemicals or side effects. Where healthy hair begins.")
@section('og_title', "About Amber's Roots – 100% Natural Herbal Hair Care")

@section('content')
<!-- Page Header -->
<div class="rm-about-hero" style="background: radial-gradient(circle at 50% 0%, var(--rm-gold-subtle) 0%, var(--rm-cream-bg) 100%); padding: 50px 24px 40px; border-bottom: 1px solid var(--rm-border); text-align: center;">
    {{-- OPTIONAL BACKGROUND VIDEO: put a short muted loop at public/assets/video/hero.mp4. If missing, the animated background is used. --}}
    @if(file_exists(public_path('assets/video/hero.mp4')))
        <video class="rm-about-hero-video" autoplay muted loop playsinline preload="metadata">
            <source src="{{ asset('assets/video/hero.mp4') }}" type="video/mp4">
        </video>
        <div class="rm-about-hero-shade" aria-hidden="true"></div>
    @endif
    <div class="rm-about-hero-rays" aria-hidden="true"></div>
    <div class="rm-about-hero-fx" id="rmAboutFx" aria-hidden="true"></div>

    <div class="rm-about-hero-inner" style="max-width: 1320px; margin: 0 auto;">
        <h1 style="font-family: var(--rm-font-display); font-size: 2.6rem; font-weight: 700; color: var(--rm-dark);">
            Amber's Roots Ki Kahani
        </h1>
        <p style="color: #64748b; font-size: 1.05rem; max-width: 650px; margin: 10px auto 0;">
            Un logon ke liye banaya gaya hai jo asli aur qudrati baalon ki dekhbhal par yaqeen rakhte hain.
        </p>

        <!-- Floating herb pills -->
        <div class="rm-about-hero-pills" aria-hidden="true">
            <span class="rm-about-pill" style="--d:0s;"><i class="fa-solid fa-leaf"></i> Amla</span>
            <span class="rm-about-pill" style="--d:0.35s;"><i class="fa-solid fa-seedling"></i> Reetha</span>
            <span class="rm-about-pill" style="--d:0.7s;"><i class="fa-solid fa-leaf"></i> Shikakai</span>
            <span class="rm-about-pill" style="--d:1.05s;"><i class="fa-solid fa-seedling"></i> Kalonji</span>
            <span class="rm-about-pill" style="--d:1.4s;"><i class="fa-solid fa-leaf"></i> Methi Dana</span>
            <span class="rm-about-pill" style="--d:1.75s;"><i class="fa-solid fa-seedling"></i> Kari Patta</span>
            <span class="rm-about-pill" style="--d:2.1s;"><i class="fa-solid fa-leaf"></i> Aloe Vera</span>
        </div>
    </div>
</div>

<!-- NEW: Benefits ticker strip -->
<div class="rm-ticker" aria-label="Store benefits">
    <div class="rm-ticker-track">
        <span class="rm-ticker-item"><i class="fa-solid fa-truck-fast"></i> Free Delivery All Over Pakistan</span><span class="rm-ticker-sep">&#10022;</span><span class="rm-ticker-item"><i class="fa-solid fa-money-bill-wave"></i> Cash on Delivery</span><span class="rm-ticker-sep">&#10022;</span><span class="rm-ticker-item"><i class="fa-solid fa-box-open"></i> Open Parcel Allowed</span><span class="rm-ticker-sep">&#10022;</span><span class="rm-ticker-item"><i class="fa-solid fa-leaf"></i> 15 Oils &amp; 20+ Jari Botiyan</span><span class="rm-ticker-sep">&#10022;</span><span class="rm-ticker-item"><i class="fa-solid fa-ban"></i> 100% Qudrati &bull; Koi Chemical Nahi</span><span class="rm-ticker-sep">&#10022;</span>
        <span aria-hidden="true" style="display: contents;"><span class="rm-ticker-item"><i class="fa-solid fa-truck-fast"></i> Free Delivery All Over Pakistan</span><span class="rm-ticker-sep">&#10022;</span><span class="rm-ticker-item"><i class="fa-solid fa-money-bill-wave"></i> Cash on Delivery</span><span class="rm-ticker-sep">&#10022;</span><span class="rm-ticker-item"><i class="fa-solid fa-box-open"></i> Open Parcel Allowed</span><span class="rm-ticker-sep">&#10022;</span><span class="rm-ticker-item"><i class="fa-solid fa-leaf"></i> 15 Oils &amp; 20+ Jari Botiyan</span><span class="rm-ticker-sep">&#10022;</span><span class="rm-ticker-item"><i class="fa-solid fa-ban"></i> 100% Qudrati &bull; Koi Chemical Nahi</span><span class="rm-ticker-sep">&#10022;</span></span>
    </div>
</div>

<!-- Main About Content -->
<section style="padding: clamp(30px, 5vw, 70px) clamp(12px, 3vw, 24px); max-width: 1200px; margin: 0 auto;">
    <div class="rm-about-grid">
        <div>
            <div class="rm-hero-badge" style="margin-bottom: 16px;">
                <i class="fa-solid fa-seedling" style="color: var(--rm-gold-dark);"></i>
                <span>Hamara Maqsad</span>
            </div>
            <h2 style="font-family: var(--rm-font-display); font-size: 2.1rem; font-weight: 700; color: var(--rm-dark); line-height: 1.25; margin-bottom: 20px;">
                "Jahan Se Sehat Mand Baalon Ka Aaghaz Hota Hai." <br>
                <span style="color: var(--rm-gold-dark);">Asli Qudrati Care, Bina Kisi Samjhote Ke.</span>
            </h2>
            <p style="color: #4b5563; line-height: 1.8; margin-bottom: 16px;">
                <strong>Amber's Roots</strong> ka maanna hai ke khoobsurat aur sehat mand baalon ke liye chemicals ki nahi, balkay khalis qudrat ki zaroorat hoti hai. Isi soch ke sath hum ne 15 mukhtalif qudrati oils aur 20 se zyada taaqatwar jari botiyon &mdash; jin mein Amla, Reetha, Shikakai, Kalonji, Methi Dana, Kari Patta aur Aloe Vera shamil hain &mdash; ka ek shandaar formula tayar kiya hai.
            </p>
            <p style="color: #4b5563; line-height: 1.8; margin-bottom: 24px;">
                Har batch ko halki aanch par aahista aahista paka kar tayar kiya jata hai taake har jari boti ka asli arq oil mein mukammal jazb ho jaye. Yehi slow-cooked tareeqa baal girna aur khushki 90% tak kam karta hai, naye baal ugaane mein madad deta hai aur kharab baalon ko andar se mazboot banata hai.
            </p>

            <div style="display: flex; gap: 20px; flex-wrap: wrap; align-items: center;">
                <div>
                    <div style="font-family: var(--rm-font-display); font-size: 2.2rem; font-weight: 800; color: var(--rm-gold-dark);" class="rm-count" data-count="15" data-suffix="">15</div>
                    <div style="font-size: 0.8125rem; font-weight: 600; color: #64748b; text-transform: uppercase;">Qudrati Oils</div>
                </div>
                <div class="rm-about-stat-sep" style="width: 1px; height: 50px; background: var(--rm-border);"></div>
                <div>
                    <div style="font-family: var(--rm-font-display); font-size: 2.2rem; font-weight: 800; color: var(--rm-gold-dark);" class="rm-count" data-count="20" data-suffix="+">20+</div>
                    <div style="font-size: 0.8125rem; font-weight: 600; color: #64748b; text-transform: uppercase;">Taaqatwar Jari Botiyan</div>
                </div>
                <div class="rm-about-stat-sep" style="width: 1px; height: 50px; background: var(--rm-border);"></div>
                <div>
                    <div style="font-family: var(--rm-font-display); font-size: 2.2rem; font-weight: 800; color: var(--rm-gold-dark);" class="rm-count" data-count="100" data-suffix="%">100%</div>
                    <div style="font-size: 0.8125rem; font-weight: 600; color: #64748b; text-transform: uppercase;">Khalis &amp; Chemical-Free</div>
                </div>
            </div>
        </div>

        <!-- Visual Side Card -->
        <div class="rm-about-visual-card" style="background: #ffffff; border-radius: 20px; border: 1px solid var(--rm-gold-border); padding: clamp(16px, 4vw, 36px); box-shadow: var(--rm-shadow-lg); text-align: center;">
            <div class="rm-emblem-ring" style="width: 120px; height: 120px; border-radius: 50%; background: #ffffff; margin: 0 auto 24px; display: flex; align-items: center; justify-content: center; border: 3px solid var(--rm-gold-primary); box-shadow: var(--rm-shadow-gold); padding: 10px;">
                <img src="{{ asset('assets/Logos/logo-emblem-trimmed.png') }}" 
                     alt="Ambers Roots Emblem" 
                     style="width: 100%; height: 100%; object-fit: contain;"
                     onerror="this.onerror=null; this.src='{{ asset('assets/Logos/Logos/Ambers Roots Herbal Hair Oil Emblem.png') }}';" />
            </div>
            <h3 style="font-family: var(--rm-font-display); font-size: 1.5rem; font-weight: 700; color: var(--rm-dark); margin-bottom: 10px;">
                Amber's Roots Ka Wada
            </h3>
            <p style="color: #64748b; font-size: 0.9rem; line-height: 1.7; margin-bottom: 24px;">
                "15 Oils. 20+ Jari Botiyan. Ek Mukammal Hal. Koi chemical nahi, koi side effect nahi &mdash; sirf khalis qudrati ghizaiyat jo aap ke baalon ko lamba, ghana aur chamakdaar banaye."
            </p>
            <a href="{{ url('/products') }}" class="rm-btn-primary" style="justify-content: center; width: 100%;">
                <i class="fa-solid fa-bag-shopping"></i> Product Dekhein
            </a>
        </div>
    </div>
</section>

<!-- 3 Guiding Pillars -->
<section style="background: #ffffff; padding: 70px 24px; border-top: 1px solid var(--rm-border); border-bottom: 1px solid var(--rm-border);">
    <div style="max-width: 1200px; margin: 0 auto;">
        <div style="text-align: center; margin-bottom: 50px;">
            <span style="font-size: 0.8125rem; font-weight: 700; text-transform: uppercase; color: var(--rm-gold-dark); letter-spacing: 0.1em;">Hamara Mayar</span>
            <h2 style="font-family: var(--rm-font-display); font-size: 2rem; font-weight: 700; color: var(--rm-dark); margin-top: 6px;">
                Amber's Roots Par Bharose Ki Wajah
            </h2>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;">
            <div class="rm-pillar-card" style="padding: 30px; border-radius: 14px; background: #faf8f5; border: 1px solid var(--rm-border);">
                <div style="width: 50px; height: 50px; border-radius: 50%; background: var(--rm-gold-subtle); display: flex; align-items: center; justify-content: center; color: var(--rm-gold-dark); font-size: 1.4rem; margin-bottom: 18px;">
                    <i class="fa-solid fa-fire-burner"></i>
                </div>
                <h4 style="font-size: 1.15rem; font-weight: 700; color: var(--rm-dark); margin-bottom: 10px;">Slow-Cooked Qudrati Blend</h4>
                <p style="color: #64748b; font-size: 0.875rem; line-height: 1.7;">
                    15 mukhtalif oils aur 20+ nayab jari botiyon ko sabr aur maharat se halki aanch par pakaya jata hai.
                </p>
            </div>

            <div class="rm-pillar-card" style="padding: 30px; border-radius: 14px; background: #faf8f5; border: 1px solid var(--rm-border);">
                <div style="width: 50px; height: 50px; border-radius: 50%; background: var(--rm-gold-subtle); display: flex; align-items: center; justify-content: center; color: var(--rm-gold-dark); font-size: 1.4rem; margin-bottom: 18px;">
                    <i class="fa-solid fa-vial-circle-check"></i>
                </div>
                <h4 style="font-size: 1.15rem; font-weight: 700; color: var(--rm-dark); margin-bottom: 10px;">Waazeh Aur Haqeeqi Nataij</h4>
                <p style="color: #64748b; font-size: 0.875rem; line-height: 1.7;">
                    Baal girna aur khushki 90% tak kam karne, naye baal ugaane aur do-munh wale baal khatam karne mein moassar.
                </p>
            </div>

            <div class="rm-pillar-card" style="padding: 30px; border-radius: 14px; background: #faf8f5; border: 1px solid var(--rm-border);">
                <div style="width: 50px; height: 50px; border-radius: 50%; background: var(--rm-gold-subtle); display: flex; align-items: center; justify-content: center; color: var(--rm-gold-dark); font-size: 1.4rem; margin-bottom: 18px;">
                    <i class="fa-solid fa-hand-holding-heart"></i>
                </div>
                <h4 style="font-size: 1.15rem; font-weight: 700; color: var(--rm-dark); margin-bottom: 10px;">Har Qadam Par Aap Ka Bharosa</h4>
                <p style="color: #64748b; font-size: 0.875rem; line-height: 1.7;">
                    Poore Pakistan mein Free Cash on Delivery, Open Parcel check aur 7-din ki aasaan return sahulat ke sath.
                </p>
            </div>
        </div>
    </div>
</section>

{{-- NEW: Final call-to-action banner --}}
<section class="rm-about-cta">
    <div class="rm-about-cta-rays" aria-hidden="true"></div>
    <div class="rm-about-cta-inner">
        <span class="rm-about-cta-eyebrow"><i class="fa-solid fa-leaf"></i> 15 Oils. 20+ Jari Botiyan. Ek Hal.</span>
        <h2>Aap Ke Baal Behtareen Ke Haqdaar Hain</h2>
        <p>Aaj hi apna Amber's Roots Herbal Hair Oil order karein &mdash; Free Delivery aur Cash on Delivery ke sath.</p>
        <div class="rm-about-cta-buttons">
            <a href="{{ url('/checkout') }}" class="rm-btn-primary rm-about-cta-order">
                <i class="fa-solid fa-bag-shopping"></i> Order Now (Cash on Delivery)
            </a>
            @if(!empty($whatsappNumber))
            <a href="https://wa.me/{{ $whatsappNumber }}?text={{ urlencode('Hello Amber\'s Roots! Mujhe Herbal Hair Oil ke bare mein maloomat chahiye.') }}" target="_blank" class="rm-about-cta-wa">
                <i class="fa-brands fa-whatsapp"></i> Chat on WhatsApp
            </a>
            @endif
        </div>
    </div>
</section>

@push('styles')
<style>
@media (max-width: 480px) {
    .rm-about-stat-sep {
        display: none !important;
    }
}

/* ==========================================================================
   NEW: CINEMATIC ABOUT HERO (dark royal green, light rays, floating herbs)
   ========================================================================== */
.rm-about-hero {
    position: relative;
    overflow: hidden;
    isolation: isolate;
    background:
        radial-gradient(ellipse at 50% 0%, rgba(201, 147, 27, 0.28) 0%, transparent 60%),
        linear-gradient(135deg, #041a0b 0%, #0a3818 52%, #06220e 100%) !important;
    padding: clamp(70px, 9vw, 110px) 24px clamp(60px, 8vw, 90px) !important;
    border-bottom: 2px solid var(--rm-gold-border) !important;
}

.rm-about-hero-inner {
    position: relative;
    z-index: 2;
}

.rm-about-hero-video {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    z-index: 0;
}

.rm-about-hero-shade {
    position: absolute;
    inset: 0;
    z-index: 0;
    background: rgba(4, 26, 11, 0.72);
}

.rm-about-hero-rays {
    position: absolute;
    inset: -60%;
    z-index: 0;
    pointer-events: none;
    background: conic-gradient(from 0deg at 50% 50%,
        transparent 0%, rgba(223, 177, 91, 0.12) 3%, transparent 7%,
        transparent 25%, rgba(223, 177, 91, 0.09) 28%, transparent 33%,
        transparent 55%, rgba(223, 177, 91, 0.11) 58%, transparent 63%,
        transparent 80%, rgba(223, 177, 91, 0.08) 83%, transparent 88%);
    animation: rmAboutRays 50s linear infinite;
}

@keyframes rmAboutRays {
    to { transform: rotate(360deg); }
}

.rm-about-hero-fx {
    position: absolute;
    inset: 0;
    z-index: 1;
    pointer-events: none;
    overflow: hidden;
}

.rm-about-fx-leaf {
    position: absolute;
    top: 100%;
    color: rgba(120, 210, 150, 0.2);
    opacity: 0;
    will-change: transform, opacity;
    animation: rmAboutRise var(--rm-dur, 22s) linear var(--rm-delay, 0s) infinite;
}

.rm-about-fx-leaf.is-gold {
    color: rgba(246, 210, 122, 0.32);
}

.rm-about-fx-dot {
    position: absolute;
    top: 100%;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(246, 210, 122, 0.95) 0%, rgba(201, 147, 27, 0.4) 55%, transparent 100%);
    opacity: 0;
    will-change: transform, opacity;
    animation: rmAboutDust var(--rm-dur, 16s) ease-in-out var(--rm-delay, 0s) infinite;
}

@keyframes rmAboutRise {
    0%   { transform: translate3d(0, 0, 0) rotate(0deg); opacity: 0; }
    10%  { opacity: 1; }
    90%  { opacity: 1; }
    100% { transform: translate3d(var(--rm-drift, 40px), -480px, 0) rotate(var(--rm-spin, 120deg)); opacity: 0; }
}

@keyframes rmAboutDust {
    0%   { transform: translate3d(0, 0, 0) scale(0.6); opacity: 0; }
    15%  { opacity: 0.9; }
    85%  { opacity: 0.8; }
    100% { transform: translate3d(var(--rm-drift, 20px), -460px, 0) scale(0.7); opacity: 0; }
}

.rm-about-hero .rm-about-hero-inner > div:first-child,
.rm-about-hero .rm-about-hero-inner > div:first-child span {
    color: #f6d27a !important;
}

.rm-about-hero .rm-about-hero-inner > div:first-child a {
    color: rgba(255, 255, 255, 0.75) !important;
}

.rm-about-hero h1 {
    font-size: clamp(2rem, 5vw, 3.4rem) !important;
    background: linear-gradient(100deg, #ffffff 0%, #fff3c4 30%, #f6d27a 50%, #fff3c4 70%, #ffffff 100%);
    background-size: 220% 100%;
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
    color: transparent !important;
    animation: rmAboutShimmer 6s linear infinite;
}

@keyframes rmAboutShimmer {
    0%   { background-position: 220% 0; }
    100% { background-position: -220% 0; }
}

.rm-about-hero p {
    color: rgba(255, 255, 255, 0.82) !important;
}

.rm-about-hero .rm-about-hero-inner > * {
    animation: rmAboutRiseIn 0.9s cubic-bezier(0.16, 1, 0.3, 1) both;
}
.rm-about-hero .rm-about-hero-inner > *:nth-child(1) { animation-delay: 0.05s; }
.rm-about-hero .rm-about-hero-inner > *:nth-child(2) { animation-delay: 0.18s; }
.rm-about-hero .rm-about-hero-inner > *:nth-child(3) { animation-delay: 0.32s; }
.rm-about-hero .rm-about-hero-inner > *:nth-child(4) { animation-delay: 0.46s; }

@keyframes rmAboutRiseIn {
    from { opacity: 0; transform: translateY(26px); }
    to   { opacity: 1; transform: translateY(0); }
}

.rm-about-hero-pills {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 12px;
    margin-top: 28px;
}

.rm-about-pill {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 18px;
    border-radius: 9999px;
    font-size: 0.82rem;
    font-weight: 700;
    color: #ffffff;
    background: rgba(255, 255, 255, 0.08);
    border: 1px solid rgba(223, 177, 91, 0.55);
    backdrop-filter: blur(6px);
    -webkit-backdrop-filter: blur(6px);
    box-shadow: 0 6px 18px rgba(0, 0, 0, 0.25);
    animation: rmPillBob 4.2s ease-in-out var(--d, 0s) infinite;
}

.rm-about-pill i {
    color: #f6d27a;
}

@keyframes rmPillBob {
    0%, 100% { transform: translateY(0); }
    50%      { transform: translateY(-8px); }
}

@media (prefers-reduced-motion: reduce) {
    .rm-about-hero-rays,
    .rm-about-fx-leaf,
    .rm-about-fx-dot,
    .rm-about-hero h1,
    .rm-about-pill,
    .rm-about-hero .rm-about-hero-inner > * {
        animation: none !important;
    }
    .rm-about-fx-leaf,
    .rm-about-fx-dot {
        display: none;
    }
}

/* ==========================================================================
   NEW: ABOUT PAGE POLISH (ticker, reveal, cards, CTA banner)
   ========================================================================== */
.rm-ticker {
    background: linear-gradient(90deg, #072610 0%, #0a3818 50%, #072610 100%);
    border-top: 1px solid rgba(223, 177, 91, 0.35);
    border-bottom: 1px solid rgba(223, 177, 91, 0.35);
    overflow: hidden;
    padding: 12px 0;
}

.rm-ticker-track {
    display: flex;
    align-items: center;
    gap: 26px;
    width: max-content;
    animation: rmTickerMove 38s linear infinite;
}

.rm-ticker:hover .rm-ticker-track {
    animation-play-state: paused;
}

.rm-ticker-item {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    white-space: nowrap;
    font-size: 0.82rem;
    font-weight: 700;
    letter-spacing: 0.04em;
    color: #ffffff;
}

.rm-ticker-item i {
    color: #f6d27a;
}

.rm-ticker-sep {
    color: rgba(223, 177, 91, 0.7);
    font-size: 0.8rem;
}

@keyframes rmTickerMove {
    to { transform: translateX(-50%); }
}

/* Scroll reveal (classes are added by JS, so content stays visible without JS) */
.rm-reveal {
    opacity: 0;
    transform: translateY(30px);
    transition: opacity 0.8s cubic-bezier(0.16, 1, 0.3, 1), transform 0.8s cubic-bezier(0.16, 1, 0.3, 1);
}

.rm-reveal.is-visible {
    opacity: 1;
    transform: translateY(0);
}

/* Visual promise card */
.rm-about-visual-card {
    position: relative;
    overflow: hidden;
    transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.35s ease;
}

.rm-about-visual-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 5px;
    background: linear-gradient(90deg, #c9931b, #f6d27a, #c9931b);
    background-size: 200% 100%;
    animation: rmBarSlide 4s linear infinite;
}

@keyframes rmBarSlide {
    to { background-position: -200% 0; }
}

.rm-about-visual-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 24px 55px rgba(201, 147, 27, 0.25) !important;
}

.rm-emblem-ring {
    position: relative;
}

.rm-emblem-ring::after {
    content: '';
    position: absolute;
    inset: -3px;
    border-radius: 50%;
    border: 2px solid rgba(201, 147, 27, 0.55);
    animation: rmEmblemPulse 2.8s ease-out infinite;
    pointer-events: none;
}

@keyframes rmEmblemPulse {
    0%   { transform: scale(1); opacity: 0.9; }
    100% { transform: scale(1.45); opacity: 0; }
}

/* Pillar cards */
.rm-pillar-card {
    position: relative;
    overflow: hidden;
    transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.35s ease, border-color 0.3s ease;
}

.rm-pillar-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #c9931b, #f6d27a);
    transform: scaleX(0);
    transform-origin: left;
    transition: transform 0.45s ease;
}

.rm-pillar-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 44px rgba(201, 147, 27, 0.2);
    border-color: var(--rm-gold-border) !important;
}

.rm-pillar-card:hover::before {
    transform: scaleX(1);
}

.rm-pillar-card:hover > div:first-child {
    background: var(--rm-gold-gradient) !important;
    color: #121316 !important;
}

/* Final CTA banner */
.rm-about-cta {
    position: relative;
    overflow: hidden;
    isolation: isolate;
    background:
        radial-gradient(ellipse at 50% 0%, rgba(201, 147, 27, 0.28) 0%, transparent 60%),
        linear-gradient(135deg, #041a0b 0%, #0a3818 52%, #06220e 100%);
    padding: clamp(56px, 8vw, 96px) 24px;
    text-align: center;
}

.rm-about-cta-rays {
    position: absolute;
    inset: -60%;
    z-index: 0;
    pointer-events: none;
    background: conic-gradient(from 0deg at 50% 50%,
        transparent 0%, rgba(223, 177, 91, 0.12) 3%, transparent 7%,
        transparent 30%, rgba(223, 177, 91, 0.09) 33%, transparent 38%,
        transparent 60%, rgba(223, 177, 91, 0.11) 63%, transparent 68%);
    animation: rmAboutRays 55s linear infinite;
}

.rm-about-cta-inner {
    position: relative;
    z-index: 1;
    max-width: 760px;
    margin: 0 auto;
}

.rm-about-cta-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 0.75rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.12em;
    color: #f6d27a;
    background: rgba(201, 147, 27, 0.15);
    border: 1px solid rgba(201, 147, 27, 0.4);
    padding: 5px 16px;
    border-radius: 9999px;
    margin-bottom: 16px;
}

.rm-about-cta h2 {
    font-family: var(--rm-font-display);
    font-size: clamp(1.7rem, 4vw, 2.5rem);
    font-weight: 700;
    line-height: 1.25;
    margin: 0 0 14px;
    background: linear-gradient(100deg, #ffffff 0%, #fff3c4 35%, #f6d27a 50%, #fff3c4 65%, #ffffff 100%);
    background-size: 220% 100%;
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
    animation: rmAboutShimmer 6s linear infinite;
}

.rm-about-cta p {
    color: rgba(255, 255, 255, 0.8);
    font-size: 1rem;
    line-height: 1.7;
    margin: 0 0 28px;
}

.rm-about-cta-buttons {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 14px;
}

.rm-about-cta-order {
    padding: 16px 32px;
    animation: rmAboutCtaPulse 2.8s ease-in-out infinite;
}

@keyframes rmAboutCtaPulse {
    0%, 100% { box-shadow: 0 6px 20px rgba(201, 147, 27, 0.35); }
    50%      { box-shadow: 0 6px 34px rgba(223, 177, 91, 0.75); }
}

.rm-about-cta-wa {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    padding: 16px 28px;
    border-radius: 9999px;
    background: #25d366;
    color: #ffffff;
    font-weight: 700;
    font-size: 0.96rem;
    text-decoration: none;
    box-shadow: 0 6px 20px rgba(37, 211, 102, 0.4);
    transition: transform 0.2s ease, filter 0.2s ease;
}

.rm-about-cta-wa:hover {
    transform: translateY(-2px);
    filter: brightness(1.06);
}

.rm-about-cta-wa i {
    font-size: 1.25rem;
}

@media (prefers-reduced-motion: reduce) {
    .rm-ticker-track,
    .rm-about-visual-card::before,
    .rm-emblem-ring::after,
    .rm-about-cta-rays,
    .rm-about-cta h2,
    .rm-about-cta-order {
        animation: none !important;
    }
}
</style>
@endpush

@push('scripts')
<script>
    // NEW: About hero effects, scroll reveal and animated counters
    document.addEventListener('DOMContentLoaded', function () {
        // About hero: floating herbs + golden dust (skipped when reduced motion is preferred)
        const aboutFx = document.getElementById('rmAboutFx');
        const aboutReduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        if (aboutFx && !aboutReduce) {
            const small = window.innerWidth < 768;
            const rand = (min, max) => Math.random() * (max - min) + min;
            const icons = ['fa-leaf', 'fa-seedling', 'fa-leaf'];
            const frag = document.createDocumentFragment();

            for (let i = 0; i < (small ? 8 : 14); i++) {
                const el = document.createElement('i');
                el.className = 'fa-solid ' + icons[i % icons.length] + ' rm-about-fx-leaf' + (i % 4 === 0 ? ' is-gold' : '');
                el.style.left = rand(2, 96).toFixed(1) + '%';
                el.style.fontSize = rand(16, 38).toFixed(0) + 'px';
                el.style.setProperty('--rm-dur', rand(14, 26).toFixed(1) + 's');
                el.style.setProperty('--rm-delay', (-rand(0, 24)).toFixed(1) + 's');
                el.style.setProperty('--rm-drift', rand(-70, 70).toFixed(0) + 'px');
                el.style.setProperty('--rm-spin', rand(-200, 200).toFixed(0) + 'deg');
                frag.appendChild(el);
            }

            for (let i = 0; i < (small ? 12 : 22); i++) {
                const el = document.createElement('span');
                const size = rand(3, 7);
                el.className = 'rm-about-fx-dot';
                el.style.left = rand(1, 99).toFixed(1) + '%';
                el.style.width = size.toFixed(1) + 'px';
                el.style.height = size.toFixed(1) + 'px';
                el.style.setProperty('--rm-dur', rand(10, 20).toFixed(1) + 's');
                el.style.setProperty('--rm-delay', (-rand(0, 20)).toFixed(1) + 's');
                el.style.setProperty('--rm-drift', rand(-40, 40).toFixed(0) + 'px');
                frag.appendChild(el);
            }

            aboutFx.appendChild(frag);
        }

        // Scroll reveal for the main sections and cards
        const revealTargets = document.querySelectorAll('.rm-about-grid > div, .rm-pillar-card, .rm-about-cta-inner');

        if ('IntersectionObserver' in window && !aboutReduce) {
            const revealObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        revealObserver.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.15 });

            revealTargets.forEach((el, i) => {
                el.classList.add('rm-reveal');
                el.style.transitionDelay = ((i % 3) * 120) + 'ms';
                revealObserver.observe(el);
            });
        }

        // Animated counters (15 / 20+ / 100%)
        const counters = document.querySelectorAll('.rm-count');

        function runCounter(el) {
            const target = parseInt(el.getAttribute('data-count'), 10);
            const suffix = el.getAttribute('data-suffix') || '';
            if (isNaN(target)) return;

            const duration = 1800;
            const start = performance.now();

            function frame(now) {
                const progress = Math.min(1, (now - start) / duration);
                const eased = 1 - Math.pow(1 - progress, 3);
                el.textContent = Math.round(target * eased).toLocaleString('en-US') + suffix;
                if (progress < 1) requestAnimationFrame(frame);
            }
            requestAnimationFrame(frame);
        }

        if ('IntersectionObserver' in window && !aboutReduce) {
            const counterObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        runCounter(entry.target);
                        counterObserver.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.6 });
            counters.forEach(el => counterObserver.observe(el));
        }
    });
</script>
@endpush
@endsection 