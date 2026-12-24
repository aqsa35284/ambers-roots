@extends('layouts.dashboard')

@section('title', 'Website Settings & Theme')
@section('header_title', 'Website Settings & Dynamic Color Scheme')
@section('header_subtitle', 'Configure brand identity, custom color palette, presets, and live storefront appearance')

@section('content')

<div style="max-width: 1040px; display: flex; flex-direction: column; gap: 24px;">

    <form action="{{ route('admin.settings.website.update') }}" method="POST" id="websiteSettingsForm">
        @csrf

        <!-- PANEL 1: Store Configuration & Information -->
        <div class="db-panel" style="margin-bottom: 24px;">
            <div class="db-panel-header">
                <div class="panel-title">
                    <i class="fa-solid fa-store" style="color: var(--db-gold);"></i> Store Information & Brand Details
                </div>
            </div>

            <div style="padding: 20px 24px;">
                <div class="db-form-row-2">
                    <div class="db-form-group">
                        <label class="db-form-label" for="store_name">Store Brand Name *</label>
                        <input type="text" name="store_name" id="store_name" value="{{ $storeName }}" class="db-form-input" required>
                    </div>

                    <div class="db-form-group">
                        <label class="db-form-label" for="store_tagline">Store Tagline</label>
                        <input type="text" name="store_tagline" id="store_tagline" value="{{ $storeTagline }}" class="db-form-input">
                    </div>
                </div>

                <div class="db-form-group">
                    <label class="db-form-label" for="announcement_text">Header Announcement Message *</label>
                    <input type="text" name="announcement_text" id="announcement_text" value="{{ $announcementText }}" class="db-form-input" required>
                    <div style="font-size: 0.75rem; color: var(--db-text-dim); margin-top: 4px;">
                        Displayed in the top ribbon above the navbar on every storefront page.
                    </div>
                </div>

                <div class="db-form-row-2">
                    <div class="db-form-group">
                        <label class="db-form-label" for="store_phone">Customer Support Phone</label>
                        <input type="text" name="store_phone" id="store_phone" value="{{ $storePhone }}" class="db-form-input">
                    </div>

                    <div class="db-form-group">
                        <label class="db-form-label" for="store_email">Support Email Address</label>
                        <input type="email" name="store_email" id="store_email" value="{{ $storeEmail }}" class="db-form-input">
                    </div>
                </div>

                <div class="db-form-row-2">
                    <div class="db-form-group">
                        <label class="db-form-label" for="store_address">Dispatch Center / Store Laboratory Address</label>
                        <input type="text" name="store_address" id="store_address" value="{{ $storeAddress }}" class="db-form-input" placeholder="e.g. Laboratory Address (Leave empty to hide)">
                    </div>

                    <div class="db-form-group">
                        <label class="db-form-label" for="free_shipping_min">Free Shipping Threshold (PKR)</label>
                        <input type="number" name="free_shipping_min" id="free_shipping_min" value="{{ $freeShippingMin }}" class="db-form-input" placeholder="0 = Free delivery on all orders">
                    </div>
                </div>

                <!-- Social Media Channels (Dynamic: Leave blank to hide from website) -->
                <div style="margin-top: 18px; padding-top: 18px; border-top: 1px solid var(--db-border);">
                    <div style="font-weight: 700; font-size: 0.95rem; color: var(--db-gold); margin-bottom: 4px; display: flex; align-items: center; gap: 8px;">
                        <i class="fa-solid fa-share-nodes"></i> Social Media Links (Optional)
                    </div>
                    <div style="font-size: 0.75rem; color: var(--db-text-dim); margin-bottom: 14px;">
                        Leave empty to completely hide social media buttons across the storefront footer. When you add links here, they will automatically appear.
                    </div>

                    <div class="db-form-row-2">
                        <div class="db-form-group">
                            <label class="db-form-label" for="social_instagram"><i class="fa-brands fa-instagram" style="color: #e1306c;"></i> Instagram Profile URL</label>
                            <input type="url" name="social_instagram" id="social_instagram" value="{{ $socialInstagram }}" class="db-form-input" placeholder="https://instagram.com/yourbrand">
                        </div>

                        <div class="db-form-group">
                            <label class="db-form-label" for="social_facebook"><i class="fa-brands fa-facebook-f" style="color: #1877f2;"></i> Facebook Page URL</label>
                            <input type="url" name="social_facebook" id="social_facebook" value="{{ $socialFacebook }}" class="db-form-input" placeholder="https://facebook.com/yourbrand">
                        </div>
                    </div>

                    <div class="db-form-row-2" style="margin-top: 12px;">
                        <div class="db-form-group">
                            <label class="db-form-label" for="social_tiktok"><i class="fa-brands fa-tiktok"></i> TikTok Profile URL</label>
                            <input type="url" name="social_tiktok" id="social_tiktok" value="{{ $socialTiktok }}" class="db-form-input" placeholder="https://tiktok.com/@yourbrand">
                        </div>

                        <div class="db-form-group">
                            <label class="db-form-label" for="social_youtube"><i class="fa-brands fa-youtube" style="color: #ff0000;"></i> YouTube Channel URL</label>
                            <input type="url" name="social_youtube" id="social_youtube" value="{{ $socialYoutube }}" class="db-form-input" placeholder="https://youtube.com/@yourbrand">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- PANEL 2: Dynamic Website Theme & Color Scheme Customizer -->
        <div class="db-panel" style="margin-bottom: 24px;">
            <div class="db-panel-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
                <div class="panel-title">
                    <i class="fa-solid fa-palette" style="color: var(--db-gold);"></i> Website Dynamic Theme &amp; Color Scheme
                </div>
                <span style="font-size: 0.75rem; background: rgba(201, 147, 27, 0.15); color: var(--db-gold); padding: 4px 10px; border-radius: 9999px; border: 1px solid rgba(201, 147, 27, 0.3);">
                    <i class="fa-solid fa-sparkles"></i> 100% Live Dynamic Storefront Styling
                </span>
            </div>

            <div style="padding: 24px;">
                <!-- 1. Quick Presets Bar -->
                <div style="margin-bottom: 24px;">
                    <label class="db-form-label" style="margin-bottom: 10px; display: flex; align-items: center; gap: 6px;">
                        <span>Choose Luxury Preset:</span>
                        <span style="font-size: 0.75rem; color: var(--db-text-dim); font-weight: normal;">(Clicking any preset auto-fills the color palette below)</span>
                    </label>

                    <input type="hidden" name="theme_preset" id="theme_preset" value="{{ $themePreset }}">

                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 12px;" id="presetGrid">
                        <!-- Preset 1: Royal Emerald & Gold -->
                        <div class="theme-preset-card {{ $themePreset === 'royal_emerald' ? 'is-active' : '' }}" 
                             onclick="selectPreset('royal_emerald', '#c9931b', '#fae092', '#8c5e03', '#062112', '#0a331a', '#0f4423', '#fbf9f4', '#2d6a4f', '#062112', '#fae092')">
                            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px;">
                                <strong style="font-size: 0.88rem; color: #fff;">Royal Emerald &amp; Gold</strong>
                                <span class="preset-badge">Ayurvedic</span>
                            </div>
                            <div class="preset-swatches">
                                <span style="background: #062112;" title="Botanical Deep"></span>
                                <span style="background: #c9931b;" title="Imperial Gold"></span>
                                <span style="background: #fae092;" title="Light Gold"></span>
                                <span style="background: #fbf9f4;" title="Warm Cream"></span>
                            </div>
                        </div>

                        <!-- Preset 2: Warm Amber & Gold -->
                        <div class="theme-preset-card {{ $themePreset === 'warm_amber' ? 'is-active' : '' }}" 
                             onclick="selectPreset('warm_amber', '#d97706', '#fde68a', '#92400e', '#1c1208', '#2c1d0c', '#3d2912', '#fffbeb', '#b45309', '#1c1208', '#fde68a')">
                            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px;">
                                <strong style="font-size: 0.88rem; color: #fff;">Warm Amber &amp; Gold</strong>
                                <span class="preset-badge">Organic</span>
                            </div>
                            <div class="preset-swatches">
                                <span style="background: #1c1208;" title="Amber Dark"></span>
                                <span style="background: #d97706;" title="Warm Amber"></span>
                                <span style="background: #fde68a;" title="Amber Light"></span>
                                <span style="background: #fffbeb;" title="Soft Cream"></span>
                            </div>
                        </div>

                        <!-- Preset 3: Midnight Obsidian & Champagne -->
                        <div class="theme-preset-card {{ $themePreset === 'midnight_obsidian' ? 'is-active' : '' }}" 
                             onclick="selectPreset('midnight_obsidian', '#dfc285', '#f5ecd7', '#9a7e3d', '#090e0c', '#121a16', '#1a2620', '#fafaf9', '#10b981', '#090e0c', '#dfc285')">
                            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px;">
                                <strong style="font-size: 0.88rem; color: #fff;">Obsidian &amp; Champagne</strong>
                                <span class="preset-badge">High-Luxe</span>
                            </div>
                            <div class="preset-swatches">
                                <span style="background: #090e0c;" title="Obsidian"></span>
                                <span style="background: #dfc285;" title="Champagne"></span>
                                <span style="background: #f5ecd7;" title="Light Gold"></span>
                                <span style="background: #fafaf9;" title="Pure Off-White"></span>
                            </div>
                        </div>

                        <!-- Preset 4: Botanical Forest Herbal -->
                        <div class="theme-preset-card {{ $themePreset === 'botanical_forest' ? 'is-active' : '' }}" 
                             onclick="selectPreset('botanical_forest', '#c29a2d', '#f7df99', '#7d6011', '#03170a', '#082813', '#0d3a1d', '#f4f8f4', '#15803d', '#03170a', '#f7df99')">
                            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px;">
                                <strong style="font-size: 0.88rem; color: #fff;">Botanical Forest</strong>
                                <span class="preset-badge">Herbal</span>
                            </div>
                            <div class="preset-swatches">
                                <span style="background: #03170a;" title="Deep Forest"></span>
                                <span style="background: #c29a2d;" title="Forest Gold"></span>
                                <span style="background: #15803d;" title="Leaf Green"></span>
                                <span style="background: #f4f8f4;" title="Mint Cream"></span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 2. Fine-grained Color Pickers Grid -->
                <div style="margin-bottom: 24px;">
                    <div style="font-weight: 700; color: #fff; margin-bottom: 14px; font-size: 0.95rem; display: flex; align-items: center; gap: 8px;">
                        <i class="fa-solid fa-sliders" style="color: var(--db-gold);"></i> Custom Color Palette Fine-Tuning:
                    </div>

                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px;">
                        <!-- Primary Brand Gold -->
                        <div class="color-picker-box">
                            <label class="db-form-label" for="theme_primary_gold">Primary Gold / Accent</label>
                            <div class="color-input-pair">
                                <input type="color" id="picker_primary_gold" value="{{ $themePrimaryGold }}" class="color-swatch-input" oninput="syncColor('theme_primary_gold', this.value)">
                                <input type="text" name="theme_primary_gold" id="theme_primary_gold" value="{{ $themePrimaryGold }}" class="db-form-input color-hex-text" maxlength="7" oninput="syncPicker('picker_primary_gold', this.value)">
                            </div>
                        </div>

                        <!-- Gold Light Highlight -->
                        <div class="color-picker-box">
                            <label class="db-form-label" for="theme_gold_light">Gold Light Highlight</label>
                            <div class="color-input-pair">
                                <input type="color" id="picker_gold_light" value="{{ $themeGoldLight }}" class="color-swatch-input" oninput="syncColor('theme_gold_light', this.value)">
                                <input type="text" name="theme_gold_light" id="theme_gold_light" value="{{ $themeGoldLight }}" class="db-form-input color-hex-text" maxlength="7" oninput="syncPicker('picker_gold_light', this.value)">
                            </div>
                        </div>

                        <!-- Gold Dark Shade -->
                        <div class="color-picker-box">
                            <label class="db-form-label" for="theme_gold_dark">Gold Dark Shade</label>
                            <div class="color-input-pair">
                                <input type="color" id="picker_gold_dark" value="{{ $themeGoldDark }}" class="color-swatch-input" oninput="syncColor('theme_gold_dark', this.value)">
                                <input type="text" name="theme_gold_dark" id="theme_gold_dark" value="{{ $themeGoldDark }}" class="db-form-input color-hex-text" maxlength="7" oninput="syncPicker('picker_gold_dark', this.value)">
                            </div>
                        </div>

                        <!-- Botanical Deep Background -->
                        <div class="color-picker-box">
                            <label class="db-form-label" for="theme_botanical_deep">Botanical Deep Dark</label>
                            <div class="color-input-pair">
                                <input type="color" id="picker_botanical_deep" value="{{ $themeBotanicalDeep }}" class="color-swatch-input" oninput="syncColor('theme_botanical_deep', this.value)">
                                <input type="text" name="theme_botanical_deep" id="theme_botanical_deep" value="{{ $themeBotanicalDeep }}" class="db-form-input color-hex-text" maxlength="7" oninput="syncPicker('picker_botanical_deep', this.value)">
                            </div>
                        </div>

                        <!-- Botanical Dark Surface -->
                        <div class="color-picker-box">
                            <label class="db-form-label" for="theme_botanical_dark">Botanical Surface Dark</label>
                            <div class="color-input-pair">
                                <input type="color" id="picker_botanical_dark" value="{{ $themeBotanicalDark }}" class="color-swatch-input" oninput="syncColor('theme_botanical_dark', this.value)">
                                <input type="text" name="theme_botanical_dark" id="theme_botanical_dark" value="{{ $themeBotanicalDark }}" class="db-form-input color-hex-text" maxlength="7" oninput="syncPicker('picker_botanical_dark', this.value)">
                            </div>
                        </div>

                        <!-- Warm Cream Background -->
                        <div class="color-picker-box">
                            <label class="db-form-label" for="theme_cream_bg">Warm Cream Background</label>
                            <div class="color-input-pair">
                                <input type="color" id="picker_cream_bg" value="{{ $themeCreamBg }}" class="color-swatch-input" oninput="syncColor('theme_cream_bg', this.value)">
                                <input type="text" name="theme_cream_bg" id="theme_cream_bg" value="{{ $themeCreamBg }}" class="db-form-input color-hex-text" maxlength="7" oninput="syncPicker('picker_cream_bg', this.value)">
                            </div>
                        </div>

                        <!-- Botanical Leaf Accent -->
                        <div class="color-picker-box">
                            <label class="db-form-label" for="theme_leaf_accent">Botanical Leaf Accent</label>
                            <div class="color-input-pair">
                                <input type="color" id="picker_leaf_accent" value="{{ $themeLeafAccent }}" class="color-swatch-input" oninput="syncColor('theme_leaf_accent', this.value)">
                                <input type="text" name="theme_leaf_accent" id="theme_leaf_accent" value="{{ $themeLeafAccent }}" class="db-form-input color-hex-text" maxlength="7" oninput="syncPicker('picker_leaf_accent', this.value)">
                            </div>
                        </div>

                        <!-- Announcement Bar Background -->
                        <div class="color-picker-box">
                            <label class="db-form-label" for="theme_announcement_bg">Top Ribbon Background</label>
                            <div class="color-input-pair">
                                <input type="color" id="picker_announcement_bg" value="{{ $themeAnnouncementBg }}" class="color-swatch-input" oninput="syncColor('theme_announcement_bg', this.value)">
                                <input type="text" name="theme_announcement_bg" id="theme_announcement_bg" value="{{ $themeAnnouncementBg }}" class="db-form-input color-hex-text" maxlength="7" oninput="syncPicker('picker_announcement_bg', this.value)">
                            </div>
                        </div>

                        <!-- Announcement Bar Text -->
                        <div class="color-picker-box">
                            <label class="db-form-label" for="theme_announcement_text">Top Ribbon Text</label>
                            <div class="color-input-pair">
                                <input type="color" id="picker_announcement_text" value="{{ $themeAnnouncementText }}" class="color-swatch-input" oninput="syncColor('theme_announcement_text', this.value)">
                                <input type="text" name="theme_announcement_text" id="theme_announcement_text" value="{{ $themeAnnouncementText }}" class="db-form-input color-hex-text" maxlength="7" oninput="syncPicker('picker_announcement_text', this.value)">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 3. Interactive Real-Time Live Preview Card -->
                <div style="background: #0d1512; border: 1.5px solid rgba(201, 147, 27, 0.3); border-radius: 14px; padding: 18px 20px; margin-top: 20px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px;">
                        <span style="font-weight: 700; color: var(--db-gold); font-size: 0.88rem; display: flex; align-items: center; gap: 6px;">
                            <i class="fa-solid fa-eye"></i> Real-Time Live Storefront Preview:
                        </span>
                        <span style="font-size: 0.72rem; color: #94a3b8;">Updates instantly as you tweak colors</span>
                    </div>

                    <!-- Live Preview Stage -->
                    <div id="livePreviewContainer" style="background: {{ $themeCreamBg }}; border-radius: 10px; overflow: hidden; border: 1px solid rgba(0,0,0,0.1); box-shadow: 0 4px 16px rgba(0,0,0,0.25);">
                        <!-- Preview Announcement Strip -->
                        <div id="prevAnnBar" style="background: {{ $themeAnnouncementBg }}; color: {{ $themeAnnouncementText }}; padding: 6px 14px; font-size: 0.74rem; display: flex; justify-content: space-between; align-items: center; font-weight: 600;">
                            <span><i class="fa-solid fa-phone" style="margin-right: 4px;"></i> {{ $storePhone ?? '+92 327 2222180' }}</span>
                            <span>{{ $announcementText ?? "Trusted by 50,000+ Happy Customers across Pakistan" }}</span>
                            <span><i class="fa-solid fa-truck-fast" style="margin-right: 4px;"></i> Free Shipping</span>
                        </div>

                        <!-- Preview Header Bar -->
                        <div id="prevHeader" style="background: #ffffff; padding: 10px 16px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1.5px solid rgba(201,147,27,0.25);">
                            <div style="font-family: 'Cinzel', serif; font-weight: 800; font-size: 1.05rem; color: #0a2d14;" id="prevBrandName">
                                {{ $storeName }} <span id="prevBrandAccent" style="color: {{ $themePrimaryGold }};">Roots</span>
                            </div>
                            <div style="display: flex; gap: 14px; font-size: 0.78rem; font-weight: 700;">
                                <span id="prevNavActive" style="color: {{ $themePrimaryGold }}; border-bottom: 2px solid {{ $themePrimaryGold }}; padding-bottom: 2px;">Home</span>
                                <span style="color: #475569;">Products</span>
                                <span style="color: #475569;">About Us</span>
                                <span style="color: #475569;">Contact</span>
                            </div>
                        </div>

                        <!-- Preview Hero Content Block -->
                        <div id="prevHeroBlock" style="padding: 20px; background: radial-gradient(circle at 75% 35%, rgba(201,147,27,0.15) 0%, transparent 60%), {{ $themeCreamBg }}; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
                            <div style="max-width: 440px;">
                                <div id="prevHeroBadge" style="display: inline-flex; align-items: center; gap: 6px; background: #ffffff; border: 1px solid rgba(201,147,27,0.3); padding: 3px 10px; border-radius: 9999px; font-size: 0.7rem; font-weight: 700; color: {{ $themePrimaryGold }}; margin-bottom: 8px;">
                                    <i class="fa-solid fa-leaf" id="prevLeafIcon" style="color: {{ $themeLeafAccent }};"></i> 100% Herbal &amp; Organic Formula
                                </div>
                                <h4 style="font-family: 'Cinzel', serif; font-size: 1.25rem; font-weight: 800; color: {{ $themeBotanicalDeep }}; margin: 0 0 6px;" id="prevHeroHeading">
                                    Pure Ayurvedic Hair Oil
                                </h4>
                                <p style="font-size: 0.78rem; color: #55695d; margin: 0 0 12px; line-height: 1.5;">
                                    Deep root nourishment and authentic hair growth with 21 rare Eastern botanical herbs.
                                </p>
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <button type="button" id="prevBtnPrimary" style="background: linear-gradient(135deg, {{ $themeBotanicalDeep }} 0%, {{ $themeBotanicalDark }} 100%); color: #ffffff; border: 1.5px solid {{ $themePrimaryGold }}; padding: 8px 18px; border-radius: 9999px; font-size: 0.78rem; font-weight: 700; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 4px 14px rgba(0,0,0,0.2);">
                                        <i class="fa-solid fa-bag-shopping"></i> Order Now (COD)
                                    </button>
                                    <strong id="prevPriceTag" style="font-family: 'Cinzel', serif; font-size: 1.15rem; font-weight: 800; color: {{ $themeBotanicalDeep }};">
                                        Rs. 2,450
                                    </strong>
                                </div>
                            </div>

                            <!-- Preview Mini Review Card -->
                            <div style="background: #ffffff; border: 1px solid rgba(201,147,27,0.25); border-radius: 10px; padding: 12px 14px; width: 200px; box-shadow: 0 4px 12px rgba(0,0,0,0.06);">
                                <div style="color: #eab308; font-size: 0.75rem; margin-bottom: 4px;">
                                    <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                                </div>
                                <p style="font-size: 0.72rem; color: #334155; margin: 0 0 6px; font-style: italic;">"Hair fall stopped in 10 days, amazing herbal oil!"</p>
                                <div style="font-size: 0.68rem; font-weight: 700; color: {{ $themeLeafAccent }}; display: flex; align-items: center; gap: 4px;" id="prevReviewVer">
                                    <i class="fa-solid fa-circle-check"></i> Verified Buyer (Lahore)
                                </div>
                            </div>
                        </div>

                        <!-- Preview Dark Footer Strip -->
                        <div id="prevFooter" style="background: linear-gradient(180deg, {{ $themeBotanicalDeep }} 0%, #030d07 100%); color: #9ca3af; padding: 10px 16px; font-size: 0.72rem; display: flex; justify-content: space-between; align-items: center; border-top: 1px solid rgba(201,147,27,0.25);">
                            <span>&copy; {{ date('Y') }} {{ $storeName }}. All rights reserved.</span>
                            <span id="prevFooterAccent" style="color: {{ $themeGoldLight }}; font-weight: 600;">Pure Herbs, Pure Results</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Submit Button Bar -->
        <div style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 24px;">
            <button type="submit" class="btn-db btn-db-gold" style="padding: 14px 34px; font-size: 1rem; font-weight: 700; border-radius: 8px; box-shadow: 0 4px 18px rgba(201, 147, 27, 0.4);">
                <i class="fa-solid fa-save"></i> Save Website Settings &amp; Theme Colors
            </button>
        </div>
    </form>
