@extends('layouts.app')

@section('title', "About Amber's Roots – 100% Natural Slow-Cooked Herbal Hair Care in Pakistan")
@section('meta_description', "Discover Amber's Roots story: 15 natural oils & 20+ powerful herbs slow-cooked to perfection with zero chemicals or side effects. Where healthy hair begins.")
@section('og_title', "About Amber's Roots – 100% Natural Herbal Hair Care")

@section('content')
<!-- Cinematic About Hero -->
<section class="rm-about-hero">
    @if(file_exists(public_path('assets/video/hero.mp4')))
        <video class="rm-about-hero-video" autoplay muted loop playsinline preload="metadata">
            <source src="{{ asset('assets/video/hero.mp4') }}" type="video/mp4">
        </video>
        <div class="rm-about-hero-shade" aria-hidden="true"></div>
    @endif
    <div class="rm-about-hero-rays" aria-hidden="true"></div>
    <div class="rm-about-hero-fx" id="rmAboutFx" aria-hidden="true"></div>

    <div class="rm-about-hero-inner">
        <div class="rm-about-hero-crest" aria-hidden="true">
            <img src="{{ asset('assets/Logos/logo-emblem-light.png') }}"
                 alt="Ambers Roots"
                 onerror="this.onerror=null; this.src='{{ asset('assets/Logos/logo-emblem-trimmed.png') }}';" />
        </div>
        <h1>Ambers Roots Ki Kahani</h1>
        <p class="rm-about-hero-sub">
            Un logon ke liye banaya gaya hai jo asli aur qudrati baalon ki dekhbhal par yaqeen rakhte hain.
        </p>

        <div class="rm-about-ornament" aria-hidden="true">
            <span></span>
            <i class="fa-solid fa-seedling"></i>
            <span></span>
        </div>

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
</section>

<!-- Benefits Ticker Strip -->
<div class="rm-ticker" aria-label="Store benefits">
    <div class="rm-ticker-track">
        <span class="rm-ticker-item"><i class="fa-solid fa-truck-fast"></i> Free Delivery All Over Pakistan</span><span class="rm-ticker-sep">&#10022;</span><span class="rm-ticker-item"><i class="fa-solid fa-money-bill-wave"></i> Cash on Delivery</span><span class="rm-ticker-sep">&#10022;</span><span class="rm-ticker-item"><i class="fa-solid fa-box-open"></i> Open Parcel Allowed</span><span class="rm-ticker-sep">&#10022;</span><span class="rm-ticker-item"><i class="fa-solid fa-leaf"></i> 15 Oils &amp; 20+ Jari Botiyan</span><span class="rm-ticker-sep">&#10022;</span><span class="rm-ticker-item"><i class="fa-solid fa-ban"></i> 100% Qudrati &bull; Koi Chemical Nahi</span><span class="rm-ticker-sep">&#10022;</span>
        <span aria-hidden="true" style="display: contents;"><span class="rm-ticker-item"><i class="fa-solid fa-truck-fast"></i> Free Delivery All Over Pakistan</span><span class="rm-ticker-sep">&#10022;</span><span class="rm-ticker-item"><i class="fa-solid fa-money-bill-wave"></i> Cash on Delivery</span><span class="rm-ticker-sep">&#10022;</span><span class="rm-ticker-item"><i class="fa-solid fa-box-open"></i> Open Parcel Allowed</span><span class="rm-ticker-sep">&#10022;</span><span class="rm-ticker-item"><i class="fa-solid fa-leaf"></i> 15 Oils &amp; 20+ Jari Botiyan</span><span class="rm-ticker-sep">&#10022;</span><span class="rm-ticker-item"><i class="fa-solid fa-ban"></i> 100% Qudrati &bull; Koi Chemical Nahi</span><span class="rm-ticker-sep">&#10022;</span></span>
    </div>
</div>

