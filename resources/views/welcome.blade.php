@extends('layouts.app')

@section('title', "Amber's Roots – Best Herbal Hair Growth Oil in Pakistan | 15 Oils & 20+ Herbs")
@section('meta_description', "Amber's Roots 100% Pure Herbal Hair Oil — 15 natural oils & 20+ herbs slow-cooked to reduce hair fall & dandruff up to 90%. Baal girna aur khushki kam kare. Free Cash on Delivery across Pakistan.")
@section('og_title', "Amber's Roots – Best Herbal Hair Growth Oil in Pakistan | 15 Oils & 20+ Herbs")

@section('content')
<!-- Hero Section (Oil ki bari bottle photo, short brand message, price & Order Now button) -->
<section class="rm-hero rm-hero-fx-host rm-hero-v2">
    {{-- OPTIONAL BACKGROUND VIDEO: put a short muted loop at public/assets/video/hero.mp4 (and optional hero-poster.jpg). If the file is missing, the animated background is used automatically. --}}
    @if(file_exists(public_path('assets/video/hero.mp4')))
        <video class="rm-hero-bg-video" autoplay muted loop playsinline preload="metadata" poster="{{ asset('assets/video/hero-poster.jpg') }}">
            <source src="{{ asset('assets/video/hero.mp4') }}" type="video/mp4">
        </video>
        <div class="rm-hero-video-shade" aria-hidden="true"></div>
    @endif

    <!-- Animated light rays + decorative floating herbs + golden particles (purely visual) -->
    <div class="rm-hero-rays" aria-hidden="true"></div>
    <div class="rm-hero-fx" id="rmHeroFx" aria-hidden="true"></div>

    <div class="rm-hero-container">
        @php
            $heroProd = $featuredProduct ?? ($activeProducts->first() ?? null);
            $hasDiscount = $heroProd && $heroProd->hasActiveDiscount();
            $heroDiscount = null;
            if ($hasDiscount) {
                if ($heroProd->discount_percent && $heroProd->discount_percent > 0) {
                    $heroDiscount = $heroProd->discount_percent . '% OFF';
                } elseif (!empty($heroProd->discount)) {
                    $heroDiscount = $heroProd->discount;
                }
            }
        @endphp

        <!-- Left Column: Short Brand Message, Price & CTA Buttons -->
        <div class="rm-hero-content">
            <div class="rm-hero-badge">
                <i class="fa-solid fa-leaf text-gold"></i>
                <span>15 Oils &bull; 20+ Jari Botiyan &bull; 100% Khalis Herbal</span>
            </div>

            <h1 class="rm-hero-title">
                <span class="rm-hero-title-main" style="color: #ffffff !important; -webkit-text-fill-color: #ffffff !important; text-shadow: 0 4px 24px rgba(0,0,0,0.85);">Amber's <span class="rm-hero-brand-gold" style="color: #ffd977 !important; -webkit-text-fill-color: #ffd977 !important; text-shadow: 0 0 30px rgba(229,184,66,0.5);">Roots</span></span> <br>
                <span class="rm-hero-title-gold">100% Khalis Herbal Hair Oil</span>
            </h1>

            <!-- Short Brand Message -->
            <p class="rm-hero-subtitle">
                Jahan se sehat mand baalon ka aaghaz hota hai &mdash; <strong>15 mukhtalif qudrati oils aur 20+ taaqatwar jari botiyon</strong> ka shandaar blend, jo halki aanch par aahista paka kar tayar kiya gaya hai. Koi chemical nahi, koi side effect nahi.
            </p>

            <!-- Prominent Price & Savings Block -->
            <div class="rm-hero-price-card">
                <div class="rm-hero-price-line">
                    <span class="rm-hero-price-current">Rs. {{ number_format($heroProd?->effective_price ?? 1450) }}</span>
                    @if($hasDiscount && $heroProd?->original_price && $heroProd->original_price > ($heroProd->effective_price ?? 1450))
                        <span class="rm-hero-price-original">Rs. {{ number_format($heroProd->original_price) }}</span>
                        @if($heroDiscount)
                            <span class="rm-hero-save-badge">
                                <i class="fa-solid fa-tag"></i> {{ $heroDiscount }} (Save Rs. {{ number_format($heroProd->original_price - ($heroProd->effective_price ?? 1450)) }})
                            </span>
                        @endif
                    @endif
                </div>
                <div class="rm-hero-delivery-tag">
                    <i class="fa-solid fa-truck-fast text-emerald"></i>
                    <span>Poore Pakistan Mein Free Doorstep Delivery &bull; Cash on Delivery (COD)</span>
                </div>
            </div>

            <!-- "Order Now" & WhatsApp CTA Group -->
            <div class="rm-hero-cta-group">
                <a href="{{ url('/checkout') }}" class="rm-btn-primary rm-hero-cta-order">
                    <i class="fa-solid fa-bag-shopping"></i>
                    <span>Order Now (Cash on Delivery)</span>
                </a>
                @if(!empty($whatsappNumber))
                <a href="https://wa.me/{{ $whatsappNumber }}?text={{ urlencode('Hello Ambers Roots! I would like to order Ambers Roots Herbal Hair Growth Oil (200ml) with Cash on Delivery.') }}" target="_blank" class="rm-btn-secondary rm-hero-cta-wa" rel="noopener">
                    <i class="fa-brands fa-whatsapp" style="color: #25d366; font-size: 1.25rem;"></i>
                    <span>Order via WhatsApp</span>
                </a>
                @endif
            </div>

            <!-- Trust / Social Proof Rating Bar -->
            <div class="rm-hero-social-proof">
                <div class="rm-hero-rating-stars">
                    <div style="color: #eab308; font-size: 0.95rem; display: flex; gap: 3px;">
                        <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                    </div>
                    <span class="rm-hero-rating-score">4.9 / 5.0</span>
                </div>
                <span class="rm-hero-divider">|</span>
                <div class="rm-hero-proof-text">
                    <strong style="color: #0f172a;">50,000+</strong> Mutmain Customers Poore Pakistan Mein
                </div>
            </div>
        </div>

        <!-- Right Column: Oil ki bari, high-quality bottle photo (with Fade-in & Slow Subtle Float) -->
        <div class="rm-hero-visual">
            <div class="rm-hero-bottle-stage">
                <!-- Floating Discount Tag (Shown ONLY when discount is active) -->
                @if($hasDiscount && $heroDiscount)
                <span class="rm-bottle-badge-discount">
                    <i class="fa-solid fa-tag"></i> {{ $heroDiscount }}
                </span>
                @endif

                <!-- Floating Best Seller Pill -->
                <span class="rm-bottle-badge-bestseller">
                    <i class="fa-solid fa-crown"></i> BEST SELLER
                </span>

                <!-- Large Bottle Photo with subtle float animation -->
                <div class="rm-hero-bottle-wrap">
                    <!-- Soft golden "breathing" glow behind the bottle -->
                    <span class="rm-bottle-glow" aria-hidden="true"></span>

                    <!-- Spinning gold ring + orbiting herb chips around the bottle -->
                    <span class="rm-gold-ring" aria-hidden="true"></span>
                    <div class="rm-orbit" aria-hidden="true">
                        <span class="rm-orbit-arm" style="--i:0;"><span class="rm-orbit-chip" style="--i:0;"><i class="fa-solid fa-leaf"></i> Amla</span></span>
                        <span class="rm-orbit-arm" style="--i:1;"><span class="rm-orbit-chip" style="--i:1;"><i class="fa-solid fa-seedling"></i> Reetha</span></span>
                        <span class="rm-orbit-arm" style="--i:2;"><span class="rm-orbit-chip" style="--i:2;"><i class="fa-solid fa-leaf"></i> Shikakai</span></span>
                        <span class="rm-orbit-arm" style="--i:3;"><span class="rm-orbit-chip" style="--i:3;"><i class="fa-solid fa-seedling"></i> Kalonji</span></span>
                        <span class="rm-orbit-arm" style="--i:4;"><span class="rm-orbit-chip" style="--i:4;"><i class="fa-solid fa-leaf"></i> Aloe Vera</span></span>
                    </div>

                    <!-- Golden oil drop that falls onto the bottle and ripples -->
                    <span class="rm-oil-drop" aria-hidden="true"></span>
                    <span class="rm-oil-ripple" aria-hidden="true"></span>
                    <img src="{{ asset('assets/product/1000082361.jpg') }}"
                         alt="Ambers Roots 100% Herbal Hair Growth Oil" 
                         class="rm-hero-bottle-img rm-hero-bottle-float"
                         onerror="this.onerror=null; this.src='{{ asset('images/products/hair-oil.jpg') }}';" />
                </div>

                <!-- Floating Bottom Trust Pill -->
                <div class="rm-hero-floating-badge">
                    <div class="rm-hero-badge-icon">
                        <i class="fa-solid fa-shield-heart text-emerald"></i>
                    </div>
                    <div>
                        <div style="font-size: 0.85rem; font-weight: 700; color: #0f172a;">100% Qudrati &bull; 200ml Glass Bottle</div>
                        <div style="font-size: 0.74rem; color: #64748b;">Koi Chemical Nahi &bull; Open Parcel Check Allowed</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- NEW: Benefits ticker strip -->
<div class="rm-pg-ticker" aria-label="Store benefits">
    <div class="rm-pg-ticker-track">
        <span class="rm-pg-ticker-item"><i class="fa-solid fa-truck-fast"></i> Free Express Delivery</span><span class="rm-pg-ticker-sep">&#10022;</span><span class="rm-pg-ticker-item"><i class="fa-solid fa-money-bill-wave"></i> Cash on Delivery</span><span class="rm-pg-ticker-sep">&#10022;</span><span class="rm-pg-ticker-item"><i class="fa-solid fa-box-open"></i> Open Parcel Allowed</span><span class="rm-pg-ticker-sep">&#10022;</span><span class="rm-pg-ticker-item"><i class="fa-solid fa-leaf"></i> 15 Oils &amp; 20+ Jari Botiyan</span><span class="rm-pg-ticker-sep">&#10022;</span><span class="rm-pg-ticker-item"><i class="fa-solid fa-shield-heart"></i> 90% Kam Hair Fall &amp; Khushki</span><span class="rm-pg-ticker-sep">&#10022;</span>
        <span aria-hidden="true" style="display: contents;"><span class="rm-pg-ticker-item"><i class="fa-solid fa-truck-fast"></i> Free Express Delivery</span><span class="rm-pg-ticker-sep">&#10022;</span><span class="rm-pg-ticker-item"><i class="fa-solid fa-money-bill-wave"></i> Cash on Delivery</span><span class="rm-pg-ticker-sep">&#10022;</span><span class="rm-pg-ticker-item"><i class="fa-solid fa-box-open"></i> Open Parcel Allowed</span><span class="rm-pg-ticker-sep">&#10022;</span><span class="rm-pg-ticker-item"><i class="fa-solid fa-leaf"></i> 15 Oils &amp; 20+ Jari Botiyan</span><span class="rm-pg-ticker-sep">&#10022;</span><span class="rm-pg-ticker-item"><i class="fa-solid fa-shield-heart"></i> 90% Kam Hair Fall &amp; Khushki</span><span class="rm-pg-ticker-sep">&#10022;</span></span>
    </div>
</div>

<!-- Value Pillars / Badges -->
<section class="rm-value-pillars-section">
    <div class="rm-benefits-grid">
        <div class="rm-pillar-item">
            <div class="rm-pillar-icon">
                <i class="fa-solid fa-leaf"></i>
            </div>
            <div>
                <h4 class="rm-pillar-title">15 Oils &amp; 20+ Jari Botiyan</h4>
                <p class="rm-pillar-sub">Halki aanch par paka hua khalis blend</p>
            </div>
        </div>

        <div class="rm-pillar-item">
            <div class="rm-pillar-icon">
                <i class="fa-solid fa-truck-fast"></i>
            </div>
            <div>
                <h4 class="rm-pillar-title">90% Tak Kam Hair Fall</h4>
                <p class="rm-pillar-sub">Baal girna aur khushki mein waazeh kami</p>
            </div>
        </div>

        <div class="rm-pillar-item">
            <div class="rm-pillar-icon">
                <i class="fa-solid fa-money-bill-wave"></i>
            </div>
            <div>
                <h4 class="rm-pillar-title">Cash on Delivery (COD)</h4>
                <p class="rm-pillar-sub">Parcel khol kar check karein, phir cash dein</p>
            </div>
        </div>

        <div class="rm-pillar-item">
            <div class="rm-pillar-icon">
                <i class="fa-solid fa-headset"></i>
            </div>
            <div>
                <h4 class="rm-pillar-title">{{ !empty($storePhone) || !empty($whatsappNumber) ? 'Helpline & Support' : 'Customer Support' }}</h4>
                <p class="rm-pillar-sub">{{ !empty($storePhone) ? $storePhone : (!empty($whatsappNumber) ? ('+' . $whatsappNumber) : 'Har order par mukammal rehnumai') }}</p>
            </div>
        </div>
    </div>
</section>

<!-- Center Product Display (Single Image and Dynamic Discount Offer) -->
<section class="rm-home-center-product-section">
    <div class="rm-pg-rays" aria-hidden="true"></div>
    <div class="rm-pg-fx" id="rmSpotHomeFx" aria-hidden="true"></div>
    <div class="rm-home-center-product-container">
        @if($heroProd)
            <a href="{{ url('/product/' . $heroProd->slug) }}" class="rm-center-product-card" aria-label="View details of Ambers Roots Herbal Hair Oil">
                <!-- Dynamic Discount Offer Badge (Shown ONLY when discount is active) -->
                @if($hasDiscount && $heroDiscount)
                <div class="rm-center-discount-badge">
                    <i class="fa-solid fa-tag"></i>
                    <span>{{ $heroDiscount }}</span>
                </div>
                @endif

                @if(!empty($heroProd->badge))
                    <div class="rm-center-badge-pill">
                        {{ $heroProd->badge }}
                    </div>
                @endif

                <!-- Center Product Image Display (Clean Image Presentation) -->
                <div class="rm-center-img-holder">
                    <img src="{{ $heroProd->image_url ?? asset('assets/product/1000082361.jpg') }}" 
                         alt="Ambers Roots" 
                         class="rm-center-product-img"
                         onerror="this.onerror=null; this.src='{{ asset('assets/product/1000082361.jpg') }}';">
                </div>
            </a>
        @else
            <div class="rm-center-product-card">
                <div class="rm-center-discount-badge">
                    <i class="fa-solid fa-tag"></i>
                    <span>23% OFF</span>
                </div>
                <div class="rm-center-img-holder">
                    <img src="{{ asset('assets/product/1000082361.jpg') }}" 
                         alt="Ambers Roots" 
                         class="rm-center-product-img">
                </div>
            </div>
        @endif

        <!-- NEW: product spotlight text (next to the product image) -->
        <div class="rm-hm-info">
            <span class="rm-hm-eyebrow"><i class="fa-solid fa-crown"></i> 15 Oils. 20+ Jari Botiyan. Ek Hal.</span>
            <h2 class="rm-hm-title">Amber's Roots <span>100% Herbal Hair Oil</span></h2>
            <p class="rm-hm-desc">Amber's Roots kyun sab se alag hai? Yeh un logon ke liye banaya gaya hai jo asli aur qudrati hair care par yaqeen rakhte hain.</p>

            <ul class="rm-hm-points">
                <li><i class="fa-solid fa-circle-check"></i> Baal girna aur khushki (dandruff) 90% tak kam kare</li>
                <li><i class="fa-solid fa-circle-check"></i> Naye baal ugaane mein madad de &mdash; lamba, ghana aur chamakdaar banaye</li>
                <li><i class="fa-solid fa-circle-check"></i> Kharab baalon ko repair kare aur do-munh wale baal (split ends) control kare</li>
                <li><i class="fa-solid fa-circle-check"></i> 100% qudrati formula &mdash; koi chemical nahi, koi side effect nahi</li>
            </ul>

            <div class="rm-hm-price">
                <span class="rm-hm-price-now">Rs. {{ number_format($heroProd?->effective_price ?? 1450) }}</span>
                @if($hasDiscount && $heroProd?->original_price && $heroProd->original_price > ($heroProd->effective_price ?? 1450))
                    <span class="rm-hm-price-old">Rs. {{ number_format($heroProd->original_price) }}</span>
                    @if($heroDiscount)
                        <span class="rm-hm-price-save">{{ $heroDiscount }}</span>
                    @endif
                @endif
            </div>

            <div class="rm-hm-btns">
                <a href="{{ url('/checkout') }}" class="rm-hm-btn-order"><i class="fa-solid fa-bag-shopping"></i> Order Now (COD)</a>
                @if(!empty($whatsappNumber))
                <a href="https://wa.me/{{ $whatsappNumber }}?text={{ urlencode('Hello Ambers Roots! I would like to order Ambers Roots Herbal Hair Growth Oil (200ml) with Cash on Delivery.') }}" target="_blank" class="rm-hm-btn-wa" rel="noopener"><i class="fa-brands fa-whatsapp"></i> WhatsApp</a>
                @endif
            </div>
        </div>
    </div>
</section>