</div>

@push('styles')
<style>
/* Preset Card Styling */
.theme-preset-card {
    background: #141c18;
    border: 1.5px solid rgba(255, 255, 255, 0.1);
    border-radius: 12px;
    padding: 14px 16px;
    cursor: pointer;
    transition: all 0.25s ease;
    user-select: none;
}
.theme-preset-card:hover {
    border-color: var(--db-gold);
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(0, 0, 0, 0.4);
}
.theme-preset-card.is-active {
    border-color: var(--db-gold);
    background: #1c2720;
    box-shadow: 0 0 0 2px rgba(201, 147, 27, 0.4), 0 8px 24px rgba(0, 0, 0, 0.4);
}
.preset-badge {
    font-size: 0.65rem;
    font-weight: 700;
    text-transform: uppercase;
    background: rgba(201, 147, 27, 0.2);
    color: var(--db-gold);
    padding: 2px 6px;
    border-radius: 4px;
}
.preset-swatches {
    display: flex;
    gap: 6px;
    margin-top: 6px;
}
.preset-swatches span {
    width: 22px;
    height: 22px;
    border-radius: 50%;
    border: 1.5px solid rgba(255, 255, 255, 0.2);
    display: inline-block;
}

/* Color Picker Input Pairs */
.color-picker-box {
    background: #151d19;
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 10px;
    padding: 12px 14px;
}
.color-picker-box .db-form-label {
    font-size: 0.78rem;
    margin-bottom: 6px;
    color: #e2e8f0;
}
.color-input-pair {
    display: flex;
    align-items: center;
    gap: 8px;
}
.color-swatch-input {
    width: 38px;
    height: 38px;
    border: none;
    border-radius: 8px;
    background: none;
    cursor: pointer;
    padding: 0;
    outline: none;
}
.color-swatch-input::-webkit-color-swatch-wrapper {
    padding: 0;
}
.color-swatch-input::-webkit-color-swatch {
    border: 1.5px solid rgba(255, 255, 255, 0.3);
    border-radius: 8px;
}
.color-hex-text {
    font-family: 'Courier New', Courier, monospace;
    font-weight: 700;
    font-size: 0.88rem;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}
