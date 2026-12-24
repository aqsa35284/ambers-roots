@extends('layouts.app')

@section('title', "Contact Us – Amber's Roots Customer Support & Order Help")
@section('meta_description', "Contact Amber's Roots customer care team for order inquiries, hair care guidance, and delivery tracking across Pakistan.")

@section('content')
<!-- Page Header -->
<div class="rm-contact-hero" style="background: radial-gradient(circle at 50% 0%, var(--rm-gold-subtle) 0%, var(--rm-cream-bg) 100%); padding: 50px 24px 40px; border-bottom: 1px solid var(--rm-border); text-align: center;">
    <!-- NEW: animated light rays + floating herbs (decorative) -->
    <div class="rm-pg-rays" aria-hidden="true"></div>
    <div class="rm-pg-fx" id="rmContactFx" aria-hidden="true"></div>

    <div class="rm-contact-hero-inner" style="max-width: 1320px; margin: 0 auto;">
        <h1 style="font-family: var(--rm-font-display); font-size: 2.6rem; font-weight: 700; color: var(--rm-dark);">
            Hum Aap Ki Madad Ke Liye Hazir Hain
        </h1>
        <p style="color: #64748b; font-size: 1rem; max-width: 600px; margin: 10px auto 0;">
            Order, delivery tracking, ya apne baalon ke masail ke mutaliq koi bhi sawal ho &mdash; hamari team se raabta karein.
        </p>

        <!-- Quick contact buttons (Dynamic) -->
        @if(!empty($whatsappNumber) || !empty($storePhone) || !empty($storeEmail))
        <div class="rm-contact-quick">
            @if(!empty($whatsappNumber))
            <a href="https://wa.me/{{ $whatsappNumber }}" target="_blank" class="rm-contact-quick-btn is-wa" rel="noopener"><i class="fa-brands fa-whatsapp"></i> WhatsApp</a>
            @endif
            @if(!empty($storePhone) || !empty($whatsappNumber))
            <a href="tel:{{ $storePhone ?: $whatsappNumber }}" class="rm-contact-quick-btn"><i class="fa-solid fa-phone"></i> Call Us</a>
            @endif
            @if(!empty($storeEmail))
            <a href="mailto:{{ $storeEmail }}" class="rm-contact-quick-btn"><i class="fa-solid fa-envelope"></i> Email</a>
            @endif
        </div>
        @endif
    </div>
</div>

<!-- Benefits ticker strip -->
<div class="rm-pg-ticker" aria-label="Store benefits">
    <div class="rm-pg-ticker-track">
        <span class="rm-pg-ticker-item"><i class="fa-solid fa-headset"></i> Customer Support</span><span class="rm-pg-ticker-sep">&#10022;</span><span class="rm-pg-ticker-item"><i class="fa-solid fa-clock"></i> Mon - Sat, 10:00 AM - 8:00 PM PKT</span><span class="rm-pg-ticker-sep">&#10022;</span><span class="rm-pg-ticker-item"><i class="fa-solid fa-comments"></i> Prompt Response Guarantee</span><span class="rm-pg-ticker-sep">&#10022;</span><span class="rm-pg-ticker-item"><i class="fa-solid fa-truck-fast"></i> Free Delivery All Over Pakistan</span><span class="rm-pg-ticker-sep">&#10022;</span><span class="rm-pg-ticker-item"><i class="fa-solid fa-money-bill-wave"></i> Cash on Delivery</span><span class="rm-pg-ticker-sep">&#10022;</span>
        <span aria-hidden="true" style="display: contents;"><span class="rm-pg-ticker-item"><i class="fa-solid fa-headset"></i> Customer Support</span><span class="rm-pg-ticker-sep">&#10022;</span><span class="rm-pg-ticker-item"><i class="fa-solid fa-clock"></i> Mon - Sat, 10:00 AM - 8:00 PM PKT</span><span class="rm-pg-ticker-sep">&#10022;</span><span class="rm-pg-ticker-item"><i class="fa-solid fa-comments"></i> Prompt Response Guarantee</span><span class="rm-pg-ticker-sep">&#10022;</span><span class="rm-pg-ticker-item"><i class="fa-solid fa-truck-fast"></i> Free Delivery All Over Pakistan</span><span class="rm-pg-ticker-sep">&#10022;</span><span class="rm-pg-ticker-item"><i class="fa-solid fa-money-bill-wave"></i> Cash on Delivery</span><span class="rm-pg-ticker-sep">&#10022;</span></span>
    </div>