{{-- NEW: How to use (steps are the same routine already shown on the product page) --}}
<section class="rm-sx-sec is-cream">
    <div class="rm-sx-wrap">
        <div class="rm-sx-head">
            <span class="rm-sx-eyebrow">Istemaal Ka Tareeqa</span>
            <h2 class="rm-sx-h2">Aasaan 4-Step Hair Oil Routine</h2>
        </div>
        <div class="rm-sx-steps">
            <div class="rm-sx-step"><div class="rm-sx-step-num">1</div><h4>Halki Garmaish</h4><p>5 se 10 ml oil hatheliyon mein le kar halka sa garam karein.</p></div>
            <div class="rm-sx-step"><div class="rm-sx-step-num">2</div><h4>Jaron Mein Massage</h4><p>5 se 10 minute tak narmi se sar ki jild aur jaron mein massage karein.</p></div>
            <div class="rm-sx-step"><div class="rm-sx-step-num">3</div><h4>Jazb Hone Dein</h4><p>Behtareen asar ke liye 2 se 3 ghante ya poori raat laga rehne dein.</p></div>
            <div class="rm-sx-step"><div class="rm-sx-step-num">4</div><h4>Halke Shampoo Se Dho Lein</h4><p>Mild shampoo se dho lein. Behtareen nataij ke liye hafte mein 3 baar istemaal karein.</p></div>
        </div>
    </div>
</section>

{{-- NEW: Animated stats band (numbers are the ones already shown on this page) --}}
<section class="rm-sx-sec is-dark rm-sx-statsband">
    <div class="rm-pg-rays" aria-hidden="true"></div>
    <div class="rm-sx-wrap">
        <div class="rm-sx-stats">
            <div class="rm-sx-stat"><div class="rm-sx-stat-num rm-hm-count" data-count="15" data-suffix="">15</div><div class="rm-sx-stat-label">Qudrati Oils</div></div>
            <div class="rm-sx-stat"><div class="rm-sx-stat-num rm-hm-count" data-count="20" data-suffix="+">20+</div><div class="rm-sx-stat-label">Taaqatwar Jari Botiyan</div></div>
            <div class="rm-sx-stat"><div class="rm-sx-stat-num rm-hm-count" data-count="90" data-suffix="%">90%</div><div class="rm-sx-stat-label">Hair Fall &amp; Khushki Mein Kami</div></div>
            <div class="rm-sx-stat"><div class="rm-sx-stat-num rm-hm-count" data-count="100" data-suffix="%">100%</div><div class="rm-sx-stat-label">Khalis &amp; Chemical-Free</div></div>
        </div>
    </div>
</section>

<!-- Additional Active Products (When more products are added) -->
@if(isset($activeProducts) && $activeProducts->count() > 1)
<section style="padding: 20px 20px 60px; max-width: 1240px; margin: 0 auto;">
    <div style="text-align: center; margin-bottom: 30px;">
        <h3 style="font-family: var(--rm-font-display); font-size: 1.6rem; font-weight: 700; color: var(--rm-dark);">
            More Herbal Formulations
        </h3>
    </div>
    <div class="rm-featured-grid">
        @foreach($activeProducts->where('id', '!=', $heroProd?->id) as $extraProd)
            <a href="{{ url('/product/' . $extraProd->slug) }}" class="rm-clean-product-card">
                @if($extraProd->hasActiveDiscount())
                    <span style="position: absolute; top: 16px; left: 16px; background: #dc2626; color: #fff; font-size: 0.7rem; font-weight: 700; padding: 4px 10px; border-radius: 9999px; text-transform: uppercase; z-index: 2;">
                        {{ $extraProd->discount_percent ? $extraProd->discount_percent . '% OFF' : ($extraProd->discount ?? 'SALE') }}
                    </span>
                @endif
                <div class="rm-card-img-wrap">
                    <img src="{{ $extraProd->image_url }}" alt="{{ $extraProd->title }}" style="width: 100%; height: 100%; object-fit: contain;">
                </div>
                <div class="rm-clean-product-info">
                    <h4 style="font-size: 1.05rem; font-weight: 700; color: var(--rm-dark); margin-bottom: 6px;">{{ $extraProd->title }}</h4>
                    <p style="font-size: 0.8125rem; color: #64748b; margin-bottom: 12px;">{{ $extraProd->short_desc }}</p>
                    <div style="display: flex; justify-content: space-between; align-items: baseline; border-top: 1px solid #f1f5f9; padding-top: 10px;">
                        <strong style="font-size: 1.1rem; color: var(--rm-gold-dark);">Rs. {{ number_format($extraProd->effective_price) }}</strong>
                        <span style="font-size: 0.8rem; font-weight: 600; color: var(--rm-dark);">View Details &rarr;</span>
                    </div>
                </div>
            </a>
        @endforeach
    </div>
</section>
@endif

<!-- REVIEWS SECTION: Real Customer Feedback Live Feed (Royal Deep Forest Green Theme) -->
<section class="rm-reviews-master-section">
    <div class="rm-reviews-master-container">
        <div class="rm-reviews-block" id="rmReviewsBlock">
            
            <div class="rm-reviews-header">
                <div class="rm-reviews-header-info">
                    <div class="rm-reviews-eyebrow">
                        <span class="rm-pulse-dot"></span>
                        <span>Asli Customer Reviews &bull; Live Feed</span>
                    </div>
                    <h2 class="rm-reviews-title">
                        Poore Pakistan Se Hamare Customers Ki Raye
                    </h2>
                    <div class="rm-reviews-rating-bar">
                        <div class="rm-reviews-stars">
                            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                        </div>
                        <span class="rm-reviews-score">{{ $averageRating ?? 4.9 }} out of 5.0</span>
                        <span class="rm-reviews-badge-txt">&bull; 100% Verified Customer Reviews</span>
                    </div>
                </div>

                <!-- Header Actions: Write a Review & Carousel Navigation Arrows -->
                <div class="rm-reviews-actions">
                    <button type="button" class="rm-btn-write-review" id="btnOpenWriteReview" onclick="openReviewModal()">
                        <i class="fa-solid fa-pen-nib"></i>
                        <span>Write a Review</span>
                    </button>
                    <div class="rm-carousel-nav-btns">
                        <button type="button" class="rm-carousel-btn rm-carousel-prev" id="reviewsPrevBtn" aria-label="Previous Review" title="Previous Review">
                            <i class="fa-solid fa-arrow-left"></i>
                        </button>
                        <button type="button" class="rm-carousel-btn rm-carousel-next" id="reviewsNextBtn" aria-label="Next Review" title="Next Review">
                            <i class="fa-solid fa-arrow-right"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Customer Reviews Smooth Auto-Scrolling Ribbon -->
            <div class="rm-reviews-carousel-wrapper" id="reviewsCarouselWrapper">
                <div class="rm-reviews-carousel-track" id="reviewsCarouselTrack">
                    @if($approvedReviews->isNotEmpty())
                        {{-- Primary Set --}}
                        @foreach($approvedReviews as $review)
                            @php
                                $rawName = $review->customer_name;
                                $city = 'Pakistan';
                                if (preg_match('/\((.*?)\)/', $rawName, $m)) {
                                    $city = trim($m[1]);
                                    $cleanName = trim(preg_replace('/\(.*?\)/', '', $rawName));
                                } else {
                                    $cleanName = $rawName;
                                }
                                $initial = strtoupper(substr($cleanName, 0, 1));
                            @endphp
                            <div class="rm-review-card rm-carousel-slide">
                                <div class="rm-card-watermark"><i class="fa-solid fa-quote-right"></i></div>
                                <div class="rm-review-card-top">
                                    <div class="rm-review-card-stars">
                                        @for($i = 1; $i <= 5; $i++)
                                            @if($i <= $review->rating)
                                                <i class="fa-solid fa-star"></i>
                                            @else
                                                <i class="fa-regular fa-star"></i>
                                            @endif
                                        @endfor
                                    </div>
                                    <span class="rm-review-card-date">
                                        {{ $review->created_at->diffForHumans() }}
                                    </span>
                                </div>

                                <p class="rm-review-card-text">
                                    "{{ $review->review_text }}"
                                </p>

                                <div class="rm-review-card-author">
                                    <div class="rm-review-card-avatar">{{ $initial }}</div>
                                    <div class="rm-review-author-meta">
                                        <div class="rm-review-card-name">{{ $cleanName }}</div>
                                        <div class="rm-review-card-verified">
                                            <i class="fa-solid fa-circle-check"></i> {{ $city }} &bull; Verified Buyer
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                        {{-- Secondary Set (Clone for seamless infinite scrolling loop) --}}
                        @foreach($approvedReviews as $review)
                            @php
                                $rawName = $review->customer_name;
                                $city = 'Pakistan';
                                if (preg_match('/\((.*?)\)/', $rawName, $m)) {
                                    $city = trim($m[1]);
                                    $cleanName = trim(preg_replace('/\(.*?\)/', '', $rawName));
                                } else {
                                    $cleanName = $rawName;
                                }
                                $initial = strtoupper(substr($cleanName, 0, 1));
                            @endphp
                            <div class="rm-review-card rm-carousel-slide rm-carousel-clone" aria-hidden="true">
                                <div class="rm-card-watermark"><i class="fa-solid fa-quote-right"></i></div>
                                <div class="rm-review-card-top">
                                    <div class="rm-review-card-stars">
                                        @for($i = 1; $i <= 5; $i++)
                                            @if($i <= $review->rating)
                                                <i class="fa-solid fa-star"></i>
                                            @else
                                                <i class="fa-regular fa-star"></i>
                                            @endif
                                        @endfor
                                    </div>
                                    <span class="rm-review-card-date">
                                        {{ $review->created_at->diffForHumans() }}
                                    </span>
                                </div>

                                <p class="rm-review-card-text">
                                    "{{ $review->review_text }}"
                                </p>

                                <div class="rm-review-card-author">
                                    <div class="rm-review-card-avatar">{{ $initial }}</div>
                                    <div class="rm-review-author-meta">
                                        <div class="rm-review-card-name">{{ $cleanName }}</div>
                                        <div class="rm-review-card-verified">
                                            <i class="fa-solid fa-circle-check"></i> {{ $city }} &bull; Verified Buyer
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="rm-no-reviews">
                            No reviews yet. Be the first to share your experience!
                        </div>
                    @endif
                </div>
            </div>

            <!-- Hint footer: Hover to pause & swipe to scroll -->
            <div class="rm-reviews-scroll-hint">
                <i class="fa-solid fa-arrows-left-right"></i>
                <span>Auto-scrolling live feed &bull; Hover to pause &bull; Drag or swipe to explore</span>
            </div>
        </div>
    </div>
</section>

<!-- TRUST SECTION: Guarantees, Contact/WhatsApp Details, and Delivery/Return Policy -->
<section class="rm-trust-master-section">
    <div class="rm-trust-master-container">

        <!-- PART 2: Delivery & Return Policy Highlights -->
        <div class="rm-trust-guarantees-grid">
            <div class="rm-guarantee-box">
                <div class="rm-guarantee-icon"><i class="fa-solid fa-truck-fast"></i></div>
                <h4 class="rm-guarantee-title">Free Express Delivery</h4>
                <p class="rm-guarantee-desc">Poore Pakistan ke har shehar mein 2 se 4 working days mein muft doorstep delivery.</p>
            </div>
            <div class="rm-guarantee-box">
                <div class="rm-guarantee-icon"><i class="fa-solid fa-money-bill-wave"></i></div>
                <h4 class="rm-guarantee-title">Cash on Delivery (COD)</h4>
                <p class="rm-guarantee-desc">Koi advance payment nahi. Parcel milne par courier rider ko cash ada karein.</p>
            </div>
            <div class="rm-guarantee-box">
                <div class="rm-guarantee-icon"><i class="fa-solid fa-box-open"></i></div>
                <h4 class="rm-guarantee-title">Open Parcel Allowed</h4>
                <p class="rm-guarantee-desc">Adaigi se pehle parcel khol kar apni bottle tasalli se check kar sakte hain.</p>
            </div>
            <div class="rm-guarantee-box">
                <div class="rm-guarantee-icon"><i class="fa-solid fa-shield-heart"></i></div>
                <h4 class="rm-guarantee-title">7-Din Return Guarantee</h4>
                <p class="rm-guarantee-desc">Agar aap mutmain na hon to 7 din ki aasaan return aur exchange sahulat.</p>
            </div>
        </div>
    </div>
</section>


{{-- NEW: FAQ (answers use details already shown on the product and checkout pages) --}}
<section class="rm-sx-sec is-white">
    <div class="rm-sx-wrap">
        <div class="rm-sx-head">
            <span class="rm-sx-eyebrow">Aam Sawalaat</span>
            <h2 class="rm-sx-h2">Aap Ke Sawalon Ke Jawabaat</h2>
        </div>
        <div class="rm-sx-faq">
            <details class="rm-sx-faq-item"><summary>Delivery mein kitne din lagte hain?</summary><p>Poore Pakistan mein 2 se 4 working days ke andar aap ke darwaze par muft delivery pohanch jati hai.</p></details>
            <details class="rm-sx-faq-item"><summary>Kya Cash on Delivery aur Open Parcel check allowed hai?</summary><p>Ji haan, 100%! Koi advance payment nahi chahiye. Aap rider ke samne parcel khol kar bottle check kar sakte hain aur phir cash ada karein.</p></details>
            <details class="rm-sx-faq-item"><summary>Is oil mein kaun se ingredients shamil hain?</summary><p>Yeh 15 mukhtalif qudrati oils aur 20+ taaqatwar jari botiyon &mdash; jin mein Amla, Reetha, Shikakai, Kalonji, Methi Dana (Fenugreek), Kari Patta (Curry Leaves) aur Aloe Vera shamil hain &mdash; ko halki aanch par aahista paka kar tayar kiya jata hai.</p></details>
            <details class="rm-sx-faq-item"><summary>Kya is mein koi chemical ya side effect hai?</summary><p>Bilkul nahi. Amber's Roots 100% qudrati aur khalis hai &mdash; koi chemical nahi, koi side effect nahi, aur har qism ke baalon ke liye bilkul mehfooz hai.</p></details>
            <details class="rm-sx-faq-item"><summary>Isay istemaal karne ka sahi tareeqa kya hai?</summary><p>5 se 10 ml oil hatheliyon mein halka garam karke 5 se 10 minute tak narmi se jaron mein massage karein. 2 se 3 ghante ya poori raat laga rehne dein aur mild shampoo se dho lein. Hafte mein 3 baar istemaal karein.</p></details>
        </div>
    </div>
</section>

{{-- NEW: Final call-to-action banner --}}
<section class="rm-sx-sec is-dark rm-sx-cta">
    <div class="rm-pg-rays" aria-hidden="true"></div>
    <div class="rm-sx-cta-inner">
        <span class="rm-sx-cta-eyebrow"><i class="fa-solid fa-leaf"></i> Jahan Se Sehat Mand Baalon Ka Aaghaz Hota Hai</span>
        <h2>Aap Ke Baal Behtareen Ke Haqdaar Hain</h2>
        <p>Aaj hi apna order place karein &mdash; poore Pakistan mein Free Delivery, Cash on Delivery aur Open Parcel check ki sahulat ke sath.</p>
        <div class="rm-sx-cta-btns">
            <a href="{{ url('/checkout') }}" class="rm-sx-btn-gold"><i class="fa-solid fa-bag-shopping"></i> Order Now (Cash on Delivery)</a>
            @if(!empty($whatsappNumber))
            <a href="https://wa.me/{{ $whatsappNumber }}?text={{ urlencode('Hello Amber\'s Roots! Mujhe Herbal Hair Oil ke bare mein maloomat chahiye.') }}" target="_blank" class="rm-sx-btn-wa" rel="noopener"><i class="fa-brands fa-whatsapp"></i> Chat on WhatsApp</a>
            @endif
        </div>
    </div>
</section>

<!-- STICKY MOBILE ORDER BAR (visible on phones only, after scrolling a little) -->
<div class="rm-sticky-bar" id="rmStickyBar" aria-label="Quick order bar">
    <div class="rm-sticky-bar-price">
        <span class="rm-sticky-bar-label">Cash on Delivery</span>
        <strong>Rs. {{ number_format($heroProd?->effective_price ?? 1450) }}</strong>
    </div>
    @if(!empty($whatsappNumber))
    <a href="https://wa.me/{{ $whatsappNumber }}?text={{ urlencode('Hello Ambers Roots! I would like to order Ambers Roots Herbal Hair Growth Oil (200ml) with Cash on Delivery.') }}" target="_blank" class="rm-sticky-bar-wa" aria-label="Order via WhatsApp" rel="noopener">
        <i class="fa-brands fa-whatsapp"></i>
    </a>
    @endif
    <a href="{{ url('/checkout') }}" class="rm-sticky-bar-order">
        <i class="fa-solid fa-bag-shopping"></i>
        <span>Order Now</span>
    </a>
</div>