<!-- SECTION 1: Editorial Brand Story & Product Showcase -->
<section class="rm-about-story-sec">
    <div class="rm-about-container">
        <div class="rm-about-story-grid">
            <!-- Left Editorial Story Column -->
            <div class="rm-about-story-col">
                <div class="rm-about-eyebrow">
                    <i class="fa-solid fa-seedling"></i>
                    <span>Hamara Maqsad</span>
                </div>

                <h2 class="rm-about-story-title">
                    "Jahan Se Sehat Mand Baalon Ka Aaghaz Hota Hai."
                    <span>Asli Qudrati Care, Bina Kisi Samjhote Ke.</span>
                </h2>

                <p class="rm-about-story-p">
                    <strong>Ambers Roots</strong> ka maanna hai ke khoobsurat aur sehat mand baalon ke liye chemicals ki nahi, balkay khalis qudrat ki zaroorat hoti hai. Isi soch ke sath hum ne 15 mukhtalif qudrati oils aur 20 se zyada taaqatwar jari botiyon &mdash; jin mein Amla, Reetha, Shikakai, Kalonji, Methi Dana, Kari Patta aur Aloe Vera shamil hain &mdash; ka ek shandaar formula tayar kiya hai.
                </p>

                <p class="rm-about-story-p">
                    Har batch ko halki aanch par aahista aahista paka kar tayar kiya jata hai taake har jari boti ka asli arq oil mein mukammal jazb ho jaye. Yehi slow-cooked tareeqa baal girna aur khushki 90% tak kam karta hai, naye baal ugaane mein madad deta hai aur kharab baalon ko andar se mazboot banata hai.
                </p>

                <div class="rm-about-stats-grid">
                    <div class="rm-about-stat-card">
                        <div class="rm-about-stat-num rm-count" data-count="15" data-suffix="">15</div>
                        <div class="rm-about-stat-label">Qudrati Oils</div>
                    </div>
                    <div class="rm-about-stat-card">
                        <div class="rm-about-stat-num rm-count" data-count="20" data-suffix="+">20+</div>
                        <div class="rm-about-stat-label">Taaqatwar Jari Botiyan</div>
                    </div>
                    <div class="rm-about-stat-card">
                        <div class="rm-about-stat-num rm-count" data-count="100" data-suffix="%">100%</div>
                        <div class="rm-about-stat-label">Khalis &amp; Chemical-Free</div>
                    </div>
                </div>
            </div>

            <!-- Right Luxury Brand Logo Showcase Card -->
            <div class="rm-about-showcase-card">
                <div class="rm-about-logo-stage">
                    <span class="rm-about-logo-halo" aria-hidden="true"></span>
                    <span class="rm-about-logo-ring" aria-hidden="true"></span>
                    <span class="rm-about-photo-pill"><i class="fa-solid fa-crown"></i> Official Brand &bull; 100% Khalis</span>
                    <img src="{{ asset('assets/Logos/logo-vertical-trimmed.png') }}"
                         alt="Ambers Roots Herbal Hair Oil"
                         class="rm-about-logo-img"
                         onerror="this.onerror=null; this.src='{{ asset('assets/Logos/logo-emblem-light.png') }}';" />
                </div>

                <div class="rm-about-showcase-body">
                    <h3>Ambers Roots Ka Wada</h3>
                    <p>
                        "15 Oils. 20+ Jari Botiyan. Ek Mukammal Hal. Koi chemical nahi, koi side effect nahi &mdash; sirf khalis qudrati ghizaiyat jo aap ke baalon ko lamba, ghana aur chamakdaar banaye."
                    </p>
                    <div class="rm-about-trust-strip">
                        <span><i class="fa-solid fa-leaf"></i> 100% Qudrati</span>
                        <span><i class="fa-solid fa-ban"></i> Zero Chemicals</span>
                        <span><i class="fa-solid fa-fire-burner"></i> Slow-Cooked</span>
                    </div>
                    <a href="{{ url('/products') }}" class="rm-about-gold-btn">
                        <i class="fa-solid fa-bag-shopping"></i>
                        <span>Product Dekhein</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- SECTION 2: Slow-Cooked Craftsmanship -->
<section class="rm-about-craft-sec">
    <div class="rm-about-rays-soft" aria-hidden="true"></div>
    <div class="rm-about-container" style="position: relative; z-index: 1;">
        <div class="rm-about-sec-head is-light">
            <span class="rm-about-sec-eyebrow"><i class="fa-solid fa-fire-burner"></i> Asli Tayari Ka Raaz</span>
            <h2>Har Bottle Kis Tarah Tayar Hoti Hai</h2>
            <p>Tezi ya chemicals ki jagah, hum har batch ko sabr, safai aur purane qudrati tareeqay se banate hain.</p>
        </div>

        <div class="rm-about-craft-grid">
            <div class="rm-about-craft-card">
                <div class="rm-craft-num">01</div>
                <div class="rm-craft-icon"><i class="fa-solid fa-seedling"></i></div>
                <h3>Khalis Jari Botiyon Ka Intikhaab</h3>
                <p>15 mukhtalif qudrati oils aur 20+ taaza, chuninda jari botiyon ka meyar check karke intikhaab kiya jata hai.</p>
            </div>

            <div class="rm-about-craft-card">
                <div class="rm-craft-num">02</div>
                <div class="rm-craft-icon"><i class="fa-solid fa-fire-flame-curved"></i></div>
                <h3>Halki Aanch Par Slow-Cooking</h3>
                <p>Sabr aur maharat ke sath aahista aahista pakaya jata hai taake har jari boti ka asli arq oil mein jazb ho jaye.</p>
            </div>

            <div class="rm-about-craft-card">
                <div class="rm-craft-num">03</div>
                <div class="rm-craft-icon"><i class="fa-solid fa-bottle-droplet"></i></div>
                <h3>100% Chemical-Free Packaging</h3>
                <p>Bina kisi mineral oil ya artificial khushboo ke, har batch fresh bottle mein seal karke dispatch hota hai.</p>
            </div>
        </div>
    </div>
