@extends('layouts.app')

@section('title', "Organic Herbal Hair Oils in Pakistan – Amber's Roots Collection")
@section('meta_description', "Shop Amber's Roots 100% Natural Herbal Hair Oil made with 15 oils & 20+ herbs (Amla, Reetha, Shikakai, Kalonji, Fenugreek, Curry Leaves, Aloe Vera). Free Cash on Delivery in Pakistan.")
@section('og_title', "Organic Herbal Hair Oils in Pakistan – Amber's Roots Collection")

@section('content')
<!-- Luxury Catalog Hero Banner -->
<section class="rm-catalog-hero">
    <!-- NEW: animated light rays + floating herbs (decorative) -->
    <div class="rm-pg-rays" aria-hidden="true"></div>
    <div class="rm-pg-fx" id="rmCatalogFx" aria-hidden="true"></div>

    <div class="rm-catalog-hero-inner">
        <!-- Main Headline -->
        <h1 class="rm-catalog-title">
            Amber's Roots Herbal Collection
        </h1>

        <p class="rm-catalog-subtitle">
            15 mukhtalif qudrati oils aur 20+ taaqatwar jari botiyon ka shandaar imtizaaj &mdash; jo baal girna aur khushki 90% tak kam kare aur baalon ko qudrati mazbooti de.
        </p>

        <!-- Key Trust Pillars Ribbon -->
        <div class="rm-catalog-pillars">
            <div class="rm-pillar-item">
                <i class="fa-solid fa-leaf"></i>
                <span>100% Qudrati &bull; Koi Chemical Nahi</span>
            </div>
            <div class="rm-pillar-item">
                <i class="fa-solid fa-seedling"></i>
                <span>15 Oils &amp; 20+ Jari Botiyan</span>
            </div>
            <div class="rm-pillar-item">
                <i class="fa-solid fa-money-bill-wave"></i>
                <span>Poore Pakistan Mein Cash on Delivery</span>
            </div>
            <div class="rm-pillar-item">
                <i class="fa-solid fa-box-open"></i>
                <span>Open Parcel Check Allowed</span>
            </div>
        </div>
    </div>
</section>

<!-- NEW: Benefits ticker strip -->
<div class="rm-pg-ticker" aria-label="Store benefits">
    <div class="rm-pg-ticker-track">
        <span class="rm-pg-ticker-item"><i class="fa-solid fa-money-bill-wave"></i> Cash on Delivery Across Pakistan</span><span class="rm-pg-ticker-sep">&#10022;</span><span class="rm-pg-ticker-item"><i class="fa-solid fa-box-open"></i> Open Parcel Allowed</span><span class="rm-pg-ticker-sep">&#10022;</span><span class="rm-pg-ticker-item"><i class="fa-solid fa-leaf"></i> 15 Oils &amp; 20+ Jari Botiyan</span><span class="rm-pg-ticker-sep">&#10022;</span><span class="rm-pg-ticker-item"><i class="fa-solid fa-ban"></i> Koi Chemical Nahi &bull; Koi Side Effect Nahi</span><span class="rm-pg-ticker-sep">&#10022;</span><span class="rm-pg-ticker-item"><i class="fa-solid fa-shield-halved"></i> 7-Din Return Guarantee</span><span class="rm-pg-ticker-sep">&#10022;</span>
        <span aria-hidden="true" style="display: contents;"><span class="rm-pg-ticker-item"><i class="fa-solid fa-money-bill-wave"></i> Cash on Delivery Across Pakistan</span><span class="rm-pg-ticker-sep">&#10022;</span><span class="rm-pg-ticker-item"><i class="fa-solid fa-box-open"></i> Open Parcel Allowed</span><span class="rm-pg-ticker-sep">&#10022;</span><span class="rm-pg-ticker-item"><i class="fa-solid fa-leaf"></i> 15 Oils &amp; 20+ Jari Botiyan</span><span class="rm-pg-ticker-sep">&#10022;</span><span class="rm-pg-ticker-item"><i class="fa-solid fa-ban"></i> Koi Chemical Nahi &bull; Koi Side Effect Nahi</span><span class="rm-pg-ticker-sep">&#10022;</span><span class="rm-pg-ticker-item"><i class="fa-solid fa-shield-halved"></i> 7-Din Return Guarantee</span><span class="rm-pg-ticker-sep">&#10022;</span></span>
    </div>
</div>

@php
    $rmSpot = collect($products ?? [])->first();
    $rmSingle = count($products ?? []) === 1 && $rmSpot;
    $rmHerbs = [];
    $rmBenefits = [];
    if ($rmSingle) {
        $rmHerbs = array_values(array_filter(array_map('trim', explode(',', $rmSpot['ingredients'] ?? ''))));
        $rmBenefits = array_slice((array) ($rmSpot['benefits'] ?? []), 0, 4);
    }
    $rmOrbit = array_slice($rmHerbs, 0, 5);
    $rmOrbitN = max(count($rmOrbit), 1);
@endphp

@if($rmSingle)
{{-- NEW: Single-product spotlight (shown only while the store has exactly one product) --}}
<section class="rm-spot">
    <div class="rm-pg-rays" aria-hidden="true"></div>
    <div class="rm-pg-fx" id="rmSpotFx" aria-hidden="true"></div>

    <div class="rm-spot-inner">
        <div class="rm-spot-visual">
            <div class="rm-spot-stage">
                <span class="rm-spot-glow" aria-hidden="true"></span>
                <span class="rm-spot-ring" aria-hidden="true"></span>

                @if(count($rmOrbit) > 0)
                <div class="rm-spot-orbit" aria-hidden="true" style="--a: {{ 360 / $rmOrbitN }}deg;">
                    @foreach($rmOrbit as $oi => $oh)
                        <span class="rm-spot-arm" style="--i: {{ $oi }};"><span class="rm-spot-chip" style="--i: {{ $oi }};"><i class="fa-solid fa-leaf"></i> {{ $oh }}</span></span>
                    @endforeach
                </div>
                @endif

                @php
                    $spotModel = $activeProducts->firstWhere('slug', $rmSpot['slug'] ?? '') ?? $activeProducts->first();
                    $spotHasDiscount = $spotModel && $spotModel->hasActiveDiscount();
                @endphp
                @if($spotHasDiscount && !empty($rmSpot['discount']))
                    <span class="rm-spot-discount"><i class="fa-solid fa-tag"></i> {{ $spotModel->discount_percent ? $spotModel->discount_percent . '% OFF' : $rmSpot['discount'] }}</span>
                @endif
                @if(isset($rmSpot['badge']))
                    <span class="rm-spot-bestseller"><i class="fa-solid fa-crown"></i> {{ $rmSpot['badge'] }}</span>
                @endif

                <a href="{{ url('/product/' . $rmSpot['slug']) }}" class="rm-spot-imglink" aria-label="View {{ $rmSpot['title'] }} details">
                    @if(!empty($rmSpot['image']))
                        <img src="{{ str_starts_with($rmSpot['image'], 'http') ? $rmSpot['image'] : asset($rmSpot['image']) }}" alt="{{ $rmSpot['title'] }}" class="rm-spot-img">
                    @else
                        <i class="fa-solid {{ $rmSpot['icon'] ?? 'fa-bottle-droplet' }} rm-spot-icon"></i>
                    @endif
                </a>
            </div>
        </div>

        <div class="rm-spot-info">
            <span class="rm-spot-eyebrow"><i class="fa-solid fa-crown"></i> {{ $rmSpot['category_name'] ?? 'Signature Formula' }}</span>
            <h2 class="rm-spot-title"><a href="{{ url('/product/' . $rmSpot['slug']) }}">{{ $rmSpot['title'] }}</a></h2>

            <div class="rm-spot-rating">
                <span class="rm-spot-stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></span>
                <strong>{{ number_format($rmSpot['rating'] ?? 5, 1) }}</strong>
                <span>({{ number_format($rmSpot['reviews_count'] ?? 0) }} reviews)</span>
                <span class="rm-spot-vol"><i class="fa-solid fa-flask"></i> {{ $rmSpot['volume'] ?? '' }}</span>
            </div>

            <p class="rm-spot-desc">{{ $rmSpot['short_desc'] ?? '' }}</p>

            <ul class="rm-spot-points">
                @forelse($rmBenefits as $rmB)
                    <li><i class="fa-solid fa-circle-check"></i> {{ $rmB }}</li>
                @empty
                    <li><i class="fa-solid fa-circle-check"></i> 15 qudrati oils aur 20+ taaqatwar jari botiyan</li>
                    <li><i class="fa-solid fa-circle-check"></i> Baal girna aur khushki 90% tak kam kare</li>
                    <li><i class="fa-solid fa-circle-check"></i> Naye baal ugaaye aur kharab baal repair kare</li>
                    <li><i class="fa-solid fa-circle-check"></i> 100% qudrati &mdash; koi chemical ya side effect nahi</li>
                @endforelse
            </ul>

            <div class="rm-spot-price">
                <span class="rm-spot-price-now">Rs. {{ number_format($spotModel ? $spotModel->effective_price : ($rmSpot['price'] ?? 0)) }}</span>
                @if($spotHasDiscount && !empty($rmSpot['original_price']) && $rmSpot['original_price'] > ($spotModel ? $spotModel->effective_price : ($rmSpot['price'] ?? 0)))
                    <span class="rm-spot-price-old">Rs. {{ number_format($rmSpot['original_price'] ?? 0) }}</span>
                    <span class="rm-spot-price-save">Save Rs. {{ number_format(($rmSpot['original_price'] ?? 0) - ($spotModel ? $spotModel->effective_price : ($rmSpot['price'] ?? 0))) }}</span>
                @endif
            </div>

            <div class="rm-spot-btns">
                <button type="button" class="rm-spot-btn-cart"
                        data-add-to-cart
                        data-product-title="{{ $rmSpot['title'] }}"
                        data-product-price="Rs. {{ number_format($rmSpot['price'] ?? 0) }}"
                        data-product-slug="{{ $rmSpot['slug'] }}"
                        data-product-icon="{{ $rmSpot['icon'] ?? 'fa-bottle-droplet' }}"
                        data-product-image="{{ asset($rmSpot['image'] ?? 'assets/product/1000082361.jpg') }}">
                    <i class="fa-solid fa-bag-shopping"></i> <span>Add to Cart</span>
                </button>
                <a href="{{ url('/product/' . $rmSpot['slug']) }}" class="rm-spot-btn-view"><i class="fa-solid fa-eye"></i> Full Details</a>
                @if(!empty($whatsappNumber))
                <a href="https://wa.me/{{ $whatsappNumber }}?text={{ urlencode('Hello Amber\'s Roots! I would like to order ' . $rmSpot['title'] . ' with Cash on Delivery.') }}" target="_blank" class="rm-spot-btn-wa" aria-label="Order via WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
                @endif
            </div>
        </div>
    </div>