</style>
@endpush

@push('scripts')
<script>
// Select a preset and populate inputs & live preview
function selectPreset(name, pGold, pGoldLight, pGoldDark, pBotDeep, pBotDark, pDarkSurf, pCream, pLeaf, pAnnBg, pAnnText) {
    document.getElementById('theme_preset').value = name;

    // Highlight card
    document.querySelectorAll('.theme-preset-card').forEach(el => el.classList.remove('is-active'));
    event.currentTarget.classList.add('is-active');

    // Update form values
    setColorField('theme_primary_gold', 'picker_primary_gold', pGold);
    setColorField('theme_gold_light', 'picker_gold_light', pGoldLight);
    setColorField('theme_gold_dark', 'picker_gold_dark', pGoldDark);
    setColorField('theme_botanical_deep', 'picker_botanical_deep', pBotDeep);
    setColorField('theme_botanical_dark', 'picker_botanical_dark', pBotDark);
    setColorField('theme_cream_bg', 'picker_cream_bg', pCream);
    setColorField('theme_leaf_accent', 'picker_leaf_accent', pLeaf);
    setColorField('theme_announcement_bg', 'picker_announcement_bg', pAnnBg);
    setColorField('theme_announcement_text', 'picker_announcement_text', pAnnText);

    updateLivePreview();
}