</section>

<!-- SECTION 3: 7 Signature Herbs -->
<section class="rm-about-herbs-sec">
    <div class="rm-about-container">
        <div class="rm-about-sec-head">
            <span class="rm-about-sec-eyebrow is-dark-text"><i class="fa-solid fa-mortar-pestle"></i> Har Qatre Mein Qudrat</span>
            <h2>Hamari 7 Khaas Jari Botiyan</h2>
            <p>Un taaqatwar qudrati ajza ki ek jhalak jo har bottle ko asli ghizaiyat aur asar deti hain.</p>
        </div>

        <div class="rm-about-herbs-grid">
            <div class="rm-herb-detail-card">
                <div class="rm-herb-icon"><i class="fa-solid fa-leaf"></i></div>
                <h4>Amla</h4>
                <p>Jaron ko mazboot banaye aur baalon ko qudrati chamak aur gehra rang de.</p>
            </div>
            <div class="rm-herb-detail-card">
                <div class="rm-herb-icon"><i class="fa-solid fa-droplet"></i></div>
                <h4>Reetha</h4>
                <p>Sar ki jild ko narmi se saaf kare aur baalon ko halka, resham jaisa banaye.</p>
            </div>
            <div class="rm-herb-detail-card">
                <div class="rm-herb-icon"><i class="fa-solid fa-spa"></i></div>
                <h4>Shikakai</h4>
                <p>Khushki aur jharrte baalon ko control kare aur baalon mein volume badhaye.</p>
            </div>
            <div class="rm-herb-detail-card">
                <div class="rm-herb-icon"><i class="fa-solid fa-seedling"></i></div>
                <h4>Kalonji</h4>
                <p>Kamzor jaron ko naya dum de aur baal girna kam karke naye baal ugaane mein madad de.</p>
            </div>
            <div class="rm-herb-detail-card">
                <div class="rm-herb-icon"><i class="fa-solid fa-wheat-awn"></i></div>
                <h4>Methi Dana</h4>
                <p>Protein aur nami se bharpoor — kharab aur do-munh wale baalon ko repair kare.</p>
            </div>
            <div class="rm-herb-detail-card">
                <div class="rm-herb-icon"><i class="fa-brands fa-envira"></i></div>
                <h4>Kari Patta</h4>
                <p>Waqt se pehle safedi se bachaye aur scalp ki blood circulation behtar banaye.</p>
            </div>
            <div class="rm-herb-detail-card">
                <div class="rm-herb-icon"><i class="fa-solid fa-hand-holding-droplet"></i></div>
                <h4>Aloe Vera</h4>
                <p>Sar ki jild ko thandak aur gehri nami de kar khujli aur dryness khatam kare.</p>
            </div>
            <div class="rm-herb-detail-card is-highlight">
                <div class="rm-herb-icon"><i class="fa-solid fa-crown"></i></div>
                <h4>15 Oils &amp; 20+ Herbs</h4>
                <p>Sab ka slow-cooked imtizaaj &mdash; koi chemical nahi, koi side effect nahi.</p>
            </div>
        </div>
    </div>
</section>

<!-- SECTION 4: 3 Guiding Pillars -->
<section class="rm-about-pillars-sec">
    <div class="rm-about-container">
        <div class="rm-about-sec-head">
            <span class="rm-about-sec-eyebrow is-dark-text"><i class="fa-solid fa-shield-heart"></i> Hamara Mayar</span>
            <h2>Ambers Roots Par Bharose Ki Wajah</h2>
        </div>

        <div class="rm-about-pillars-grid">
            <div class="rm-pillar-card">
                <span class="rm-pillar-watermark">01</span>
                <div class="rm-pillar-icon">
                    <i class="fa-solid fa-fire-burner"></i>
                </div>
                <h4>Slow-Cooked Qudrati Blend</h4>
                <p>
                    15 mukhtalif oils aur 20+ nayab jari botiyon ko sabr aur maharat se halki aanch par pakaya jata hai.
                </p>
            </div>

            <div class="rm-pillar-card">
                <span class="rm-pillar-watermark">02</span>
                <div class="rm-pillar-icon">
                    <i class="fa-solid fa-vial-circle-check"></i>
                </div>
                <h4>Waazeh Aur Haqeeqi Nataij</h4>
                <p>
                    Baal girna aur khushki 90% tak kam karne, naye baal ugaane aur do-munh wale baal khatam karne mein moassar.
                </p>
            </div>

            <div class="rm-pillar-card">
                <span class="rm-pillar-watermark">03</span>
                <div class="rm-pillar-icon">
                    <i class="fa-solid fa-hand-holding-heart"></i>
                </div>
                <h4>Har Qadam Par Aap Ka Bharosa</h4>
                <p>
                    Poore Pakistan mein Free Cash on Delivery, Open Parcel check aur 7-din ki aasaan return sahulat ke sath.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- SECTION 5: Final Call-to-Action Banner -->