<!-- MODAL 1: Fast WhatsApp COD Checkout Modal -->
<div id="quickOrderModal" class="rm-modal-backdrop">
    <div class="rm-modal-box">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; border-bottom: 1px solid #f1f5f9; padding-bottom: 12px;">
            <div>
                <span style="font-size: 0.72rem; font-weight: 700; color: var(--rm-gold-dark); text-transform: uppercase; letter-spacing: 0.08em;">Instant Doorstep Order</span>
                <h3 style="font-family: var(--rm-font-display); font-size: 1.25rem; font-weight: 700; color: var(--rm-dark); margin: 2px 0 0;" id="qModalProductTitle">
                    Order Ambers Roots Hair Oil
                </h3>
            </div>
            <button type="button" onclick="closeDirectOrderModal()" style="background: none; border: none; font-size: 1.25rem; color: #94a3b8; cursor: pointer; padding: 4px;">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form id="quickOrderForm" onsubmit="event.preventDefault(); submitQuickOrder();">
            <input type="hidden" id="qProductId" value="1">

            <!-- Quantity & Total Selector -->
            <div style="background: #faf8f3; border: 1px solid var(--rm-gold-border); border-radius: 8px; padding: 12px; margin-bottom: 16px; display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <label style="font-size: 0.78rem; font-weight: 700; color: var(--rm-dark); display: block; margin-bottom: 4px;">Quantity (Bottles):</label>
                    <div style="display: inline-flex; align-items: center; border: 1px solid #cbd5e1; border-radius: 6px; background: #fff;">
                        <button type="button" onclick="adjustQuickQty(-1)" style="border: none; background: none; padding: 6px 12px; font-weight: 700; cursor: pointer; color: #475569;">-</button>
                        <span id="qQtyDisplay" style="padding: 6px 12px; font-weight: 700; font-size: 0.95rem; color: #0f172a;">1</span>
                        <button type="button" onclick="adjustQuickQty(1)" style="border: none; background: none; padding: 6px 12px; font-weight: 700; cursor: pointer; color: #475569;">+</button>
                    </div>
                </div>

                <div style="text-align: right;">
                    <span style="font-size: 0.72rem; color: #64748b; display: block;">Total Amount (COD):</span>
                    <strong id="qTotalDisplay" style="font-size: 1.35rem; font-weight: 800; color: var(--rm-dark); font-family: 'Cinzel', serif;">
                        Rs. 2,450
                    </strong>
                    <div style="font-size: 0.7rem; color: #15803d; font-weight: 700;">Free Delivery Included</div>
                </div>
            </div>

            <!-- Customer Details Fields -->
            <div style="margin-bottom: 10px;">
                <label class="rm-form-label" for="qCustName">Full Name *</label>
                <input type="text" id="qCustName" name="customer_name" autocomplete="name" class="rm-form-input" placeholder="e.g. Fatima Zahra" required>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 10px;">
                <div>
                    <label class="rm-form-label" for="qCustPhone">Mobile Number *</label>
                    <input type="tel" id="qCustPhone" name="customer_phone" autocomplete="tel" class="rm-form-input" placeholder="03XX XXXXXXX" required>
                </div>
                <div>
                    <label class="rm-form-label" for="qCustCity">City *</label>
                    <input type="text" id="qCustCity" name="city" autocomplete="address-level2" class="rm-form-input" placeholder="e.g. Lahore, Karachi" required>
                </div>
            </div>

            <div style="margin-bottom: 12px;">
                <label class="rm-form-label" for="qCustAddress">Complete Delivery Address *</label>
                <input type="text" id="qCustAddress" name="shipping_address" autocomplete="street-address" class="rm-form-input" placeholder="House #, Street #, Mohalla / Sector" required>
            </div>

            <div style="margin-bottom: 12px;">
                <label class="rm-form-label" for="qCustEmail">Email Address <span style="font-weight: 400; color: #64748b;">(Optional &mdash; Confirmation Email ke liye)</span></label>
                <input type="email" id="qCustEmail" name="customer_email" autocomplete="email" class="rm-form-input" placeholder="you@example.com">
            </div>

            <!-- Payment Method Notice (COD Only) -->
            <div style="background: #dcfce7; border: 1px solid #bbf7d0; border-radius: 6px; padding: 10px 12px; margin-bottom: 16px; display: flex; align-items: center; gap: 10px;">
                <i class="fa-solid fa-money-bill-wave" style="color: #15803d; font-size: 1.1rem;"></i>
                <div style="font-size: 0.8rem; color: #166534;">
                    <strong>Payment: Cash on Delivery (COD)</strong> &bull; Pay cash directly upon receiving your parcel.
                </div>
            </div>

            <button type="submit" id="qSubmitBtn" class="rm-btn-primary" style="width: 100%; justify-content: center; padding: 14px; font-size: 1rem;">
                @if(!empty($whatsappNumber))
                <i class="fa-brands fa-whatsapp" style="font-size: 1.2rem; color: #25d366;"></i>
                <span>Confirm Order via WhatsApp</span>
                @else
                <i class="fa-solid fa-circle-check" style="font-size: 1.2rem; color: #25d366;"></i>
                <span>Confirm &amp; Place Order (COD)</span>
                @endif
            </button>
            <p style="text-align: center; font-size: 0.72rem; color: #94a3b8; margin-top: 8px;">
                @if(!empty($whatsappNumber))
                Order will be saved in our system first, then WhatsApp will open for instant confirmation.
                @else
                Order will be registered and processed for prompt doorstep delivery.
                @endif
            </p>
        </form>
    </div>
</div>

<!-- MODAL 2: Write a Review Modal -->
<div id="writeReviewModal" class="rm-modal-backdrop">
    <div class="rm-modal-box" style="max-width: 520px; border-radius: 20px; border: 1.5px solid rgba(201, 147, 27, 0.35);">
        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 18px; border-bottom: 1px solid #f1f5f9; padding-bottom: 14px;">
            <div>
                <span style="font-size: 0.72rem; font-weight: 800; color: var(--rm-gold-dark); text-transform: uppercase; letter-spacing: 0.1em; display: inline-flex; align-items: center; gap: 6px;">
                    <i class="fa-solid fa-leaf"></i> Verified Buyer Community
                </span>
                <h3 style="font-family: var(--rm-font-display); font-size: 1.35rem; font-weight: 700; color: var(--rm-dark); margin: 4px 0 0;">
                    Share Your Honest Experience
                </h3>
            </div>
            <button type="button" onclick="closeReviewModal()" style="background: #f8fafc; border: 1px solid #e2e8f0; width: 34px; height: 34px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.1rem; color: #64748b; cursor: pointer; transition: all 0.2s;" onmouseover="this.style.background='#f1f5f9'" onmouseout="this.style.background='#f8fafc'">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form id="submitReviewForm" onsubmit="event.preventDefault(); handleReviewSubmit();">
            <!-- Interactive 5-Star Picker -->
            <div style="text-align: center; margin-bottom: 20px; background: #faf7f2; border: 1px dashed rgba(201, 147, 27, 0.35); border-radius: 14px; padding: 14px 16px;">
                <label style="font-size: 0.82rem; font-weight: 700; color: var(--rm-dark); display: block; margin-bottom: 8px;">
                    How Would You Rate Ambers Roots?
                </label>
                <div id="starRatingPicker" style="font-size: 2rem; color: #eab308; cursor: pointer; display: inline-flex; gap: 8px;">
                    <i class="fa-solid fa-star" data-val="1" onclick="setRating(1)"></i>
                    <i class="fa-solid fa-star" data-val="2" onclick="setRating(2)"></i>
                    <i class="fa-solid fa-star" data-val="3" onclick="setRating(3)"></i>
                    <i class="fa-solid fa-star" data-val="4" onclick="setRating(4)"></i>
                    <i class="fa-solid fa-star" data-val="5" onclick="setRating(5)"></i>
                </div>
                <input type="hidden" id="revRatingInput" value="5">
                <div id="revRatingLabel" style="font-size: 0.8rem; font-weight: 700; color: var(--rm-gold-dark); margin-top: 6px;">
                    5.0 ★ Outstanding Results &bull; Highly Recommended!
                </div>
            </div>

            <!-- Name and City in a 2-column grid -->
            <div style="display: grid; grid-template-columns: 1.2fr 1fr; gap: 12px; margin-bottom: 12px;">
                <div>
                    <label class="rm-form-label" for="revName">Your Full Name *</label>
                    <input type="text" id="revName" class="rm-form-input" placeholder="e.g. Ayesha Khan" required>
                </div>
                <div>
                    <label class="rm-form-label" for="revCity">City / Location *</label>
                    <input type="text" id="revCity" class="rm-form-input" placeholder="e.g. Lahore / Karachi" required>
                </div>
            </div>

            <div style="margin-bottom: 12px;">
                <label class="rm-form-label" for="revPhone">Phone / WhatsApp Number (Optional, for COD verification)</label>
                <input type="tel" id="revPhone" class="rm-form-input" placeholder="03XX XXXXXXX">
                <span style="font-size: 0.7rem; color: #94a3b8; display: block; margin-top: 3px;">
                    <i class="fa-solid fa-lock" style="font-size: 0.65rem;"></i> Kept 100% confidential. Never shown publicly.
                </span>
            </div>

            <div style="margin-bottom: 16px;">
                <label class="rm-form-label" for="revText">Your Honest Review &amp; Results *</label>
                <textarea id="revText" rows="3" class="rm-form-input" placeholder="Describe your experience: Did hair fall reduce? How long did it take? How is the texture, fragrance & results?..." required></textarea>
            </div>

            <button type="submit" id="revSubmitBtn" class="rm-btn-primary" style="width: 100%; justify-content: center; padding: 13px; font-weight: 700; font-size: 0.95rem; border-radius: 12px;">
                <i class="fa-solid fa-paper-plane" style="margin-right: 6px;"></i>
                <span>Submit Verified Review</span>
            </button>
            <div id="revNotice" style="font-size: 0.74rem; text-align: center; margin-top: 10px; color: #64748b; line-height: 1.4;">
                <i class="fa-solid fa-shield-check" style="color: #10b981;"></i> Submitted feedback is verified against parcel dispatch records to preserve genuine buyer authenticity.
            </div>
        </form>
    </div>
</div>

@push('styles')
<style>
/* ==========================================================================
   MODAL DIALOG STYLES (Write Review & Quick Order Modals)
   ========================================================================== */
.rm-modal-backdrop {
    position: fixed !important;
    inset: 0 !important;
    width: 100vw !important;
    height: 100vh !important;
    background: rgba(6, 33, 18, 0.8) !important;
    backdrop-filter: blur(8px) !important;
    -webkit-backdrop-filter: blur(8px) !important;
    z-index: 999999 !important;
    opacity: 0 !important;
    visibility: hidden !important;
    pointer-events: none !important;
    transition: opacity 0.3s ease, visibility 0.3s ease !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    padding: 16px !important;
    overflow-y: auto !important;
}

.rm-modal-backdrop.active,
.rm-modal-backdrop.is-open {
    opacity: 1 !important;
    visibility: visible !important;
    pointer-events: auto !important;
}

.rm-modal-box {
    background: #ffffff !important;
    color: #1e293b !important;
    width: 100% !important;
    max-width: 520px !important;
    border-radius: 20px !important;
    box-shadow: 0 25px 60px -15px rgba(0, 0, 0, 0.6), 0 0 0 1.5px rgba(201, 147, 27, 0.35) !important;
    padding: clamp(20px, 4vw, 28px) !important;
    position: relative !important;
    z-index: 1000000 !important;
    max-height: 90vh !important;
    overflow-y: auto !important;
    transform: translateY(20px) scale(0.96) !important;
    transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.3s ease !important;
    opacity: 0 !important;
    margin: auto !important;
}

.rm-modal-backdrop.active .rm-modal-box,
.rm-modal-backdrop.is-open .rm-modal-box {
    transform: translateY(0) scale(1) !important;
    opacity: 1 !important;
}

/* ==========================================================================
   AMBERS ROOTS HOME HERO & PRODUCT DETAILS STYLING
   ========================================================================== */

/* Hero Price Card */
.rm-hero-price-card {
    background: #ffffff;
    border: 1.5px solid var(--rm-gold-border);
    border-radius: 16px;
    padding: 16px 20px;
    margin-bottom: 26px;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.04);
    max-width: 540px;
}

.rm-hero-price-line {
    display: flex;
    align-items: baseline;
    gap: 12px;
    flex-wrap: wrap;
    margin-bottom: 6px;
}

.rm-hero-price-current {
    font-family: 'Cinzel', serif;
    font-size: 2.1rem;
    font-weight: 800;
    color: var(--rm-dark);
}

.rm-hero-price-original {
    font-size: 1.2rem;
    color: #94a3b8;
    text-decoration: line-through;
}

.rm-hero-save-badge {
    background: #dcfce7;
    color: #15803d;
    font-size: 0.78rem;
    font-weight: 700;
    padding: 4px 12px;
    border-radius: 9999px;
    border: 1px solid #bbf7d0;
    letter-spacing: 0.02em;
}

.rm-hero-delivery-tag {
    font-size: 0.82rem;
    color: #4b5563;
    display: flex;
    align-items: center;
    gap: 8px;
    font-weight: 600;
}

.rm-hero-cta-order {
    padding: 16px 32px;
    font-size: 0.96rem;
}

.rm-hero-cta-wa {
    padding: 16px 28px;
    font-size: 0.96rem;
}

.rm-hero-social-proof {
    margin-top: 28px;
    display: flex;
    align-items: center;
    gap: 16px;
    flex-wrap: wrap;
}

.rm-hero-rating-stars {
    display: flex;
    align-items: center;
    gap: 8px;
}

.rm-hero-rating-score {
    font-size: 0.88rem;
    font-weight: 700;
    color: #1e293b;
}

.rm-hero-divider {
    color: #cbd5e1;
}

.rm-hero-proof-text {
    font-size: 0.88rem;
    color: #64748b;
    font-weight: 500;
}

/* Hero Bottle Stage */
.rm-hero-bottle-stage {
    position: relative;
    background: radial-gradient(circle at 50% 50%, rgba(197, 160, 89, 0.22) 0%, rgba(250, 248, 243, 0.9) 65%, #ffffff 100%);
    border: 2px solid var(--rm-gold-border);
    border-radius: 28px;
    padding: 38px 24px 34px;
    box-shadow: 0 20px 50px rgba(10, 56, 24, 0.09);
    text-align: center;
}

.rm-bottle-badge-discount {
    position: absolute;
    top: 20px;
    left: 20px;
    background: #dc2626;
    color: #ffffff;
    font-size: 0.85rem;
    font-weight: 800;
    padding: 6px 14px;
    border-radius: 9999px;
    box-shadow: 0 4px 14px rgba(220, 38, 38, 0.35);
    z-index: 3;
}

.rm-bottle-badge-bestseller {
    position: absolute;
    top: 20px;
    right: 20px;
    background: var(--rm-gold-gradient);
    color: #121316;
    font-size: 0.74rem;
    font-weight: 800;
    padding: 6px 14px;
    border-radius: 9999px;
    box-shadow: 0 4px 12px rgba(201, 147, 27, 0.25);
    z-index: 3;
}

.rm-hero-bottle-wrap {
    height: 440px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 10px auto 14px;
}

.rm-hero-bottle-img {
    max-height: 100%;
    max-width: 100%;
    object-fit: contain;
    filter: drop-shadow(0 20px 36px rgba(10, 56, 24, 0.22));
}

/* Value Pillars Section */
.rm-value-pillars-section {
    position: relative;
    z-index: 2;
    background: #ffffff;
    padding: 34px 20px;
    border-top: 1px solid var(--rm-border);
    border-bottom: 1px solid var(--rm-border);
}

.rm-benefits-grid {
    max-width: 1320px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
}

.rm-pillar-item {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 10px;
}

.rm-pillar-icon {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    background: var(--rm-gold-subtle);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--rm-gold-dark);
    font-size: 1.25rem;
    flex-shrink: 0;
}

.rm-pillar-title {
    font-size: 0.95rem;
    font-weight: 700;
    color: var(--rm-dark);
    margin: 0 0 2px 0;
}

.rm-pillar-sub {
    font-size: 0.8rem;
    color: #64748b;
    margin: 0;
}

/* ==========================================================================
   CENTER PRODUCT DISPLAY SECTION
   ========================================================================== */
.rm-home-center-product-section {
    position: relative;
    z-index: 1;
    padding: 60px 20px 40px;
    max-width: 1240px;
    margin: 0 auto;
}

.rm-home-center-product-container {
    max-width: 540px;
    margin: 0 auto;
    text-align: center;
}

.rm-center-product-card {
    display: block;
    text-decoration: none;
    color: inherit;
    background: radial-gradient(circle at 50% 35%, #ffffff 0%, #faf6ee 65%, #ede3cf 100%);
    border: 2px solid var(--rm-gold-border);
    border-radius: 28px;
    padding: 44px 28px 36px;
    position: relative;
    box-shadow: 0 20px 50px rgba(10, 56, 24, 0.08);
    transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
    cursor: pointer;
    overflow: hidden;
}

.rm-center-product-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 28px 60px rgba(10, 56, 24, 0.15);
    border-color: var(--rm-gold-primary);
}

.rm-center-discount-badge {
    position: absolute;
    top: 20px;
    left: 20px;
    background: #dc2626;
    color: #ffffff;
    font-size: 0.88rem;
    font-weight: 800;
    padding: 7px 16px;
    border-radius: 9999px;
    text-transform: uppercase;
    box-shadow: 0 6px 16px rgba(220, 38, 38, 0.35);
    letter-spacing: 0.05em;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    z-index: 3;
}

.rm-center-badge-pill {
    position: absolute;
    top: 20px;
    right: 20px;
    background: var(--rm-gold-gradient);
    color: #121316;
    font-size: 0.74rem;
    font-weight: 800;
    padding: 6px 16px;
    border-radius: 9999px;
    letter-spacing: 0.06em;
    z-index: 3;
    box-shadow: 0 4px 12px rgba(201, 147, 27, 0.25);
}

.rm-center-img-holder {
    width: 320px;
    height: 400px;
    margin: 10px auto;
    display: flex;
    align-items: center;
    justify-content: center;
}