</section>

{{-- NEW: Why choose --}}
<section class="rm-sx-sec is-cream">
    <div class="rm-sx-wrap">
        <div class="rm-sx-head">
            <span class="rm-sx-eyebrow">Amber's Roots Kyun Sab Se Alag Hai</span>
            <h2 class="rm-sx-h2">15 Oils. 20+ Jari Botiyan. Ek Hal.</h2>
        </div>
        <div class="rm-sx-grid4">
            <div class="rm-sx-card"><div class="rm-sx-icon"><i class="fa-solid fa-fire-burner"></i></div><h4>Slow-Cooked Formula</h4><p>15 mukhtalif oils aur 20+ jari botiyon ko halki aanch par aahista paka kar tayar kiya jata hai.</p></div>
            <div class="rm-sx-card"><div class="rm-sx-icon"><i class="fa-solid fa-shield-halved"></i></div><h4>90% Kam Hair Fall &amp; Khushki</h4><p>Jaron ko gehrai se ghiza de kar baal girna aur ziddi khushki mein waazeh kami laata hai.</p></div>
            <div class="rm-sx-card"><div class="rm-sx-icon"><i class="fa-solid fa-seedling"></i></div><h4>Naye Baal &amp; Damage Repair</h4><p>Naye baal ugaane mein madad de, kharab baal theek kare aur do-munh wale baal khatam kare.</p></div>
            <div class="rm-sx-card"><div class="rm-sx-icon"><i class="fa-solid fa-leaf"></i></div><h4>100% Khalis &amp; Mehfooz</h4><p>Bina kisi chemical ya side effect ke &mdash; har qism ke baalon ke liye bilkul mehfooz.</p></div>
        </div>
    </div>
</section>

@if(count($rmHerbs) > 0)
{{-- NEW: What's inside (built from the product's ingredient list) --}}
<section class="rm-sx-sec is-white">
    <div class="rm-sx-wrap">
        <div class="rm-sx-head">
            <span class="rm-sx-eyebrow">Har Bottle Ke Andar</span>
            <h2 class="rm-sx-h2">Qudrati Jari Botiyan &amp; Oils</h2>
        </div>
        <div class="rm-sx-herbs">
            @foreach($rmHerbs as $hi => $herb)
                <span class="rm-sx-herb" style="--d: {{ ($hi % 6) * 0.35 }}s;"><i class="fa-solid fa-seedling"></i> {{ $herb }}</span>
            @endforeach
        </div>
    </div>
</section>
@endif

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
@endif