<section class="rm-about-cta">
    <div class="rm-about-cta-rays" aria-hidden="true"></div>
    <div class="rm-about-cta-inner">
        <span class="rm-about-cta-eyebrow"><i class="fa-solid fa-leaf"></i> 15 Oils. 20+ Jari Botiyan. Ek Hal.</span>
        <h2>Aap Ke Baal Behtareen Ke Haqdaar Hain</h2>
        <p>Aaj hi apna Ambers Roots Herbal Hair Oil order karein &mdash; Free Delivery aur Cash on Delivery ke sath.</p>
        <div class="rm-about-cta-buttons">
            <a href="{{ url('/checkout') }}" class="rm-about-cta-order">
                <i class="fa-solid fa-bag-shopping"></i>
                <span>Order Now (Cash on Delivery)</span>
            </a>
            @if(!empty($whatsappNumber))
            <a href="https://wa.me/{{ $whatsappNumber }}?text={{ urlencode('Hello Amber\'s Roots! Mujhe Herbal Hair Oil ke bare mein maloomat chahiye.') }}" target="_blank" rel="noopener" class="rm-about-cta-wa">
                <i class="fa-brands fa-whatsapp"></i>
                <span>Chat on WhatsApp</span>
            </a>
            @endif
        </div>
    </div>
</section>

@push('styles')
<style>
.rm-about-container {
    width: 100%;
    max-width: 1220px;
    margin: 0 auto;
    box-sizing: border-box;
}

/* ==========================================================================
   CINEMATIC ABOUT HERO
   ========================================================================== */
.rm-about-hero {
    position: relative;
    overflow: hidden;
    isolation: isolate;
    text-align: center;
    background:
        radial-gradient(ellipse at 50% 0%, rgba(201, 147, 27, 0.30) 0%, transparent 62%),
        linear-gradient(135deg, #041a0b 0%, #0a3818 52%, #06220e 100%);
    padding: clamp(68px, 8.5vw, 108px) 24px clamp(58px, 7.5vw, 88px);
    border-bottom: 2px solid var(--rm-gold-border);
}

.rm-about-hero-inner {
    position: relative;
    z-index: 2;
    max-width: 960px;
    margin: 0 auto;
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

.rm-about-hero-rays,
.rm-about-rays-soft,
.rm-about-cta-rays {
    position: absolute;
    inset: -60%;
    z-index: 0;
    pointer-events: none;
    background: conic-gradient(from 0deg at 50% 50%,
        transparent 0%, rgba(223, 177, 91, 0.12) 3%, transparent 7%,
        transparent 25%, rgba(223, 177, 91, 0.08) 28%, transparent 33%,
        transparent 55%, rgba(223, 177, 91, 0.11) 58%, transparent 63%,
        transparent 80%, rgba(223, 177, 91, 0.08) 83%, transparent 88%);
    animation: rmAboutRays 52s linear infinite;
}

.rm-about-rays-soft {
    opacity: 0.55;
    animation-duration: 64s;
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

.rm-about-hero-crest {
    width: 72px;
    height: 72px;
    margin: 0 auto 18px;
    border-radius: 50%;
    padding: 5px;
    background: radial-gradient(circle, rgba(250, 224, 146, 0.22) 0%, rgba(4, 26, 11, 0.45) 100%);
    border: 1.5px solid rgba(246, 210, 122, 0.55);
    box-shadow: 0 0 28px rgba(246, 210, 122, 0.30);
    display: flex;
    align-items: center;
    justify-content: center;
}

.rm-about-hero-crest img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    filter: drop-shadow(0 2px 8px rgba(246, 210, 122, 0.35));
}

.rm-about-hero h1 {
    font-family: var(--rm-font-display);
    font-size: clamp(2rem, 5vw, 3.5rem);
    font-weight: 800;
    line-height: 1.15;
    margin: 0;
    letter-spacing: 0.02em;
    background: linear-gradient(100deg, #ffffff 0%, #fff3c4 30%, #f6d27a 50%, #fff3c4 70%, #ffffff 100%);
    background-size: 220% 100%;
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
    color: transparent;
    animation: rmAboutShimmer 6s linear infinite;
}

@keyframes rmAboutShimmer {
    0%   { background-position: 220% 0; }
    100% { background-position: -220% 0; }
}

.rm-about-hero-sub {
    color: rgba(255, 255, 255, 0.84);
    font-size: clamp(0.96rem, 1.8vw, 1.1rem);
    line-height: 1.65;
    max-width: 560px;
    margin: 14px auto 0;
}

.rm-about-ornament {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 14px;
    margin: 22px auto 0;
    max-width: 240px;
    color: #f6d27a;
    font-size: 0.95rem;
}

.rm-about-ornament span {
    flex: 1;
    height: 1px;
    background: linear-gradient(90deg, transparent, rgba(246, 210, 122, 0.75), transparent);
}

.rm-about-hero .rm-about-hero-inner > * {
    animation: rmAboutRiseIn 0.85s cubic-bezier(0.16, 1, 0.3, 1) both;
}
.rm-about-hero .rm-about-hero-inner > *:nth-child(2) { animation-delay: 0.14s; }
.rm-about-hero .rm-about-hero-inner > *:nth-child(3) { animation-delay: 0.24s; }
.rm-about-hero .rm-about-hero-inner > *:nth-child(4) { animation-delay: 0.34s; }

@keyframes rmAboutRiseIn {
    from { opacity: 0; transform: translateY(22px); }
    to   { opacity: 1; transform: translateY(0); }
}

.rm-about-hero-pills {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 10px;
    margin-top: 24px;
}

.rm-about-pill {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 16px;
    border-radius: 9999px;
    font-size: 0.82rem;
    font-weight: 700;
    color: #ffffff;
    background: rgba(255, 255, 255, 0.08);
    border: 1px solid rgba(223, 177, 91, 0.52);
    backdrop-filter: blur(6px);
    -webkit-backdrop-filter: blur(6px);
    box-shadow: 0 6px 18px rgba(0, 0, 0, 0.22);
    animation: rmPillBob 4.2s ease-in-out var(--d, 0s) infinite;
}

.rm-about-pill i {
    color: #f6d27a;
}

@keyframes rmPillBob {
    0%, 100% { transform: translateY(0); }
    50%      { transform: translateY(-7px); }
}

/* ==========================================================================
   TICKER STRIP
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

/* Shared Section Headers */
.rm-about-sec-head {
    text-align: center;
    max-width: 680px;
    margin: 0 auto 44px;
}

.rm-about-sec-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 0.74rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.12em;
    color: #f6d27a;
    background: rgba(201, 147, 27, 0.14);
    border: 1px solid rgba(246, 210, 122, 0.38);
    padding: 5px 15px;
    border-radius: 9999px;
    margin-bottom: 14px;
}

.rm-about-sec-eyebrow.is-dark-text {
    color: var(--rm-gold-dark);
    background: rgba(201, 147, 27, 0.10);
    border-color: rgba(201, 147, 27, 0.32);
}

.rm-about-sec-head h2 {
    font-family: var(--rm-font-display);
    font-size: clamp(1.65rem, 3.2vw, 2.3rem);
    font-weight: 700;
    color: var(--rm-dark);
    line-height: 1.25;
    margin: 0;
}

.rm-about-sec-head.is-light h2 {
    color: #ffffff;
}

.rm-about-sec-head p {
    margin: 12px auto 0;
    font-size: 0.96rem;
    line-height: 1.65;
    color: #64748b;
}

.rm-about-sec-head.is-light p {
    color: rgba(255, 255, 255, 0.76);
}

/* ==========================================================================
   SECTION 1: BRAND STORY & LUXURY SHOWCASE
   ========================================================================== */
.rm-about-story-sec {
    background: #ffffff;
    padding: clamp(46px, 6.5vw, 84px) clamp(16px, 3vw, 28px);
}

.rm-about-story-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.12fr) minmax(0, 0.88fr);
    gap: clamp(28px, 4.5vw, 56px);
    align-items: center;
}