.rm-center-product-img {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;
    filter: drop-shadow(0 20px 38px rgba(10, 56, 24, 0.22));
    transition: transform 0.4s ease;
}

.rm-center-product-card:hover .rm-center-product-img {
    transform: scale(1.05);
}

@media (max-width: 600px) {
    .rm-center-img-holder {
        width: 240px;
        height: 300px;
    }
    .rm-center-product-card {
        padding: 30px 18px;
        border-radius: 20px;
    }
}

/* ==========================================================================
   TRUST SECTION: Reviews, Guarantees & Support
   ========================================================================== */
.rm-trust-master-section {
    background: #ffffff;
    padding: 50px 20px;
    border-bottom: 1px solid var(--rm-border);
}

.rm-trust-master-container {
    max-width: 1240px;
    margin: 0 auto;
}

/* ==========================================================================
   REVIEWS MASTER SECTION - ROYAL FOOTER DEEP GREEN THEME
   ========================================================================== */
.rm-reviews-master-section {
    background: var(--rm-dark);
    background: linear-gradient(180deg, #072610 0%, #0a3818 50%, #06220e 100%);
    padding: 75px 20px 80px;
    border-top: 2px solid var(--rm-gold-border);
    border-bottom: 2px solid var(--rm-gold-border);
    position: relative;
    overflow: hidden;
}

/* Subtle luxury gold glow in the center */
.rm-reviews-master-section::before {
    content: '';
    position: absolute;
    top: -80px;
    left: 50%;
    transform: translateX(-50%);
    width: 850px;
    height: 450px;
    background: radial-gradient(circle, rgba(201, 147, 27, 0.12) 0%, transparent 70%);
    pointer-events: none;
}

.rm-reviews-master-container {
    max-width: 1240px;
    margin: 0 auto;
    position: relative;
    z-index: 1;
}

.rm-reviews-block {
    margin-bottom: 0;
    opacity: 0;
    transform: translateY(20px);
    transition: opacity 0.8s cubic-bezier(0.16, 1, 0.3, 1), transform 0.8s cubic-bezier(0.16, 1, 0.3, 1);
}

.rm-reviews-block.is-visible {
    opacity: 1;
    transform: translateY(0);
}

/* Header Area */
.rm-reviews-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    flex-wrap: wrap;
    gap: 20px;
    margin-bottom: 30px;
}

.rm-reviews-header-info {
    max-width: 680px;
}

.rm-reviews-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 0.75rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.12em;
    color: var(--rm-gold-light);
    background: rgba(201, 147, 27, 0.15);
    border: 1px solid rgba(201, 147, 27, 0.35);
    padding: 5px 14px;
    border-radius: 9999px;
    margin-bottom: 12px;
}

.rm-pulse-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: #10b981;
    box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
    animation: rmPulseGlow 2s infinite;
}

@keyframes rmPulseGlow {
    0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); }
    70% { transform: scale(1); box-shadow: 0 0 0 6px rgba(16, 185, 129, 0); }
    100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
}

.rm-reviews-title {
    font-family: var(--rm-font-display);
    font-size: clamp(1.85rem, 3.4vw, 2.45rem);
    font-weight: 700;
    color: #ffffff;
    margin: 0 0 10px;
    line-height: 1.25;
    letter-spacing: -0.01em;
}

.rm-reviews-rating-bar {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}

.rm-reviews-stars {
    color: #f59e0b;
    font-size: 1rem;
    letter-spacing: 2.5px;
}

.rm-reviews-score {
    font-weight: 800;
    color: #ffffff;
    font-size: 0.95rem;
}

.rm-reviews-badge-txt {
    color: rgba(255, 255, 255, 0.72);
    font-size: 0.85rem;
}

/* Header Actions */
.rm-reviews-actions {
    display: flex;
    align-items: center;
    gap: 12px;
}

.rm-btn-write-review {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 11px 22px;
    background: rgba(255, 255, 255, 0.08);
    color: #ffffff;
    border: 1.5px solid var(--rm-gold-primary);
    border-radius: 9999px;
    font-size: 0.85rem;
    font-weight: 700;
    cursor: pointer;
    box-shadow: 0 4px 14px rgba(0, 0, 0, 0.2);
    transition: all 0.25s ease;
}

.rm-btn-write-review i {
    color: var(--rm-gold-light);
    transition: color 0.25s ease;
}

.rm-btn-write-review:hover {
    background: var(--rm-gold-gradient);
    color: #121316;
    border-color: var(--rm-gold-primary);
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(201, 147, 27, 0.35);
}

.rm-btn-write-review:hover i {
    color: #121316;
}

.rm-carousel-nav-btns {
    display: flex;
    align-items: center;
    gap: 8px;
}

.rm-carousel-btn {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.08);
    border: 1.5px solid rgba(201, 147, 27, 0.35);
    color: #ffffff;
    font-size: 0.95rem;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s ease;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
}

.rm-carousel-btn:hover {
    background: var(--rm-gold-primary);
    color: #121316;
    border-color: var(--rm-gold-primary);
    transform: scale(1.06);
}

/* Continuous Scroll Ribbon with Gradient Fade Masks */
.rm-reviews-carousel-wrapper {
    position: relative;
    overflow: hidden;
    padding: 16px 0 20px;
    mask-image: linear-gradient(to right, transparent 0%, black 5%, black 95%, transparent 100%);
    -webkit-mask-image: linear-gradient(to right, transparent 0%, black 5%, black 95%, transparent 100%);
    cursor: grab;
}

.rm-reviews-carousel-wrapper:active {
    cursor: grabbing;
}

.rm-reviews-carousel-track {
    display: flex;
    gap: 22px;
    width: max-content;
    will-change: transform;
    user-select: none;
    padding: 8px 4px;
}

.rm-carousel-slide {
    flex: 0 0 365px;
    width: 365px;
    max-width: 82vw;
}

/* Review Card Styling - Crisp White Cards with Gold Accents */
.rm-review-card {
    position: relative;
    background: #ffffff;
    border: 1.5px solid rgba(201, 147, 27, 0.28);
    border-radius: 20px;
    padding: 26px 24px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    height: 100%;
    min-height: 235px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.28);
    transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1), border-color 0.3s ease, box-shadow 0.35s ease;
    overflow: hidden;
}

.rm-card-watermark {
    position: absolute;
    top: 14px;
    right: 18px;
    font-size: 2.8rem;
    color: rgba(201, 147, 27, 0.08);
    pointer-events: none;
    line-height: 1;
}

.rm-review-card:hover {
    transform: translateY(-6px);
    border-color: var(--rm-gold-primary);
    box-shadow: 0 20px 45px rgba(201, 147, 27, 0.25);
}

.rm-review-card-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 14px;
    position: relative;
    z-index: 1;
}

.rm-review-card-stars {
    color: #eab308;
    font-size: 0.88rem;
    letter-spacing: 2px;
}

.rm-review-card-date {
    font-size: 0.74rem;
    color: #94a3b8;
    font-weight: 500;
}

.rm-review-card-text {
    font-size: 0.925rem;
    color: #334155;
    line-height: 1.65;
    margin: 0 0 18px;
    font-style: italic;
    flex: 1;
    position: relative;
    z-index: 1;
}

.rm-review-card-author {
    display: flex;
    align-items: center;
    gap: 12px;
    border-top: 1px solid #f1ece4;
    padding-top: 14px;
    position: relative;
    z-index: 1;
}

.rm-review-card-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: linear-gradient(135deg, #dfb15b 0%, #c9931b 100%);
    color: #121316;
    font-weight: 800;
    font-size: 0.95rem;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    box-shadow: 0 2px 8px rgba(201, 147, 27, 0.2);
}

.rm-review-author-meta {
    min-width: 0;
}

.rm-review-card-name {
    font-size: 0.88rem;
    font-weight: 700;
    color: var(--rm-dark);
    margin-bottom: 2px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.rm-review-card-verified {
    font-size: 0.72rem;
    color: #15803d;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 4px;
}

.rm-review-card-verified i {
    color: #10b981;
    font-size: 0.75rem;
}

/* Hint footer */
.rm-reviews-scroll-hint {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    margin-top: 18px;
    font-size: 0.78rem;
    color: rgba(255, 255, 255, 0.7);
    text-align: center;
}

.rm-reviews-scroll-hint i {
    color: var(--rm-gold-light);
    font-size: 0.75rem;
}

@media (max-width: 640px) {
    .rm-reviews-master-section {
        padding: 45px 14px 50px;
    }
    .rm-carousel-slide {
        flex: 0 0 290px;
        width: 290px;
        max-width: calc(100vw - 28px);
    }
    .rm-review-card {
        padding: 20px 16px;
    }
    .rm-reviews-actions {
        width: 100%;
        justify-content: space-between;
    }
    .rm-btn-write-review {
        flex: 1;
        justify-content: center;
    }
}

@media (max-width: 380px) {
    .rm-reviews-master-section {
        padding: 35px 10px 40px;
    }
    .rm-reviews-title {
        font-size: 1.35rem;
    }
    .rm-carousel-slide {
        flex: 0 0 calc(100vw - 24px);
        width: calc(100vw - 24px);
        max-width: 260px;
    }
    .rm-review-card {
        padding: 16px 14px;
    }
    .rm-reviews-rating-bar {
        font-size: 0.75rem;
        gap: 6px;
    }
    .rm-reviews-score {
        font-size: 0.82rem;
    }
    .rm-btn-write-review {
        padding: 8px 12px;
        font-size: 0.78rem;
    }
}

/* Micro screens (234px - 280px) */
@media (max-width: 280px) {
    .rm-reviews-master-section {
        padding: 26px 6px 30px;
    }
    .rm-reviews-title {
        font-size: 1.15rem;
    }
    .rm-reviews-eyebrow {
        font-size: 0.65rem;
    }
    .rm-carousel-slide {
        flex: 0 0 calc(100vw - 16px);
        width: calc(100vw - 16px);
        max-width: 215px;
    }
    .rm-review-card {
        padding: 12px 10px;
    }
    .rm-review-card-avatar {
        width: 32px;
        height: 32px;
        font-size: 0.8rem;
    }
    .rm-review-card-name {
        font-size: 0.78rem;
    }
    .rm-review-card-verified {
        font-size: 0.64rem;
    }
    .rm-review-card-text {
        font-size: 0.78rem;
        line-height: 1.45;
    }
}

/* Guarantees 4-Grid */
.rm-trust-guarantees-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
    margin-bottom: 0;
}

.rm-guarantee-box {
    background: #fcfaf7;
    border: 1.5px solid var(--rm-border);
    border-radius: 16px;
    padding: 24px 20px;
    text-align: center;
    transition: transform 0.2s ease, border-color 0.2s ease;
}

.rm-guarantee-box:hover {
    transform: translateY(-3px);
    border-color: var(--rm-gold-border);
}

.rm-guarantee-icon {
    width: 52px;
    height: 52px;
    border-radius: 50%;
    background: var(--rm-gold-subtle);
    color: var(--rm-gold-dark);
    font-size: 1.35rem;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 14px;
}

.rm-guarantee-title {
    font-size: 1rem;
    font-weight: 700;
    color: var(--rm-dark);
    margin: 0 0 8px 0;
}

.rm-guarantee-desc {
    font-size: 0.8rem;
    color: #64748b;
    margin: 0;
    line-height: 1.45;
}

/* Contact / Support Card */
.rm-contact-support-card {
    background: linear-gradient(135deg, #0f291e 0%, #1b4332 100%);
    border-radius: 24px;
    padding: 40px 36px;
    color: #ffffff;
    display: grid;
    grid-template-columns: 1.4fr 1fr;
    gap: 32px;
    align-items: center;
    box-shadow: 0 16px 40px rgba(15, 41, 30, 0.2);
}

.rm-support-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(197, 160, 89, 0.2);
    color: var(--rm-gold-light);
    border: 1px solid rgba(197, 160, 89, 0.35);
    padding: 4px 14px;
    border-radius: 9999px;
    font-size: 0.78rem;
    font-weight: 700;
    margin-bottom: 12px;
}

.rm-support-title {
    font-family: var(--rm-font-display);
    font-size: 1.85rem;
    font-weight: 700;
    color: #ffffff;
    margin: 0 0 10px 0;
}

.rm-support-desc {
    font-size: 0.92rem;
    color: #d1d5db;
    line-height: 1.6;
    margin: 0 0 20px 0;
}

.rm-support-contact-info {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.rm-info-item {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 0.86rem;
    color: #e5e7eb;
}

.rm-info-item i {
    width: 20px;
    text-align: center;
    flex-shrink: 0;
}

.rm-support-right {
    text-align: center;
    background: rgba(255, 255, 255, 0.06);
    border: 1px solid rgba(255, 255, 255, 0.12);
    border-radius: 18px;
    padding: 30px 24px;
}

.rm-btn-wa-live {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    width: 100%;
    padding: 16px 24px;
    background: #25d366;
    color: #ffffff;
    font-size: 1rem;
    font-weight: 700;
    border-radius: 9999px;
    text-decoration: none;
    box-shadow: 0 6px 20px rgba(37, 211, 102, 0.4);
    transition: transform 0.2s ease, filter 0.2s ease;
}

.rm-btn-wa-live:hover {
    transform: translateY(-2px);
    filter: brightness(1.05);
}

.rm-btn-wa-live i {
    font-size: 1.35rem;
}

.rm-support-response-time {
    display: block;
    font-size: 0.78rem;
    color: #9ca3af;
    margin-top: 12px;
}

/* Responsive Media Queries */
@media (max-width: 1024px) {
    .rm-benefits-grid,
    .rm-trust-guarantees-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    .rm-details-grid-layout {
        grid-template-columns: 1fr;
    }
    .rm-details-left-visual {
        position: static;
    }
    .rm-contact-support-card {
        grid-template-columns: 1fr;
    }
    .rm-carousel-slide {
        flex: 0 0 calc((100% - 22px) / 2);
    }
}

@media (max-width: 640px) {
    .rm-hero-bottle-wrap {
        height: 320px;
    }
    .rm-benefits-grid,
    .rm-trust-guarantees-grid {
        grid-template-columns: 1fr;
    }
    .rm-contact-support-card {
        padding: 26px 20px;
    }
}

@media (max-width: 480px) {
    .rm-hero-bottle-wrap {
        height: 260px;
    }
    .rm-guarantee-box {
        padding: 16px 12px;
    }
}

/* Micro screens (234px - 280px) */
@media (max-width: 280px) {
    .rm-hero-bottle-wrap {
        height: 200px;
    }
    .rm-guarantee-box {
        padding: 12px 8px;
    }
    .rm-guarantee-icon {
        width: 40px;
        height: 40px;
        font-size: 1.1rem;
        margin-bottom: 8px;
    }
    .rm-guarantee-title {
        font-size: 0.88rem;
    }
    .rm-guarantee-desc {
        font-size: 0.72rem;
    }
}

/* ==========================================================================
   NEW: HERO FLOATING HERBS + GOLDEN PARTICLES + BOTTLE GLOW
   ========================================================================== */
.rm-hero-fx-host {
    position: relative;
    overflow: hidden;
}

.rm-hero-container {
    position: relative;
    z-index: 2;
}

.rm-hero-fx {
    position: absolute;
    inset: 0;
    z-index: 1;
    pointer-events: none;
    overflow: hidden;
}

.rm-fx-leaf {
    position: absolute;
    top: 100%;
    color: rgba(21, 101, 52, 0.16);
    opacity: 0;
    will-change: transform, opacity;
    animation: rmLeafRise var(--rm-dur, 22s) linear var(--rm-delay, 0s) infinite;
}

.rm-fx-leaf.is-gold {
    color: rgba(201, 147, 27, 0.22);
}

.rm-fx-dot {
    position: absolute;
    top: 100%;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(223, 177, 91, 0.95) 0%, rgba(201, 147, 27, 0.45) 55%, transparent 100%);
    opacity: 0;
    will-change: transform, opacity;
    animation: rmDustRise var(--rm-dur, 16s) ease-in-out var(--rm-delay, 0s) infinite;
}

@keyframes rmLeafRise {
    0%   { transform: translate3d(0, 0, 0) rotate(0deg); opacity: 0; }
    10%  { opacity: 1; }
    50%  { transform: translate3d(var(--rm-drift, 40px), -55vh, 0) rotate(calc(var(--rm-spin, 120deg) * 0.5)); }
    90%  { opacity: 1; }
    100% { transform: translate3d(calc(var(--rm-drift, 40px) * -0.6), -115vh, 0) rotate(var(--rm-spin, 120deg)); opacity: 0; }
}

@keyframes rmDustRise {
    0%   { transform: translate3d(0, 0, 0) scale(0.6); opacity: 0; }
    15%  { opacity: 0.9; }
    50%  { transform: translate3d(var(--rm-drift, 20px), -50vh, 0) scale(1); opacity: 0.55; }
    85%  { opacity: 0.85; }
    100% { transform: translate3d(calc(var(--rm-drift, 20px) * -1), -105vh, 0) scale(0.7); opacity: 0; }
}

.rm-hero-bottle-wrap {
    position: relative;
}

.rm-bottle-glow {
    position: absolute;
    left: 50%;
    top: 50%;
    width: 82%;
    aspect-ratio: 1 / 1;
    margin-left: -41%;
    margin-top: -41%;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(223, 177, 91, 0.55) 0%, rgba(201, 147, 27, 0.22) 45%, transparent 72%);
    filter: blur(6px);
    z-index: 0;
    pointer-events: none;
    animation: rmGlowBreathe 4.8s ease-in-out infinite;
}