<!-- Main Catalog Section -->
<section class="rm-catalog-main {{ count($products ?? []) <= 1 ? 'is-single' : '' }}">
    <div class="rm-catalog-container">
        
        <!-- Interactive Controls Bar: Filter Pills + Search + Sort -->
        <div class="rm-catalog-toolbar">
            <!-- Category Filter Pills -->
            <div class="rm-filter-pills" id="categoryFilterPills" role="tablist">
                @php
                    $prodCollection = collect($products ?? []);
                    $oilCount = $prodCollection->where('category', 'hair-oil')->count();
                    $shampooCount = $prodCollection->where('category', 'shampoo')->count();
                    $serumCount = $prodCollection->where('category', 'serum')->count();
                    $skincareCount = $prodCollection->where('category', 'skincare')->count();
                    $bundleCount = $prodCollection->where('category', 'bundle')->count();
                @endphp
                <button type="button" class="rm-filter-pill is-active" data-cat="all">
                    <span>All Formulations</span>
                    <span class="rm-pill-count">{{ $prodCollection->count() }}</span>
                </button>
                @if($oilCount > 0)
                <button type="button" class="rm-filter-pill" data-cat="hair-oil">
                    <i class="fa-solid fa-bottle-droplet"></i>
                    <span>Hair Oils</span>
                    <span class="rm-pill-count">{{ $oilCount }}</span>
                </button>
                @endif
                @if($shampooCount > 0)
                <button type="button" class="rm-filter-pill" data-cat="shampoo">
                    <i class="fa-solid fa-pump-soap"></i>
                    <span>Shampoos</span>
                    <span class="rm-pill-count">{{ $shampooCount }}</span>
                </button>
                @endif
                @if($serumCount > 0)
                <button type="button" class="rm-filter-pill" data-cat="serum">
                    <i class="fa-solid fa-wand-magic-sparkles"></i>
                    <span>Scalp Serums</span>
                    <span class="rm-pill-count">{{ $serumCount }}</span>
                </button>
                @endif
                @if($skincareCount > 0)
                <button type="button" class="rm-filter-pill" data-cat="skincare">
                    <i class="fa-solid fa-spa"></i>
                    <span>Skincare</span>
                    <span class="rm-pill-count">{{ $skincareCount }}</span>
                </button>
                @endif
                @if($bundleCount > 0)
                <button type="button" class="rm-filter-pill" data-cat="bundle">
                    <i class="fa-solid fa-boxes-stacked"></i>
                    <span>Value Bundles</span>
                    <span class="rm-pill-count">{{ $bundleCount }}</span>
                </button>
                @endif
            </div>

            <!-- Search & Sort Row -->
            <div class="rm-toolbar-actions">
                <!-- Search Box -->
                <div class="rm-search-box">
                    <i class="fa-solid fa-magnifying-glass rm-search-icon"></i>
                    <input type="text" id="catalogSearchInput" placeholder="Search by name, ingredient, benefit..." aria-label="Search formulations">
                    <button type="button" id="catalogSearchClear" class="rm-search-clear" title="Clear search" style="display: none;">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>

                <!-- Sort Dropdown -->
                <div class="rm-sort-box">
                    <label for="catalogSortSelect"><i class="fa-solid fa-arrow-down-short-wide"></i> Sort:</label>
                    <select id="catalogSortSelect" aria-label="Sort products">
                        <option value="featured">Featured & Best Selling</option>
                        <option value="price-asc">Price: Low to High</option>
                        <option value="price-desc">Price: High to Low</option>
                        <option value="rating">Highest Rated</option>
                        <option value="savings">Biggest Discount</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Catalog Status Bar -->
        <div class="rm-catalog-status">
            <span id="catalogResultsCount">Showing <strong>{{ count($products ?? []) }} Formulations</strong></span>
            <span class="rm-status-tip"><i class="fa-solid fa-circle-info"></i> Click any product image or title to read full Ayurvedic ingredients & application instructions</span>
        </div>

        <!-- Products 3-Column Luxury Grid -->
        <div class="rm-catalog-grid" id="catalogGrid">
            @foreach($products ?? [] as $prod)
                <div class="rm-catalog-card" 
                     data-category="{{ $prod['category'] ?? 'all' }}"
                     data-price="{{ $prod['price'] ?? 0 }}"
                     data-original-price="{{ $prod['original_price'] ?? 0 }}"
                     data-rating="{{ $prod['rating'] ?? 5 }}"
                     data-savings="{{ ($prod['original_price'] ?? 0) - ($prod['price'] ?? 0) }}"
                     data-title="{{ strtolower($prod['title'] ?? '') }}"
                     data-desc="{{ strtolower($prod['short_desc'] ?? '') }}"
                     data-ingredients="{{ strtolower($prod['ingredients'] ?? '') }}">
                    
                    <!-- Top Image Stage (Clickable to /product/{slug}) -->
                    <a href="{{ url('/product/' . $prod['slug']) }}" class="rm-card-stage" aria-label="View {{ $prod['title'] }} details">
                        <!-- Discount Badge -->
                        @php
                            $gridProdModel = $activeProducts->firstWhere('slug', $prod['slug'] ?? '');
                            $gridHasDiscount = $gridProdModel && $gridProdModel->hasActiveDiscount();
                        @endphp
                        @if($gridHasDiscount && !empty($prod['discount']))
                            <span class="rm-stage-badge-discount">
                                {{ $gridProdModel->discount_percent ? $gridProdModel->discount_percent . '% OFF' : $prod['discount'] }}
                            </span>
                        @endif

                        <!-- Status Badge (e.g. BEST SELLER) -->
                        @if(isset($prod['badge']))
                            <span class="rm-stage-badge-status">
                                <i class="fa-solid fa-crown" style="font-size: 0.65rem;"></i> {{ $prod['badge'] }}
                            </span>
                        @endif

                        <!-- Luxury Icon / Image Display -->
                        <div class="rm-stage-icon-wrap">
                            <div class="rm-stage-icon-halo"></div>
                            @if(!empty($prod['image']))
                                <img src="{{ str_starts_with($prod['image'], 'http') ? $prod['image'] : asset($prod['image']) }}" alt="{{ $prod['title'] }}" style="width: 100%; height: 100%; object-fit: contain; z-index: 2; position: relative;">
                            @else
                                <i class="fa-solid {{ $prod['icon'] ?? 'fa-bottle-droplet' }} rm-stage-icon"></i>
                            @endif
                        </div>

                        <!-- Volume Pill -->
                        <div class="rm-stage-volume-pill">
                            <i class="fa-solid fa-flask"></i>
                            <span>{{ $prod['volume'] }}</span>
                        </div>

                        <!-- Click Overlay Hint -->
                        <div class="rm-stage-hover-hint">
                            <span><i class="fa-solid fa-arrow-up-right-from-square"></i> Full Details</span>
                        </div>
                    </a>

                    <!-- Card Body Content -->
                    <div class="rm-card-body">
                        <!-- Meta: Category & Rating -->
                        <div class="rm-card-meta">
                            <span class="rm-card-cat-label">{{ $prod['category_name'] ?? 'Herbal Formula' }}</span>
                            <div class="rm-card-stars-wrap">
                                <div class="rm-card-stars">
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                </div>
                                <span class="rm-card-score">{{ number_format($prod['rating'], 1) }}</span>
                                <span class="rm-card-reviews">({{ number_format($prod['reviews_count']) }})</span>
                            </div>
                        </div>

                        <!-- Product Title (Clickable) -->
                        <h3 class="rm-card-title">
                            <a href="{{ url('/product/' . $prod['slug']) }}">{{ $prod['title'] }}</a>
                        </h3>

                        <!-- Short Description -->
                        <p class="rm-card-desc">
                            {{ $prod['short_desc'] }}
                        </p>

                        <!-- Key Botanical Herbs Mini Strip -->
                        @php
                            $herbList = array_slice(array_map('trim', explode(',', $prod['ingredients'] ?? '')), 0, 3);
                        @endphp
                        @if(!empty($herbList))
                            <div class="rm-card-herbs-strip">
                                <i class="fa-solid fa-seedling"></i>
                                <span>{{ implode(' • ', $herbList) }}</span>
                            </div>
                        @endif

                        <!-- Price & Savings Row -->
                        <div class="rm-card-price-row">
                            <div class="rm-price-group">
                                <span class="rm-current-price">Rs. {{ number_format($gridProdModel ? $gridProdModel->effective_price : $prod['price']) }}</span>
                                @if($gridHasDiscount && !empty($prod['original_price']) && $prod['original_price'] > ($gridProdModel ? $gridProdModel->effective_price : $prod['price']))
                                    <span class="rm-original-price">Rs. {{ number_format($prod['original_price']) }}</span>
                                @endif
                            </div>
                            @if($gridHasDiscount && !empty($prod['original_price']) && $prod['original_price'] > ($gridProdModel ? $gridProdModel->effective_price : $prod['price']))
                                <span class="rm-savings-pill">
                                    Save Rs. {{ number_format($prod['original_price'] - ($gridProdModel ? $gridProdModel->effective_price : $prod['price'])) }}
                                </span>
                            @endif
                        </div>

                        <!-- Action Buttons -->
                        <div class="rm-card-actions">
                            <a href="{{ url('/product/' . $prod['slug']) }}" class="rm-card-btn-view" title="View formulation, usage and reviews">
                                <i class="fa-solid fa-eye"></i>
                                <span>View Details</span>
                            </a>
                            <button type="button" class="rm-card-btn-add" 
                                    data-add-to-cart 
                                    data-product-title="{{ $prod['title'] }}" 
                                    data-product-price="Rs. {{ number_format($prod['price']) }}"
                                    data-product-slug="{{ $prod['slug'] }}"
                                    data-product-icon="{{ $prod['icon'] }}"
                                    data-product-image="{{ asset($prod['image'] ?? 'assets/product/1000082361.jpg') }}">
                                <i class="fa-solid fa-bag-shopping"></i>
                                <span>Add to Cart</span>
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Empty State (Shown if search/filter matches 0) -->
        <div class="rm-catalog-empty" id="catalogEmptyState" style="display: none;">
            <div class="rm-empty-icon">
                <i class="fa-solid fa-leaf"></i>
            </div>
            <h3 class="rm-empty-title">No Matching Formulations Found</h3>
            <p class="rm-empty-desc">We couldn't find any products matching your current search or category filter. Try using different keywords or reset filters.</p>
            <button type="button" class="rm-btn-primary" id="catalogResetBtn">
                <i class="fa-solid fa-rotate-left"></i>
                <span>Reset All Filters</span>
            </button>
        </div>

        <!-- Consultation Strip (Dynamic) -->
        @if(!empty($whatsappNumber))
        <div class="rm-catalog-consultation">
            <div class="rm-consultation-left">
                <div class="rm-consultation-icon">
                    <i class="fa-brands fa-whatsapp"></i>
                </div>
                <div>
                    <h3 class="rm-consultation-title">Need Personalized Hair Care Advice?</h3>
                    <p class="rm-consultation-desc">Talk directly with our Ayurvedic formulation specialist on WhatsApp for free guidance on hair thinning, dandruff, or damage.</p>
                </div>
            </div>
            <a href="https://wa.me/{{ $whatsappNumber }}?text={{ urlencode("Hello Ambers Roots! I would like free consultation to choose the best hair care formulation for my hair.") }}" target="_blank" class="rm-consultation-btn">
                <i class="fa-brands fa-whatsapp"></i>
                <span>Chat with Specialist</span>
            </a>
        </div>
        @endif

    </div>
</section>

@push('styles')
<style>
/* ==========================================================================
   AMBERS ROOTS - LUXURY PRODUCTS CATALOG STYLES
   ========================================================================== */

/* Catalog Hero Banner */
.rm-catalog-hero {
    position: relative;
    background: radial-gradient(circle at 50% 10%, rgba(197, 160, 89, 0.2) 0%, rgba(253, 251, 247, 1) 75%);
    padding: clamp(40px, 6vw, 75px) 24px clamp(35px, 5vw, 60px);
    border-bottom: 1px solid var(--rm-border);
    text-align: center;
    overflow: hidden;
}

.rm-catalog-hero::before {
    content: '';
    position: absolute;
    top: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 600px;
    height: 100%;
    background: radial-gradient(ellipse at top, rgba(223, 194, 133, 0.25) 0%, transparent 70%);
    pointer-events: none;
}

.rm-catalog-hero-inner {
    max-width: 980px;
    margin: 0 auto;
    position: relative;
    z-index: 1;
}

/* Breadcrumb */
.rm-catalog-breadcrumb {
    font-size: 0.8125rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.1em;
    margin-bottom: 16px;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: #64748b;
}