.rm-about-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 0.78rem;
    font-weight: 700;
    color: var(--rm-gold-dark);
    background: rgba(201, 147, 27, 0.10);
    border: 1px solid var(--rm-gold-border);
    padding: 6px 14px;
    border-radius: 9999px;
    margin-bottom: 18px;
}

.rm-about-story-title {
    font-family: var(--rm-font-display);
    font-size: clamp(1.7rem, 3.2vw, 2.35rem);
    font-weight: 800;
    color: var(--rm-dark);
    line-height: 1.24;
    margin: 0 0 20px;
}

.rm-about-story-title span {
    display: block;
    color: var(--rm-gold-dark);
    margin-top: 6px;
}

.rm-about-story-p {
    color: #4b5563;
    font-size: 0.98rem;
    line-height: 1.82;
    margin: 0 0 16px;
}

.rm-about-stats-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 14px;
    margin-top: 28px;
}

.rm-about-stat-card {
    background: #faf8f4;
    border: 1px solid var(--rm-gold-border);
    border-radius: 14px;
    padding: 16px 14px;
    text-align: center;
    transition: transform 0.25s ease, box-shadow 0.25s ease;
}

.rm-about-stat-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 26px rgba(201, 147, 27, 0.16);
}

.rm-about-stat-num {
    font-family: var(--rm-font-display);
    font-size: clamp(1.65rem, 2.8vw, 2.2rem);
    font-weight: 800;
    color: var(--rm-gold-dark);
    line-height: 1.1;
}

.rm-about-stat-label {
    font-size: 0.72rem;
    font-weight: 700;
    color: #475569;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    margin-top: 6px;
}

/* Luxury Showcase Card */
.rm-about-showcase-card {
    position: relative;
    background: #ffffff;
    border: 1.5px solid var(--rm-gold-border);
    border-radius: 24px;
    overflow: hidden;
    box-shadow: 0 22px 55px rgba(6, 33, 18, 0.12);
    transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.35s ease;
}