</div>

<!-- Main Contact Section -->
<section style="padding: clamp(30px, 5vw, 70px) clamp(12px, 3vw, 24px); max-width: 1200px; margin: 0 auto;">
    <div class="rm-contact-grid">
        <!-- Contact Details Card -->
        <div class="rm-contact-card" style="background: #ffffff; border-radius: 20px; border: 1px solid var(--rm-border); padding: clamp(16px, 4vw, 36px); box-shadow: var(--rm-shadow-md);">
            <div class="rm-hero-badge" style="margin-bottom: 16px;">
                <i class="fa-solid fa-headset" style="color: var(--rm-gold-dark);"></i>
                <span>Direct Support Channels</span>
            </div>
            <h3 style="font-family: var(--rm-font-display); font-size: 1.6rem; font-weight: 700; color: var(--rm-dark); margin-bottom: 24px;">
                Get in Touch
            </h3>

            @php
                $hasDirectChannels = !empty($whatsappNumber) || !empty($storePhone) || !empty($storeEmail) || !empty($storeAddress);
            @endphp

            @if($hasDirectChannels)
            <div style="display: flex; flex-direction: column; gap: 24px;">
                <!-- WhatsApp -->
                @if(!empty($whatsappNumber))
                <div style="display: flex; gap: 16px; align-items: flex-start;">
                    <div style="width: 44px; height: 44px; border-radius: 50%; background: #dcfce7; color: #16a34a; display: flex; align-items: center; justify-content: center; font-size: 1.3rem; flex-shrink: 0;">
                        <i class="fa-brands fa-whatsapp"></i>
                    </div>
                    <div>
                        <div style="font-weight: 700; font-size: 0.95rem; color: var(--rm-dark);">Official WhatsApp Order Line</div>
                        <div style="font-size: 0.8125rem; color: #64748b; margin: 2px 0 6px;">Instant response for parcel tracking and consultations</div>
                        <a href="https://wa.me/{{ $whatsappNumber }}" target="_blank" rel="noopener" style="color: #16a34a; font-weight: 700; font-size: 0.9375rem; display: inline-flex; align-items: center; gap: 6px;">
                            <span>Chat on WhatsApp ({{ $storePhone ?: ('+' . $whatsappNumber) }})</span>
                            <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 0.75rem;"></i>
                        </a>
                    </div>
                </div>
                @endif

                <!-- Phone -->
                @if(!empty($storePhone) || !empty($whatsappNumber))
                <div style="display: flex; gap: 16px; align-items: flex-start;">
                    <div style="width: 44px; height: 44px; border-radius: 50%; background: var(--rm-gold-subtle); color: var(--rm-gold-dark); display: flex; align-items: center; justify-content: center; font-size: 1.2rem; flex-shrink: 0;">
                        <i class="fa-solid fa-phone"></i>
                    </div>
                    <div>
                        <div style="font-weight: 700; font-size: 0.95rem; color: var(--rm-dark);">Phone Helpline</div>
                        <div style="font-size: 0.8125rem; color: #64748b; margin: 2px 0 6px;">Mon - Sat, 10:00 AM - 8:00 PM PKT</div>
                        <a href="tel:{{ $storePhone ?: $whatsappNumber }}" style="color: var(--rm-gold-dark); font-weight: 700; font-size: 0.9375rem;">
                            {{ $storePhone ?: ('+' . $whatsappNumber) }}
                        </a>
                    </div>
                </div>
                @endif

                <!-- Email -->
                @if(!empty($storeEmail))
                <div style="display: flex; gap: 16px; align-items: flex-start;">
                    <div style="width: 44px; height: 44px; border-radius: 50%; background: #f1f5f9; color: #334155; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; flex-shrink: 0;">
                        <i class="fa-solid fa-envelope"></i>
                    </div>
                    <div>
                        <div style="font-weight: 700; font-size: 0.95rem; color: var(--rm-dark);">Email Support</div>
                        <div style="font-size: 0.8125rem; color: #64748b; margin: 2px 0 6px;">For complaints, corporate inquiries & wholesale</div>
                        <a href="mailto:{{ $storeEmail }}" style="color: var(--rm-gold-dark); font-weight: 700; font-size: 0.9375rem;">
                            {{ $storeEmail }}
                        </a>
                    </div>
                </div>
                @endif

                <!-- Location -->
                @if(!empty($storeAddress))
                <div style="display: flex; gap: 16px; align-items: flex-start;">
                    <div style="width: 44px; height: 44px; border-radius: 50%; background: #fee2e2; color: #dc2626; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; flex-shrink: 0;">
                        <i class="fa-solid fa-location-dot"></i>
                    </div>
                    <div>
                        <div style="font-weight: 700; font-size: 0.95rem; color: var(--rm-dark);">Dispatch Center / Laboratory</div>
                        <div style="font-size: 0.8125rem; color: #64748b; margin-top: 2px;">
                            {{ $storeAddress }} (Delivery to all cities across Pakistan)
                        </div>
                    </div>
                </div>
                @endif
            </div>
            @else
            <div style="display: flex; flex-direction: column; gap: 18px;">
                <p style="color: #64748b; font-size: 0.95rem; line-height: 1.6; margin: 0;">
                    <strong>{{ $storeName ?? "Amber's Roots" }}</strong> ke Official Support Portal par khush amdeed. Hamari team aap ke orders, baalon ke mashwaron aur courier tracking requests ka barwaqt jaiza leti hai.
                </p>
                <div style="background: rgba(39, 90, 54, 0.05); border: 1px solid rgba(39, 90, 54, 0.15); border-radius: 12px; padding: 16px; display: flex; align-items: flex-start; gap: 12px;">
                    <i class="fa-solid fa-truck-fast" style="color: var(--rm-emerald, #1b4332); font-size: 1.3rem; margin-top: 2px;"></i>
                    <div style="font-size: 0.85rem; color: #374151; line-height: 1.45;">
                        <strong>Poore Pakistan Mein Delivery:</strong> Orders rozana dispatch kiye jate hain &mdash; Cash on Delivery (COD) aur Open Parcel check ki sahulat ke sath.
                    </div>
                </div>
                <div style="background: rgba(197, 160, 89, 0.1); border: 1px solid rgba(197, 160, 89, 0.25); border-radius: 12px; padding: 16px; display: flex; align-items: flex-start; gap: 12px;">
                    <i class="fa-solid fa-envelope-open-text" style="color: var(--rm-gold-dark, #8c5e03); font-size: 1.3rem; margin-top: 2px;"></i>
                    <div style="font-size: 0.85rem; color: #374151; line-height: 1.45;">
                        <strong>Jald Jawab Desk:</strong> Meherbani karke right side par diya gaya form fill karein. Hamari team aap ke diye gaye number par raabta karegi.
                    </div>
                </div>
            </div>
            @endif
        </div>

        <!-- Contact Form Card -->
        <div class="rm-contact-card" style="background: #ffffff; border-radius: 20px; border: 1px solid var(--rm-border); padding: clamp(16px, 4vw, 36px); box-shadow: var(--rm-shadow-md);">
            <h3 style="font-family: var(--rm-font-display); font-size: 1.6rem; font-weight: 700; color: var(--rm-dark); margin-bottom: 6px;">
                Hamein Paigham Bhejein
            </h3>
            <p style="font-size: 0.875rem; color: #64748b; margin-bottom: 24px;">
                Neeche diya gaya form fill karein, hamari team jald aap se raabta karegi.
            </p>

            <!-- Flash Alerts -->
            @if(session('success'))
                <div style="background: rgba(34, 197, 94, 0.1); border: 1.5px solid #22c55e; color: #15803d; padding: 14px 18px; border-radius: 12px; margin-bottom: 20px; font-size: 0.92rem; display: flex; align-items: center; gap: 10px;">
                    <i class="fa-solid fa-circle-check" style="font-size: 1.2rem;"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div style="background: rgba(239, 68, 68, 0.1); border: 1.5px solid #ef4444; color: #b91c1c; padding: 14px 18px; border-radius: 12px; margin-bottom: 20px; font-size: 0.92rem;">
                    <strong><i class="fa-solid fa-triangle-exclamation"></i> Please correct the following errors:</strong>
                    <ul style="margin: 6px 0 0 18px; padding: 0;">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div id="contactAjaxSuccessBox" style="display: none; background: #f0fdf4; border: 1.5px solid #22c55e; color: #166534; padding: 16px 20px; border-radius: 12px; margin-bottom: 20px; font-size: 0.92rem;">
                <div style="font-weight: 700; font-size: 1rem; display: flex; align-items: center; gap: 8px;">
                    <i class="fa-solid fa-circle-check" style="color: #16a34a;"></i>
                    <span>Inquiry Submitted Successfully!</span>
                </div>
                <p id="contactAjaxSuccessMsg" style="margin: 6px 0 0; color: #15803d; line-height: 1.45;"></p>
            </div>

            <form id="contactInquiryForm" action="{{ route('contact.submit') }}" method="POST" onsubmit="handleContactSubmit(event)">
                @csrf
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                    <div>
                        <label class="rm-form-label" for="contactName">Your Name *</label>
                        <input type="text" id="contactName" name="name" class="rm-form-input" placeholder="e.g. Fatima Ali" value="{{ old('name') }}" required>
                    </div>
                    <div>
                        <label class="rm-form-label" for="contactPhone">Phone / WhatsApp *</label>
                        <input type="text" id="contactPhone" name="phone" class="rm-form-input" placeholder="0327-XXXXXXX" value="{{ old('phone') }}" required>
                    </div>
                </div>

                <div class="rm-form-group">
                    <label class="rm-form-label" for="contactEmail">Email Address <span style="color: #94a3b8; font-weight: normal; font-size: 0.78rem;">(Optional)</span></label>
                    <input type="email" id="contactEmail" name="email" class="rm-form-input" placeholder="youremail@example.com" value="{{ old('email') }}">
                </div>

                <div class="rm-form-group">
                    <label class="rm-form-label" for="contactSubject">Subject *</label>
                    <select id="contactSubject" name="subject" class="rm-form-input" required>
                        <option value="Order Status / Tracking Inquiry">Order Status / Tracking Inquiry</option>
                        <option value="Product Usage & Consultation">Product Usage & Consultation</option>
                        <option value="Return / Exchange Request">Return / Exchange Request</option>
                        <option value="Wholesale / Bulk Orders">Wholesale / Bulk Orders</option>
                        <option value="General Feedback">General Feedback</option>
                    </select>
                </div>

                <div class="rm-form-group">
                    <label class="rm-form-label" for="contactMessage">Your Message *</label>
                    <textarea id="contactMessage" name="message" class="rm-form-input" rows="5" placeholder="Write your question, order details, or hair concern here..." required>{{ old('message') }}</textarea>
                </div>

                <button type="submit" id="contactSubmitBtn" class="rm-btn-primary" style="width: 100%; justify-content: center; padding: 14px; font-weight: 700;">
                    <i class="fa-regular fa-paper-plane" id="contactBtnIcon"></i>
                    <span id="contactBtnText">Send Inquiry</span>
                </button>
            </form>
        </div>
    </div>
