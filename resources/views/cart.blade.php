@extends('layouts.app')

@section('title', "Your Cart – Amber's Roots")
@section('meta_robots', 'noindex, nofollow')

@section('content')
<!-- Page Header (Exact Match to Screenshot) -->
<div class="an-cart-header-wrap">
    <!-- NEW: animated light rays + floating herbs (decorative) -->
    <div class="rm-pg-rays" aria-hidden="true"></div>
    <div class="rm-pg-fx" id="rmCartFx" aria-hidden="true"></div>
    <h1 class="an-cart-page-title">Your Cart</h1>
</div>

<!-- NEW: Benefits ticker strip -->
<div class="rm-pg-ticker" aria-label="Store benefits">
    <div class="rm-pg-ticker-track">
        <span class="rm-pg-ticker-item"><i class="fa-solid fa-money-bill-wave"></i> Cash on Delivery</span><span class="rm-pg-ticker-sep">&#10022;</span><span class="rm-pg-ticker-item"><i class="fa-solid fa-box-open"></i> Open Parcel Allowed</span><span class="rm-pg-ticker-sep">&#10022;</span><span class="rm-pg-ticker-item"><i class="fa-solid fa-truck-fast"></i> Free Doorstep Delivery</span><span class="rm-pg-ticker-sep">&#10022;</span><span class="rm-pg-ticker-item"><i class="fa-solid fa-leaf"></i> 100% Herbal</span><span class="rm-pg-ticker-sep">&#10022;</span>
        <span aria-hidden="true" style="display: contents;"><span class="rm-pg-ticker-item"><i class="fa-solid fa-money-bill-wave"></i> Cash on Delivery</span><span class="rm-pg-ticker-sep">&#10022;</span><span class="rm-pg-ticker-item"><i class="fa-solid fa-box-open"></i> Open Parcel Allowed</span><span class="rm-pg-ticker-sep">&#10022;</span><span class="rm-pg-ticker-item"><i class="fa-solid fa-truck-fast"></i> Free Doorstep Delivery</span><span class="rm-pg-ticker-sep">&#10022;</span><span class="rm-pg-ticker-item"><i class="fa-solid fa-leaf"></i> 100% Herbal</span><span class="rm-pg-ticker-sep">&#10022;</span></span>
    </div>
</div>