.rm-catalog-breadcrumb a {
    color: #64748b;
    text-decoration: none;
    transition: color 0.2s ease;
}

.rm-catalog-breadcrumb a:hover {
    color: var(--rm-gold-dark);
}

.rm-breadcrumb-sep {
    color: #cbd5e1;
}

.rm-breadcrumb-active {
    color: var(--rm-gold-dark);
    font-weight: 700;
}

/* Royal Badge */
.rm-catalog-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #ffffff;
    border: 1px solid var(--rm-gold-border);
    padding: 6px 16px;
    border-radius: var(--rm-radius-full);
    font-size: 0.8125rem;
    font-weight: 700;
    color: var(--rm-gold-dark);
    margin-bottom: 18px;
    box-shadow: var(--rm-shadow-sm);
}

.rm-catalog-badge i {
    color: var(--rm-gold-dark);
}

/* Titles */
.rm-catalog-title {
    font-family: var(--rm-font-display);
    font-size: clamp(2rem, 4.5vw, 3.2rem);
    font-weight: 700;
    color: var(--rm-dark);
    line-height: 1.15;
    letter-spacing: -0.02em;
    margin-bottom: 16px;
}

.rm-catalog-subtitle {
    color: #4b5563;
    font-size: clamp(0.92rem, 1.6vw, 1.05rem);
    line-height: 1.7;
    max-width: 760px;
    margin: 0 auto 28px;
}

/* Trust Pillars Ribbon */
.rm-catalog-pillars {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 14px clamp(12px, 2.5vw, 24px);
    flex-wrap: wrap;
    padding-top: 18px;
    border-top: 1px dashed rgba(197, 160, 89, 0.4);
}

.rm-pillar-item {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 0.8125rem;
    font-weight: 600;
    color: #1e293b;
    background: rgba(255, 255, 255, 0.85);
    padding: 6px 14px;
    border-radius: 9999px;
    border: 1px solid rgba(197, 160, 89, 0.3);
}

.rm-pillar-item i {
    color: var(--rm-gold-dark);
    font-size: 0.85rem;
}

/* Main Catalog Container */
.rm-catalog-main {
    padding: clamp(28px, 4vw, 56px) 20px clamp(48px, 6vw, 80px);
    background: #faf8f5;
    min-height: 60vh;
}

.rm-catalog-container {
    max-width: 1320px;
    margin: 0 auto;
}

/* Toolbar: Filters + Search + Sort */
.rm-catalog-toolbar {
    background: #ffffff;
    border: 1px solid var(--rm-border);
    border-radius: 20px;
    padding: 18px 24px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
    margin-bottom: 28px;
    display: flex;
    flex-direction: column;
    gap: 16px;
}

/* Category Filter Pills */
.rm-filter-pills {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
    overflow-x: auto;
    padding-bottom: 2px;
}

.rm-filter-pill {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #f8fafc;
    color: #475569;
    border: 1.5px solid #e2e8f0;
    padding: 9px 18px;
    border-radius: 9999px;
    font-family: inherit;
    font-size: 0.875rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
    white-space: nowrap;
    user-select: none;
}

.rm-filter-pill:hover {
    background: #f1f5f9;
    color: var(--rm-dark);
    border-color: #cbd5e1;
    transform: translateY(-1px);
}

.rm-filter-pill.is-active {
    background: var(--rm-dark) !important;
    color: #ffffff !important;
    border-color: var(--rm-gold-primary) !important;
    box-shadow: 0 4px 14px rgba(18, 19, 22, 0.25);
}

.rm-filter-pill.is-active i {
    color: var(--rm-gold-light) !important;
}

.rm-pill-count {
    background: rgba(0, 0, 0, 0.08);
    color: inherit;
    font-size: 0.72rem;
    font-weight: 700;
    padding: 2px 7px;
    border-radius: 9999px;
}

.rm-filter-pill.is-active .rm-pill-count {
    background: var(--rm-gold-primary);
    color: #121316;
}

/* Toolbar Search & Sort Row */
.rm-toolbar-actions {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
    border-top: 1px solid #f1f5f9;
    padding-top: 14px;
}

.rm-search-box {
    position: relative;
    flex: 1 1 300px;
    max-width: 460px;
}

.rm-search-icon {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: #94a3b8;
    font-size: 0.9rem;
    pointer-events: none;
}

.rm-search-box input {
    width: 100%;
    padding: 10px 38px 10px 38px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    font-family: inherit;
    font-size: 0.875rem;
    color: var(--rm-dark);
    transition: all 0.2s ease;
    outline: none;
}

.rm-search-box input:focus {
    background: #ffffff;
    border-color: var(--rm-gold-primary);
    box-shadow: 0 0 0 3px rgba(197, 160, 89, 0.18);
}

.rm-search-clear {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    background: none;
    border: none;
    color: #94a3b8;
    cursor: pointer;
    font-size: 0.85rem;
    padding: 4px;
}

.rm-search-clear:hover {
    color: #dc2626;
}

.rm-sort-box {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 0.875rem;
    font-weight: 600;
    color: #475569;
}

.rm-sort-box select {
    padding: 9px 14px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    font-family: inherit;
    font-size: 0.875rem;
    font-weight: 600;
    color: var(--rm-dark);
    cursor: pointer;
    outline: none;
    transition: border-color 0.2s ease;
}

.rm-sort-box select:focus {
    border-color: var(--rm-gold-primary);
}

/* Status Bar */
.rm-catalog-status {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 22px;
    font-size: 0.875rem;
    color: #64748b;
    flex-wrap: wrap;
    gap: 10px;
}

.rm-status-tip {
    font-size: 0.8125rem;
    color: #78716c;
}

.rm-status-tip i {
    color: var(--rm-gold-dark);
}

/* ==========================================================================
   PRODUCT CARDS GRID (3 Columns Desktop, 2 Tablet, 1 Mobile)
   ========================================================================== */
.rm-catalog-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 30px;
}

/* Luxury Card Item */
.rm-catalog-card {
    background: #ffffff;
    border-radius: 20px;
    border: 1px solid #ebd9b8;
    box-shadow: 0 4px 18px rgba(0, 0, 0, 0.04);
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    position: relative;
    overflow: hidden;
    transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
}

.rm-catalog-card:hover {
    transform: translateY(-8px);
    border-color: var(--rm-gold-primary);
    box-shadow: 0 20px 42px rgba(197, 160, 89, 0.22);
}

/* Card Top Stage */
.rm-card-stage {
    position: relative;
    height: 235px !important;
    min-height: 235px !important;
    max-height: 235px !important;
    width: 100% !important;
    flex: 0 0 235px !important;
    flex-shrink: 0 !important;
    background: radial-gradient(circle at center, #fbf7ef 0%, #eee1c8 100%);
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    text-decoration: none;
    color: inherit;
    overflow: hidden;
    border-bottom: 1px solid #f1e5cf;
}

/* Stage Discount Badge */
.rm-stage-badge-discount {
    position: absolute;
    top: 14px;
    left: 14px;
    background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
    color: #ffffff;
    font-size: 0.72rem;
    font-weight: 800;
    padding: 5px 12px;
    border-radius: 9999px;
    letter-spacing: 0.04em;
    text-transform: uppercase;
    box-shadow: 0 4px 12px rgba(220, 38, 38, 0.3);
    z-index: 3;
}

/* Stage Status Badge */
.rm-stage-badge-status {
    position: absolute;
    top: 14px;
    right: 14px;
    background: rgba(255, 255, 255, 0.95);
    border: 1px solid var(--rm-gold-border);
    color: var(--rm-gold-dark);
    font-size: 0.72rem;
    font-weight: 800;
    padding: 5px 12px;
    border-radius: 9999px;
    letter-spacing: 0.05em;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
    z-index: 3;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}

/* Icon Wrap & Halo */
.rm-stage-icon-wrap {
    position: relative;
    width: 130px;
    height: 130px;
    border-radius: 50%;
    background: #ffffff;
    border: 2px solid var(--rm-gold-primary);
    box-shadow: 0 10px 28px rgba(197, 160, 89, 0.35);
    display: flex;
    align-items: center;
    justify-content: center;
    transition: transform 0.35s ease;
}

.rm-catalog-card:hover .rm-stage-icon-wrap {
    transform: scale(1.08) rotate(-3deg);
    box-shadow: 0 14px 36px rgba(197, 160, 89, 0.45);
}

.rm-stage-icon {
    font-size: 3.6rem !important;
    color: var(--rm-gold-dark);
    filter: drop-shadow(0 4px 8px rgba(197, 160, 89, 0.3));
}

/* Volume Pill */
.rm-stage-volume-pill {
    position: absolute;
    bottom: 12px;
    right: 14px;
    background: rgba(255, 255, 255, 0.92);
    border: 1px solid rgba(197, 160, 89, 0.3);
    color: #475569;
    font-size: 0.72rem;
    font-weight: 700;
    padding: 4px 10px;
    border-radius: 9999px;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    backdrop-filter: blur(4px);
    z-index: 2;
}

.rm-stage-volume-pill i {
    color: var(--rm-gold-dark);
}

/* Hover Hint Overlay */
.rm-stage-hover-hint {
    position: absolute;
    inset: 0;
    background: rgba(18, 19, 22, 0.25);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.25s ease;
    z-index: 2;
}

.rm-stage-hover-hint span {
    background: #ffffff;
    color: var(--rm-dark);
    font-size: 0.8rem;
    font-weight: 700;
    padding: 8px 16px;
    border-radius: 9999px;
    border: 1px solid var(--rm-gold-primary);
    box-shadow: 0 6px 18px rgba(0, 0, 0, 0.15);
    transform: translateY(8px);
    transition: transform 0.25s ease;
}

.rm-catalog-card:hover .rm-stage-hover-hint {
    opacity: 1;
}

.rm-catalog-card:hover .rm-stage-hover-hint span {
    transform: translateY(0);
}

/* Card Body */
.rm-card-body {
    padding: 22px 20px 20px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    flex: 1 1 auto;
}

/* Meta: Category & Rating */
.rm-card-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 8px;
    font-size: 0.78rem;
}