</section>

{{-- NEW: FAQ accordion (answers use the delivery, COD, return and usage details already shown on the product pages) --}}
<section class="rm-faq-section">
    <div class="rm-faq-inner">
        <div style="text-align: center; margin-bottom: 36px;">
            <span style="font-size: 0.8125rem; font-weight: 700; text-transform: uppercase; color: var(--rm-gold-dark); letter-spacing: 0.1em;">Quick Answers</span>
            <h2 style="font-family: var(--rm-font-display); font-size: 2rem; font-weight: 700; color: var(--rm-dark); margin-top: 6px;">
                Frequently Asked Questions
            </h2>
        </div>

        <details class="rm-faq-item">
            <summary>How long does delivery take?</summary>
            <p>Fast doorstep delivery takes 2 to 4 business days across Pakistan.</p>
        </details>
        <details class="rm-faq-item">
            <summary>Is Cash on Delivery available?</summary>
            <p>Yes, 100%! No advance payment needed. Pay cash directly to the courier rider upon receiving your parcel.</p>
        </details>
        <details class="rm-faq-item">
            <summary>Can I open the parcel to inspect before paying?</summary>
            <p>Yes, you are allowed to open the parcel and verify the bottle packaging in front of the courier rider.</p>
        </details>
        <details class="rm-faq-item">
            <summary>What is your return and refund policy?</summary>
            <p>We offer an easy 7-day return & exchange policy. If you have any questions, our support team is available on WhatsApp to assist you.</p>
        </details>
        <details class="rm-faq-item">
            <summary>How should I apply this herbal hair oil?</summary>
            <p>Warm 5-10 ml of oil in your palms, gently massage scalp and roots for 5-10 minutes, leave on for 2-3 hours or overnight, then wash with mild shampoo. Use 3 times weekly for best results.</p>
        </details>
    </div>