.rm-hero-bottle-wrap .rm-hero-bottle-img {
    position: relative;
    z-index: 1;
}

@keyframes rmGlowBreathe {
    0%, 100% { transform: scale(0.92); opacity: 0.65; }
    50%      { transform: scale(1.08); opacity: 1; }
}

@media (prefers-reduced-motion: reduce) {
    .rm-fx-leaf,
    .rm-fx-dot,
    .rm-bottle-glow {
        animation: none !important;
    }
    .rm-fx-leaf,
    .rm-fx-dot {
        display: none;
    }
}

/* ==========================================================================
   NEW: STICKY MOBILE ORDER BAR
   ========================================================================== */
.rm-sticky-bar {
    display: none;
}

@media (max-width: 768px) {
    .rm-sticky-bar {
        display: flex;
        align-items: center;
        gap: 10px;
        position: fixed;
        left: 0;
        right: 0;
        bottom: 0;
        z-index: 900;
        padding: 10px 14px calc(10px + env(safe-area-inset-bottom, 0px));
        background: linear-gradient(180deg, #0a3818 0%, #06220e 100%);
        border-top: 1.5px solid var(--rm-gold-border);
        box-shadow: 0 -8px 26px rgba(0, 0, 0, 0.25);
        transform: translateY(115%);
        transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .rm-sticky-bar.is-visible {
        transform: translateY(0);
    }

    body:has(.rm-modal-backdrop.active) .rm-sticky-bar {
        display: none;
    }

    body.rm-has-sticky-bar {
        padding-bottom: 84px;
    }

    /* Prevent duplicate floating WhatsApp icon from covering the sticky Order button on mobile */
    body.rm-has-sticky-bar .rm-floating-wa,
    .rm-sticky-bar.is-visible ~ * .rm-floating-wa,
    body:has(.rm-sticky-bar.is-visible) .rm-floating-wa {
        display: none !important;
        opacity: 0 !important;
        visibility: hidden !important;
        pointer-events: none !important;
    }

    /* Ensure footer bottom bar has plenty of breathing room above sticky bar */
    body.rm-has-sticky-bar .rm-footer,
    body.rm-has-sticky-bar .rm-footer-bottom {
        padding-bottom: 84px !important;
    }
}

.rm-sticky-bar-price {
    display: flex;
    flex-direction: column;
    line-height: 1.15;
    min-width: 0;
    flex: 1;
}

.rm-sticky-bar-label {
    font-size: 0.66rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    color: rgba(255, 255, 255, 0.7);
}

.rm-sticky-bar-price strong {
    font-family: 'Cinzel', serif;
    font-size: 1.15rem;
    font-weight: 800;
    color: #ffffff;
}

.rm-sticky-bar-wa {
    width: 46px;
    height: 46px;
    border-radius: 50%;
    background: #25d366;
    color: #ffffff;
    font-size: 1.5rem;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    text-decoration: none;
    box-shadow: 0 4px 14px rgba(37, 211, 102, 0.4);
}

.rm-sticky-bar-order {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    height: 46px;
    padding: 0 22px;
    border-radius: 9999px;
    background: var(--rm-gold-gradient);
    color: #121316;
    font-size: 0.92rem;
    font-weight: 800;
    text-decoration: none;
    box-shadow: 0 4px 14px rgba(201, 147, 27, 0.35);
    flex-shrink: 0;
}

/* ==========================================================================
   NEW: CINEMATIC HERO V2 (dark royal green, gold light rays, orbiting herbs,
   oil drop, shimmer title, 3D tilt). Overrides the earlier light hero look.
   ========================================================================== */
.rm-hero-v2 {
    background:
        radial-gradient(ellipse at 74% 48%, rgba(201, 147, 27, 0.22) 0%, transparent 55%),
        linear-gradient(135deg, #041a0b 0%, #0a3818 52%, #06220e 100%) !important;
    border-bottom: 2px solid var(--rm-gold-border);
    isolation: isolate;
}

.rm-hero-bg-video {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    z-index: 0;
}

.rm-hero-video-shade {
    position: absolute;
    inset: 0;
    z-index: 0;
    background: linear-gradient(90deg, rgba(4, 26, 11, 0.9) 0%, rgba(4, 26, 11, 0.55) 55%, rgba(4, 26, 11, 0.78) 100%);
}

.rm-hero-rays {
    position: absolute;
    inset: -35%;
    z-index: 0;
    pointer-events: none;
    background: conic-gradient(from 0deg at 50% 50%,
        transparent 0%, rgba(223, 177, 91, 0.11) 3%, transparent 7%,
        transparent 25%, rgba(223, 177, 91, 0.08) 28%, transparent 33%,
        transparent 55%, rgba(223, 177, 91, 0.10) 58%, transparent 63%,
        transparent 80%, rgba(223, 177, 91, 0.07) 83%, transparent 88%);
    animation: rmRays 46s linear infinite;
}

@keyframes rmRays {
    to { transform: rotate(360deg); }
}

/* Light text on the dark hero */
.rm-hero-v2 .rm-hero-title-main,
.rm-hero-title-main {
    color: #ffffff !important;
    -webkit-text-fill-color: #ffffff !important;
    background: none !important;
    font-weight: 800 !important;
    letter-spacing: 0.03em !important;
    text-shadow: 0 4px 24px rgba(0, 0, 0, 0.85), 0 2px 8px rgba(0, 0, 0, 0.9) !important;
    display: inline-block !important;
}

.rm-hero-brand-gold,
.rm-hero-v2 .rm-hero-brand-gold {
    color: #ffd977 !important;
    -webkit-text-fill-color: #ffd977 !important;
    background: linear-gradient(135deg, #fff3c4 0%, #ffd977 40%, #e5b842 70%, #d49a24 100%) !important;
    -webkit-background-clip: text !important;
    background-clip: text !important;
    -webkit-text-fill-color: transparent !important;
    text-shadow: 0 0 30px rgba(229, 184, 66, 0.5) !important;
    display: inline-block !important;
}

.rm-hero-v2 .rm-hero-title-gold,
.rm-hero-title-gold {
    background: linear-gradient(100deg, #c9931b 0%, #f6d27a 25%, #fff3c4 50%, #f6d27a 75%, #c9931b 100%);
    background-size: 220% 100%;
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
    color: transparent !important;
    animation: rmShimmer 5s linear infinite;
    display: inline-block !important;
}

@keyframes rmShimmer {
    0%   { background-position: 220% 0; }
    100% { background-position: -220% 0; }
}

.rm-hero-v2 .rm-hero-subtitle {
    color: rgba(255, 255, 255, 0.84) !important;
}

.rm-hero-v2 .rm-hero-subtitle strong {
    color: #f6d27a !important;
}

.rm-hero-v2 .rm-hero-badge {
    background: rgba(255, 255, 255, 0.08) !important;
    border: 1px solid rgba(223, 177, 91, 0.45) !important;
    color: #ffffff !important;
    backdrop-filter: blur(6px);
    -webkit-backdrop-filter: blur(6px);
}

.rm-hero-v2 .rm-hero-badge span {
    color: #ffffff !important;
}

.rm-hero-v2 .rm-hero-rating-score,
.rm-hero-v2 .rm-hero-proof-text {
    color: rgba(255, 255, 255, 0.82) !important;
}

.rm-hero-v2 .rm-hero-proof-text strong {
    color: #f6d27a !important;
}

.rm-hero-v2 .rm-hero-divider {
    color: rgba(255, 255, 255, 0.35);
}

.rm-hero-v2 .rm-hero-cta-wa {
    background: rgba(255, 255, 255, 0.1) !important;
    color: #ffffff !important;
    border: 1.5px solid rgba(255, 255, 255, 0.35) !important;
    backdrop-filter: blur(6px);
    -webkit-backdrop-filter: blur(6px);
}

.rm-hero-v2 .rm-hero-cta-order {
    animation: rmCtaPulse 2.8s ease-in-out infinite;
}

@keyframes rmCtaPulse {
    0%, 100% { box-shadow: 0 6px 20px rgba(201, 147, 27, 0.35); }
    50%      { box-shadow: 0 6px 34px rgba(223, 177, 91, 0.75); }
}

/* Herbs and dust glow brighter on the dark background */
.rm-hero-v2 .rm-fx-leaf {
    color: rgba(120, 210, 150, 0.2);
}

.rm-hero-v2 .rm-fx-leaf.is-gold {
    color: rgba(246, 210, 122, 0.32);
}

/* Entrance sequence */
.rm-hero-v2 .rm-hero-content > * {
    animation: rmRiseIn 0.9s cubic-bezier(0.16, 1, 0.3, 1) both;
}
.rm-hero-v2 .rm-hero-content > *:nth-child(1) { animation-delay: 0.05s; }
.rm-hero-v2 .rm-hero-content > *:nth-child(2) { animation-delay: 0.15s; }
.rm-hero-v2 .rm-hero-content > *:nth-child(3) { animation-delay: 0.28s; }
.rm-hero-v2 .rm-hero-content > *:nth-child(4) { animation-delay: 0.4s; }
.rm-hero-v2 .rm-hero-content > *:nth-child(5) { animation-delay: 0.52s; }
.rm-hero-v2 .rm-hero-content > *:nth-child(6) { animation-delay: 0.64s; }

.rm-hero-v2 .rm-hero-visual {
    animation: rmZoomIn 1.2s 0.2s cubic-bezier(0.16, 1, 0.3, 1) both;
}

@keyframes rmRiseIn {
    from { opacity: 0; transform: translateY(28px); }
    to   { opacity: 1; transform: translateY(0); }
}

@keyframes rmZoomIn {
    from { opacity: 0; transform: scale(0.88); }
    to   { opacity: 1; transform: scale(1); }
}

/* Glass bottle stage with 3D tilt + light sweep */
.rm-hero-v2 .rm-hero-bottle-stage {
    background:
        radial-gradient(circle at 50% 50%, rgba(223, 177, 91, 0.2) 0%, rgba(255, 255, 255, 0.04) 62%, rgba(255, 255, 255, 0.02) 100%) !important;
    border: 1.5px solid rgba(223, 177, 91, 0.5) !important;
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    box-shadow: 0 30px 70px rgba(0, 0, 0, 0.45), inset 0 0 40px rgba(223, 177, 91, 0.08) !important;
    transform: perspective(1100px) rotateX(var(--rm-rx, 0deg)) rotateY(var(--rm-ry, 0deg));
    transition: transform 0.18s ease-out;
    will-change: transform;
}

.rm-hero-v2 .rm-hero-bottle-stage::after {
    content: '';
    position: absolute;
    inset: 0;
    border-radius: 28px;
    background: linear-gradient(115deg, transparent 38%, rgba(255, 255, 255, 0.2) 50%, transparent 62%);
    transform: translateX(-130%);
    animation: rmShine 7s ease-in-out 1.5s infinite;
    pointer-events: none;
    z-index: 4;
    clip-path: inset(0 round 28px);
}

@keyframes rmShine {
    0%, 55% { transform: translateX(-130%); }
    100%    { transform: translateX(130%); }
}

.rm-hero-v2 .rm-hero-bottle-img {
    filter: drop-shadow(0 24px 40px rgba(0, 0, 0, 0.55)) drop-shadow(0 0 28px rgba(223, 177, 91, 0.25));
}

/* Spinning gold ring behind the bottle */
.rm-gold-ring {
    position: absolute;
    left: 50%;
    top: 50%;
    width: min(78%, 360px);
    aspect-ratio: 1 / 1;
    margin-left: calc(min(78%, 360px) / -2);
    transform: translateY(-50%);
    border-radius: 50%;
    pointer-events: none;
    z-index: 0;
    background: conic-gradient(from 0deg, transparent 0deg, rgba(223, 177, 91, 0.9) 70deg, transparent 140deg, transparent 200deg, rgba(223, 177, 91, 0.55) 260deg, transparent 330deg);
    -webkit-mask: radial-gradient(farthest-side, transparent calc(100% - 3px), #000 calc(100% - 2px));
    mask: radial-gradient(farthest-side, transparent calc(100% - 3px), #000 calc(100% - 2px));
    animation: rmRingSpin 9s linear infinite;
}

@keyframes rmRingSpin {
    to { transform: translateY(-50%) rotate(360deg); }
}

/* Orbiting herb chips */
.rm-orbit {
    position: absolute;
    left: 50%;
    top: 50%;
    width: min(94%, 430px);
    aspect-ratio: 1 / 1;
    margin-left: calc(min(94%, 430px) / -2);
    margin-top: calc(min(94%, 430px) / -2);
    z-index: 2;
    pointer-events: none;
    animation: rmOrbitSpin 38s linear infinite;
}

.rm-orbit-arm {
    position: absolute;
    inset: 0;
    transform: rotate(calc(var(--i) * 72deg));
}

.rm-orbit-chip {
    position: absolute;
    top: 0;
    left: 50%;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    white-space: nowrap;
    padding: 6px 14px;
    border-radius: 9999px;
    font-size: 0.74rem;
    font-weight: 700;
    color: #ffffff;
    background: rgba(6, 34, 14, 0.78);
    border: 1px solid rgba(223, 177, 91, 0.7);
    box-shadow: 0 6px 18px rgba(0, 0, 0, 0.35);
    transform: translate(-50%, -50%) rotate(calc(var(--i) * -72deg));
    animation: rmChipCounter 38s linear infinite;
}

.rm-orbit-chip i {
    color: #f6d27a;
}

@keyframes rmOrbitSpin {
    to { transform: rotate(360deg); }
}

@keyframes rmChipCounter {
    from { transform: translate(-50%, -50%) rotate(calc(var(--i) * -72deg)); }
    to   { transform: translate(-50%, -50%) rotate(calc(var(--i) * -72deg - 360deg)); }
}

/* Oil drop + ripple */
.rm-hero-bottle-wrap {
    --rm-drop: 140px;
}

.rm-oil-drop {
    position: absolute;
    left: 50%;
    top: 2%;
    width: 15px;
    height: 15px;
    margin-left: -7px;
    background: linear-gradient(135deg, #fff3c4 0%, #e0a92e 55%, #b27a10 100%);
    border-radius: 0 50% 50% 50%;
    box-shadow: 0 0 14px rgba(246, 210, 122, 0.8);
    opacity: 0;
    z-index: 3;
    pointer-events: none;
    transform: translateY(-12px) rotate(45deg) scale(0.4);
    animation: rmOilDrop 5.5s ease-in infinite;
}

@keyframes rmOilDrop {
    0%   { opacity: 0; transform: translateY(-12px) rotate(45deg) scale(0.4); }
    8%   { opacity: 1; transform: translateY(0) rotate(45deg) scale(1); }
    36%  { opacity: 1; transform: translateY(var(--rm-drop)) rotate(45deg) scale(1); }
    38%, 100% { opacity: 0; transform: translateY(var(--rm-drop)) rotate(45deg) scale(0.5); }
}

.rm-oil-ripple {
    position: absolute;
    left: 50%;
    top: calc(2% + var(--rm-drop) + 12px);
    width: 90px;
    height: 24px;
    margin-left: -45px;
    border: 2px solid rgba(246, 210, 122, 0.85);
    border-radius: 50%;
    opacity: 0;
    z-index: 3;
    pointer-events: none;
    animation: rmOilRipple 5.5s ease-out infinite;
}

@keyframes rmOilRipple {
    0%, 35% { opacity: 0; transform: scale(0.2); }
    37%     { opacity: 0.95; transform: scale(0.35); }
    70%     { opacity: 0; transform: scale(1.7); }
    100%    { opacity: 0; transform: scale(1.7); }
}

@media (max-width: 640px) {
    .rm-hero-bottle-wrap { --rm-drop: 105px; }
    .rm-orbit-chip { font-size: 0.64rem; padding: 4px 10px; }
}

@media (max-width: 480px) {
    .rm-hero-bottle-wrap { --rm-drop: 80px; }
}

@media (prefers-reduced-motion: reduce) {
    .rm-hero-rays,
    .rm-gold-ring,
    .rm-orbit,
    .rm-orbit-chip,
    .rm-oil-drop,
    .rm-oil-ripple,
    .rm-hero-v2 .rm-hero-title-gold,
    .rm-hero-v2 .rm-hero-cta-order,
    .rm-hero-v2 .rm-hero-bottle-stage::after,
    .rm-hero-v2 .rm-hero-content > *,
    .rm-hero-v2 .rm-hero-visual {
        animation: none !important;
    }
    .rm-oil-drop,
    .rm-oil-ripple {
        display: none;
    }
}

/* ==========================================================================
   NEW: SHARED CINEMATIC EFFECTS (rays, floating herbs, ticker, reveal)
   ========================================================================== */
.rm-pg-rays {
    position: absolute;
    inset: -60%;
    z-index: 0;
    pointer-events: none;
    background: conic-gradient(from 0deg at 50% 50%,
        transparent 0%, rgba(223, 177, 91, 0.12) 3%, transparent 7%,
        transparent 25%, rgba(223, 177, 91, 0.09) 28%, transparent 33%,
        transparent 55%, rgba(223, 177, 91, 0.11) 58%, transparent 63%,
        transparent 80%, rgba(223, 177, 91, 0.08) 83%, transparent 88%);
    animation: rmPgRays 50s linear infinite;
}

@keyframes rmPgRays {
    to { transform: rotate(360deg); }
}

.rm-pg-fx {
    position: absolute;
    inset: 0;
    z-index: 1;
    pointer-events: none;
    overflow: hidden;
}

.rm-pg-leaf {
    position: absolute;
    top: 100%;
    color: rgba(120, 210, 150, 0.2);
    opacity: 0;
    will-change: transform, opacity;
    animation: rmPgLeaf var(--rm-dur, 22s) linear var(--rm-delay, 0s) infinite;
}

.rm-pg-leaf.is-gold {
    color: rgba(246, 210, 122, 0.32);
}

.rm-pg-dot {
    position: absolute;
    top: 100%;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(246, 210, 122, 0.95) 0%, rgba(201, 147, 27, 0.4) 55%, transparent 100%);
    opacity: 0;
    will-change: transform, opacity;
    animation: rmPgDust var(--rm-dur, 16s) ease-in-out var(--rm-delay, 0s) infinite;
}

@keyframes rmPgLeaf {
    0%   { transform: translate3d(0, 0, 0) rotate(0deg); opacity: 0; }
    10%  { opacity: 1; }
    90%  { opacity: 1; }
    100% { transform: translate3d(var(--rm-drift, 40px), -520px, 0) rotate(var(--rm-spin, 120deg)); opacity: 0; }
}

@keyframes rmPgDust {
    0%   { transform: translate3d(0, 0, 0) scale(0.6); opacity: 0; }
    15%  { opacity: 0.9; }
    85%  { opacity: 0.8; }
    100% { transform: translate3d(var(--rm-drift, 20px), -500px, 0) scale(0.7); opacity: 0; }
}

@keyframes rmPgShimmer {
    0%   { background-position: 220% 0; }
    100% { background-position: -220% 0; }
}

@keyframes rmPgRise {
    from { opacity: 0; transform: translateY(26px); }
    to   { opacity: 1; transform: translateY(0); }
}

@keyframes rmPgCta {
    0%, 100% { box-shadow: 0 6px 20px rgba(201, 147, 27, 0.35); }
    50%      { box-shadow: 0 6px 34px rgba(223, 177, 91, 0.75); }
}

/* Scroll reveal: hidden state is added by JS, so content shows without JS.
   Uses an animation (not a transition) so hover effects on the same element keep working. */
.rm-pg-pre {
    opacity: 0;
}

.rm-pg-in {
    animation: rmPgRise 0.8s cubic-bezier(0.16, 1, 0.3, 1) backwards;
}

/* Benefits ticker strip */
.rm-pg-ticker {
    background: linear-gradient(90deg, #072610 0%, #0a3818 50%, #072610 100%);
    border-top: 1px solid rgba(223, 177, 91, 0.35);
    border-bottom: 1px solid rgba(223, 177, 91, 0.35);
    overflow: hidden;
    padding: 12px 0;
}

.rm-pg-ticker-track {
    display: flex;
    align-items: center;
    gap: 26px;
    width: max-content;
    animation: rmPgTicker 38s linear infinite;
}

.rm-pg-ticker:hover .rm-pg-ticker-track {
    animation-play-state: paused;
}

.rm-pg-ticker-item {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    white-space: nowrap;
    font-size: 0.82rem;
    font-weight: 700;
    letter-spacing: 0.04em;
    color: #ffffff;
}

.rm-pg-ticker-item i {
    color: #f6d27a;
}

.rm-pg-ticker-sep {
    color: rgba(223, 177, 91, 0.7);
    font-size: 0.8rem;
}

@keyframes rmPgTicker {
    to { transform: translateX(-50%); }
}

@media (prefers-reduced-motion: reduce) {
    .rm-pg-rays,
    .rm-pg-leaf,
    .rm-pg-dot,
    .rm-pg-ticker-track,
    .rm-pg-in {
        animation: none !important;
    }
    .rm-pg-leaf,
    .rm-pg-dot {
        display: none;
    }
    .rm-pg-pre {
        opacity: 1;
    }
}

/* ==========================================================================
   NEW: SHARED SECTION STYLES (why cards, how-to steps, stats, herbs, FAQ, CTA)
   ========================================================================== */
.rm-sx-sec {
    position: relative;
    padding: clamp(50px, 7vw, 90px) 20px;
}

.rm-sx-sec.is-cream { background: #faf8f5; }
.rm-sx-sec.is-white { background: #ffffff; border-top: 1px solid var(--rm-border); }

.rm-sx-sec.is-dark {
    overflow: hidden;
    isolation: isolate;
    background:
        radial-gradient(ellipse at 50% 0%, rgba(201, 147, 27, 0.22) 0%, transparent 60%),
        linear-gradient(135deg, #041a0b 0%, #0a3818 52%, #06220e 100%);
}

.rm-sx-wrap {
    position: relative;
    z-index: 2;
    max-width: 1180px;
    margin: 0 auto;
}

.rm-sx-head {
    text-align: center;
    margin-bottom: 46px;
}

.rm-sx-eyebrow {
    display: inline-block;
    font-size: 0.8125rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.12em;
    color: var(--rm-gold-dark, #9e7a33);
}

.rm-sx-h2 {
    font-family: var(--rm-font-display, Georgia, serif);
    font-size: clamp(1.7rem, 3.6vw, 2.4rem);
    font-weight: 700;
    line-height: 1.25;
    color: var(--rm-dark, #121316);
    margin: 8px 0 0;
}

.is-dark .rm-sx-eyebrow { color: #f6d27a; }
.is-dark .rm-sx-h2 { color: #ffffff; }

.rm-sx-sub {
    max-width: 600px;
    margin: 12px auto 0;
    color: #64748b;
    font-size: 0.95rem;
    line-height: 1.7;
}

.is-dark .rm-sx-sub { color: rgba(255, 255, 255, 0.78); }

/* Feature cards */
.rm-sx-grid4 {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 22px;
}

.rm-sx-card {
    position: relative;
    overflow: hidden;
    background: #ffffff;
    border: 1.5px solid #ebd9b8;
    border-radius: 20px;
    padding: 30px 24px 26px;
    text-align: center;
    transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.35s ease, border-color 0.3s ease;
}

.rm-sx-card::before {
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

.rm-sx-card:hover {
    transform: translateY(-8px);
    border-color: var(--rm-gold-primary, #c9931b);
    box-shadow: 0 22px 46px rgba(201, 147, 27, 0.2);
}

.rm-sx-card:hover::before { transform: scaleX(1); }

.rm-sx-icon {
    width: 62px;
    height: 62px;
    border-radius: 50%;
    margin: 0 auto 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: var(--rm-gold-dark, #9e7a33);
    background: var(--rm-gold-subtle, #faf3e0);
    border: 2px solid var(--rm-gold-primary, #c9931b);
    transition: background 0.3s ease, color 0.3s ease, transform 0.3s ease;
}

.rm-sx-card:hover .rm-sx-icon {
    background: var(--rm-gold-gradient, linear-gradient(135deg, #dfb15b 0%, #c9931b 100%));
    color: #121316;
    transform: scale(1.08) rotate(-4deg);
}

.rm-sx-card h4 {
    font-size: 1.05rem;
    font-weight: 700;
    color: var(--rm-dark, #121316);
    margin: 0 0 8px;
}

.rm-sx-card p {
    font-size: 0.86rem;
    line-height: 1.65;
    color: #64748b;
    margin: 0;
}

/* How-to steps */
.rm-sx-steps {
    position: relative;
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 22px;
}

.rm-sx-steps::before {
    content: '';
    position: absolute;
    top: 33px;
    left: 12%;
    right: 12%;
    height: 3px;
    background: repeating-linear-gradient(90deg, rgba(201, 147, 27, 0.55) 0 10px, transparent 10px 20px);
}

.rm-sx-step {
    position: relative;
    text-align: center;
    padding: 0 8px;
}

.rm-sx-step-num {
    position: relative;
    width: 68px;
    height: 68px;
    border-radius: 50%;
    margin: 0 auto 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #0a3818 0%, #06220e 100%);
    border: 3px solid var(--rm-gold-primary, #c9931b);
    color: #f6d27a;
    font-family: var(--rm-font-display, Georgia, serif);
    font-size: 1.5rem;
    font-weight: 800;
    box-shadow: 0 10px 26px rgba(6, 34, 14, 0.25);
}

.rm-sx-step-num::after {
    content: '';
    position: absolute;
    inset: -3px;
    border-radius: 50%;
    border: 2px solid rgba(201, 147, 27, 0.55);
    animation: rmSxPulse 2.8s ease-out infinite;
}

@keyframes rmSxPulse {
    0%   { transform: scale(1); opacity: 0.9; }
    100% { transform: scale(1.5); opacity: 0; }
}

.rm-sx-step h4 {
    font-size: 1.02rem;
    font-weight: 700;
    color: var(--rm-dark, #121316);
    margin: 0 0 6px;
}

.rm-sx-step p {
    font-size: 0.84rem;
    color: #64748b;
    line-height: 1.6;
    margin: 0;
}

/* Stats band */
.rm-sx-stats {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 24px;
    text-align: center;
}

.rm-sx-stat {
    padding: 8px 10px;
    border-right: 1px solid rgba(223, 177, 91, 0.25);
}

.rm-sx-stat:last-child { border-right: none; }

.rm-sx-stat-num {
    font-family: var(--rm-font-display, Georgia, serif);
    font-size: clamp(2.2rem, 5vw, 3.2rem);
    font-weight: 800;
    line-height: 1.1;
    background: linear-gradient(100deg, #c9931b 0%, #f6d27a 40%, #fff3c4 50%, #f6d27a 60%, #c9931b 100%);
    background-size: 220% 100%;
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
    animation: rmPgShimmer 6s linear infinite;
}

.rm-sx-stat-label {
    margin-top: 6px;
    font-size: 0.8rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.1em;
    color: rgba(255, 255, 255, 0.8);
}

/* Herb chips */
.rm-sx-herbs {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 12px;
}

.rm-sx-herb {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    padding: 10px 20px;
    border-radius: 9999px;
    background: #ffffff;
    border: 1.5px solid #ebd9b8;
    color: var(--rm-dark, #121316);
    font-size: 0.9rem;
    font-weight: 700;
    box-shadow: 0 6px 16px rgba(0, 0, 0, 0.04);
    animation: rmSxBob 4.4s ease-in-out var(--d, 0s) infinite;
    transition: border-color 0.25s ease, background 0.25s ease;
}

.rm-sx-herb:hover {
    border-color: var(--rm-gold-primary, #c9931b);
    background: var(--rm-gold-subtle, #faf3e0);
}

.rm-sx-herb i { color: #15803d; }

@keyframes rmSxBob {
    0%, 100% { transform: translateY(0); }
    50%      { transform: translateY(-6px); }
}

/* FAQ accordion */
.rm-sx-faq {
    max-width: 860px;
    margin: 0 auto;
}

.rm-sx-faq-item {
    background: #faf8f5;
    border: 1px solid var(--rm-border, #e6dfd3);
    border-radius: 14px;
    margin-bottom: 12px;
    overflow: hidden;
    transition: border-color 0.25s ease, box-shadow 0.25s ease;
}

.rm-sx-faq-item:hover,
.rm-sx-faq-item[open] {
    border-color: var(--rm-gold-primary, #c9931b);
    box-shadow: 0 10px 26px rgba(201, 147, 27, 0.14);
}

.rm-sx-faq-item summary {
    list-style: none;
    cursor: pointer;
    padding: 18px 54px 18px 22px;
    position: relative;
    font-weight: 700;
    font-size: 0.98rem;
    color: var(--rm-dark, #121316);
}

.rm-sx-faq-item summary::-webkit-details-marker { display: none; }

.rm-sx-faq-item summary::after {
    content: '+';
    position: absolute;
    right: 20px;
    top: 50%;
    transform: translateY(-50%);
    width: 28px;
    height: 28px;
    border-radius: 50%;
    background: var(--rm-gold-subtle, #faf3e0);
    color: var(--rm-gold-dark, #9e7a33);
    font-size: 1.2rem;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
}

.rm-sx-faq-item[open] summary::after {
    content: '\2212';
    background: var(--rm-gold-gradient, linear-gradient(135deg, #dfb15b 0%, #c9931b 100%));
    color: #121316;
}

.rm-sx-faq-item p {
    margin: 0;
    padding: 0 22px 20px;
    color: #64748b;
    font-size: 0.92rem;
    line-height: 1.75;
    animation: rmSxFaq 0.4s ease;
}

@keyframes rmSxFaq {
    from { opacity: 0; transform: translateY(-8px); }
    to   { opacity: 1; transform: translateY(0); }
}

/* Final CTA */
.rm-sx-cta-inner {
    position: relative;
    z-index: 2;
    max-width: 760px;
    margin: 0 auto;
    text-align: center;
}

.rm-sx-cta-eyebrow {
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

.rm-sx-cta h2 {
    font-family: var(--rm-font-display, Georgia, serif);
    font-size: clamp(1.7rem, 4vw, 2.6rem);
    font-weight: 700;
    line-height: 1.25;
    margin: 0 0 14px;
    background: linear-gradient(100deg, #ffffff 0%, #fff3c4 35%, #f6d27a 50%, #fff3c4 65%, #ffffff 100%);
    background-size: 220% 100%;
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
    animation: rmPgShimmer 6s linear infinite;
}

.rm-sx-cta p {
    color: rgba(255, 255, 255, 0.8);
    font-size: 1rem;
    line-height: 1.7;
    margin: 0 0 28px;
}

.rm-sx-cta-btns {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 14px;
}

.rm-sx-btn-gold,
.rm-sx-btn-wa {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    padding: 16px 30px;
    border-radius: 9999px;
    font-weight: 800;
    font-size: 0.96rem;
    text-decoration: none;
    transition: transform 0.2s ease, filter 0.2s ease;
}

.rm-sx-btn-gold {
    background: var(--rm-gold-gradient, linear-gradient(135deg, #dfb15b 0%, #c9931b 100%));
    color: #121316;
    animation: rmPgCta 2.8s ease-in-out infinite;
}

.rm-sx-btn-wa {
    background: #25d366;
    color: #ffffff;
    box-shadow: 0 6px 20px rgba(37, 211, 102, 0.4);
}

.rm-sx-btn-gold:hover,
.rm-sx-btn-wa:hover {
    transform: translateY(-2px);
    filter: brightness(1.06);
}

.rm-sx-btn-wa i { font-size: 1.25rem; }

@media (max-width: 900px) {
    .rm-sx-steps { grid-template-columns: repeat(2, 1fr); row-gap: 34px; }
    .rm-sx-steps::before { display: none; }
    .rm-sx-stats { grid-template-columns: repeat(2, 1fr); row-gap: 26px; }
    .rm-sx-stat:nth-child(2) { border-right: none; }
}

@media (max-width: 480px) {
    .rm-sx-steps { grid-template-columns: 1fr; }
}

@media (prefers-reduced-motion: reduce) {
    .rm-sx-step-num::after,
    .rm-sx-stat-num,
    .rm-sx-herb,
    .rm-sx-faq-item p,
    .rm-sx-cta h2,
    .rm-sx-btn-gold {
        animation: none !important;
    }
}

/* ==========================================================================
   NEW: HOME PAGE LOWER SECTIONS (pillars, spotlight, reviews, trust)
   ========================================================================== */
.rm-value-pillars-section {
    background: #faf8f5 !important;
    padding: clamp(36px, 5vw, 60px) 20px !important;
}

.rm-value-pillars-section .rm-pillar-item {
    background: #ffffff;
    border: 1.5px solid #ebd9b8;
    border-radius: 18px;
    padding: 18px 16px;
    transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.35s ease, border-color 0.3s ease;
}

.rm-value-pillars-section .rm-pillar-item:hover {
    transform: translateY(-6px);
    border-color: var(--rm-gold-primary, #c9931b);
    box-shadow: 0 18px 40px rgba(201, 147, 27, 0.18);
}

.rm-value-pillars-section .rm-pillar-icon {
    border: 2px solid var(--rm-gold-primary, #c9931b);
    transition: background 0.3s ease, color 0.3s ease, transform 0.3s ease;
}

.rm-value-pillars-section .rm-pillar-item:hover .rm-pillar-icon {
    background: var(--rm-gold-gradient, linear-gradient(135deg, #dfb15b 0%, #c9931b 100%));
    color: #121316;
    transform: scale(1.1) rotate(-5deg);
}

/* Spotlight section (existing center product card + new text) */
.rm-home-center-product-section {
    position: relative;
    overflow: hidden;
    isolation: isolate;
    max-width: none !important;
    margin: 0 !important;
    padding: clamp(50px, 7vw, 90px) 20px !important;
    background:
        radial-gradient(ellipse at 28% 50%, rgba(201, 147, 27, 0.24) 0%, transparent 55%),
        linear-gradient(135deg, #041a0b 0%, #0a3818 52%, #06220e 100%);
}

.rm-home-center-product-container {
    position: relative;
    z-index: 2;
    max-width: 1180px !important;
    display: grid;
    grid-template-columns: minmax(0, 0.95fr) minmax(0, 1.05fr);
    gap: clamp(30px, 5vw, 70px);
    align-items: center;
    text-align: left !important;
}

.rm-center-product-card {
    background: radial-gradient(circle at 50% 50%, rgba(223, 177, 91, 0.18) 0%, rgba(255, 255, 255, 0.05) 62%, rgba(255, 255, 255, 0.02) 100%) !important;
    border: 1.5px solid rgba(223, 177, 91, 0.5) !important;
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    box-shadow: 0 30px 70px rgba(0, 0, 0, 0.45), inset 0 0 40px rgba(223, 177, 91, 0.08) !important;
    max-width: 480px;
    width: 100%;
    margin: 0 auto;
}

.rm-center-img-holder {
    position: relative;
}

.rm-center-img-holder::before {
    content: '';
    position: absolute;
    left: 50%;
    top: 50%;
    width: 92%;
    aspect-ratio: 1 / 1;
    margin-left: -46%;
    margin-top: -46%;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(223, 177, 91, 0.55) 0%, rgba(201, 147, 27, 0.2) 45%, transparent 72%);
    filter: blur(6px);
    animation: rmHmBreathe 4.8s ease-in-out infinite;
    pointer-events: none;
}

.rm-center-img-holder::after {
    content: '';
    position: absolute;
    left: 50%;
    top: 50%;
    width: 80%;
    aspect-ratio: 1 / 1;
    margin-left: -40%;
    margin-top: -40%;
    border-radius: 50%;
    pointer-events: none;
    background: conic-gradient(from 0deg, transparent 0deg, rgba(223, 177, 91, 0.9) 70deg, transparent 140deg, transparent 200deg, rgba(223, 177, 91, 0.55) 260deg, transparent 330deg);
    -webkit-mask: radial-gradient(farthest-side, transparent calc(100% - 3px), #000 calc(100% - 2px));
    mask: radial-gradient(farthest-side, transparent calc(100% - 3px), #000 calc(100% - 2px));
    animation: rmHmSpin 9s linear infinite;
}

@keyframes rmHmBreathe {
    0%, 100% { transform: scale(0.92); opacity: 0.65; }
    50%      { transform: scale(1.08); opacity: 1; }
}

@keyframes rmHmSpin {
    to { transform: rotate(360deg); }
}

.rm-center-product-img {
    position: relative;
    z-index: 2;
    animation: rmHmFloat 5s ease-in-out infinite;
}

@keyframes rmHmFloat {
    0%, 100% { translate: 0 0; }
    50%      { translate: 0 -10px; }
}

.rm-center-discount-badge {
    animation: rmHmBadge 2.6s ease-in-out infinite;
}

@keyframes rmHmBadge {
    0%, 100% { transform: scale(1); }
    50%      { transform: scale(1.07); }
}

.rm-hm-info {
    color: #ffffff;
}

.rm-hm-eyebrow {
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

.rm-hm-title {
    font-family: var(--rm-font-display, Georgia, serif);
    font-size: clamp(1.8rem, 3.8vw, 2.7rem);
    font-weight: 700;
    line-height: 1.2;
    margin: 0 0 14px;
    color: #ffffff;
}

.rm-hm-title span {
    display: block;
    background: linear-gradient(100deg, #c9931b 0%, #f6d27a 25%, #fff3c4 50%, #f6d27a 75%, #c9931b 100%);
    background-size: 220% 100%;
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
    animation: rmPgShimmer 5s linear infinite;
}

.rm-hm-desc {
    font-size: 1rem;
    line-height: 1.75;
    color: rgba(255, 255, 255, 0.82);
    margin: 0 0 18px;
}

.rm-hm-points {
    list-style: none;
    margin: 0 0 22px;
    padding: 0;
    display: grid;
    gap: 10px;
}

.rm-hm-points li {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    font-size: 0.92rem;
    color: rgba(255, 255, 255, 0.9);
}

.rm-hm-points i {
    color: #4ade80;
    margin-top: 3px;
}

.rm-hm-price {
    display: flex;
    align-items: baseline;
    flex-wrap: wrap;
    gap: 12px;
    padding: 16px 20px;
    margin-bottom: 22px;
    border-radius: 16px;
    background: rgba(255, 255, 255, 0.07);
    border: 1px solid rgba(223, 177, 91, 0.4);
}

.rm-hm-price-now {
    font-size: clamp(1.7rem, 4vw, 2.2rem);
    font-weight: 800;
    color: #f6d27a;
}

.rm-hm-price-old {
    font-size: 1.05rem;
    text-decoration: line-through;
    color: rgba(255, 255, 255, 0.5);
}

.rm-hm-price-save {
    margin-left: auto;
    font-size: 0.78rem;
    font-weight: 800;
    padding: 4px 12px;
    border-radius: 9999px;
    background: #dcfce7;
    color: #15803d;
}

.rm-hm-btns {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
}

.rm-hm-btn-order,
.rm-hm-btn-wa {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    height: 52px;
    padding: 0 28px;
    border-radius: 9999px;
    font-weight: 800;
    font-size: 0.95rem;
    text-decoration: none;
    transition: transform 0.2s ease, filter 0.2s ease;
}

.rm-hm-btn-order {
    flex: 1 1 200px;
    background: var(--rm-gold-gradient, linear-gradient(135deg, #dfb15b 0%, #c9931b 100%));
    color: #121316;
    animation: rmPgCta 2.8s ease-in-out infinite;
}

.rm-hm-btn-wa {
    background: #25d366;
    color: #ffffff;
    box-shadow: 0 6px 20px rgba(37, 211, 102, 0.4);
}

.rm-hm-btn-order:hover,
.rm-hm-btn-wa:hover {
    transform: translateY(-2px);
    filter: brightness(1.07);
}

@media (max-width: 900px) {
    .rm-home-center-product-container {
        grid-template-columns: 1fr;
        text-align: center !important;
    }
    .rm-hm-points {
        justify-items: start;
        max-width: 420px;
        margin-left: auto;
        margin-right: auto;
    }
    .rm-hm-price {
        justify-content: center;
    }
    .rm-hm-price-save {
        margin-left: 0;
    }
    .rm-hm-btns {
        justify-content: center;
    }
}

/* Reviews polish */
.rm-review-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
}

.rm-review-card:hover {
    border-color: rgba(223, 177, 91, 0.7) !important;
    box-shadow: 0 18px 40px rgba(0, 0, 0, 0.35), 0 0 0 1px rgba(223, 177, 91, 0.35);
}

/* Trust section polish */
.rm-trust-master-section {
    background: #faf8f5 !important;
    padding: clamp(46px, 6vw, 80px) 20px !important;
}

.rm-guarantee-box {
    position: relative;
    overflow: hidden;
    background: #ffffff !important;
    border-color: #ebd9b8 !important;
    border-radius: 20px !important;
    transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.35s ease, border-color 0.3s ease !important;
}

.rm-guarantee-box::before {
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

.rm-guarantee-box:hover {
    transform: translateY(-8px) !important;
    border-color: var(--rm-gold-primary, #c9931b) !important;
    box-shadow: 0 22px 46px rgba(201, 147, 27, 0.2);
}

.rm-guarantee-box:hover::before {
    transform: scaleX(1);
}

.rm-guarantee-icon {
    border: 2px solid var(--rm-gold-primary, #c9931b);
    transition: background 0.3s ease, color 0.3s ease, transform 0.3s ease;
}

.rm-guarantee-box:hover .rm-guarantee-icon {
    background: var(--rm-gold-gradient, linear-gradient(135deg, #dfb15b 0%, #c9931b 100%));
    color: #121316;
    transform: scale(1.08) rotate(-4deg);
}

.rm-sx-cta {
    padding-bottom: clamp(70px, 9vw, 110px);
}

@media (max-width: 768px) {
    .rm-sx-cta {
        padding-bottom: 110px;
    }
}

@media (prefers-reduced-motion: reduce) {
    .rm-center-img-holder::before,
    .rm-center-img-holder::after,
    .rm-center-product-img,
    .rm-center-discount-badge,
    .rm-hm-title span,
    .rm-hm-btn-order {
        animation: none !important;
    }
}
</style>
@endpush

@push('scripts')
<script>
    // Direct / Quick Order Modal Logic
    let currentProdId = 1;
    let currentProdPrice = 2450;
    let currentQuickQty = 1;

    window.openDirectOrderModal = function(id, title, price) {
        currentProdId = id;
        currentProdPrice = price;
        currentQuickQty = 1;

        const prodInput = document.getElementById('qProductId');
        if (prodInput) prodInput.value = id;
        const modalTitle = document.getElementById('qModalProductTitle');
        if (modalTitle) modalTitle.textContent = 'Order ' + title;
        const qtyDisplay = document.getElementById('qQtyDisplay');
        if (qtyDisplay) qtyDisplay.textContent = 1;
        const totalDisplay = document.getElementById('qTotalDisplay');
        if (totalDisplay) totalDisplay.textContent = 'Rs. ' + price.toLocaleString();

        // Pre-fill saved customer details from previous order
        try {
            const rawProfile = localStorage.getItem('ambers_roots_customer_profile');
            const savedProfile = rawProfile ? JSON.parse(rawProfile) : null;
            if (savedProfile && typeof savedProfile === 'object') {
                [['qCustName', 'name'], ['qCustPhone', 'phone'], ['qCustCity', 'city'], ['qCustAddress', 'address'], ['qCustEmail', 'email']].forEach(([elId, key]) => {
                    const input = document.getElementById(elId);
                    if (input && !input.value && typeof savedProfile[key] === 'string' && savedProfile[key].trim() !== '') {
                        input.value = savedProfile[key].trim();
                    }
                });
            }
        } catch (e) {
            // Ignore storage errors
        }

        const modal = document.getElementById('quickOrderModal');
        if (modal) {
            modal.classList.add('active', 'is-open');
            document.body.style.overflow = 'hidden';
        }
    };

    window.closeDirectOrderModal = function() {
        const modal = document.getElementById('quickOrderModal');
        if (modal) {
            modal.classList.remove('active', 'is-open');
            document.body.style.overflow = '';
        }
    };

    function adjustQuickQty(delta) {
        currentQuickQty = Math.max(1, currentQuickQty + delta);
        document.getElementById('qQtyDisplay').textContent = currentQuickQty;
        const total = currentQuickQty * currentProdPrice;
        document.getElementById('qTotalDisplay').textContent = 'Rs. ' + total.toLocaleString();
    }

    function submitQuickOrder() {
        const name = document.getElementById('qCustName').value.trim();
        const phone = document.getElementById('qCustPhone').value.trim();
        const city = document.getElementById('qCustCity').value.trim();
        const address = document.getElementById('qCustAddress').value.trim();
        const email = document.getElementById('qCustEmail') ? document.getElementById('qCustEmail').value.trim() : '';
        const btn = document.getElementById('qSubmitBtn');

        if (!name || !phone || !city || !address) {
            if (window.AmberAlert) {
                AmberAlert.warning('Please fill in your name, mobile number, city, and address.', 'Delivery Details Required');
            } else {
                alert('Please fill in your name, mobile number, city, and address.');
            }
            return;
        }

        btn.disabled = true;
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Placing Order...';

        fetch('/orders/place', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                product_id: currentProdId,
                quantity: currentQuickQty,
                customer_name: name,
                customer_phone: phone,
                city: city,
                shipping_address: address,
                customer_email: email || null
            })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                try {
                    const existingRaw = localStorage.getItem('ambers_roots_customer_profile');
                    const existingProfile = existingRaw ? JSON.parse(existingRaw) : {};
                    const mergedProfile = Object.assign(
                        existingProfile && typeof existingProfile === 'object' ? existingProfile : {},
                        { name: name, phone: phone, city: city, address: address, email: email }
                    );
                    localStorage.setItem('ambers_roots_customer_profile', JSON.stringify(mergedProfile));
                } catch (e) {
                    // Ignore storage errors
                }

                closeDirectOrderModal();
                if (data.whatsapp_url) {
                    if (window.AmberAlert) {
                        AmberAlert.success('Order #' + data.order_number + ' recorded successfully! Opening WhatsApp for confirmation...', 'Order Placed');
                    } else {
                        alert('Order #' + data.order_number + ' placed successfully!');
                    }
                    setTimeout(() => {
                        window.open(data.whatsapp_url, '_blank');
                    }, 700);
                } else {
                    if (window.AmberAlert) {
                        AmberAlert.success('Order #' + data.order_number + ' placed successfully! We will dispatch your package shortly.', 'Order Placed');
                    } else {
                        alert('Order #' + data.order_number + ' placed successfully!');
                    }
                }
            } else {
                if (window.AmberAlert) {
                    AmberAlert.error(data.message || 'Could not place order. Please try again.', 'Order Notice');
                } else {
                    alert(data.message || 'Could not place order.');
                }
            }
            btn.disabled = false;
            btn.innerHTML = '<i class="fa-brands fa-whatsapp" style="font-size: 1.2rem; color: #25d366;"></i> <span>Confirm Order via WhatsApp</span>';
        })
        .catch(err => {
            if (window.AmberAlert) {
                AmberAlert.error('Could not connect to server. Please try again.', 'Connection Error');
            } else {
                alert('Could not connect to server. Please try again.');
            }
            btn.disabled = false;
            btn.innerHTML = '<i class="fa-brands fa-whatsapp" style="font-size: 1.2rem; color: #25d366;"></i> <span>Confirm Order via WhatsApp</span>';
        });
    }

    // Write Review Modal Logic & Interactive Rating
    window.openReviewModal = function() {
        const modal = document.getElementById('writeReviewModal');
        if (modal) {
            modal.classList.add('active', 'is-open');
            document.body.style.overflow = 'hidden';
            setTimeout(() => {
                const firstInput = document.getElementById('revName');
                if (firstInput) firstInput.focus();
            }, 100);
        }
    };

    window.closeReviewModal = function() {
        const modal = document.getElementById('writeReviewModal');
        if (modal) {
            modal.classList.remove('active', 'is-open');
            document.body.style.overflow = '';
        }
    };

    const ratingDescriptions = {
        5: "5.0 ★ Outstanding Results &bull; Highly Recommended! 🌟",
        4: "4.0 ★ Very Good &bull; Noticeable Hair Improvement! 👍",
        3: "3.0 ★ Good &bull; Decent Results &bull; Satisfied 😊",
        2: "2.0 ★ Fair &bull; Average Experience 😐",
        1: "1.0 ★ Poor &bull; Needs Improvement 😞"
    };

    window.setRating = function(val) {
        document.getElementById('revRatingInput').value = val;
        const stars = document.querySelectorAll('#starRatingPicker i');
        stars.forEach((star, index) => {
            if (index < val) {
                star.className = 'fa-solid fa-star';
            } else {
                star.className = 'fa-regular fa-star';
            }
        });
        const label = document.getElementById('revRatingLabel');
        if (label && ratingDescriptions[val]) {
            label.innerHTML = ratingDescriptions[val];
        }
    };

    window.handleReviewSubmit = function() {
        const rating = document.getElementById('revRatingInput').value;
        const name = document.getElementById('revName').value.trim();
        const city = document.getElementById('revCity') ? document.getElementById('revCity').value.trim() : '';
        const phone = document.getElementById('revPhone').value.trim();
        const text = document.getElementById('revText').value.trim();
        const btn = document.getElementById('revSubmitBtn');

        if (!name || !text) {
            if (window.AmberAlert) {
                AmberAlert.warning('Please enter your name and honest review text.', 'Required Fields');
            } else {
                alert('Please enter your name and honest review text.');
            }
            return;
        }

        const fullName = city ? `${name} (${city})` : name;

        btn.disabled = true;
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Submitting...';

        fetch('/reviews/submit', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                product_id: currentProdId || 1,
                customer_name: fullName,
                customer_phone: phone,
                rating: parseInt(rating),
                review_text: text
            })
        })
        .then(res => res.json())
        .then(data => {
            closeReviewModal();
            if (window.AmberAlert) {
                AmberAlert.success(
                    data.message || "Thank you for sharing your experience! Your review will be displayed after quick verification.",
                    data.title || "Review Submitted Successfully!"
                );
            } else {
                alert(data.message || "Thank you for sharing your experience!");
            }
            document.getElementById('submitReviewForm').reset();
            setRating(5);
            btn.disabled = false;
            btn.innerHTML = '<i class="fa-solid fa-paper-plane" style="margin-right: 6px;"></i> <span>Submit Verified Review</span>';
        })
        .catch(err => {
            if (window.AmberAlert) {
                AmberAlert.error('Could not submit review. Please try again.', 'Submission Error');
            } else {
                alert('Could not submit review. Please try again.');
            }
            btn.disabled = false;
            btn.innerHTML = '<i class="fa-solid fa-paper-plane" style="margin-right: 6px;"></i> <span>Submit Verified Review</span>';
        });
    };

    // Real Customer Feedback: Silky Smooth Continuous Drift & Interaction
    document.addEventListener('DOMContentLoaded', function () {
        // Write Review button explicit event listeners
        const writeBtns = document.querySelectorAll('.rm-btn-write-review, #btnOpenWriteReview');
        writeBtns.forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                window.openReviewModal();
            });
        });

        // Close modal when clicking outside box
        document.querySelectorAll('.rm-modal-backdrop').forEach(modal => {
            modal.addEventListener('click', function(e) {
                if (e.target === modal) {
                    if (modal.id === 'writeReviewModal') window.closeReviewModal();
                    if (modal.id === 'quickOrderModal') window.closeDirectOrderModal();
                }
            });
        });

        // Close on Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                window.closeReviewModal();
                window.closeDirectOrderModal();
            }
        });

        const wrapper = document.getElementById('reviewsCarouselWrapper');
        const track = document.getElementById('reviewsCarouselTrack');
        const prevBtn = document.getElementById('reviewsPrevBtn');
        const nextBtn = document.getElementById('reviewsNextBtn');
        const block = document.getElementById('rmReviewsBlock') || document.querySelector('.rm-reviews-block');

        if (!track || !wrapper) return;

        // 1. Scroll-triggered entrance reveal
        if (block && 'IntersectionObserver' in window) {
            const sectionObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        block.classList.add('is-visible');
                        sectionObserver.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.12 });
            sectionObserver.observe(block);
        } else if (block) {
            block.classList.add('is-visible');
        }

        const slides = track.querySelectorAll('.rm-carousel-slide');
        if (!slides || slides.length === 0) return;

        let currentX = 0;
        let speed = 0.65; // pixels per frame (smooth, calm, elegant drift)
        let isPaused = false;
        let isDragging = false;
        let startPointerX = 0;
        let dragStartX = 0;
        let rafId = null;
        let isVisibleOnScreen = true;
        let pauseTimeout = null;

        function getSlideStep() {
            const firstSlide = slides[0];
            return firstSlide ? (firstSlide.offsetWidth + 22) : 377;
        }

        function getHalfWidth() {
            return track.scrollWidth / 2;
        }

        function temporaryPause(duration = 3500) {
            isPaused = true;
            if (pauseTimeout) clearTimeout(pauseTimeout);
            pauseTimeout = setTimeout(() => {
                isPaused = false;
            }, duration);
        }

        // 2. High-Performance Subpixel Continuous Animation Loop
        function tick() {
            if (!isPaused && !isDragging && isVisibleOnScreen) {
                currentX -= speed;
                const halfWidth = getHalfWidth();
                if (halfWidth > 0 && Math.abs(currentX) >= halfWidth) {
                    currentX += halfWidth;
                }
                track.style.transform = `translate3d(${currentX}px, 0, 0)`;
            }
            rafId = requestAnimationFrame(tick);
        }

        rafId = requestAnimationFrame(tick);

        // 3. Pause on Desktop Hover
        wrapper.addEventListener('mouseenter', () => { isPaused = true; });
        wrapper.addEventListener('mouseleave', () => { if (!isDragging) isPaused = false; });

        // 4. Touch Gestures on Mobile
        wrapper.addEventListener('touchstart', (e) => {
            isPaused = true;
            startPointerX = e.touches[0].clientX;
            dragStartX = currentX;
            isDragging = true;
        }, { passive: true });

        wrapper.addEventListener('touchmove', (e) => {
            if (!isDragging) return;
            const diff = e.touches[0].clientX - startPointerX;
            currentX = dragStartX + diff;
            const halfWidth = getHalfWidth();
            if (currentX > 0) currentX -= halfWidth;
            if (Math.abs(currentX) >= halfWidth) currentX += halfWidth;
            track.style.transform = `translate3d(${currentX}px, 0, 0)`;
        }, { passive: true });

        wrapper.addEventListener('touchend', () => {
            isDragging = false;
            temporaryPause(2500);
        }, { passive: true });

        // 5. Mouse Drag-to-Scroll on Desktop
        wrapper.addEventListener('mousedown', (e) => {
            isPaused = true;
            isDragging = true;
            startPointerX = e.clientX;
            dragStartX = currentX;
            wrapper.style.cursor = 'grabbing';
        });

        window.addEventListener('mousemove', (e) => {
            if (!isDragging) return;
            const diff = e.clientX - startPointerX;
            currentX = dragStartX + diff;
            const halfWidth = getHalfWidth();
            if (currentX > 0) currentX -= halfWidth;
            if (Math.abs(currentX) >= halfWidth) currentX += halfWidth;
            track.style.transform = `translate3d(${currentX}px, 0, 0)`;
        });

        window.addEventListener('mouseup', () => {
            if (isDragging) {
                isDragging = false;
                wrapper.style.cursor = 'grab';
                temporaryPause(2500);
            }
        });

        // 6. Navigation Buttons (Smooth Animated Shift)
        function animateShift(distance) {
            temporaryPause(4000);
            const start = currentX;
            const duration = 400;
            const startTime = performance.now();

            function easeOutCubic(t) {
                return (--t) * t * t + 1;
            }

            function stepShift(now) {
                const elapsed = now - startTime;
                const progress = Math.min(1, elapsed / duration);
                const eased = easeOutCubic(progress);
                currentX = start + (distance * eased);

                const halfWidth = getHalfWidth();
                if (currentX > 0) currentX -= halfWidth;
                if (Math.abs(currentX) >= halfWidth) currentX += halfWidth;

                track.style.transform = `translate3d(${currentX}px, 0, 0)`;

                if (progress < 1) {
                    requestAnimationFrame(stepShift);
                }
            }
            requestAnimationFrame(stepShift);
        }

        if (nextBtn) {
            nextBtn.addEventListener('click', () => {
                animateShift(-getSlideStep());
            });
        }

        if (prevBtn) {
            prevBtn.addEventListener('click', () => {
                animateShift(getSlideStep());
            });
        }

        // 7. Viewport Observer (Save GPU when off-screen)
        if ('IntersectionObserver' in window) {
            const visibilityObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    isVisibleOnScreen = entry.isIntersecting;
                });
            }, { threshold: 0.05 });
            visibilityObserver.observe(wrapper);
        }
    });
</script>

<script>
    // NEW: Hero floating herbs + golden dust, and sticky mobile order bar
    document.addEventListener('DOMContentLoaded', function () {
        // 1. Floating herbs & golden particles (skipped for users who prefer reduced motion)
        const fx = document.getElementById('rmHeroFx');
        const reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        if (fx && !reduceMotion) {
            const isMobile = window.innerWidth < 768;
            const leafCount = isMobile ? 7 : 13;
            const dotCount = isMobile ? 12 : 24;
            const icons = ['fa-leaf', 'fa-seedling', 'fa-leaf'];
            const rand = (min, max) => Math.random() * (max - min) + min;
            const frag = document.createDocumentFragment();

            for (let i = 0; i < leafCount; i++) {
                const el = document.createElement('i');
                el.className = 'fa-solid ' + icons[i % icons.length] + ' rm-fx-leaf' + (i % 4 === 0 ? ' is-gold' : '');
                el.style.left = rand(2, 96).toFixed(1) + '%';
                el.style.fontSize = rand(16, 40).toFixed(0) + 'px';
                el.style.setProperty('--rm-dur', rand(18, 32).toFixed(1) + 's');
                el.style.setProperty('--rm-delay', (-rand(0, 30)).toFixed(1) + 's');
                el.style.setProperty('--rm-drift', rand(-70, 70).toFixed(0) + 'px');
                el.style.setProperty('--rm-spin', rand(-200, 200).toFixed(0) + 'deg');
                frag.appendChild(el);
            }

            for (let i = 0; i < dotCount; i++) {
                const el = document.createElement('span');
                const size = rand(3, 8);
                el.className = 'rm-fx-dot';
                el.style.left = rand(1, 99).toFixed(1) + '%';
                el.style.width = size.toFixed(1) + 'px';
                el.style.height = size.toFixed(1) + 'px';
                el.style.setProperty('--rm-dur', rand(12, 24).toFixed(1) + 's');
                el.style.setProperty('--rm-delay', (-rand(0, 24)).toFixed(1) + 's');
                el.style.setProperty('--rm-drift', rand(-40, 40).toFixed(0) + 'px');
                frag.appendChild(el);
            }

            fx.appendChild(frag);
        }

        // 1b. 3D tilt of the bottle stage that follows the pointer (desktop only)
        const heroSection = document.querySelector('.rm-hero-v2');
        const stage = document.querySelector('.rm-hero-v2 .rm-hero-bottle-stage');

        if (heroSection && stage && !reduceMotion && window.matchMedia('(hover: hover)').matches) {
            heroSection.addEventListener('pointermove', (e) => {
                const rect = heroSection.getBoundingClientRect();
                const x = (e.clientX - rect.left) / rect.width - 0.5;
                const y = (e.clientY - rect.top) / rect.height - 0.5;
                stage.style.setProperty('--rm-ry', (x * 10).toFixed(2) + 'deg');
                stage.style.setProperty('--rm-rx', (-y * 8).toFixed(2) + 'deg');
            });
            heroSection.addEventListener('pointerleave', () => {
                stage.style.setProperty('--rm-ry', '0deg');
                stage.style.setProperty('--rm-rx', '0deg');
            });
        }

        // 2. Sticky mobile order bar: appears after the hero CTA scrolls out of view
        const bar = document.getElementById('rmStickyBar');
        const heroCta = document.querySelector('.rm-hero-cta-group');

        if (bar) {
            document.body.classList.add('rm-has-sticky-bar');

            if (heroCta && 'IntersectionObserver' in window) {
                const barObserver = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        const pastCta = !entry.isIntersecting && entry.boundingClientRect.top < 0;
                        bar.classList.toggle('is-visible', pastCta);
                        const waFloat = document.querySelector('.rm-floating-wa');
                        if (waFloat && window.innerWidth <= 768) {
                            waFloat.style.display = pastCta ? 'none' : 'flex';
                        }
                    });
                }, { threshold: 0 });
                barObserver.observe(heroCta);
            } else {
                const toggleBar = () => {
                    const past = window.scrollY > 500;
                    bar.classList.toggle('is-visible', past);
                    const waFloat = document.querySelector('.rm-floating-wa');
                    if (waFloat && window.innerWidth <= 768) {
                        waFloat.style.display = past ? 'none' : 'flex';
                    }
                };
                window.addEventListener('scroll', toggleBar, { passive: true });
                toggleBar();
            }
        }
    });
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // NEW: floating herbs + golden dust in the hero (skipped for reduced motion)
    (function () {
        var host = document.getElementById('rmSpotHomeFx');
        if (!host || (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches)) return;
        var small = window.innerWidth < 768;
        var rand = function (min, max) { return Math.random() * (max - min) + min; };
        var icons = ['fa-leaf', 'fa-seedling', 'fa-leaf'];
        var frag = document.createDocumentFragment();
        var i, el;
        for (i = 0; i < (small ? 7 : 11); i++) {
            el = document.createElement('i');
            el.className = 'fa-solid ' + icons[i % icons.length] + ' rm-pg-leaf' + (i % 4 === 0 ? ' is-gold' : '');
            el.style.left = rand(2, 96).toFixed(1) + '%';
            el.style.fontSize = rand(16, 38).toFixed(0) + 'px';
            el.style.setProperty('--rm-dur', rand(14, 26).toFixed(1) + 's');
            el.style.setProperty('--rm-delay', (-rand(0, 24)).toFixed(1) + 's');
            el.style.setProperty('--rm-drift', rand(-70, 70).toFixed(0) + 'px');
            el.style.setProperty('--rm-spin', rand(-200, 200).toFixed(0) + 'deg');
            frag.appendChild(el);
        }
        for (i = 0; i < (small ? 11 : 18); i++) {
            el = document.createElement('span');
            var size = rand(3, 7);
            el.className = 'rm-pg-dot';
            el.style.left = rand(1, 99).toFixed(1) + '%';
            el.style.width = size.toFixed(1) + 'px';
            el.style.height = size.toFixed(1) + 'px';
            el.style.setProperty('--rm-dur', rand(10, 20).toFixed(1) + 's');
            el.style.setProperty('--rm-delay', (-rand(0, 20)).toFixed(1) + 's');
            el.style.setProperty('--rm-drift', rand(-40, 40).toFixed(0) + 'px');
            frag.appendChild(el);
        }
        host.appendChild(frag);
    })();

    // NEW: scroll reveal (animation-based, so hover effects keep working)
    (function () {
        var targets = document.querySelectorAll('.rm-value-pillars-section .rm-pillar-item, .rm-hm-info, .rm-center-product-card, .rm-sx-step, .rm-sx-stat, .rm-guarantee-box, .rm-sx-faq-item, .rm-sx-cta-inner');
        var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (!targets.length || reduce || !('IntersectionObserver' in window)) return;
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.remove('rm-pg-pre');
                    entry.target.classList.add('rm-pg-in');
                    io.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });
        targets.forEach(function (el, i) {
            el.classList.add('rm-pg-pre');
            el.style.animationDelay = ((i % 3) * 110) + 'ms';
            io.observe(el);
        });
    })();

    // NEW: animated counters in the stats band
    (function () {
        var counters = document.querySelectorAll('.rm-hm-count');
        var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (!counters.length || reduce || !('IntersectionObserver' in window)) return;

        function run(el) {
            var target = parseFloat(el.getAttribute('data-count'));
            var dec = parseInt(el.getAttribute('data-decimals') || '0', 10);
            var suffix = el.getAttribute('data-suffix') || '';
            if (isNaN(target)) return;
            var start = performance.now(), dur = 1800;
            function frame(now) {
                var p = Math.min(1, (now - start) / dur);
                var eased = 1 - Math.pow(1 - p, 3);
                var v = target * eased;
                el.textContent = (dec ? v.toFixed(dec) : Math.round(v).toLocaleString('en-US')) + suffix;
                if (p < 1) requestAnimationFrame(frame);
            }
            requestAnimationFrame(frame);
        }

        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (e) {
                if (e.isIntersecting) { run(e.target); io.unobserve(e.target); }
            });
        }, { threshold: 0.6 });
        counters.forEach(function (el) { io.observe(el); });
    })();
});
</script>
@endpush

@push('structured_data')
@php
    $seoProd = $featuredProduct ?? ($activeProducts->first() ?? null);
    $homeSchemas = [];

    if ($seoProd) {
        $seoPrice = (float) ($seoProd->effective_price ?? $seoProd->price ?? 1450);
        $seoImage = $seoProd->image_url ?? asset('assets/product/1000082361.jpg');
        $seoRating = (float) ($averageRating ?? 4.9);
        $seoReviewCount = max((int) ($seoProd->reviews_count ?? 1420), 1);

        $homeSchemas[] = [
            '@context' => 'https://schema.org',
            '@type' => 'Product',
            'name' => $seoProd->title ?? "Amber's Roots 100% Khalis Herbal Hair Oil",
            'image' => [$seoImage],
            'description' => "15 natural oils & 20+ powerful herbs (Amla, Reetha, Shikakai, Kalonji, Fenugreek, Curry Leaves, Aloe Vera) slow-cooked to reduce hair fall & dandruff up to 90% with zero chemicals or side effects.",
            'brand' => [
                '@type' => 'Brand',
                'name' => $storeName ?? "Amber's Roots",
            ],
            'offers' => [
                '@type' => 'Offer',
                'url' => url('/product/' . ($seoProd->slug ?? 'ambers-roots-hair-oil')),
                'priceCurrency' => 'PKR',
                'price' => number_format($seoPrice, 2, '.', ''),
                'availability' => ((int) ($seoProd->stock ?? 1) > 0) ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
                'itemCondition' => 'https://schema.org/NewCondition',
                'shippingDetails' => [
                    '@type' => 'OfferShippingDetails',
                    'shippingRate' => [
                        '@type' => 'MonetaryAmount',
                        'value' => '0',
                        'currency' => 'PKR',
                    ],
                    'shippingDestination' => [
                        '@type' => 'DefinedRegion',
                        'addressCountry' => 'PK',
                    ],
                ],
            ],
            'aggregateRating' => [
                '@type' => 'AggregateRating',
                'ratingValue' => number_format($seoRating, 1, '.', ''),
                'bestRating' => '5',
                'reviewCount' => (string) $seoReviewCount,
            ],
        ];
    }

    $homeSchemas[] = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => [
            [
                '@type' => 'Question',
                'name' => 'Delivery mein kitne din lagte hain?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Poore Pakistan mein 2 se 4 working days ke andar aap ke darwaze par muft delivery pohanch jati hai.',
                ],
            ],
            [
                '@type' => 'Question',
                'name' => 'Kya Cash on Delivery aur Open Parcel check allowed hai?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Ji haan, 100%! Koi advance payment nahi chahiye. Aap rider ke samne parcel khol kar bottle check kar sakte hain aur phir cash ada karein.',
                ],
            ],
            [
                '@type' => 'Question',
                'name' => 'Is oil mein kaun se ingredients shamil hain?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Yeh 15 mukhtalif qudrati oils aur 20+ taaqatwar jari botiyon — jin mein Amla, Reetha, Shikakai, Kalonji, Methi Dana (Fenugreek), Kari Patta (Curry Leaves) aur Aloe Vera shamil hain — ko halki aanch par aahista paka kar tayar kiya jata hai.',
                ],
            ],
            [
                '@type' => 'Question',
                'name' => 'Kya is mein koi chemical ya side effect hai?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => "Bilkul nahi. Amber's Roots 100% qudrati aur khalis hai — koi chemical nahi, koi side effect nahi, aur har qism ke baalon ke liye bilkul mehfooz hai.",
                ],
            ],
            [
                '@type' => 'Question',
                'name' => 'Isay istemaal karne ka sahi tareeqa kya hai?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => '5 se 10 ml oil hatheliyon mein halka garam karke 5 se 10 minute tak narmi se jaron mein massage karein. 2 se 3 ghante ya poori raat laga rehne dein aur mild shampoo se dho lein. Hafte mein 3 baar istemaal karein.',
                ],
            ],
        ],
    ];
@endphp
@foreach($homeSchemas as $schemaItem)
<script type="application/ld+json">{!! json_encode($schemaItem, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endforeach
@endpush
@endsection