<!-- Main Cart Container -->
<section class="an-cart-section">
    
    <!-- Empty Cart State -->
    <div id="fullCartEmpty" style="display: none;" class="an-cart-empty-box">
        <div class="an-empty-icon" style="width: 80px; height: 80px; border-radius: 50%; background: #f3f4f6; margin: 0 auto 20px; display: flex; align-items: center; justify-content: center; color: #9ca3af; font-size: 2.2rem;">
            <i class="fa-solid fa-bag-shopping"></i>
        </div>
        <h2 style="font-size: 1.6rem; font-weight: 700; color: #111827; margin-bottom: 8px;">Your Cart is Empty</h2>
        <p style="color: #6b7280; font-size: 0.95rem; margin-bottom: 24px;">Browse our herbal hair formulations and add products to your cart.</p>
        <a href="{{ url('/products') }}" class="an-btn-checkout" style="display: inline-block; width: auto; padding: 12px 28px; text-decoration: none;">
            Start Shopping &rarr;
        </a>
    </div>

    <!-- Active Cart Layout (2 Columns: Left Items, Right Black Order Summary) -->
    <div id="fullCartActive" class="an-cart-layout">
        
        <!-- LEFT COLUMN: Cart Items List -->
        <div class="an-cart-items-column">
            <div id="fullCartItemsContainer" style="display: flex; flex-direction: column; gap: 16px;">
                <!-- Populated dynamically via JavaScript -->
            </div>
        </div>

        <!-- RIGHT COLUMN: Dark Order Summary Box (Exact Match to Screenshot) -->
        <div class="an-cart-summary-column">
            <div class="an-order-summary-box">
                <h3 class="an-summary-heading">Order Summary</h3>

                <div class="an-summary-line">
                    <span>Subtotal</span>
                    <span id="fullCartSubtotal" class="an-summary-val">Rs. 0</span>
                </div>

                <div class="an-summary-line">
                    <span>Shipping</span>
                    <span class="an-summary-val" style="color: #9ca3af;">Free</span>
                </div>

                <div class="an-summary-total-line">
                    <span>Total</span>
                    <span id="fullCartTotal" class="an-summary-total-val">Rs. 0</span>
                </div>

                <!-- Green Proceed to Checkout Button -->
                <button type="button" class="an-btn-checkout" onclick="window.location.href='{{ url('/checkout') }}'">
                    Proceed to Checkout (COD) &rarr;
                </button>

                <!-- Direct WhatsApp Order Button (Shown only if configured) -->
                @if(!empty($whatsappNumber))
                <a href="https://wa.me/{{ $whatsappNumber }}?text={{ urlencode('Hello Amber\'s Roots! I would like to order my selected hair care items with Cash on Delivery.') }}" 
                   target="_blank" 
                   class="an-btn-wa-order"
                   style="display: flex; align-items: center; justify-content: center; gap: 8px; width: 100%; padding: 12px; background: linear-gradient(135deg, #25D366 0%, #128C7E 100%); color: #ffffff; font-weight: 700; border-radius: 6px; text-decoration: none; font-size: 0.92rem; margin-top: 10px; box-shadow: 0 4px 14px rgba(37, 211, 102, 0.3);">
                    <i class="fa-brands fa-whatsapp" style="font-size: 1.25rem;"></i> Order via WhatsApp (COD)
                </a>
                @endif

                <!-- Continue Shopping Link -->
                <a href="{{ url('/products') }}" class="an-continue-shopping-link">
                    CONTINUE SHOPPING
                </a>

                <!-- Free Delivery Note -->
                <div class="an-delivery-note">
                    <i class="fa-solid fa-circle-check" style="color: #16a34a; margin-right: 4px;"></i> Free Doorstep Delivery Across Pakistan &bull; Cash on Delivery
                </div>

                <!-- NEW: trust pills -->
                <div class="an-cart-trust">
                    <span><i class="fa-solid fa-box-open"></i> Open Parcel</span>
                    <span><i class="fa-solid fa-money-bill-wave"></i> Pay on Delivery</span>
                    <span><i class="fa-solid fa-shield-heart"></i> 7-Day Return</span>
                </div>
            </div>
        </div>

    </div>
</section>

{{-- NEW: Sticky mobile checkout bar (phones only, shows while the Order Summary button is off screen) --}}
<div class="an-cart-sticky" id="anCartSticky">
    <div class="an-cart-sticky-total">
        <span>Total (COD)</span>
        <strong id="anCartStickyTotal">Rs. 0</strong>
    </div>
    <a href="{{ url('/checkout') }}" class="an-cart-sticky-btn">
        Checkout <i class="fa-solid fa-arrow-right"></i>
    </a>
</div>

@push('styles')
<style>
/* ==========================================================================
   AL NOOR / SCREENSHOT INSPIRED CART STYLING
   ========================================================================== */
.an-cart-header-wrap {
    padding: 50px 20px 30px;
    text-align: center;
    background: #ffffff;
}

.an-cart-breadcrumbs {
    font-size: 0.75rem;
    font-weight: 600;
    letter-spacing: 0.12em;
    color: #9ca3af;
    margin-bottom: 12px;
    text-transform: uppercase;
}

.an-cart-breadcrumbs a {
    color: #6b7280;
    text-decoration: none;
}

.an-cart-breadcrumbs a:hover {
    color: #111827;
}

.an-cart-page-title {
    font-family: var(--rm-font-sans), system-ui, -apple-system, sans-serif;
    font-size: 2.5rem;
    font-weight: 700;
    color: #111827;
    margin: 0;
    letter-spacing: -0.02em;
}

.an-cart-section {
    max-width: 1140px;
    margin: 0 auto;
    padding: 10px 24px 80px;
}

.an-cart-layout {
    display: grid;
    grid-template-columns: 1.6fr 1fr;
    gap: 40px;
    align-items: start;
}

/* Cart Item Card (White rectangular box with subtle border) */
.an-cart-item-card {
    background: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 4px;
    padding: 20px;
    display: flex;
    gap: 20px;
    transition: box-shadow 0.2s ease;
}

.an-cart-item-card:hover {
    box-shadow: 0 4px 14px rgba(0, 0, 0, 0.04);
}