.rm-card-cat-label {
    text-transform: uppercase;
    font-weight: 700;
    letter-spacing: 0.08em;
    color: var(--rm-gold-dark);
}

.rm-card-stars-wrap {
    display: inline-flex;
    align-items: center;
    gap: 4px;
}

.rm-card-stars {
    color: #eab308;
    font-size: 0.75rem;
    display: inline-flex;
    gap: 2px;
}

.rm-card-score {
    font-weight: 700;
    color: #1e293b;
    margin-left: 2px;
}

.rm-card-reviews {
    color: #94a3b8;
    font-size: 0.72rem;
}

/* Product Title */
.rm-card-title {
    font-family: var(--rm-font-display);
    font-size: 1.15rem;
    font-weight: 700;
    line-height: 1.35;
    color: var(--rm-dark);
    margin-bottom: 8px;
    min-height: 2.7em;
}

.rm-card-title a {
    color: inherit;
    text-decoration: none;
    transition: color 0.2s ease;
}

.rm-catalog-card:hover .rm-card-title a {
    color: var(--rm-gold-dark);
}

/* Short Description */
.rm-card-desc {
    font-size: 0.8125rem;
    color: #64748b;
    line-height: 1.55;
    margin-bottom: 12px;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    min-height: 2.5em;
}

/* Key Ingredients Strip */
.rm-card-herbs-strip {
    background: #f4f8f3;
    border: 1px solid #d1e7dd;
    color: #166534;
    font-size: 0.72rem;
    font-weight: 600;
    padding: 5px 10px;
    border-radius: 8px;
    margin-bottom: 16px;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    max-width: 100%;
}

.rm-card-herbs-strip i {
    color: #15803d;
    flex-shrink: 0;
}

/* Price & Savings Row */
.rm-card-price-row {
    display: flex;
    align-items: baseline;
    justify-content: space-between;
    margin-bottom: 16px;
    padding-top: 12px;
    border-top: 1px dashed #e2e8f0;
}

.rm-price-group {
    display: inline-flex;
    align-items: baseline;
    gap: 8px;
}

.rm-current-price {
    font-size: 1.38rem;
    font-weight: 800;
    color: var(--rm-dark);
    letter-spacing: -0.01em;
}

.rm-original-price {
    font-size: 0.88rem;
    color: #94a3b8;
    text-decoration: line-through;
    font-weight: 500;
}

.rm-savings-pill {
    background: #dcfce7;
    color: #15803d;
    font-size: 0.72rem;
    font-weight: 800;
    padding: 3px 8px;
    border-radius: 6px;
}

/* Action Buttons */
.rm-card-actions {
    display: grid;
    grid-template-columns: 1fr 1.35fr;
    gap: 8px;
}

.rm-card-btn-view {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    background: #ffffff;
    color: var(--rm-dark);
    border: 1.5px solid #cbd5e1;
    padding: 10px 12px;
    border-radius: 12px;
    font-size: 0.82rem;
    font-weight: 700;
    text-decoration: none;
    transition: all 0.2s ease;
    white-space: nowrap;
}

.rm-card-btn-view:hover {
    border-color: var(--rm-gold-primary);
    color: var(--rm-gold-dark);
    background: #faf7f2;
}

.rm-card-btn-add {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    background: var(--rm-dark);
    color: #ffffff;
    border: 1.5px solid var(--rm-gold-primary);
    padding: 10px 14px;
    border-radius: 12px;
    font-size: 0.82rem;
    font-weight: 700;
    letter-spacing: 0.02em;
    cursor: pointer;
    transition: all 0.2s ease;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    white-space: nowrap;
}

.rm-card-btn-add:hover {
    background: var(--rm-gold-gradient);
    color: #121316;
    border-color: transparent;
    transform: translateY(-2px);
    box-shadow: var(--rm-shadow-gold);
}

.rm-card-btn-add i {
    font-size: 0.85rem;
}

/* Empty State */
.rm-catalog-empty {
    text-align: center;
    padding: 60px 20px;
    background: #ffffff;
    border-radius: 20px;
    border: 1px dashed var(--rm-gold-border);
    max-width: 540px;
    margin: 20px auto 40px;
}

.rm-empty-icon {
    width: 64px;
    height: 64px;
    border-radius: 50%;
    background: var(--rm-gold-subtle);
    color: var(--rm-gold-dark);
    font-size: 1.8rem;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 16px;
}

.rm-empty-title {
    font-family: var(--rm-font-display);
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--rm-dark);
    margin-bottom: 8px;
}

.rm-empty-desc {
    color: #64748b;
    font-size: 0.9rem;
    line-height: 1.6;
    margin-bottom: 24px;
}

/* WhatsApp Consultation Banner */
.rm-catalog-consultation {
    margin-top: 50px;
    background: linear-gradient(135deg, #121316 0%, #1e2025 100%);
    border: 1.5px solid var(--rm-gold-primary);
    border-radius: 20px;
    padding: 30px 36px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 24px;
    box-shadow: 0 12px 36px rgba(0, 0, 0, 0.25);
    flex-wrap: wrap;
}

.rm-consultation-left {
    display: flex;
    align-items: center;
    gap: 20px;
    flex: 1 1 400px;
}

.rm-consultation-icon {
    width: 58px;
    height: 58px;
    border-radius: 50%;
    background: #25d366;
    color: #ffffff;
    font-size: 2rem;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    box-shadow: 0 6px 20px rgba(37, 211, 102, 0.4);
}

.rm-consultation-title {
    font-family: var(--rm-font-display);
    font-size: 1.35rem;
    font-weight: 700;
    color: #ffffff;
    margin-bottom: 4px;
}

.rm-consultation-desc {
    color: #cbd5e1;
    font-size: 0.88rem;
    line-height: 1.5;
}

.rm-consultation-btn {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: #25d366;
    color: #ffffff;
    font-weight: 700;
    font-size: 0.95rem;
    padding: 14px 26px;
    border-radius: 9999px;
    text-decoration: none;
    transition: all 0.25s ease;
    box-shadow: 0 6px 20px rgba(37, 211, 102, 0.35);
    white-space: nowrap;
}

.rm-consultation-btn:hover {
    background: #20bd5a;
    transform: translateY(-2px);
    box-shadow: 0 10px 26px rgba(37, 211, 102, 0.45);
}

/* ==========================================================================
   RESPONSIVE BREAKPOINTS (220px to 3000px)
   ========================================================================== */
@media (max-width: 1024px) {
    .rm-catalog-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 22px;
    }
    .rm-consultation-btn {
        width: 100%;
        justify-content: center;
    }
}

@media (max-width: 768px) {
    .rm-catalog-toolbar {
        padding: 14px 16px;
    }
    .rm-toolbar-actions {
        flex-direction: column;
        align-items: stretch;
    }
    .rm-search-box {
        max-width: 100%;
    }
    .rm-sort-box {
        width: 100%;
        justify-content: space-between;
    }
    .rm-sort-box select {
        flex: 1;
    }
}

@media (max-width: 640px) {
    .rm-catalog-grid {
        grid-template-columns: 1fr;
        gap: 20px;
    }
    .rm-catalog-card {
        max-width: 440px;
        margin: 0 auto;
        width: 100%;
    }
    .rm-card-stage {
        height: 220px !important;
        min-height: 220px !important;
        max-height: 220px !important;
        flex: 0 0 220px !important;
    }
    .rm-card-actions {
        grid-template-columns: 1fr 1fr;
    }
    .rm-consultation-left {
        flex-direction: column;
        text-align: center;
    }
}