</section>

@push('styles')
<style>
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
   NEW: CONTACT PAGE CINEMATIC POLISH
   ========================================================================== */
.rm-contact-hero {
    position: relative;
    overflow: hidden;
    isolation: isolate;
    background:
        radial-gradient(ellipse at 50% 0%, rgba(201, 147, 27, 0.28) 0%, transparent 60%),
        linear-gradient(135deg, #041a0b 0%, #0a3818 52%, #06220e 100%) !important;
    padding: clamp(64px, 8vw, 100px) 24px clamp(54px, 7vw, 80px) !important;
    border-bottom: 2px solid var(--rm-gold-border) !important;
}

.rm-contact-hero-inner {
    position: relative;
    z-index: 2;
}

.rm-contact-hero .rm-contact-hero-inner > div:first-child,
.rm-contact-hero .rm-contact-hero-inner > div:first-child span {
    color: #f6d27a !important;
}

.rm-contact-hero .rm-contact-hero-inner > div:first-child a {
    color: rgba(255, 255, 255, 0.75) !important;
}

.rm-contact-hero h1 {
    font-size: clamp(2rem, 5vw, 3.2rem) !important;
    background: linear-gradient(100deg, #ffffff 0%, #fff3c4 30%, #f6d27a 50%, #fff3c4 70%, #ffffff 100%);
    background-size: 220% 100%;
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
    color: transparent !important;
    animation: rmPgShimmer 6s linear infinite;
}

.rm-contact-hero p {
    color: rgba(255, 255, 255, 0.82) !important;
}

.rm-contact-hero .rm-contact-hero-inner > * {
    animation: rmPgRise 0.9s cubic-bezier(0.16, 1, 0.3, 1) backwards;
}
.rm-contact-hero .rm-contact-hero-inner > *:nth-child(1) { animation-delay: 0.05s; }
.rm-contact-hero .rm-contact-hero-inner > *:nth-child(2) { animation-delay: 0.18s; }
.rm-contact-hero .rm-contact-hero-inner > *:nth-child(3) { animation-delay: 0.32s; }
.rm-contact-hero .rm-contact-hero-inner > *:nth-child(4) { animation-delay: 0.46s; }

.rm-contact-quick {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 12px;
    margin-top: 26px;
}

.rm-contact-quick-btn {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    padding: 11px 22px;
    border-radius: 9999px;
    font-size: 0.88rem;
    font-weight: 700;
    color: #ffffff;
    text-decoration: none;
    background: rgba(255, 255, 255, 0.08);
    border: 1px solid rgba(223, 177, 91, 0.55);
    backdrop-filter: blur(6px);
    -webkit-backdrop-filter: blur(6px);
    box-shadow: 0 6px 18px rgba(0, 0, 0, 0.25);
    transition: transform 0.25s ease, background 0.25s ease;
}

.rm-contact-quick-btn:hover {
    transform: translateY(-3px);
    background: rgba(255, 255, 255, 0.16);
}

.rm-contact-quick-btn i {
    color: #f6d27a;
}

.rm-contact-quick-btn.is-wa {
    background: #25d366;
    border-color: #25d366;
    animation: rmPgCta 2.8s ease-in-out infinite;
}

.rm-contact-quick-btn.is-wa i {
    color: #ffffff;
}

/* Contact cards */
.rm-contact-card {
    position: relative;
    overflow: hidden;
    transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.35s ease, border-color 0.3s ease;
}

.rm-contact-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #c9931b, #f6d27a, #c9931b);
    background-size: 200% 100%;
    animation: rmContactBar 4s linear infinite;
}

@keyframes rmContactBar {
    to { background-position: -200% 0; }
}

.rm-contact-card:hover {
    transform: translateY(-6px);
    border-color: var(--rm-gold-border) !important;
    box-shadow: 0 22px 48px rgba(201, 147, 27, 0.2) !important;
}

.rm-contact-card .rm-form-input:focus {
    border-color: var(--rm-gold-primary);
    box-shadow: 0 0 0 3px rgba(201, 147, 27, 0.18);
    outline: none;
}

#contactSubmitBtn {
    animation: rmPgCta 2.8s ease-in-out infinite;
}