.rm-about-showcase-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 28px 64px rgba(6, 33, 18, 0.18);
}

.rm-about-logo-stage {
    position: relative;
    height: 290px;
    background:
        radial-gradient(circle at 50% 48%, rgba(246, 210, 122, 0.18) 0%, transparent 62%),
        linear-gradient(145deg, #041a0b 0%, #0d3f20 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 28px;
    overflow: hidden;
    border-bottom: 2px solid rgba(201, 147, 27, 0.45);
}

.rm-about-logo-halo {
    position: absolute;
    width: 240px;
    height: 240px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(250, 224, 146, 0.28) 0%, rgba(201, 147, 27, 0.08) 55%, transparent 75%);
    animation: rmLogoHalo 4.5s ease-in-out infinite;
    pointer-events: none;
    z-index: 0;
}

@keyframes rmLogoHalo {
    0%, 100% { transform: scale(0.95); opacity: 0.7; }
    50%      { transform: scale(1.1); opacity: 1; }
}

.rm-about-logo-ring {
    position: absolute;
    width: 256px;
    height: 256px;
    border-radius: 50%;
    border: 1px dashed rgba(246, 210, 122, 0.28);
    animation: rmAboutRays 38s linear infinite;
    pointer-events: none;
    z-index: 0;
}

.rm-about-photo-pill {
    position: absolute;
    top: 16px;
    right: 16px;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    border-radius: 9999px;
    font-size: 0.72rem;
    font-weight: 700;
    color: #062112;
    background: linear-gradient(135deg, #fae092 0%, #c9931b 100%);
    box-shadow: 0 6px 16px rgba(0, 0, 0, 0.28);
    z-index: 2;
}

.rm-about-logo-img {
    position: relative;
    z-index: 1;
    max-width: 260px;
    max-height: 205px;
    width: auto;
    height: auto;
    object-fit: contain;
    filter: drop-shadow(0 12px 26px rgba(0, 0, 0, 0.45));
    transition: transform 0.5s cubic-bezier(0.16, 1, 0.3, 1);
}

.rm-about-showcase-card:hover .rm-about-logo-img {
    transform: scale(1.04);
}

.rm-about-showcase-body {
    padding: 28px 26px 30px;
    text-align: center;
}

.rm-about-showcase-body h3 {
    font-family: var(--rm-font-display);
    font-size: 1.42rem;
    font-weight: 700;
    color: var(--rm-dark);
    margin: 0 0 10px;
}

.rm-about-showcase-body p {
    color: #64748b;
    font-size: 0.9rem;
    line-height: 1.72;
    margin: 0 0 18px;
}

.rm-about-trust-strip {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 8px;
    margin-bottom: 22px;
}

.rm-about-trust-strip span {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 5px 11px;
    border-radius: 9999px;
    font-size: 0.72rem;
    font-weight: 700;
    color: #062112;
    background: #faf6eb;
    border: 1px solid rgba(201, 147, 27, 0.32);
}

.rm-about-trust-strip i {
    color: var(--rm-gold-dark);
}

.rm-about-gold-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    width: 100%;
    padding: 14px 24px;
    border-radius: 9999px;
    background: linear-gradient(135deg, #fae092 0%, #c9931b 55%, #9d7111 100%);
    color: #062112;
    font-weight: 800;
    font-size: 0.94rem;
    text-decoration: none;
    letter-spacing: 0.02em;
    box-shadow: 0 8px 22px rgba(201, 147, 27, 0.34);
    transition: transform 0.22s ease, box-shadow 0.22s ease, filter 0.22s ease;
}

.rm-about-gold-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 28px rgba(201, 147, 27, 0.48);
    filter: brightness(1.04);
}

/* ==========================================================================
   SECTION 2: SLOW-COOKED CRAFTSMANSHIP (DARK EMERALD)
   ========================================================================== */
.rm-about-craft-sec {
    position: relative;
    overflow: hidden;
    isolation: isolate;
    background:
        radial-gradient(ellipse at 50% 0%, rgba(201, 147, 27, 0.20) 0%, transparent 62%),
        linear-gradient(145deg, #041a0b 0%, #0a3818 52%, #06220e 100%);
    padding: clamp(54px, 7vw, 88px) clamp(16px, 3vw, 28px);
    border-top: 1px solid rgba(223, 177, 91, 0.28);
    border-bottom: 1px solid rgba(223, 177, 91, 0.28);
}

.rm-about-craft-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 24px;
}

.rm-about-craft-card {
    position: relative;
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(246, 210, 122, 0.28);
    border-radius: 18px;
    padding: 30px 26px;
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    transition: transform 0.3s ease, border-color 0.3s ease, background 0.3s ease;
}

.rm-about-craft-card:hover {
    transform: translateY(-6px);
    border-color: rgba(246, 210, 122, 0.65);
    background: rgba(255, 255, 255, 0.08);
}

