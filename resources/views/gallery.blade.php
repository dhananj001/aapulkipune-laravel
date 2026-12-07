<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('nav.gallery') }} - {{ $settings['site_name'] ?? 'आपुलकी' }}</title>
    <link rel="alternate" hreflang="mr" href="{{ route('gallery.index') }}">
    <link rel="alternate" hreflang="en" href="{{ route('en.gallery.index') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Mukta:wght@400;500;600;700;800&family=Noto+Serif+Devanagari:wght@600;700;800&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css?v=5.0') }}">
    <link rel="icon" type="image/png" href="{{ asset('assets/images/logo.png') }}">
</head>

<body>
    @php
        $isEn = app()->getLocale() === 'en';
        $homeRoute = $isEn ? route('en.home') : route('home');
        $galleryRoute = $isEn ? route('en.gallery.index') : route('gallery.index');
        $mediaUrl = fn (?string $path, string $fallback = 'assets/images/aapulkilogoshort.png') =>
            $path ? (str_starts_with($path, 'assets/') ? asset($path) : asset('storage/' . $path)) : asset($fallback);
    @endphp

    <!-- Top Notice Bar -->
    <div class="top-notice-bar">
        <div class="container top-notice-content">
            <div style="display: flex; align-items: center; gap: 0.75rem; flex-wrap: wrap;">
                <span class="badge-govt">{{ $settings['govt_badge_text'] ?? '' }}</span>
                <span>{{ $settings['address'] ?? '' }}</span>
            </div>
            <div class="top-contact-links">
                <a href="tel:+91{{ $settings['phone_primary'] ?? '9922489394' }}">{{ $settings['phone_primary'] ?? '9922489394' }} / {{ $settings['phone_secondary'] ?? '9422017762' }}</a>
                <a href="mailto:{{ $settings['email'] ?? 'help.aapulki@gmail.com' }}">{{ $settings['email'] ?? 'help.aapulki@gmail.com' }}</a>
                <div class="lang-switcher" aria-label="Language switcher">
                    <a href="{{ route('gallery.index') }}" class="lang-btn {{ !$isEn ? 'active' : '' }}">मराठी</a>
                    <a href="{{ route('en.gallery.index') }}" class="lang-btn {{ $isEn ? 'active' : '' }}">EN</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Header -->
    <header class="site-header">
        <div class="container header-container">
            <a href="{{ $homeRoute }}" class="brand-wrapper">
                <img src="{{ $mediaUrl($settings['site_logo'] ?? null, 'assets/images/aapulkilogoshort.png') }}" alt="Aapulki Pune Logo" class="brand-logo">
                <div class="brand-text">
                    <h1>{{ $settings['site_name'] ?? 'आपुलकी' }}</h1>
                    <p>{{ $settings['site_tagline'] ?? '' }}</p>
                </div>
            </a>

            <nav>
                <ul class="nav-menu" id="navMenu">
                    <li><a href="{{ $homeRoute }}#home" class="nav-link">{{ __('nav.home') }}</a></li>
                    <li><a href="{{ $homeRoute }}#about" class="nav-link">{{ __('nav.about') }}</a></li>
                    <li><a href="{{ $homeRoute }}#programs" class="nav-link">{{ __('nav.programs') }}</a></li>
                    <li><a href="{{ $homeRoute }}#relief" class="nav-link">{{ __('nav.relief') }}</a></li>
                    <li><a href="{{ $homeRoute }}#trustees" class="nav-link">{{ __('nav.trustees') }}</a></li>
                    <li><a href="{{ $galleryRoute }}" class="nav-link active">{{ __('nav.gallery') }}</a></li>
                    <li><a href="{{ $homeRoute }}#contact" class="nav-link">{{ __('nav.contact') }}</a></li>
                </ul>
            </nav>

            <div class="header-actions">
                <a href="{{ $homeRoute }}#donate" class="btn-donate-nav">{{ __('cta.donate_nav') }}</a>
                <button class="mobile-toggle" id="mobileToggle" aria-label="Toggle navigation">☰</button>
            </div>
        </div>
    </header>

    <main>
        <section class="gallery-page-hero">
            <div class="container">
                <span class="section-badge">{{ __('gallery.badge') }}</span>
                <h1>{{ __('gallery.title') }}</h1>
                <p class="section-subtext">{{ __('gallery.sub') }}</p>
            </div>
        </section>

        <section class="gallery-section">
            <div class="container">
                @if ($categories->isNotEmpty())
                    <div class="gallery-filter-bar">
                        <a href="{{ $galleryRoute }}" class="gallery-filter-pill {{ !$activeCategory ? 'active' : '' }}">
                            {{ __('gallery.all') }}
                        </a>
                        @foreach ($categories as $cat)
                            <a href="{{ $galleryRoute }}?category={{ urlencode($cat) }}"
                               class="gallery-filter-pill {{ $activeCategory === $cat ? 'active' : '' }}">
                                {{ $cat }}
                            </a>
                        @endforeach
                    </div>
                @endif

                @if ($galleryItems->isEmpty())
                    <p style="text-align:center; color: var(--color-text-muted); padding: 3rem 0;">
                        {{ __('gallery.empty') }}
                    </p>
                @else
                    <div class="gallery-bento-grid">
                        @foreach ($galleryItems as $item)
                            <div class="gallery-bento-card"
                                 role="button"
                                 tabindex="0"
                                 onclick="openLightbox({{ $loop->index }})"
                                 onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();openLightbox({{ $loop->index }});}">
                                <img src="{{ $item->image_url }}" alt="{{ $item->t('title') }}" loading="lazy">
                                <div class="gallery-overlay">
                                    @if ($item->t('category'))
                                        <span class="gallery-cat-tag">{{ $item->t('category') }}</span>
                                    @endif
                                    <h4>{{ $item->t('title') }}</h4>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                <div style="text-align:center; margin-top: 2.5rem;">
                    <a href="{{ $homeRoute }}" class="btn-outline" style="padding: 0.75rem 1.75rem; border: 1px solid rgba(44,42,41,0.2); border-radius: 8px; display:inline-block;">
                        {{ __('cta.back_home') }}
                    </a>
                </div>
            </div>
        </section>
    </main>

    <!-- Lightbox Modal -->
    <div class="lightbox-backdrop" id="galleryLightbox" onclick="if(event.target === this) closeLightbox()">
        <div class="lightbox-dialog" role="dialog" aria-modal="true" aria-labelledby="lightboxTitle">
            <div class="lightbox-topbar">
                <span id="lightboxCounter">1 / 1</span>
                <button type="button" class="lightbox-close" onclick="closeLightbox()" aria-label="{{ __('gallery.close') }}">✕</button>
            </div>
            <div class="lightbox-stage" id="lightboxStage">
                <button type="button" class="lightbox-nav lightbox-prev" onclick="stepLightbox(-1)" aria-label="Previous">‹</button>
                <img id="lightboxImg" src="" alt="">
                <button type="button" class="lightbox-nav lightbox-next" onclick="stepLightbox(1)" aria-label="Next">›</button>
            </div>
            <div class="lightbox-caption">
                <div>
                    <div id="lightboxCat" style="font-size:0.8rem; color:#F8C471; margin-bottom:0.2rem;"></div>
                    <strong id="lightboxTitle" style="font-size:1rem; line-height:1.35; display:block;"></strong>
                </div>
            </div>
        </div>
    </div>

    <footer class="site-footer">
        <div class="container">
            <div class="footer-bottom" style="border-top:none; padding-top:0;">
                <div>© {{ date('Y') }} {{ $settings['site_name'] ?? 'आपुलकी' }} (Aapulki Pune). {{ __('footer.rights') }}</div>
                <div>{{ $settings['hero_quote'] ?? '' }}</div>
            </div>
        </div>
    </footer>

    <script src="{{ asset('assets/js/main.js?v=3.3') }}"></script>
    @php
        $lightboxPayload = $galleryItems->map(fn ($item) => [
            'src' => $item->image_url,
            'title' => $item->t('title'),
            'cat' => $item->t('category') ?? '',
        ])->values();
    @endphp
    <script>
        const galleryItems = @json($lightboxPayload);
        let activeIndex = 0;
        let touchStartX = 0;

        function renderLightbox() {
            const item = galleryItems[activeIndex];
            if (!item) return;
            const img = document.getElementById('lightboxImg');
            img.src = item.src;
            img.alt = item.title;
            document.getElementById('lightboxTitle').textContent = item.title;
            document.getElementById('lightboxCat').textContent = item.cat || '';
            document.getElementById('lightboxCounter').textContent = `${activeIndex + 1} / ${galleryItems.length}`;
        }

        function openLightbox(index) {
            activeIndex = index;
            renderLightbox();
            document.getElementById('galleryLightbox').classList.add('open');
            document.body.style.overflow = 'hidden';
        }

        function stepLightbox(delta) {
            if (!galleryItems.length) return;
            activeIndex = (activeIndex + delta + galleryItems.length) % galleryItems.length;
            renderLightbox();
        }

        function closeLightbox() {
            document.getElementById('galleryLightbox').classList.remove('open');
            document.body.style.overflow = '';
        }

        const stage = document.getElementById('lightboxStage');
        stage.addEventListener('touchstart', e => {
            touchStartX = e.changedTouches[0].screenX;
        }, { passive: true });
        stage.addEventListener('touchend', e => {
            const dx = e.changedTouches[0].screenX - touchStartX;
            if (Math.abs(dx) > 45) stepLightbox(dx < 0 ? 1 : -1);
        }, { passive: true });

        document.addEventListener('keydown', e => {
            if (!document.getElementById('galleryLightbox').classList.contains('open')) return;
            if (e.key === 'Escape') closeLightbox();
            if (e.key === 'ArrowRight') stepLightbox(1);
            if (e.key === 'ArrowLeft') stepLightbox(-1);
        });
    </script>
</body>

</html>