/* FAQ accordion */
.rm-faq-section {
    background: #ffffff;
    padding: clamp(46px, 6vw, 80px) 20px;
    border-top: 1px solid var(--rm-border);
}

.rm-faq-inner {
    max-width: 860px;
    margin: 0 auto;
}

.rm-faq-item {
    background: #faf8f5;
    border: 1px solid var(--rm-border);
    border-radius: 14px;
    margin-bottom: 12px;
    overflow: hidden;
    transition: border-color 0.25s ease, box-shadow 0.25s ease;
}

.rm-faq-item:hover,
.rm-faq-item[open] {
    border-color: var(--rm-gold-primary);
    box-shadow: 0 10px 26px rgba(201, 147, 27, 0.14);
}

.rm-faq-item summary {
    list-style: none;
    cursor: pointer;
    padding: 18px 54px 18px 22px;
    position: relative;
    font-weight: 700;
    font-size: 0.98rem;
    color: var(--rm-dark);
}

.rm-faq-item summary::-webkit-details-marker {
    display: none;
}

.rm-faq-item summary::after {
    content: '+';
    position: absolute;
    right: 20px;
    top: 50%;
    transform: translateY(-50%);
    width: 28px;
    height: 28px;
    border-radius: 50%;
    background: var(--rm-gold-subtle);
    color: var(--rm-gold-dark);
    font-size: 1.2rem;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: transform 0.3s ease, background 0.3s ease;
}