@media (max-width: 380px) {
    .rm-card-actions {
        grid-template-columns: 1fr;
    }
    .rm-filter-pill {
        padding: 7px 12px;
        font-size: 0.78rem;
    }
}

/* Micro screens (234px - 280px) */
@media (max-width: 280px) {
    .rm-catalog-hero {
        padding: 24px 6px 18px;
    }
    .rm-catalog-title {
        font-size: 1.35rem;
    }
    .rm-catalog-card {
        padding: 12px 8px;
    }
    .rm-filter-pill {
        padding: 5px 8px;
        font-size: 0.72rem;
    }
    .rm-card-stage {
        height: 180px !important;
        min-height: 180px !important;
        max-height: 180px !important;
        flex: 0 0 180px !important;
    }
    .rm-btn-order-direct {
        font-size: 0.78rem;
        padding: 10px 8px;
    }
}

/* Ultra-Wide 2K/4K Scaling */
@media (min-width: 1920px) {
    .rm-catalog-container {
        max-width: 1800px;
    }
    .rm-catalog-grid {
        grid-template-columns: repeat(3, 1fr);
        gap: 40px;
    }
    .rm-card-stage {
        height: 270px !important;
        min-height: 270px !important;
        max-height: 270px !important;
        flex: 0 0 270px !important;
    }
    .rm-stage-icon-wrap {
        width: 150px;
        height: 150px;
    }
    .rm-stage-icon {
        font-size: 4.2rem !important;
    }
}