.an-cart-item-img {
    width: 76px;
    height: 76px;
    border: 1px solid #f1f5f9;
    background: var(--rm-cream-bg);
    border-radius: 4px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--rm-gold-dark);
    font-size: 2.2rem;
    flex-shrink: 0;
}

.an-cart-item-content {
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.an-cart-item-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 16px;
}

.an-cart-item-title {
    font-size: 1.05rem;
    font-weight: 600;
    color: #111827;
    margin: 0 0 4px 0;
    line-height: 1.3;
}

.an-cart-item-meta {
    font-size: 0.75rem;
    font-weight: 500;
    color: #888888;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    margin-bottom: 14px;
}

.an-cart-item-price {
    font-size: 1.05rem;
    font-weight: 700;
    color: #111827;
    white-space: nowrap;
}

.an-cart-item-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 8px;
}

/* Quantity Box: [- 1 +] */
.an-qty-box {
    display: inline-flex;
    align-items: center;
    border: 1px solid #d1d5db;
    border-radius: 3px;
    background: #ffffff;
    height: 34px;
}

.an-qty-btn {
    width: 32px;
    height: 100%;
    border: none;
    background: none;
    font-size: 1rem;
    color: #374151;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background 0.15s ease;
}

.an-qty-btn:hover {
    background: #f3f4f6;
    color: #111827;
}

.an-qty-val {
    width: 36px;
    text-align: center;
    font-size: 0.9rem;
    font-weight: 600;
    color: #111827;
}

.an-remove-btn {
    background: none;
    border: none;
    font-size: 0.75rem;
    font-weight: 600;
    letter-spacing: 0.08em;
    color: #6b7280;
    text-decoration: underline;
    cursor: pointer;
    padding: 4px 0;
    transition: color 0.15s ease;
}

.an-remove-btn:hover {
    color: #dc2626;
}

/* RIGHT COLUMN: Dark Order Summary Box (Screenshot Replica) */
.an-order-summary-box {
    background: #141618;
    color: #ffffff;
    border-radius: 4px;
    padding: 30px 26px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
}

.an-summary-heading {
    font-size: 1.25rem;
    font-weight: 700;
    color: #ffffff;
    margin: 0 0 20px 0;
    letter-spacing: -0.01em;
}

.an-summary-line {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 0.9375rem;
    color: #9ca3af;
    margin-bottom: 14px;
}

.an-summary-val {
    color: #ffffff;
    font-weight: 500;
}

.an-summary-total-line {
    display: flex;
    justify-content: space-between;
    align-items: baseline;
    border-top: 1px solid #282b30;
    padding-top: 18px;
    margin-top: 18px;
    margin-bottom: 24px;
    font-size: 1.25rem;
    font-weight: 700;
    color: #ffffff;
}

.an-summary-total-val {
    font-size: 1.25rem;
    font-weight: 700;
    color: #ffffff;
}

/* Green Proceed to Checkout Button */
.an-btn-checkout {
    display: block;
    width: 100%;
    padding: 14px;
    background: #275a36;
    color: #ffffff;
    font-size: 0.95rem;
    font-weight: 600;
    text-align: center;
    border-radius: 4px;
    border: none;
    cursor: pointer;
    transition: background 0.2s ease, transform 0.1s ease;
}

.an-btn-checkout:hover {
    background: #1f492b;
}

.an-continue-shopping-link {
    display: block;
    text-align: center;
    margin-top: 18px;
    font-size: 0.75rem;
    font-weight: 600;
    letter-spacing: 0.12em;
    color: #9ca3af;
    text-decoration: none;
    transition: color 0.15s ease;
}

.an-continue-shopping-link:hover {
    color: #ffffff;
}

.an-delivery-note {
    font-size: 0.75rem;
    color: #6b7280;
    margin-top: 26px;
    line-height: 1.4;
}

/* Empty Box */
.an-cart-empty-box {
    background: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    padding: 60px 20px;
    text-align: center;
    max-width: 600px;
    margin: 0 auto;
}

/* Floating WhatsApp Button */
.an-floating-whatsapp {
    position: fixed;
    bottom: 24px;
    right: 24px;
    width: 56px;
    height: 56px;
    border-radius: 50%;
    background: #25D366;
    color: #ffffff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.85rem;
    box-shadow: 0 4px 16px rgba(37, 211, 102, 0.4);
    z-index: 1000;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    text-decoration: none;
}

