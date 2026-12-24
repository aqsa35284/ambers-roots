<footer class="rm-footer">
    <div class="rm-footer-container">
        <div class="rm-footer-grid">
            <!-- Brand Bio Column -->
            <div class="rm-footer-brand">
                <a href="{{ url('/') }}" class="rm-logo-link rm-footer-logo-link" aria-label="Ambers Roots Herbal Hair Oil">
                    <img src="{{ asset('assets/Logos/logo-vertical-trimmed.png') }}" 
                         alt="Ambers Roots Herbal Hair Oil" 
                         class="rm-footer-vertical-logo"
                         onerror="this.onerror=null; this.src='{{ asset('assets/Logos/logo-trimmed.png') }}';" />
                </a>

                <p class="rm-footer-bio">
                    "Jahan se sehat mand baalon ka aaghaz hota hai." Amber's Roots 15 mukhtalif qudrati oils aur 20+ taaqatwar jari botiyon se halki aanch par tayar karda 100% khalis herbal hair oil hai — koi chemical nahi, koi side effect nahi.
                </p>

                <!-- Social Icons (Dynamic: Hidden unless set by Admin in Settings) -->
                @if(!empty($whatsappNumber) || !empty($socialInstagram) || !empty($socialFacebook) || !empty($socialTiktok) || !empty($socialYoutube))
                <div class="rm-footer-socials">
                    @if(!empty($whatsappNumber))
                    <a href="https://wa.me/{{ $whatsappNumber }}" target="_blank" class="rm-social-btn" title="WhatsApp" rel="noopener">
                        <i class="fa-brands fa-whatsapp"></i>
                    </a>
                    @endif
                    @if(!empty($socialInstagram))
                    <a href="{{ $socialInstagram }}" target="_blank" class="rm-social-btn" title="Instagram" rel="noopener">
                        <i class="fa-brands fa-instagram"></i>
                    </a>
                    @endif
                    @if(!empty($socialFacebook))
                    <a href="{{ $socialFacebook }}" target="_blank" class="rm-social-btn" title="Facebook" rel="noopener">
                        <i class="fa-brands fa-facebook-f"></i>
                    </a>
                    @endif
                    @if(!empty($socialTiktok))
                    <a href="{{ $socialTiktok }}" target="_blank" class="rm-social-btn" title="TikTok" rel="noopener">
                        <i class="fa-brands fa-tiktok"></i>
                    </a>
                    @endif
                    @if(!empty($socialYoutube))
                    <a href="{{ $socialYoutube }}" target="_blank" class="rm-social-btn" title="YouTube" rel="noopener">
                        <i class="fa-brands fa-youtube"></i>
                    </a>
                    @endif
                </div>
                @endif
            </div>

            <!-- Quick Links Column -->
            <div>
                <h4 class="rm-footer-col-title">Quick Links</h4>
                <div class="rm-footer-links">
                    <a href="{{ url('/') }}" class="rm-footer-link">
                        <i class="fa-solid fa-angle-right"></i>
                        <span>Home</span>
                    </a>
                    <a href="{{ url('/products') }}" class="rm-footer-link">
                        <i class="fa-solid fa-angle-right"></i>
                        <span>Product</span>
                    </a>
                    <a href="{{ url('/about') }}" class="rm-footer-link">
                        <i class="fa-solid fa-angle-right"></i>
                        <span>About Us</span>
                    </a>
                    <a href="{{ url('/contact') }}" class="rm-footer-link">
                        <i class="fa-solid fa-angle-right"></i>
                        <span>Contact Us</span>
                    </a>
                </div>
            </div>

            <!-- Customer Care & Policies -->
            <div>
                <h4 class="rm-footer-col-title">Customer Care</h4>
                <div class="rm-footer-links">
                    <a href="#" class="rm-footer-link" onclick="event.preventDefault(); showToast('Shipping policy: Free delivery across Pakistan in 2-4 working days.');">
                        <i class="fa-solid fa-angle-right"></i>
                        <span>Shipping Policy</span>
                    </a>
                    <a href="#" class="rm-footer-link" onclick="event.preventDefault(); showToast('Return policy: 7-day hassle-free return policy.');">
                        <i class="fa-solid fa-angle-right"></i>
                        <span>Return & Refund</span>
                    </a>
                    <a href="#" class="rm-footer-link" onclick="event.preventDefault(); showToast('Privacy Policy is strictly maintained.');">
                        <i class="fa-solid fa-angle-right"></i>
                        <span>Privacy Policy</span>
                    </a>
                    <a href="#" class="rm-footer-link" onclick="event.preventDefault(); showToast('Terms and conditions apply on all orders.');">
                        <i class="fa-solid fa-angle-right"></i>
                        <span>Terms of Service</span>
                    </a>
                    <a href="{{ url('/contact') }}" class="rm-footer-link">
                        <i class="fa-solid fa-angle-right"></i>
                        <span>Help & Support</span>
                    </a>
                </div>
            </div>

            <!-- Contact & Newsletter -->
            <div>
                <h4 class="rm-footer-col-title">Get in Touch</h4>
                @if(!empty($storeAddress) || !empty($storePhone) || !empty($whatsappNumber) || !empty($storeEmail))
                <div class="rm-footer-contact-list">
                    @if(!empty($storeAddress))
                    <div class="rm-contact-item">
                        <div class="rm-contact-icon">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>
                        <div>
                            <strong>Location:</strong> {{ $storeAddress }}
                        </div>
                    </div>
                    @endif
                    @if(!empty($storePhone) || !empty($whatsappNumber))
                    <div class="rm-contact-item">
                        <div class="rm-contact-icon">
                            <i class="fa-solid fa-phone"></i>
                        </div>
                        <div>
                            <strong>Helpline:</strong> <a href="tel:{{ $storePhone ?: $whatsappNumber }}" style="color: #e2e8f0;">{{ $storePhone ?: ('+' . $whatsappNumber) }}</a>
                        </div>
                    </div>
                    @endif
                    @if(!empty($storeEmail))
                    <div class="rm-contact-item">
                        <div class="rm-contact-icon">
                            <i class="fa-solid fa-envelope"></i>
                        </div>
                        <div>
                            <strong>Email:</strong> <a href="mailto:{{ $storeEmail }}" style="color: #e2e8f0;">{{ $storeEmail }}</a>
                        </div>
                    </div>
                    @endif
                </div>
                @else
                <p style="color: #94a3b8; font-size: 0.85rem; line-height: 1.5; margin-bottom: 16px;">
                    Koi sawal ho ya baalon ke mutaliq mashwara chahiye? Hamare <a href="{{ url('/contact') }}" style="color: var(--theme-gold-light, #fae092); text-decoration: underline;">Contact Page</a> ke zariye raabta karein.
                </p>
                @endif

                <!-- Newsletter -->
                <p class="rm-newsletter-desc">
                    Khaas discounts, qudrati hair care tips aur naye offers ki updates hasil karein!
                </p>
                <form class="rm-newsletter-form">
                    <input type="email" class="rm-newsletter-input" placeholder="Your email address..." required>
                    <button type="submit" class="rm-newsletter-btn" aria-label="Subscribe to newsletter">
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>
                </form>
            </div>
        </div>

        <!-- Footer Bottom Bar -->
        <div class="rm-footer-bottom" style="display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; gap: 8px; padding-bottom: 30px;">
            <div style="color: #9ca3af; font-size: 0.8125rem;">
                &copy; {{ date('Y') }} <strong>{{ $storeName ?? "Amber's Roots" }}</strong>. All rights reserved. Jahan Se Sehat Mand Baalon Ka Aaghaz Hota Hai.
            </div>
            <div class="rm-footer-credits" style="color: #94a3b8; font-size: 0.8125rem; display: inline-flex; align-items: center; justify-content: center; gap: 8px; flex-wrap: wrap;">
                <span>Prepared &amp; Deployed by</span>
                <a href="https://www.pacsal.dev/" target="_blank" rel="noopener noreferrer" style="display: inline-flex; align-items: center; gap: 6px; color: #dfc285; font-weight: 600; text-decoration: none; padding: 2px 10px; background: rgba(223, 194, 133, 0.08); border: 1px solid rgba(223, 194, 133, 0.25); border-radius: 9999px; transition: all 0.2s;" onmouseover="this.style.borderColor='#f59e0b'; this.style.color='#f59e0b'; this.style.background='rgba(245, 158, 11, 0.15)';" onmouseout="this.style.borderColor='rgba(223, 194, 133, 0.25)'; this.style.color='#dfc285'; this.style.background='rgba(223, 194, 133, 0.08)';">
                    <img src="{{ asset('assets/Logos/pacsal-logo.png') }}?v=1.1" 
                         alt="PACSAL" 
                         style="width: 18px; height: 18px; object-fit: contain; display: inline-block; vertical-align: middle;" />
                    <span>PACSAL</span>
                </a>
            </div>
        </div>
    </div>
</footer>