function setColorField(textId, pickerId, val) {
    const textEl = document.getElementById(textId);
    const pickerEl = document.getElementById(pickerId);
    if (textEl) textEl.value = val;
    if (pickerEl) pickerEl.value = val;
}

function syncColor(textId, val) {
    const textEl = document.getElementById(textId);
    if (textEl) textEl.value = val;
    markCustomPreset();
    updateLivePreview();
}

function syncPicker(pickerId, val) {
    if (/^#[0-9a-fA-F]{6}$/.test(val)) {
        const pickerEl = document.getElementById(pickerId);
        if (pickerEl) pickerEl.value = val;
        markCustomPreset();
        updateLivePreview();
    }
}

function markCustomPreset() {
    document.getElementById('theme_preset').value = 'custom';
    document.querySelectorAll('.theme-preset-card').forEach(el => el.classList.remove('is-active'));
}

// Update the real-time preview card
function updateLivePreview() {
    const pGold = document.getElementById('theme_primary_gold')?.value || '#c9931b';
    const pGoldLight = document.getElementById('theme_gold_light')?.value || '#fae092';
    const pBotDeep = document.getElementById('theme_botanical_deep')?.value || '#062112';
    const pBotDark = document.getElementById('theme_botanical_dark')?.value || '#0a331a';
    const pCream = document.getElementById('theme_cream_bg')?.value || '#fbf9f4';
    const pLeaf = document.getElementById('theme_leaf_accent')?.value || '#2d6a4f';
    const pAnnBg = document.getElementById('theme_announcement_bg')?.value || '#062112';
    const pAnnText = document.getElementById('theme_announcement_text')?.value || '#fae092';

    // Announcement bar
    const annBar = document.getElementById('prevAnnBar');
    if (annBar) {
        annBar.style.backgroundColor = pAnnBg;
        annBar.style.color = pAnnText;
    }

    // Brand accent & active nav
    const brandAccent = document.getElementById('prevBrandAccent');
    if (brandAccent) brandAccent.style.color = pGold;

    const navActive = document.getElementById('prevNavActive');
    if (navActive) {
        navActive.style.color = pGold;
        navActive.style.borderBottomColor = pGold;
    }

    // Hero block
    const heroBlock = document.getElementById('prevHeroBlock');
    if (heroBlock) {
        heroBlock.style.background = `radial-gradient(circle at 75% 35%, rgba(201,147,27,0.15) 0%, transparent 60%), ${pCream}`;
    }

    const heroBadge = document.getElementById('prevHeroBadge');
    if (heroBadge) heroBadge.style.color = pGold;

    const leafIcon = document.getElementById('prevLeafIcon');
    if (leafIcon) leafIcon.style.color = pLeaf;

    const heroHeading = document.getElementById('prevHeroHeading');
    if (heroHeading) heroHeading.style.color = pBotDeep;

    const priceTag = document.getElementById('prevPriceTag');
    if (priceTag) priceTag.style.color = pBotDeep;

    const btnPrimary = document.getElementById('prevBtnPrimary');
    if (btnPrimary) {
        btnPrimary.style.background = `linear-gradient(135deg, ${pBotDeep} 0%, ${pBotDark} 100%)`;
        btnPrimary.style.borderColor = pGold;
    }

    const reviewVer = document.getElementById('prevReviewVer');
    if (reviewVer) reviewVer.style.color = pLeaf;

    // Footer
    const footer = document.getElementById('prevFooter');
    if (footer) {
        footer.style.background = `linear-gradient(180deg, ${pBotDeep} 0%, #030d07 100%)`;
    }
    const footerAccent = document.getElementById('prevFooterAccent');
    if (footerAccent) footerAccent.style.color = pGoldLight;
}

// Initial trigger on load
document.addEventListener('DOMContentLoaded', updateLivePreview);
</script>
@endpush

@endsection