.rm-craft-num {
    position: absolute;
    top: 20px;
    right: 22px;
    width: 36px;
    height: 36px;
    border-radius: 50%;
    border: 1px solid rgba(246, 210, 122, 0.45);
    color: #f6d27a;
    font-family: var(--rm-font-display);
    font-size: 0.84rem;
    font-weight: 800;
    display: flex;
    align-items: center;
    justify-content: center;
}

.rm-craft-icon {
    width: 52px;
    height: 52px;
    border-radius: 14px;
    background: linear-gradient(135deg, rgba(250, 224, 146, 0.2), rgba(201, 147, 27, 0.12));
    border: 1px solid rgba(246, 210, 122, 0.35);
    color: #fae092;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.35rem;
    margin-bottom: 18px;
}

.rm-about-craft-card h3 {
    font-family: var(--rm-font-display);
    font-size: 1.15rem;
    font-weight: 700;
    color: #ffffff;
    margin: 0 0 10px;
}

.rm-about-craft-card p {
    color: rgba(255, 255, 255, 0.78);
    font-size: 0.9rem;
    line-height: 1.7;
    margin: 0;
}

/* ==========================================================================
   SECTION 3: 7 SIGNATURE HERBS (WARM CREAM)
   ========================================================================== */
.rm-about-herbs-sec {
    background: var(--rm-cream-bg, #fbf9f4);
    padding: clamp(54px, 7vw, 88px) clamp(16px, 3vw, 28px);
}

.rm-about-herbs-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 18px;
}

.rm-herb-detail-card {
    background: #ffffff;
    border: 1px solid var(--rm-border);
    border-radius: 16px;
    padding: 22px 20px;
    transition: transform 0.28s ease, box-shadow 0.28s ease, border-color 0.28s ease;
}

.rm-herb-detail-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 16px 34px rgba(6, 33, 18, 0.08);
    border-color: var(--rm-gold-border);
}

.rm-herb-icon {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    background: rgba(201, 147, 27, 0.12);
    color: var(--rm-gold-dark);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
    margin-bottom: 14px;
}

.rm-herb-detail-card h4 {
    font-family: var(--rm-font-display);
    font-size: 1.05rem;
    font-weight: 700;
    color: var(--rm-dark);
    margin: 0 0 6px;
}

.rm-herb-detail-card p {
    color: #64748b;
    font-size: 0.86rem;
    line-height: 1.6;
    margin: 0;
}