@media (min-width: 2101px) {
    .rm-catalog-container {
        max-width: 2050px;
    }
    .rm-catalog-grid {
        grid-template-columns: repeat(3, 1fr);
        gap: 48px;
    }
    .rm-card-stage {
        height: 310px !important;
        min-height: 310px !important;
        max-height: 310px !important;
        flex: 0 0 310px !important;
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
   NEW: CINEMATIC CATALOG HERO + CARD POLISH
   ========================================================================== */
.rm-catalog-hero {
    background:
        radial-gradient(ellipse at 50% 0%, rgba(201, 147, 27, 0.28) 0%, transparent 60%),
        linear-gradient(135deg, #041a0b 0%, #0a3818 52%, #06220e 100%) !important;
    border-bottom: 2px solid var(--rm-gold-border) !important;
    isolation: isolate;
}

.rm-catalog-hero::before {
    z-index: 0;
}

.rm-catalog-hero .rm-catalog-breadcrumb,
.rm-catalog-hero .rm-catalog-breadcrumb a {
    color: rgba(255, 255, 255, 0.75) !important;
}

.rm-catalog-hero .rm-breadcrumb-active {
    color: #f6d27a !important;
}

.rm-catalog-hero .rm-breadcrumb-sep {
    color: rgba(255, 255, 255, 0.35);
}

.rm-catalog-hero .rm-catalog-badge {
    background: rgba(255, 255, 255, 0.08) !important;
    border: 1px solid rgba(223, 177, 91, 0.5) !important;
    color: #ffffff !important;
    backdrop-filter: blur(6px);
    -webkit-backdrop-filter: blur(6px);
}

.rm-catalog-hero .rm-catalog-badge i,
.rm-catalog-hero .rm-catalog-badge span {
    color: #f6d27a !important;
}

.rm-catalog-hero .rm-catalog-badge span {
    color: #ffffff !important;
}

.rm-catalog-hero .rm-catalog-title {
    background: linear-gradient(100deg, #ffffff 0%, #fff3c4 30%, #f6d27a 50%, #fff3c4 70%, #ffffff 100%);
    background-size: 220% 100%;
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
    color: transparent !important;
    animation: rmPgShimmer 6s linear infinite;
}

.rm-catalog-hero .rm-catalog-subtitle {
    color: rgba(255, 255, 255, 0.82) !important;
}

.rm-catalog-hero .rm-catalog-pillars {
    border-top-color: rgba(223, 177, 91, 0.4) !important;
}

.rm-catalog-hero .rm-pillar-item {
    background: rgba(255, 255, 255, 0.08) !important;
    border-color: rgba(223, 177, 91, 0.5) !important;
    color: #ffffff !important;
    backdrop-filter: blur(6px);
    -webkit-backdrop-filter: blur(6px);
}

.rm-catalog-hero .rm-pillar-item i {
    color: #f6d27a !important;
}

.rm-catalog-hero .rm-catalog-hero-inner > * {
    animation: rmPgRise 0.9s cubic-bezier(0.16, 1, 0.3, 1) backwards;
}
.rm-catalog-hero .rm-catalog-hero-inner > *:nth-child(1) { animation-delay: 0.05s; }
.rm-catalog-hero .rm-catalog-hero-inner > *:nth-child(2) { animation-delay: 0.15s; }
.rm-catalog-hero .rm-catalog-hero-inner > *:nth-child(3) { animation-delay: 0.28s; }
.rm-catalog-hero .rm-catalog-hero-inner > *:nth-child(4) { animation-delay: 0.42s; }
.rm-catalog-hero .rm-catalog-hero-inner > *:nth-child(5) { animation-delay: 0.56s; }

.rm-catalog-hero .rm-pillar-item {
    transition: transform 0.25s ease, border-color 0.25s ease;
}

.rm-catalog-hero .rm-pillar-item:hover {
    transform: translateY(-3px);
    border-color: #f6d27a !important;
}

/* Product cards: halo pulse, floating product image, shine sweep */
.rm-stage-icon-halo {
    position: absolute;
    inset: -12px;
    border-radius: 50%;
    border: 2px solid rgba(201, 147, 27, 0.5);
    pointer-events: none;
    z-index: 1;
    animation: rmPgHalo 3s ease-out infinite;
}

@keyframes rmPgHalo {
    0%   { transform: scale(0.92); opacity: 0.9; }
    100% { transform: scale(1.3); opacity: 0; }
}

.rm-stage-icon-wrap img {
    animation: rmPgFloat 4.5s ease-in-out infinite;
}

@keyframes rmPgFloat {
    0%, 100% { translate: 0 0; }
    50%      { translate: 0 -7px; }
}

.rm-card-stage::after {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(115deg, transparent 40%, rgba(255, 255, 255, 0.55) 50%, transparent 60%);
    transform: translateX(-130%);
    pointer-events: none;
    z-index: 2;
}

.rm-catalog-card:hover .rm-card-stage::after {
    transform: translateX(130%);
    transition: transform 0.9s ease;
}

.rm-catalog-card .rm-card-btn-add {
    position: relative;
    overflow: hidden;
}

.rm-catalog-card:hover {
    box-shadow: 0 24px 50px rgba(201, 147, 27, 0.28);
}

/* Consultation banner polish */
.rm-catalog-consultation {
    position: relative;
    overflow: hidden;
}

.rm-catalog-consultation::before {
    content: '';
    position: absolute;
    top: -60%;
    right: -10%;
    width: 420px;
    height: 420px;
    background: radial-gradient(circle, rgba(201, 147, 27, 0.22) 0%, transparent 70%);
    pointer-events: none;
}

.rm-consultation-left,
.rm-consultation-btn {
    position: relative;
    z-index: 1;
}

.rm-consultation-icon {
    position: relative;
}

.rm-consultation-icon::after {
    content: '';
    position: absolute;
    inset: -2px;
    border-radius: 50%;
    border: 2px solid rgba(37, 211, 102, 0.6);
    animation: rmPgHalo 2.6s ease-out infinite;
}

@media (prefers-reduced-motion: reduce) {
    .rm-catalog-hero .rm-catalog-title,
    .rm-catalog-hero .rm-catalog-hero-inner > *,
    .rm-stage-icon-halo,
    .rm-stage-icon-wrap img,
    .rm-consultation-icon::after {
        animation: none !important;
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
   NEW: SINGLE-PRODUCT SPOTLIGHT
   ========================================================================== */
.rm-catalog-main.is-single .rm-catalog-toolbar,
.rm-catalog-main.is-single .rm-catalog-status,
.rm-catalog-main.is-single .rm-catalog-grid,
.rm-catalog-main.is-single .rm-catalog-empty {
    display: none !important;
}

.rm-catalog-main.is-single {
    min-height: 0;
    padding-top: clamp(30px, 4vw, 50px);
}

.rm-catalog-main.is-single .rm-catalog-consultation {
    margin-top: 0;
}

.rm-spot {
    position: relative;
    overflow: hidden;
    isolation: isolate;
    padding: clamp(50px, 7vw, 90px) 20px;
    background:
        radial-gradient(ellipse at 28% 50%, rgba(201, 147, 27, 0.24) 0%, transparent 55%),
        linear-gradient(135deg, #041a0b 0%, #0a3818 52%, #06220e 100%);
}

.rm-spot-inner {
    position: relative;
    z-index: 2;
    max-width: 1180px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: 1fr 1.05fr;
    gap: clamp(30px, 5vw, 70px);
    align-items: center;
}

.rm-spot-visual {
    display: flex;
    justify-content: center;
}

.rm-spot-stage {
    position: relative;
    width: min(100%, 470px);
    aspect-ratio: 1 / 1;
    border-radius: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: radial-gradient(circle at 50% 50%, rgba(223, 177, 91, 0.18) 0%, rgba(255, 255, 255, 0.04) 62%, rgba(255, 255, 255, 0.02) 100%);
    border: 1.5px solid rgba(223, 177, 91, 0.5);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    box-shadow: 0 30px 70px rgba(0, 0, 0, 0.45), inset 0 0 40px rgba(223, 177, 91, 0.08);
    transform: perspective(1100px) rotateX(var(--rm-rx, 0deg)) rotateY(var(--rm-ry, 0deg));
    transition: transform 0.18s ease-out;
}

.rm-spot-stage::after {
    content: '';
    position: absolute;
    inset: 0;
    border-radius: 32px;
    background: linear-gradient(115deg, transparent 38%, rgba(255, 255, 255, 0.2) 50%, transparent 62%);
    transform: translateX(-130%);
    animation: rmSpotShine 7s ease-in-out 1.5s infinite;
    pointer-events: none;
    z-index: 5;
    clip-path: inset(0 round 32px);
}

@keyframes rmSpotShine {
    0%, 55% { transform: translateX(-130%); }
    100%    { transform: translateX(130%); }
}

.rm-spot-glow {
    position: absolute;
    left: 50%;
    top: 50%;
    width: 80%;
    aspect-ratio: 1 / 1;
    margin-left: -40%;
    margin-top: -40%;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(223, 177, 91, 0.55) 0%, rgba(201, 147, 27, 0.2) 45%, transparent 72%);
    filter: blur(6px);
    animation: rmSpotBreathe 4.8s ease-in-out infinite;
    pointer-events: none;
}

@keyframes rmSpotBreathe {
    0%, 100% { transform: scale(0.92); opacity: 0.65; }
    50%      { transform: scale(1.08); opacity: 1; }
}

.rm-spot-ring {
    position: absolute;
    left: 50%;
    top: 50%;
    width: 72%;
    aspect-ratio: 1 / 1;
    margin-left: -36%;
    margin-top: -36%;
    border-radius: 50%;
    pointer-events: none;
    background: conic-gradient(from 0deg, transparent 0deg, rgba(223, 177, 91, 0.9) 70deg, transparent 140deg, transparent 200deg, rgba(223, 177, 91, 0.55) 260deg, transparent 330deg);
    -webkit-mask: radial-gradient(farthest-side, transparent calc(100% - 3px), #000 calc(100% - 2px));
    mask: radial-gradient(farthest-side, transparent calc(100% - 3px), #000 calc(100% - 2px));
    animation: rmSpotSpin 9s linear infinite;
}

@keyframes rmSpotSpin {
    to { transform: rotate(360deg); }
}

.rm-spot-orbit {
    position: absolute;
    left: 50%;
    top: 50%;
    width: 92%;
    aspect-ratio: 1 / 1;
    margin-left: -46%;
    margin-top: -46%;
    z-index: 3;
    pointer-events: none;
    animation: rmSpotSpin 38s linear infinite;
}

.rm-spot-arm {
    position: absolute;
    inset: 0;
    transform: rotate(calc(var(--i) * var(--a)));
}

.rm-spot-chip {
    position: absolute;
    top: 0;
    left: 50%;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    white-space: nowrap;
    padding: 6px 14px;
    border-radius: 9999px;
    font-size: 0.72rem;
    font-weight: 700;
    color: #ffffff;
    background: rgba(6, 34, 14, 0.8);
    border: 1px solid rgba(223, 177, 91, 0.7);
    box-shadow: 0 6px 18px rgba(0, 0, 0, 0.35);
    transform: translate(-50%, -50%) rotate(calc(var(--i) * var(--a) * -1));
    animation: rmSpotChip 38s linear infinite;
}

.rm-spot-chip i { color: #f6d27a; }

@keyframes rmSpotChip {
    from { transform: translate(-50%, -50%) rotate(calc(var(--i) * var(--a) * -1)); }
    to   { transform: translate(-50%, -50%) rotate(calc(var(--i) * var(--a) * -1 - 360deg)); }
}

.rm-spot-discount,
.rm-spot-bestseller {
    position: absolute;
    top: 18px;
    z-index: 6;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 0.74rem;
    font-weight: 800;
    padding: 6px 14px;
    border-radius: 9999px;
    letter-spacing: 0.05em;
    text-transform: uppercase;
}

.rm-spot-discount {
    left: 18px;
    background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
    color: #ffffff;
    box-shadow: 0 6px 16px rgba(220, 38, 38, 0.4);
}

.rm-spot-bestseller {
    right: 18px;
    background: var(--rm-gold-gradient, linear-gradient(135deg, #dfb15b 0%, #c9931b 100%));
    color: #121316;
    box-shadow: 0 6px 16px rgba(201, 147, 27, 0.35);
}

.rm-spot-imglink {
    position: relative;
    z-index: 4;
    width: 62%;
    height: 82%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.rm-spot-img {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;
    filter: drop-shadow(0 24px 40px rgba(0, 0, 0, 0.55)) drop-shadow(0 0 28px rgba(223, 177, 91, 0.25));
    animation: rmSpotFloat 5s ease-in-out infinite;
}

.rm-spot-icon {
    font-size: 6rem;
    color: #f6d27a;
}

@keyframes rmSpotFloat {
    0%, 100% { translate: 0 0; }
    50%      { translate: 0 -10px; }
}

.rm-spot-info {
    color: #ffffff;
}

.rm-spot-eyebrow {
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

.rm-spot-title {
    font-family: var(--rm-font-display, Georgia, serif);
    font-size: clamp(1.7rem, 3.6vw, 2.6rem);
    font-weight: 700;
    line-height: 1.2;
    margin: 0 0 14px;
}

.rm-spot-title a {
    text-decoration: none;
    background: linear-gradient(100deg, #ffffff 0%, #fff3c4 35%, #f6d27a 50%, #fff3c4 65%, #ffffff 100%);
    background-size: 220% 100%;
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
    animation: rmPgShimmer 6s linear infinite;
}

.rm-spot-rating {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
    font-size: 0.88rem;
    color: rgba(255, 255, 255, 0.8);
    margin-bottom: 16px;
}

.rm-spot-stars {
    color: #eab308;
    display: inline-flex;
    gap: 3px;
    font-size: 0.9rem;
}

.rm-spot-rating strong { color: #ffffff; }

.rm-spot-vol {
    margin-left: 4px;
    padding: 3px 12px;
    border-radius: 9999px;
    background: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(223, 177, 91, 0.4);
    font-weight: 700;
    font-size: 0.78rem;
}

.rm-spot-vol i { color: #f6d27a; margin-right: 4px; }

.rm-spot-desc {
    font-size: 0.98rem;
    line-height: 1.75;
    color: rgba(255, 255, 255, 0.82);
    margin: 0 0 18px;
}

.rm-spot-points {
    list-style: none;
    margin: 0 0 22px;
    padding: 0;
    display: grid;
    gap: 10px;
}

.rm-spot-points li {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    font-size: 0.92rem;
    color: rgba(255, 255, 255, 0.9);
}

.rm-spot-points i {
    color: #4ade80;
    margin-top: 3px;
}

.rm-spot-price {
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

.rm-spot-price-now {
    font-size: clamp(1.7rem, 4vw, 2.2rem);
    font-weight: 800;
    color: #f6d27a;
}

.rm-spot-price-old {
    font-size: 1.05rem;
    text-decoration: line-through;
    color: rgba(255, 255, 255, 0.5);
}

.rm-spot-price-save {
    margin-left: auto;
    font-size: 0.78rem;
    font-weight: 800;
    padding: 4px 12px;
    border-radius: 9999px;
    background: #dcfce7;
    color: #15803d;
}

.rm-spot-btns {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
}

.rm-spot-btn-cart,
.rm-spot-btn-view,
.rm-spot-btn-wa {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    height: 52px;
    border-radius: 9999px;
    font-weight: 800;
    font-size: 0.95rem;
    text-decoration: none;
    cursor: pointer;
    border: none;
    transition: transform 0.2s ease, filter 0.2s ease, background 0.2s ease;
}

.rm-spot-btn-cart {
    flex: 1 1 200px;
    padding: 0 28px;
    background: var(--rm-gold-gradient, linear-gradient(135deg, #dfb15b 0%, #c9931b 100%));
    color: #121316;
    animation: rmPgCta 2.8s ease-in-out infinite;
}

.rm-spot-btn-view {
    flex: 0 1 auto;
    padding: 0 26px;
    color: #ffffff;
    background: rgba(255, 255, 255, 0.1);
    border: 1.5px solid rgba(255, 255, 255, 0.35);
}

.rm-spot-btn-wa {
    width: 52px;
    background: #25d366;
    color: #ffffff;
    font-size: 1.5rem;
    box-shadow: 0 6px 20px rgba(37, 211, 102, 0.4);
}

.rm-spot-btn-cart:hover,
.rm-spot-btn-view:hover,
.rm-spot-btn-wa:hover {
    transform: translateY(-2px);
    filter: brightness(1.07);
}

@media (max-width: 900px) {
    .rm-spot-inner {
        grid-template-columns: 1fr;
    }
    .rm-spot-info {
        text-align: center;
    }
    .rm-spot-rating,
    .rm-spot-btns {
        justify-content: center;
    }
    .rm-spot-points {
        justify-items: start;
        max-width: 420px;
        margin-left: auto;
        margin-right: auto;
    }
    .rm-spot-price-save {
        margin-left: 0;
    }
    .rm-spot-price {
        justify-content: center;
    }
}

@media (max-width: 480px) {
    .rm-spot-chip {
        font-size: 0.62rem;
        padding: 4px 9px;
    }
}

@media (prefers-reduced-motion: reduce) {
    .rm-spot-stage::after,
    .rm-spot-glow,
    .rm-spot-ring,
    .rm-spot-orbit,
    .rm-spot-chip,
    .rm-spot-img,
    .rm-spot-title a,
    .rm-spot-btn-cart {
        animation: none !important;
    }
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const filterPills = document.querySelectorAll('.rm-filter-pill');
    const searchInput = document.getElementById('catalogSearchInput');
    const searchClear = document.getElementById('catalogSearchClear');
    const sortSelect = document.getElementById('catalogSortSelect');
    const cards = Array.from(document.querySelectorAll('.rm-catalog-card'));
    const grid = document.getElementById('catalogGrid');
    const emptyState = document.getElementById('catalogEmptyState');
    const countDisplay = document.getElementById('catalogResultsCount');
    const resetBtn = document.getElementById('catalogResetBtn');

    let currentCategory = 'all';
    let currentQuery = '';
    let currentSort = 'featured';

    function applyFiltersAndSort() {
        let visibleCount = 0;

        // 1. Filter
        cards.forEach(card => {
            const cat = card.getAttribute('data-category');
            const title = card.getAttribute('data-title') || '';
            const desc = card.getAttribute('data-desc') || '';
            const herbs = card.getAttribute('data-ingredients') || '';

            const matchesCategory = (currentCategory === 'all' || cat === currentCategory);
            const matchesQuery = !currentQuery || 
                title.includes(currentQuery) || 
                desc.includes(currentQuery) || 
                herbs.includes(currentQuery);

            if (matchesCategory && matchesQuery) {
                card.style.display = 'flex';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });

        // 2. Sort visible cards in DOM
        const visibleCards = cards.filter(c => c.style.display !== 'none');
        visibleCards.sort((a, b) => {
            const priceA = parseFloat(a.getAttribute('data-price')) || 0;
            const priceB = parseFloat(b.getAttribute('data-price')) || 0;
            const ratingA = parseFloat(a.getAttribute('data-rating')) || 0;
            const ratingB = parseFloat(b.getAttribute('data-rating')) || 0;
            const savingsA = parseFloat(a.getAttribute('data-savings')) || 0;
            const savingsB = parseFloat(b.getAttribute('data-savings')) || 0;

            if (currentSort === 'price-asc') return priceA - priceB;
            if (currentSort === 'price-desc') return priceB - priceA;
            if (currentSort === 'rating') return ratingB - ratingA;
            if (currentSort === 'savings') return savingsB - savingsA;
            return 0; // Default featured order
        });

        visibleCards.forEach(card => grid.appendChild(card));

        // 3. Update count & empty state
        if (visibleCount === 0) {
            grid.style.display = 'none';
            emptyState.style.display = 'block';
            countDisplay.innerHTML = 'Showing <strong>0 Formulations</strong>';
        } else {
            grid.style.display = 'grid';
            emptyState.style.display = 'none';
            countDisplay.innerHTML = `Showing <strong>${visibleCount} of ${cards.length} Formulations</strong>`;
        }
    }

    // Category click handler
    filterPills.forEach(pill => {
        pill.addEventListener('click', function () {
            filterPills.forEach(p => p.classList.remove('is-active'));
            this.classList.add('is-active');
            currentCategory = this.getAttribute('data-cat') || 'all';
            applyFiltersAndSort();
        });
    });

    // Search input handler
    if (searchInput) {
        searchInput.addEventListener('input', function () {
            currentQuery = this.value.trim().toLowerCase();
            if (searchClear) {
                searchClear.style.display = currentQuery ? 'block' : 'none';
            }
            applyFiltersAndSort();
        });
    }

    // Search clear button
    if (searchClear) {
        searchClear.addEventListener('click', function () {
            searchInput.value = '';
            currentQuery = '';
            this.style.display = 'none';
            applyFiltersAndSort();
            searchInput.focus();
        });
    }

    // Sort select handler
    if (sortSelect) {
        sortSelect.addEventListener('change', function () {
            currentSort = this.value;
            applyFiltersAndSort();
        });
    }

    // Reset button handler
    if (resetBtn) {
        resetBtn.addEventListener('click', function () {
            currentCategory = 'all';
            currentQuery = '';
            currentSort = 'featured';
            if (searchInput) searchInput.value = '';
            if (searchClear) searchClear.style.display = 'none';
            if (sortSelect) sortSelect.value = 'featured';
            filterPills.forEach(p => {
                p.classList.toggle('is-active', p.getAttribute('data-cat') === 'all');
            });
            applyFiltersAndSort();
        });
    }
});
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // NEW: floating herbs + golden dust in the hero (skipped for reduced motion)
    (function () {
        var host = document.getElementById('rmCatalogFx');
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
        var targets = document.querySelectorAll('.rm-catalog-toolbar, .rm-catalog-card, .rm-catalog-consultation');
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

<script>
document.addEventListener('DOMContentLoaded', function () {
    // NEW: floating herbs + golden dust in the hero (skipped for reduced motion)
    (function () {
        var host = document.getElementById('rmSpotFx');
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
        var targets = document.querySelectorAll('.rm-spot-info, .rm-sx-card, .rm-sx-step, .rm-sx-faq-item');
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

    // NEW: 3D tilt of the spotlight stage that follows the pointer (desktop only)
    (function () {
        var stage = document.querySelector('.rm-spot-stage');
        var host = document.querySelector('.rm-spot');
        var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (!stage || !host || reduce || !window.matchMedia('(hover: hover)').matches) return;
        host.addEventListener('pointermove', function (e) {
            var r = host.getBoundingClientRect();
            var x = (e.clientX - r.left) / r.width - 0.5;
            var y = (e.clientY - r.top) / r.height - 0.5;
            stage.style.setProperty('--rm-ry', (x * 10).toFixed(2) + 'deg');
            stage.style.setProperty('--rm-rx', (-y * 8).toFixed(2) + 'deg');
        });
        host.addEventListener('pointerleave', function () {
            stage.style.setProperty('--rm-ry', '0deg');
            stage.style.setProperty('--rm-rx', '0deg');
        });
    })();
});
</script>
@endpush

@push('structured_data')
@php
    $collectionItems = [];
    foreach (($activeProducts ?? collect()) as $idx => $pItem) {
        $collectionItems[] = [
            '@type' => 'ListItem',
            'position' => $idx + 1,
            'url' => url('/product/' . $pItem->slug),
            'name' => $pItem->title,
        ];
    }
    $collectionSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'CollectionPage',
        'name' => "Organic Herbal Hair Oils in Pakistan – Amber's Roots Collection",
        'url' => url('/products'),
        'description' => "Shop Amber's Roots 100% Natural Herbal Hair Oil made with 15 oils & 20+ herbs (Amla, Reetha, Shikakai, Kalonji, Fenugreek, Curry Leaves, Aloe Vera). Free Cash on Delivery in Pakistan.",
        'mainEntity' => [
            '@type' => 'ItemList',
            'itemListElement' => $collectionItems,
        ],
    ];
@endphp
<script type="application/ld+json">{!! json_encode($collectionSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endpush
@endsection