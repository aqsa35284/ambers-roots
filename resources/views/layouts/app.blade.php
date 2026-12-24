<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', "Amber's Roots – Best Herbal Hair Oil in Pakistan | 15 Oils & 20+ Herbs")</title>
    <meta name="description" content="@yield('meta_description', "Buy Amber's Roots 100% Pure Herbal Hair Growth Oil in Pakistan. Slow-cooked blend of 15 oils & 20+ herbs (Amla, Reetha, Shikakai, Kalonji, Aloe Vera). Reduces hair fall & dandruff up to 90%. Free COD across Pakistan.")">
    <meta name="keywords" content="@yield('meta_keywords', "herbal hair oil pakistan, best hair growth oil in pakistan, anti hair fall oil, organic hair oil, dandruff hair oil, baal girne ka oil, amla reetha shikakai kalonji oil, ambers roots")">
    <meta name="robots" content="@yield('meta_robots', 'index, follow')">
    <link rel="canonical" href="@yield('canonical', url()->current())">

    <!-- Open Graph / Social Sharing -->
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:locale" content="en_PK">
    <meta property="og:url" content="@yield('canonical', url()->current())">
    <meta property="og:title" content="@yield('og_title', "Amber's Roots – Best Herbal Hair Oil in Pakistan | 15 Oils & 20+ Herbs")">
    <meta property="og:site_name" content="{{ $storeName ?? "Amber's Roots" }}">
    <meta property="og:description" content="@yield('meta_description', "Buy Amber's Roots 100% Pure Herbal Hair Growth Oil in Pakistan. 15 oils & 20+ herbs slow-cooked to reduce hair fall & dandruff up to 90%. Free Cash on Delivery.")">
    <meta property="og:image" content="@yield('og_image', asset('assets/product/1000082361.jpg'))">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('og_title', "Amber's Roots – Best Herbal Hair Oil in Pakistan | 15 Oils & 20+ Herbs")">
    <meta name="twitter:description" content="@yield('meta_description', "Buy Amber's Roots 100% Pure Herbal Hair Growth Oil in Pakistan. 15 oils & 20+ herbs slow-cooked to reduce hair fall & dandruff up to 90%. Free Cash on Delivery.")">
    <meta name="twitter:image" content="@yield('og_image', asset('assets/product/1000082361.jpg'))">

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" href="{{ asset('assets/Logos/logo-emblem-trimmed.png') }}">

    <!-- Google Fonts: Cinzel (Luxury Display) & Plus Jakarta Sans (Modern Clean) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Ambers Roots Theme Stylesheet -->
    <link rel="stylesheet" href="{{ asset('css/rivaaj-theme.css') }}?v={{ file_exists(public_path('css/rivaaj-theme.css')) ? filemtime(public_path('css/rivaaj-theme.css')) : '3.0' }}">
    <!-- Amber Custom Alerts & Modals Stylesheet -->
    <link rel="stylesheet" href="{{ asset('css/amber-alerts.css') }}?v=1.1">

    @php
        $dGold = $themePrimaryGold ?? '#c9931b';
        $dGoldLight = $themeGoldLight ?? '#fae092';
        $dGoldDark = $themeGoldDark ?? '#8c5e03';
        $dBotDeep = $themeBotanicalDeep ?? '#062112';
        $dBotDark = $themeBotanicalDark ?? '#0a331a';
        $dDarkSurf = $themeDarkSurface ?? '#0f4423';
        $dCream = $themeCreamBg ?? '#fbf9f4';
        $dLeaf = $themeLeafAccent ?? '#2d6a4f';
        $dAnnBg = $themeAnnouncementBg ?? '#062112';
        $dAnnText = $themeAnnouncementText ?? '#fae092';

        $parseRgb = function (?string $hex, string $fallback = '201, 147, 27'): string {
            if (!$hex) {
                return $fallback;
            }
            $hex = ltrim($hex, '#');
            if (strlen($hex) === 3) {
                $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
            }
            if (strlen($hex) !== 6 || !ctype_xdigit($hex)) {
                return $fallback;
            }
            return hexdec(substr($hex, 0, 2)) . ', ' . hexdec(substr($hex, 2, 2)) . ', ' . hexdec(substr($hex, 4, 2));
        };

        $rgbGold = $parseRgb($dGold, '201, 147, 27');
        $rgbBotDeep = $parseRgb($dBotDeep, '6, 33, 18');
        $rgbLeaf = $parseRgb($dLeaf, '45, 106, 79');
    @endphp

    <!-- Dynamic Theme & Color Scheme Engine -->
    <style id="ar-dynamic-theme-vars">
        :root {
            --rm-gold-primary: {{ $dGold }};
            --rm-gold-light: {{ $dGoldLight }};
            --rm-gold-dark: {{ $dGoldDark }};
            --rm-gold-gradient: linear-gradient(135deg, {{ $dGoldLight }} 0%, {{ $dGold }} 50%, {{ $dGoldDark }} 100%);
            --rm-gold-subtle: rgba({{ $rgbGold }}, 0.12);
            --rm-gold-border: rgba({{ $rgbGold }}, 0.30);
            --rm-shadow-gold: 0 4px 22px rgba({{ $rgbGold }}, 0.28);

            --rm-botanical-deep: {{ $dBotDeep }};
            --rm-botanical-dark: {{ $dBotDark }};
            --rm-botanical-primary: {{ $dDarkSurf }};
            --rm-botanical-leaf: {{ $dLeaf }};
            --rm-leaf-accent: {{ $dLeaf }};

            --rm-dark: {{ $dBotDeep }};
            --rm-dark-surface: {{ $dBotDark }};
            --rm-dark-elevated: {{ $dDarkSurf }};

            --rm-cream-bg: {{ $dCream }};
        }

        /* Dynamic Announcement Bar */
        .rm-announcement-bar {
            background: {{ $dAnnBg }} !important;
            color: {{ $dAnnText }} !important;
            border-bottom: 1px solid rgba({{ $rgbGold }}, 0.25) !important;
        }
        .rm-announcement-bar a,
        .rm-announcement-bar span,
        .rm-announcement-bar .rm-announcement-item {
            color: {{ $dAnnText }} !important;
        }

        /* Dynamic Sticky Header with Glassmorphism */
        .rm-header-wrapper {
            background: rgba(255, 255, 255, 0.96) !important;
            backdrop-filter: blur(14px) !important;
            -webkit-backdrop-filter: blur(14px) !important;
            border-bottom: 1.5px solid rgba({{ $rgbGold }}, 0.20) !important;
        }

        /* Dynamic Hero Lighting Glow */
        .rm-hero {
            background: radial-gradient(circle at 75% 35%, rgba({{ $rgbGold }}, 0.14) 0%, rgba({{ $rgbBotDeep }}, 0.04) 45%, transparent 70%), {{ $dCream }} !important;
        }

        /* Dynamic Luxury Primary Button */
        .rm-btn-primary {
            background: linear-gradient(135deg, {{ $dBotDeep }} 0%, {{ $dBotDark }} 100%) !important;
            border: 1.5px solid {{ $dGold }} !important;
            color: #ffffff !important;
            box-shadow: 0 6px 20px rgba({{ $rgbBotDeep }}, 0.35) !important;
        }
        .rm-btn-primary:hover {
            background: var(--rm-gold-gradient) !important;
            color: #081a0e !important;
            border-color: transparent !important;
            box-shadow: var(--rm-shadow-gold) !important;
        }

        /* Dynamic Dark Sections & Footer */
        .is-dark,
        .rm-footer {
            background: linear-gradient(180deg, {{ $dBotDeep }} 0%, #030d07 100%) !important;
        }

        /* Mobile Sticky Order Bar & Floating WhatsApp Safety */
        @media (max-width: 768px) {
            body.rm-has-sticky-bar .rm-floating-wa {
                display: none !important;
            }
            body.rm-has-sticky-bar .rm-footer,
            body.rm-has-sticky-bar .rm-footer-bottom {
                padding-bottom: 84px !important;
            }
        }
    </style>
    
    @stack('styles')

    @php
        $arOrgSameAs = array_values(array_filter([
            $socialInstagram ?? null,
            $socialFacebook ?? null,
            $socialTiktok ?? null,
            $socialYoutube ?? null,
        ]));
        $arOrgSchema = [
            '@type' => 'Organization',
            '@id' => url('/') . '#organization',
            'name' => $storeName ?? "Amber's Roots",
            'url' => url('/'),
            'logo' => asset('assets/Logos/logo-emblem-trimmed.png'),
        ];
        if (!empty($arOrgSameAs)) {
            $arOrgSchema['sameAs'] = $arOrgSameAs;
        }
        $arGlobalSchema = [
            '@context' => 'https://schema.org',
            '@graph' => [
                $arOrgSchema,
                [
                    '@type' => 'WebSite',
                    '@id' => url('/') . '#website',
                    'name' => $storeName ?? "Amber's Roots",
                    'url' => url('/'),
                    'inLanguage' => 'en-PK',
                ],
            ],
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($arGlobalSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
    @stack('structured_data')
</head>
<body>

    <!-- Header & Navigation -->
    @include('components.navbar')

    <!-- Main Content Page -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    @include('components.footer')

    <!-- Search Modal -->
    @include('components.search-modal')

    <!-- Cart Drawer -->
    @include('components.cart-drawer')

    <!-- Login Modal -->
    @include('components.login-modal')

    <!-- Global Floating WhatsApp Button (Shown ONLY when configured by Admin in Settings) -->
    @if(!empty($whatsappNumber))
    <a href="https://wa.me/{{ $whatsappNumber }}?text={{ urlencode('Hello ' . ($storeName ?? 'Ambers Roots') . '! I would like to inquire about your herbal hair care products.') }}" 
       target="_blank" 
       rel="noopener noreferrer"
       class="rm-floating-wa" 
       aria-label="Chat with us on WhatsApp"
       title="Chat with us on WhatsApp">
        <i class="fa-brands fa-whatsapp"></i>
        <span class="rm-wa-tooltip">Chat with us on WhatsApp</span>
        <span class="rm-wa-pulse"></span>
    </a>
    @endif

    <!-- Toast Notification Container -->
    <div class="rm-toast"></div>

    <!-- Amber Custom Luxury Alerts Engine -->
    <script src="{{ asset('js/amber-alerts.js') }}?v=1.0"></script>
    
    <!-- Interactive Script -->
    <script src="{{ asset('js/rivaaj-main.js') }}"></script>

    <!-- Session Flash Alerts Trigger -->
    @if(session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                AmberToast.success("{{ addslashes(session('success')) }}");
            });
        </script>
    @endif
    @if(session('error'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                AmberToast.error("{{ addslashes(session('error')) }}");
            });
        </script>
    @endif
    
    @stack('scripts')
</body>
</html>