.rm-herb-detail-card.is-highlight {
    background: linear-gradient(145deg, #062112 0%, #0d3f20 100%);
    border-color: var(--rm-gold-primary);
    box-shadow: 0 14px 32px rgba(6, 33, 18, 0.16);
}

.rm-herb-detail-card.is-highlight .rm-herb-icon {
    background: linear-gradient(135deg, #fae092 0%, #c9931b 100%);
    color: #062112;
}

.rm-herb-detail-card.is-highlight h4 {
    color: #fae092;
}

.rm-herb-detail-card.is-highlight p {
    color: rgba(255, 255, 255, 0.82);
}

/* ==========================================================================
   SECTION 4: 3 GUIDING PILLARS (WHITE)
   ========================================================================== */
.rm-about-pillars-sec {
    background: #ffffff;
    padding: clamp(54px, 7vw, 88px) clamp(16px, 3vw, 28px);
    border-top: 1px solid var(--rm-border);
    border-bottom: 1px solid var(--rm-border);
}

.rm-about-pillars-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 24px;
}

.rm-pillar-card {
    position: relative;
    overflow: hidden;
    padding: 30px 26px;
    border-radius: 18px;
    background: #faf8f5;
    border: 1px solid var(--rm-border);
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
    transform: translateY(-7px);
    box-shadow: 0 20px 44px rgba(201, 147, 27, 0.18);
    border-color: var(--rm-gold-border);
}

.rm-pillar-card:hover::before {
    transform: scaleX(1);
}

.rm-pillar-watermark {
    position: absolute;
    top: 14px;
    right: 20px;
    font-family: var(--rm-font-display);
    font-size: 2.3rem;
    font-weight: 800;
    color: rgba(201, 147, 27, 0.16);
    line-height: 1;
    pointer-events: none;
}

.rm-pillar-icon {
    width: 52px;
    height: 52px;
    border-radius: 14px;
    background: rgba(201, 147, 27, 0.12);
    color: var(--rm-gold-dark);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.35rem;
    margin-bottom: 18px;
    transition: background 0.3s ease, color 0.3s ease;
}

.rm-pillar-card:hover .rm-pillar-icon {
    background: linear-gradient(135deg, #fae092 0%, #c9931b 100%);
    color: #062112;
}

.rm-pillar-card h4 {
    font-size: 1.12rem;
    font-weight: 700;
    color: var(--rm-dark);
    margin: 0 0 10px;
}

.rm-pillar-card p {
    color: #64748b;
    font-size: 0.89rem;
    line-height: 1.72;
    margin: 0;
}

/* ==========================================================================
   SECTION 5: FINAL CTA BANNER
   ========================================================================== */
.rm-about-cta {
    position: relative;
    overflow: hidden;
    isolation: isolate;
    background:
        radial-gradient(ellipse at 50% 0%, rgba(201, 147, 27, 0.28) 0%, transparent 60%),
        linear-gradient(135deg, #041a0b 0%, #0a3818 52%, #06220e 100%);
    padding: clamp(58px, 8vw, 96px) 24px;
    text-align: center;
}

.rm-about-cta-inner {
    position: relative;
    z-index: 1;
    max-width: 720px;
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
    border: 1px solid rgba(201, 147, 27, 0.42);
    padding: 6px 16px;
    border-radius: 9999px;
    margin-bottom: 16px;
}

.rm-about-cta h2 {
    font-family: var(--rm-font-display);
    font-size: clamp(1.75rem, 4vw, 2.55rem);
    font-weight: 700;
    line-height: 1.24;
    margin: 0 0 14px;
    background: linear-gradient(100deg, #ffffff 0%, #fff3c4 35%, #f6d27a 50%, #fff3c4 65%, #ffffff 100%);
    background-size: 220% 100%;
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
    animation: rmAboutShimmer 6s linear infinite;
}

.rm-about-cta p {
    color: rgba(255, 255, 255, 0.82);
    font-size: 1rem;
    line-height: 1.7;
    max-width: 580px;
    margin: 0 auto 28px;
}

.rm-about-cta-buttons {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 14px;
}

.rm-about-cta-order {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    padding: 15px 32px;
    border-radius: 9999px;
    background: linear-gradient(135deg, #fae092 0%, #c9931b 55%, #a17412 100%);
    color: #062112;
    font-weight: 800;
    font-size: 0.96rem;
    text-decoration: none;
    animation: rmAboutCtaPulse 2.8s ease-in-out infinite;
    transition: transform 0.2s ease, filter 0.2s ease;
}

.rm-about-cta-order:hover {
    transform: translateY(-2px);
    filter: brightness(1.05);
}

@keyframes rmAboutCtaPulse {
    0%, 100% { box-shadow: 0 6px 20px rgba(201, 147, 27, 0.35); }
    50%      { box-shadow: 0 8px 34px rgba(246, 210, 122, 0.72); }
}

.rm-about-cta-wa {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    padding: 15px 28px;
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

/* Scroll Reveal (added by JS so content stays visible without JS) */
.rm-reveal {
    opacity: 0;
    transform: translateY(26px);
    transition: opacity 0.75s cubic-bezier(0.16, 1, 0.3, 1), transform 0.75s cubic-bezier(0.16, 1, 0.3, 1);
}

.rm-reveal.is-visible {
    opacity: 1;
    transform: translateY(0);
}

/* Responsive Breakpoints */
@media (max-width: 960px) {
    .rm-about-story-grid {
        grid-template-columns: 1fr;
    }
    .rm-about-craft-grid,
    .rm-about-pillars-grid {
        grid-template-columns: 1fr;
    }
    .rm-about-herbs-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 540px) {
    .rm-about-stats-grid {
        grid-template-columns: 1fr;
        gap: 10px;
    }
    .rm-about-logo-stage {
        height: 240px;
        padding: 20px;
    }
    .rm-about-logo-img {
        max-width: 210px;
        max-height: 165px;
    }
    .rm-about-showcase-body {
        padding: 22px 18px 24px;
    }
    .rm-about-herbs-grid {
        grid-template-columns: 1fr;
    }
    .rm-about-cta-order,
    .rm-about-cta-wa {
        width: 100%;
    }
}

@media (prefers-reduced-motion: reduce) {
    .rm-about-hero-rays,
    .rm-about-rays-soft,
    .rm-about-fx-leaf,
    .rm-about-fx-dot,
    .rm-about-hero h1,
    .rm-about-pill,
    .rm-about-hero .rm-about-hero-inner > *,
    .rm-ticker-track,
    .rm-about-logo-halo,
    .rm-about-logo-ring,
    .rm-about-cta-rays,
    .rm-about-cta h2,
    .rm-about-cta-order {
        animation: none !important;
    }
    .rm-about-fx-leaf,
    .rm-about-fx-dot {
        display: none;
    }
    .rm-reveal {
        opacity: 1;
        transform: none;
    }
}
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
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

        const revealTargets = document.querySelectorAll(
            '.rm-about-story-col, .rm-about-showcase-card, .rm-about-craft-card, .rm-herb-detail-card, .rm-pillar-card, .rm-about-cta-inner'
        );

        if ('IntersectionObserver' in window && !aboutReduce) {
            const revealObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        revealObserver.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.12 });

            revealTargets.forEach((el, i) => {
                el.classList.add('rm-reveal');
                el.style.transitionDelay = ((i % 4) * 90) + 'ms';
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