.rm-faq-item[open] summary::after {
    content: '\2212';
    background: var(--rm-gold-gradient);
    color: #121316;
}

.rm-faq-item p {
    margin: 0;
    padding: 0 22px 20px;
    color: #64748b;
    font-size: 0.92rem;
    line-height: 1.75;
    animation: rmFaqOpen 0.4s ease;
}

@keyframes rmFaqOpen {
    from { opacity: 0; transform: translateY(-8px); }
    to   { opacity: 1; transform: translateY(0); }
}

@media (prefers-reduced-motion: reduce) {
    .rm-contact-hero h1,
    .rm-contact-hero .rm-contact-hero-inner > *,
    .rm-contact-quick-btn.is-wa,
    .rm-contact-card::before,
    #contactSubmitBtn,
    .rm-faq-item p {
        animation: none !important;
    }
}
</style>
@endpush

@push('scripts')
<script>
function handleContactSubmit(e) {
    e.preventDefault();
    const form = document.getElementById('contactInquiryForm');
    const btn = document.getElementById('contactSubmitBtn');
    const btnIcon = document.getElementById('contactBtnIcon');
    const btnText = document.getElementById('contactBtnText');
    const successBox = document.getElementById('contactAjaxSuccessBox');
    const successMsg = document.getElementById('contactAjaxSuccessMsg');

    btn.disabled = true;
    btn.style.opacity = '0.75';
    btnIcon.className = 'fa-solid fa-spinner fa-spin';
    btnText.textContent = 'Submitting Inquiry...';

    const formData = new FormData(form);

    const token = form.querySelector('input[name="_token"]')?.value || '';

    fetch(form.action, {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': token,
            'Accept': 'application/json'
        },
        body: formData
    })
    .then(res => {
        if (!res.ok) {
            return res.json().then(errData => { throw errData; });
        }
        return res.json();
    })
    .then(data => {
        btn.disabled = false;
        btn.style.opacity = '1';
        btnIcon.className = 'fa-regular fa-paper-plane';
        btnText.textContent = 'Send Inquiry';

        if (successBox && successMsg) {
            successMsg.textContent = data.message || 'Your inquiry has been received. Our team will contact you shortly.';
            successBox.style.display = 'block';
            successBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }

        if (window.AmberAlert && typeof window.AmberAlert.success === 'function') {
            window.AmberAlert.success(data.message, 'Inquiry Submitted!');
        }

        form.reset();
    })
    .catch(err => {
        btn.disabled = false;
        btn.style.opacity = '1';
        btnIcon.className = 'fa-regular fa-paper-plane';
        btnText.textContent = 'Send Inquiry';

        let errMsg = 'Failed to submit inquiry. Please try again.';
        if (err && err.errors) {
            const firstErr = Object.values(err.errors)[0];
            errMsg = Array.isArray(firstErr) ? firstErr[0] : firstErr;
        } else if (err && err.message) {
            errMsg = err.message;
        }

        if (window.AmberAlert && typeof window.AmberAlert.error === 'function') {
            window.AmberAlert.error(errMsg, 'Submission Error');
        } else {
            alert(errMsg);
        }
    });
}
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // NEW: floating herbs + golden dust in the hero (skipped for reduced motion)
    (function () {
        var host = document.getElementById('rmContactFx');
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
        var targets = document.querySelectorAll('.rm-contact-card, .rm-faq-item');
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
});
</script>
@endpush
@endsection