.an-floating-whatsapp:hover {
    transform: scale(1.08);
    box-shadow: 0 6px 20px rgba(37, 211, 102, 0.55);
}

@media (max-width: 900px) {
    .an-cart-layout {
        grid-template-columns: 1fr;
        gap: 28px;
    }
}

@media (max-width: 600px) {
    .an-cart-header-wrap {
        padding: 30px 14px 20px;
    }
    .an-cart-page-title {
        font-size: 1.85rem;
    }
    .an-cart-section {
        padding: 10px 12px 50px;
    }
    .an-cart-item-card {
        padding: 14px;
        gap: 12px;
    }
    .an-cart-item-img {
        width: 60px;
        height: 60px;
        font-size: 1.7rem;
    }
    .an-order-summary-box {
        padding: 20px 16px;
    }
}

/* Small Phones (<= 380px) */
@media (max-width: 380px) {
    .an-cart-header-wrap {
        padding: 20px 8px 12px;
    }
    .an-cart-page-title {
        font-size: 1.45rem;
    }
    .an-cart-breadcrumbs {
        font-size: 0.65rem;
    }
    .an-cart-section {
        padding: 6px 6px 40px;
    }
    .an-cart-item-card {
        padding: 10px;
        flex-direction: column;
        align-items: stretch;
        gap: 10px;
    }
    .an-cart-item-img {
        width: 50px;
        height: 50px;
        font-size: 1.4rem;
    }
    .an-cart-item-header {
        flex-direction: column;
        gap: 4px;
    }
    .an-cart-item-title {
        font-size: 0.95rem;
    }
    .an-cart-item-price {
        font-size: 1rem;
    }
    .an-cart-item-footer {
        flex-wrap: wrap;
        gap: 8px;
    }
    .an-order-summary-box {
        padding: 16px 12px;
    }
    .an-summary-heading {
        font-size: 1.25rem;
    }
    .an-btn-checkout {
        padding: 11px;
        font-size: 0.9rem;
    }
    .an-floating-whatsapp {
        width: 44px;
        height: 44px;
        font-size: 1.4rem;
        bottom: 14px;
        right: 14px;
    }
}

/* Micro screens (220px - 280px) */
@media (max-width: 280px) {
    .an-cart-page-title {
        font-size: 1.25rem;
    }
    .an-qty-box {
        height: 28px;
    }
    .an-qty-btn {
        width: 24px;
        font-size: 0.85rem;
    }
    .an-qty-val {
        width: 26px;
        font-size: 0.8rem;
    }
    .an-remove-btn {
        font-size: 0.7rem;
    }
}

/* Ultrawide 2K / 4K Monitors (up to 3000px) */
@media (min-width: 1800px) {
    .an-cart-section {
        max-width: 1440px;
    }
    .an-cart-layout {
        gap: 50px;
    }
    .an-cart-page-title {
        font-size: 2.8rem;
    }
}

@media (min-width: 2400px) {
    .an-cart-section {
        max-width: 1750px;
    }
    .an-cart-page-title {
        font-size: 3.4rem;
    }
    .an-cart-item-title {
        font-size: 1.3rem;
    }
    .an-cart-item-price {
        font-size: 1.35rem;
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
   NEW: CART CINEMATIC POLISH (dark green + gold)
   ========================================================================== */
.an-cart-header-wrap {
    position: relative;
    overflow: hidden;
    isolation: isolate;
    background:
        radial-gradient(ellipse at 50% 0%, rgba(201, 147, 27, 0.28) 0%, transparent 60%),
        linear-gradient(135deg, #041a0b 0%, #0a3818 52%, #06220e 100%) !important;
    padding: clamp(54px, 7vw, 84px) 20px clamp(44px, 6vw, 64px);
    border-bottom: 2px solid var(--rm-gold-border, rgba(201, 147, 27, 0.5));
}

.an-cart-header-wrap > .an-cart-breadcrumbs,
.an-cart-header-wrap > .an-cart-page-title {
    position: relative;
    z-index: 2;
    animation: rmPgRise 0.9s cubic-bezier(0.16, 1, 0.3, 1) backwards;
}

.an-cart-header-wrap > .an-cart-page-title {
    animation-delay: 0.12s;
}

.an-cart-header-wrap .an-cart-breadcrumbs,
.an-cart-header-wrap .an-cart-breadcrumbs a {
    color: rgba(255, 255, 255, 0.75);
}

.an-cart-header-wrap .an-cart-breadcrumbs a:hover {
    color: #ffffff;
}

.an-cart-header-wrap .an-cart-breadcrumbs span {
    color: #f6d27a;
}

.an-cart-page-title {
    font-family: var(--rm-font-display, Georgia, serif) !important;
    font-size: clamp(2rem, 5vw, 3.2rem) !important;
    background: linear-gradient(100deg, #ffffff 0%, #fff3c4 30%, #f6d27a 50%, #fff3c4 70%, #ffffff 100%);
    background-size: 220% 100%;
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
    color: transparent !important;
    animation: rmPgShimmer 6s linear infinite !important;
}

.an-cart-section {
    padding-top: 36px;
}

/* Item cards */
.an-cart-item-card {
    border-radius: 16px;
    border-color: #ebd9b8;
    transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.3s ease, border-color 0.3s ease;
}

.an-cart-item-card:hover {
    transform: translateY(-4px);
    border-color: var(--rm-gold-primary, #c9931b);
    box-shadow: 0 16px 36px rgba(201, 147, 27, 0.18);
}

.an-cart-item-img {
    border-radius: 12px;
    border-color: #ebd9b8;
}

.an-cart-item-price {
    color: var(--rm-gold-dark, #9e7a33);
}

.an-cart-item-meta {
    color: #15803d;
}

.an-qty-box {
    border-radius: 9999px;
    border-color: #ebd9b8;
    overflow: hidden;
}

.an-qty-btn:hover {
    background: var(--rm-gold-subtle, #faf3e0);
    color: var(--rm-gold-dark, #9e7a33);
}

/* Order summary box */
.an-cart-summary-column {
    position: sticky;
    top: 96px;
}

.an-order-summary-box {
    position: relative;
    overflow: hidden;
    background: linear-gradient(160deg, #0a3818 0%, #06220e 100%);
    border: 1.5px solid rgba(223, 177, 91, 0.45);
    border-radius: 18px;
    box-shadow: 0 18px 44px rgba(6, 34, 14, 0.35);
}

.an-order-summary-box::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #c9931b, #f6d27a, #c9931b);
    background-size: 200% 100%;
    animation: rmCartBar 4s linear infinite;
}

.an-order-summary-box::after {
    content: '';
    position: absolute;
    top: -70px;
    right: -70px;
    width: 220px;
    height: 220px;
    background: radial-gradient(circle, rgba(223, 177, 91, 0.2) 0%, transparent 70%);
    pointer-events: none;
}

@keyframes rmCartBar {
    to { background-position: -200% 0; }
}

.an-order-summary-box > * {
    position: relative;
    z-index: 1;
}

.an-summary-heading {
    font-family: var(--rm-font-display, Georgia, serif);
}

.an-summary-total-line {
    border-top: 1px dashed rgba(223, 177, 91, 0.4);
}

.an-summary-total-val {
    color: #f6d27a;
    font-size: 1.5rem;
}

.an-btn-checkout {
    background: var(--rm-gold-gradient, linear-gradient(135deg, #dfb15b 0%, #c9931b 100%));
    color: #121316;
    font-weight: 800;
    border-radius: 12px;
    padding: 15px;
    box-shadow: 0 6px 20px rgba(201, 147, 27, 0.35);
    animation: rmPgCta 2.8s ease-in-out infinite;
    transition: transform 0.2s ease, filter 0.2s ease;
}

.an-btn-checkout:hover {
    background: var(--rm-gold-gradient, linear-gradient(135deg, #dfb15b 0%, #c9931b 100%));
    transform: translateY(-2px);
    filter: brightness(1.06);
}

.an-btn-wa-order {
    border-radius: 12px !important;
    transition: transform 0.2s ease, filter 0.2s ease;
}

.an-btn-wa-order:hover {
    transform: translateY(-2px);
    filter: brightness(1.06);
}

.an-delivery-note {
    color: rgba(255, 255, 255, 0.7);
}

.an-cart-trust {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-top: 16px;
    padding-top: 16px;
    border-top: 1px solid rgba(255, 255, 255, 0.12);
}

.an-cart-trust span {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 0.7rem;
    font-weight: 700;
    color: #ffffff;
    background: rgba(255, 255, 255, 0.08);
    border: 1px solid rgba(223, 177, 91, 0.4);
    padding: 5px 11px;
    border-radius: 9999px;
}

.an-cart-trust i {
    color: #f6d27a;
}

/* Empty state */
.an-empty-icon {
    animation: rmCartBob 3.2s ease-in-out infinite;
    background: var(--rm-gold-subtle, #faf3e0) !important;
    color: var(--rm-gold-dark, #9e7a33) !important;
    border: 2px solid var(--rm-gold-primary, #c9931b);
}

@keyframes rmCartBob {
    0%, 100% { transform: translateY(0); }
    50%      { transform: translateY(-9px); }
}

.an-cart-empty-box {
    border-radius: 20px;
    border-color: #ebd9b8;
}

/* Sticky mobile checkout bar */
.an-cart-sticky {
    display: none;
}

@media (max-width: 768px) {
    .an-cart-summary-column {
        position: static;
    }

    .an-cart-sticky {
        display: flex;
        align-items: center;
        gap: 12px;
        position: fixed;
        left: 0;
        right: 0;
        bottom: 0;
        z-index: 900;
        padding: 10px 14px calc(10px + env(safe-area-inset-bottom, 0px));
        background: linear-gradient(180deg, #0a3818 0%, #06220e 100%);
        border-top: 1.5px solid rgba(223, 177, 91, 0.5);
        box-shadow: 0 -8px 26px rgba(0, 0, 0, 0.25);
        transform: translateY(115%);
        transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .an-cart-sticky.is-visible {
        transform: translateY(0);
    }

    body.an-has-cart-sticky {
        padding-bottom: 76px;
    }
}

.an-cart-sticky-total {
    display: flex;
    flex-direction: column;
    line-height: 1.15;
    flex: 1;
    min-width: 0;
}

.an-cart-sticky-total span {
    font-size: 0.66rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    color: rgba(255, 255, 255, 0.7);
}

.an-cart-sticky-total strong {
    font-size: 1.2rem;
    font-weight: 800;
    color: #f6d27a;
}

.an-cart-sticky-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    height: 46px;
    padding: 0 24px;
    border-radius: 9999px;
    background: var(--rm-gold-gradient, linear-gradient(135deg, #dfb15b 0%, #c9931b 100%));
    color: #121316;
    font-size: 0.92rem;
    font-weight: 800;
    text-decoration: none;
    box-shadow: 0 4px 14px rgba(201, 147, 27, 0.35);
    flex-shrink: 0;
}

@media (prefers-reduced-motion: reduce) {
    .an-cart-header-wrap > .an-cart-breadcrumbs,
    .an-cart-header-wrap > .an-cart-page-title,
    .an-cart-page-title,
    .an-order-summary-box::before,
    .an-btn-checkout,
    .an-empty-icon {
        animation: none !important;
    }
}
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        renderAlNoorCartView();

        window.addEventListener('cart-updated', () => {
            renderAlNoorCartView();
        });
    });

    function renderAlNoorCartView() {
        const cart = window.RivaajCart ? window.RivaajCart.getCart() : [];
        const emptyBox = document.getElementById('fullCartEmpty');
        const activeLayout = document.getElementById('fullCartActive');
        const container = document.getElementById('fullCartItemsContainer');
        const subtotalEl = document.getElementById('fullCartSubtotal');
        const totalEl = document.getElementById('fullCartTotal');

        if (!cart || cart.length === 0) {
            if (emptyBox) emptyBox.style.display = 'block';
            if (activeLayout) activeLayout.style.display = 'none';
            return;
        }

        if (emptyBox) emptyBox.style.display = 'none';
        if (activeLayout) activeLayout.style.display = 'grid';

        let totalSum = 0;

        if (container) {
            container.innerHTML = '';
            cart.forEach((item, index) => {
                const numericPrice = parseInt(item.price.toString().replace(/[^0-9]/g, '')) || 0;
                const itemQty = parseInt(item.quantity) || 1;
                const itemTotal = numericPrice * itemQty;
                totalSum += itemTotal;
                const itemImg = item.image || ((item.title && item.title.toLowerCase().includes('shampoo')) ? '/assets/product/1000082362.jpg' : '/assets/product/1000082361.jpg');
                const safeTitle = (item.title || '').replace(/"/g, '&quot;');

                const card = document.createElement('div');
                card.className = 'an-cart-item-card';
                card.innerHTML = `
                    <!-- Left: Square Thumbnail -->
                    <a href="/product/${item.slug || 'rivaaj-mahal-hair-oil'}" class="an-cart-item-img" style="text-decoration: none; overflow: hidden; display: flex; align-items: center; justify-content: center; background: #faf8f5;">
                        <img src="${itemImg}" alt="${safeTitle}" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;" onerror="this.onerror=null; this.src='/assets/product/1000082361.jpg';">
                    </a>

                    <!-- Middle & Right Content -->
                    <div class="an-cart-item-content">
                        <div class="an-cart-item-header">
                            <div>
                                <h3 class="an-cart-item-title">
                                    <a href="/product/${item.slug || 'rivaaj-mahal-hair-oil'}" style="color: inherit; text-decoration: none;">
                                        ${item.title}
                                    </a>
                                </h3>
                                <div class="an-cart-item-meta">
                                    ${itemQty > 1 ? itemQty + ' BOTTLES' : '1 BOTTLE'} &bull; SAVE RS. 200
                                </div>
                            </div>
                            <div class="an-cart-item-price">
                                Rs. ${itemTotal.toLocaleString()}
                            </div>
                        </div>

                        <div class="an-cart-item-footer">
                            <!-- Quantity Box: [- 1 +] -->
                            <div class="an-qty-box">
                                <button type="button" class="an-qty-btn" aria-label="Decrease quantity" onclick="window.RivaajCart.updateQuantityByIndex(${index}, ${itemQty - 1})">-</button>
                                <span class="an-qty-val">${itemQty}</span>
                                <button type="button" class="an-qty-btn" aria-label="Increase quantity" onclick="window.RivaajCart.updateQuantityByIndex(${index}, ${itemQty + 1})">+</button>
                            </div>

                            <!-- REMOVE link -->
                            <button type="button" class="an-remove-btn" aria-label="Remove item" onclick="window.RivaajCart.removeItemByIndex(${index})">
                                REMOVE
                            </button>
                        </div>
                    </div>
                `;
                container.appendChild(card);
            });
        }

        if (subtotalEl) subtotalEl.textContent = 'Rs. ' + totalSum.toLocaleString();
        if (totalEl) totalEl.textContent = 'Rs. ' + totalSum.toLocaleString();
    }
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // NEW: floating herbs + golden dust in the hero (skipped for reduced motion)
    (function () {
        var host = document.getElementById('rmCartFx');
        if (!host || (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches)) return;
        var small = window.innerWidth < 768;
        var rand = function (min, max) { return Math.random() * (max - min) + min; };
        var icons = ['fa-leaf', 'fa-seedling', 'fa-leaf'];
        var frag = document.createDocumentFragment();
        var i, el;
        for (i = 0; i < (small ? 7 : 12); i++) {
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
        for (i = 0; i < (small ? 11 : 20); i++) {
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
        var targets = document.querySelectorAll('.an-order-summary-box');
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

    // NEW: sticky mobile checkout bar (mirrors the total, hides when the cart is empty)
    (function () {
        var bar = document.getElementById('anCartSticky');
        var dest = document.getElementById('anCartStickyTotal');
        var src = document.getElementById('fullCartTotal');
        var active = document.getElementById('fullCartActive');
        var btn = document.querySelector('.an-order-summary-box .an-btn-checkout');
        if (!bar || !src) return;
        document.body.classList.add('an-has-cart-sticky');

        var inView = false;
        function update() {
            if (dest) dest.textContent = src.textContent;
            var shown = active && active.style.display !== 'none';
            bar.classList.toggle('is-visible', !!shown && !inView);
        }

        if (btn && 'IntersectionObserver' in window) {
            new IntersectionObserver(function (entries) {
                entries.forEach(function (e) { inView = e.isIntersecting; update(); });
            }, { threshold: 0.2 }).observe(btn);
        }
        new MutationObserver(update).observe(src, { childList: true, characterData: true, subtree: true });
        if (active) new MutationObserver(update).observe(active, { attributes: true, attributeFilter: ['style'] });
        update();
    })();
});
</script>
@endpush
@endsection