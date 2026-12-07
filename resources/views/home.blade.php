<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $settings['site_name'] ?? 'आपुलकी' }} {{ app()->getLocale() === 'en' ? 'Pune' : 'पुणे' }} | {{ $settings['hero_quote'] ?? '' }}</title>

    <meta name="description" content="{{ $settings['hero_narrative'] ?? '' }}">
    <link rel="alternate" hreflang="mr" href="{{ route('home') }}">
    <link rel="alternate" hreflang="en" href="{{ route('en.home') }}">

    <!-- Open Graph / Meta -->
    <meta property="og:title" content="{{ $settings['site_name'] ?? 'आपुलकी' }} - {{ $settings['site_tagline'] ?? '' }}">
    <meta property="og:description" content="{{ $settings['hero_narrative'] ?? '' }}">
    <meta property="og:image" content="{{ asset('assets/images/logo.png') }}">
    <meta property="og:type" content="website">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Mukta:wght@400;500;600;700;800&family=Noto+Serif+Devanagari:wght@600;700;800&family=Playfair+Display:wght@700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Rozha+One&display=swap"
        rel="stylesheet">

    <!-- Main Stylesheet -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css?v=5.3') }}">
    <link rel="icon" type="image/png" href="{{ asset('assets/images/logo.png') }}">
</head>

<body>
    @php
        $isEn = app()->getLocale() === 'en';
        $homeRoute = $isEn ? route('en.home') : route('home');
        $galleryRoute = $isEn ? route('en.gallery.index') : route('gallery.index');
        $inquiryRoute = $isEn ? route('en.inquiries.store') : route('inquiries.store');
        $mediaUrl = fn (?string $path, string $fallback = 'assets/images/hero_immersive.jpg') =>
            $path ? (str_starts_with($path, 'assets/') ? asset($path) : asset('storage/' . $path)) : asset($fallback);
    @endphp

    <!-- Top Notification & Quick Help Bar -->
    <div class="top-notice-bar">
        <div class="container top-notice-content">
            <div style="display: flex; align-items: center; gap: 0.75rem; flex-wrap: wrap;">
                <span class="badge-govt">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm-2 16l-4-4 1.41-1.41L10 14.17l6.59-6.59L18 9l-8 8z" />
                    </svg>
                    {{ $settings['govt_badge_text'] ?? '' }}
                </span>
                <span>{{ $settings['address'] ?? '' }}</span>
            </div>

            <div class="top-contact-links">
                <a href="tel:+91{{ $settings['phone_primary'] ?? '9922489394' }}">
                    {{ $settings['phone_primary'] ?? '9922489394' }} / {{ $settings['phone_secondary'] ?? '9422017762' }}
                </a>
                <a href="mailto:{{ $settings['email'] ?? 'help.aapulki@gmail.com' }}">
                    {{ $settings['email'] ?? 'help.aapulki@gmail.com' }}
                </a>
                <div class="lang-switcher" aria-label="Language switcher">
                    <a href="{{ route('home') }}" class="lang-btn {{ !$isEn ? 'active' : '' }}">मराठी</a>
                    <a href="{{ route('en.home') }}" class="lang-btn {{ $isEn ? 'active' : '' }}">EN</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Primary Header & Navigation -->
    <header class="site-header">
        <div class="container header-container">
            <a href="{{ $homeRoute }}" class="brand-wrapper" title="{{ $settings['site_name'] ?? 'आपुलकी' }}">
                <img src="{{ $mediaUrl($settings['site_logo'] ?? null, 'assets/images/aapulkilogoshort.png') }}" alt="Aapulki Pune Logo" class="brand-logo">
                <div class="brand-text">
                    <h1>{{ $settings['site_name'] ?? 'आपुलकी' }}</h1>
                    <p>{{ $settings['site_tagline'] ?? '' }}</p>
                </div>
            </a>

            <!-- Desktop Nav -->
            <nav>
                <ul class="nav-menu" id="navMenu">
                    <li><a href="#home" class="nav-link active">{{ __('nav.home') }}</a></li>
                    <li><a href="#about" class="nav-link">{{ __('nav.about') }}</a></li>
                    <li><a href="#programs" class="nav-link">{{ __('nav.programs') }}</a></li>
                    <li><a href="#relief" class="nav-link">{{ __('nav.relief') }}</a></li>
                    <li><a href="#trustees" class="nav-link">{{ __('nav.trustees') }}</a></li>
                    <li><a href="{{ $galleryRoute }}" class="nav-link">{{ __('nav.gallery') }}</a></li>
                    <li><a href="#contact" class="nav-link">{{ __('nav.contact') }}</a></li>
                </ul>
            </nav>

            <div class="header-actions">
                <a href="#donate" class="btn-donate-nav">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" />
                    </svg>
                    {{ __('cta.donate_nav') }}
                </a>
                <button class="mobile-toggle" id="mobileToggle" aria-label="Toggle navigation">☰</button>
            </div>
        </div>
    </header>

    <main>
        <!-- Immersive Full-Viewport Hero Section -->
        <section class="immersive-hero" id="home">
            <div class="hero-bg-media">
                @php
                    $heroDesktop = $mediaUrl($settings['hero_image'] ?? null, 'assets/images/hero_immersive.jpg');
                    $isDefaultHero = empty($settings['hero_image']) || $settings['hero_image'] === 'assets/images/hero_immersive.jpg';
                @endphp
                <picture>
                    @if ($isDefaultHero)
                        <source media="(max-width: 768px)" srcset="{{ asset('assets/images/hero_immersive_mobile.jpg') }}">
                    @endif
                    <img src="{{ $heroDesktop }}"
                        alt="Aapulki Children Education & Rehabilitation" class="hero-bg-photo">
                </picture>
                <div class="hero-overlay-dark"></div>
            </div>

            <div class="container hero-container-cinematic">
                <div class="hero-content-wrapper">
                    <div class="hero-badge-capsule">
                        <span class="badge-quote">{{ $settings['hero_quote'] ?? '' }}</span>
                        <span class="badge-separator">|</span>
                        <span class="badge-info">{{ $settings['hero_info'] ?? '' }}</span>
                    </div>

                    <h1 class="hero-main-title">
                        {{ $settings['hero_title_line1'] ?? '' }}<br>
                        {!! str_replace(
                            ['&quot;आपुलकी&quot;', '&quot;Aapulki&quot;'],
                            ['<span class="title-highlight">"आपुलकी"</span>', '<span class="title-highlight">"Aapulki"</span>'],
                            e($settings['hero_title_line2'] ?? '')
                        ) !!}
                    </h1>

                    <p class="hero-narrative">
                        {!! str_replace(
                            ['पुनर्वसन, शिक्षण आणि स्वावलंबनासाठी', 'rehabilitation, education, and self-reliance'],
                            ['<strong>पुनर्वसन, शिक्षण आणि स्वावलंबनासाठी</strong>', '<strong>rehabilitation, education, and self-reliance</strong>'],
                            e($settings['hero_narrative'] ?? '')
                        ) !!}
                    </p>

                    <div class="hero-actions-row">
                        <a href="#donate" class="btn-hero-donate">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" />
                            </svg>
                            {{ __('cta.donate_hero') }}
                        </a>
                        <a href="#about" class="btn-hero-story">
                            {{ __('cta.read_story') }}
                        </a>
                        <a href="tel:+91{{ $settings['phone_primary'] ?? '9922489394' }}" class="btn-hero-contact">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z" />
                            </svg>
                            {{ __('cta.helpline') }} {{ $settings['phone_primary'] ?? '9922489394' }}
                        </a>
                    </div>

                    <div class="hero-live-stats-row">
                        @for ($i = 1; $i <= 4; $i++)
                            <div class="stat-pill-item">
                                <span class="pill-number">{{ $settings["hero_stat_{$i}_num"] ?? '' }}</span>
                                <span class="pill-text">{{ $settings["hero_stat_{$i}_label"] ?? '' }}</span>
                            </div>
                        @endfor
                    </div>
                </div>
            </div>
        </section>

        <!-- About Section -->
        <section class="story-section" id="about">
            <div class="container">
                <div class="story-grid">
                    <div class="story-text">
                        <span class="section-badge">{{ $settings['about_badge'] ?? '' }}</span>
                        <h3 class="section-title">{{ $settings['about_title'] ?? '' }}</h3>

                        <p>{{ $settings['about_p1'] ?? '' }}</p>
                        <p>{{ $settings['about_p2'] ?? '' }}</p>
                        <p>{{ $settings['about_p3'] ?? '' }}</p>

                        <div class="story-highlight-box">
                            <h4>{{ $settings['about_highlight_title'] ?? '' }}</h4>
                            <p>{{ $settings['about_highlight_text'] ?? '' }}</p>
                        </div>

                        <div style="margin-top: 1.5rem;">
                            <a href="{{ asset('assets/docs/Apulki-Brochure.pdf') }}" target="_blank" rel="noopener" class="btn-brochure-outline">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                    <polyline points="14 2 14 8 20 8"></polyline>
                                    <line x1="12" y1="18" x2="12" y2="12"></line>
                                    <polyline points="9 15 12 18 15 15"></polyline>
                                </svg>
                                {{ __('cta.brochure_pdf') }}
                            </a>
                        </div>
                    </div>

                    <div class="story-showcase">
                        <div class="showcase-stage">
                            @foreach ($slides as $index => $slide)
                                <div class="stage-slide {{ $index === 0 ? 'active' : '' }}" id="slide-{{ $slide->id }}">
                                    <div class="stage-frame">
                                        <img src="{{ $slide->image_url }}" alt="{{ $slide->t('title') }}">
                                        <div class="stage-overlay-meta">
                                            <div class="meta-tag">
                                                <span class="live-dot"></span>
                                                <span>{{ $slide->t('tag') }}</span>
                                            </div>
                                            <p class="meta-desc">{{ $slide->t('description') }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="showcase-dock">
                            @foreach ($slides as $index => $slide)
                                <button type="button" class="dock-thumb-btn {{ $index === 0 ? 'active' : '' }}"
                                    data-target="slide-{{ $slide->id }}" aria-label="{{ $slide->t('title') }}">
                                    <img src="{{ $slide->image_url }}" alt="{{ $slide->t('title') }}">
                                    <div class="dock-info">
                                        <strong>{{ $slide->t('title') }}</strong>
                                        <span>{{ $slide->t('subtitle') }}</span>
                                    </div>
                                </button>
                            @endforeach
                        </div>

                        <div class="showcase-quote">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M6 17h3l2-4V7H5v6h3zm8 0h3l2-4V7h-6v6h3z" />
                            </svg>
                            <span>{{ $settings['about_quote'] ?? '' }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Key Work Areas / Programs -->
        <section class="programs-section" id="programs">
            <div class="container">
                <div class="section-head-center">
                    <span class="section-badge">{{ __('section.programs_badge') }}</span>
                    <h3 class="section-title">{{ __('section.programs_title') }}</h3>
                    <p class="section-subtext">{{ __('section.programs_sub') }}</p>
                </div>

                <div class="programs-grid">
                    @foreach ($programs as $program)
                        @php $featuresList = $program->t('features'); @endphp
                        <div class="program-card">
                            <div class="program-icon-box">{{ $program->icon }}</div>
                            <h3>{{ $program->t('title') }}</h3>
                            <p>{{ $program->t('description') }}</p>
                            @if (is_array($featuresList) && count($featuresList) > 0)
                                <ul class="program-features-list">
                                    @foreach ($featuresList as $feature)
                                        <li>✓ {{ $feature }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- Real Relief Campaign -->
        @if ($campaign)
            @php $campaignStats = $campaign->t('stats'); @endphp
            <section class="case-study-section" id="relief">
                <div class="container">
                    <div class="case-card">
                        <div class="case-media">
                            <img src="{{ $campaign->image_url }}" alt="{{ $campaign->t('title') }}">
                            <span class="case-badge">{{ $campaign->t('badge') }}</span>
                        </div>
                        <div class="case-content">
                            @if ($campaign->t('date_label'))
                                <span class="case-date">{{ $campaign->t('date_label') }}</span>
                            @endif
                            <h3>{{ $campaign->t('title') }}</h3>
                            @foreach (preg_split("/\r\n|\n|\r/", (string) $campaign->t('content')) as $para)
                                @if (trim($para) !== '')
                                    <p>{{ $para }}</p>
                                @endif
                            @endforeach

                            @if (is_array($campaignStats) && count($campaignStats) > 0)
                                <div class="case-stats-row">
                                    @foreach ($campaignStats as $stat)
                                        <div class="case-stat-item">
                                            <strong>{{ $stat['value'] ?? '' }}</strong>
                                            <span>{{ $stat['label'] ?? '' }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            <div>
                                <a href="#donate" class="btn-primary" style="padding: 0.7rem 1.4rem; font-size: 0.9rem;">
                                    {{ __('cta.send_relief_help') }}
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        @endif

        <!-- Trustees & Governing Body -->
        <section class="trustees-section" id="trustees">
            <div class="container">
                <div class="section-head-center">
                    <span class="section-badge">{{ __('section.trustees_badge') }}</span>
                    <h3 class="section-title">{{ __('section.trustees_title') }}</h3>
                    <p class="section-subtext">{{ __('section.trustees_sub') }}</p>
                </div>

                @php
                    $treeRoot = $governingTrustees->first();
                    $treeOfficers = $governingTrustees->slice(1, 2)->values();
                    $treeMembers = $governingTrustees->slice(3)->values();
                @endphp

                <div class="org-tree" aria-label="{{ __('section.trustees_title') }}">
                    @if ($treeRoot)
                        <div class="org-tier org-tier--root">
                            <div class="org-node org-node--root">
                                @if ($treeRoot->photo_url)
                                    <img class="org-node-photo" src="{{ $treeRoot->photo_url }}" alt="{{ $treeRoot->t('name') }}">
                                @endif
                                <div class="org-node-body">
                                    <div class="org-node-role">{{ $treeRoot->t('role') }}</div>
                                    <div class="org-node-name">{{ $treeRoot->t('name') }}</div>
                                    @if ($treeRoot->t('note'))
                                        <div class="org-node-note">{{ $treeRoot->t('note') }}</div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif

                    @if ($treeOfficers->isNotEmpty())
                        <div class="org-connector-v" aria-hidden="true"></div>
                        <div class="org-tier org-tier--officers">
                            @foreach ($treeOfficers as $officer)
                                <div class="org-branch">
                                    <div class="org-node org-node--officer">
                                        @if ($officer->photo_url)
                                            <img class="org-node-photo" src="{{ $officer->photo_url }}" alt="{{ $officer->t('name') }}">
                                        @endif
                                        <div class="org-node-body">
                                            <div class="org-node-role">{{ $officer->t('role') }}</div>
                                            <div class="org-node-name">{{ $officer->t('name') }}</div>
                                            @if ($officer->t('note'))
                                                <div class="org-node-note">{{ $officer->t('note') }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    @if ($treeMembers->isNotEmpty())
                        <div class="org-connector-v" aria-hidden="true"></div>
                        <div class="org-tier org-tier--members">
                            @foreach ($treeMembers as $member)
                                <div class="org-branch">
                                    <div class="org-node org-node--member">
                                        @if ($member->photo_url)
                                            <img class="org-node-photo" src="{{ $member->photo_url }}" alt="{{ $member->t('name') }}">
                                        @endif
                                        <div class="org-node-body">
                                            <div class="org-node-role">{{ $member->t('role') }}</div>
                                            <div class="org-node-name">{{ $member->t('name') }}</div>
                                            @if ($member->t('note'))
                                                <div class="org-node-note">{{ $member->t('note') }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                @if ($pillars->isNotEmpty())
                    <div class="pillars-box">
                        <div class="pillars-title">{{ __('section.pillars_title') }}</div>
                        <div class="pillars-names">
                            @foreach ($pillars as $pillar)
                                <span class="pillar-tag">{{ $pillar->t('name') }}</span>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </section>

        <!-- Donation & Support Section -->
        <section class="donate-section" id="donate">
            <div class="container">
                <div class="donate-box">
                    <div class="donate-info">
                        <span class="section-badge">{{ $settings['donate_badge'] ?? '' }}</span>
                        <h3 class="donate-title">{{ $settings['donate_title'] ?? '' }}</h3>
                        <p class="donate-desc">{{ $settings['donate_desc'] ?? '' }}</p>

                        <div class="bank-details-card">
                            <div class="bank-header">
                                <h4>{{ __('donate.bank_header') }}</h4>
                                <span style="font-size: 0.8rem; color: #F8C471;">{{ $settings['bank_name'] ?? 'Axis Bank' }}</span>
                            </div>
                            <div class="bank-grid">
                                <div class="bank-row">
                                    <label>{{ __('donate.account_name') }}</label>
                                    <p>{{ $settings['bank_account_name'] ?? 'AAPULKI' }}</p>
                                </div>
                                <div class="bank-row">
                                    <label>{{ __('donate.bank_branch') }}</label>
                                    <p>{{ $settings['bank_branch'] ?? 'Axis Bank – S.B. Road, Pune' }}</p>
                                </div>
                                <div class="bank-row">
                                    <label>{{ __('donate.account_number') }}</label>
                                    <p>
                                        {{ $settings['bank_account_number'] ?? '' }}
                                        <button class="btn-copy" onclick="copyText('{{ $settings['bank_account_number'] ?? '' }}', this)">Copy</button>
                                    </p>
                                </div>
                                <div class="bank-row">
                                    <label>{{ __('donate.ifsc') }}</label>
                                    <p>
                                        {{ $settings['bank_ifsc'] ?? '' }}
                                        <button class="btn-copy" onclick="copyText('{{ $settings['bank_ifsc'] ?? '' }}', this)">Copy</button>
                                    </p>
                                </div>
                            </div>
                        </div>

                        <p style="font-size: 0.85rem; color: #A69E96;">
                            * {{ $settings['donate_note'] ?? '' }}
                        </p>

                        <div class="donate-80g-box">
                            <div class="donate-80g-badge">80G</div>
                            <div>
                                <strong>{{ __('donate.80g_title') }}</strong>
                                <p>{{ __('donate.80g_note') }}</p>
                            </div>
                        </div>

                        <div style="margin-top: 1.25rem;">
                            <a href="{{ asset('assets/docs/Apulki-Brochure.pdf') }}" target="_blank" rel="noopener" class="btn-brochure-dark">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                    <polyline points="14 2 14 8 20 8"></polyline>
                                    <line x1="12" y1="18" x2="12" y2="12"></line>
                                    <polyline points="9 15 12 18 15 15"></polyline>
                                </svg>
                                {{ __('cta.brochure_pdf') }}
                            </a>
                        </div>
                    </div>

                    @php
                        $donateQrUrl = $mediaUrl($settings['donate_qr_image'] ?? null, 'assets/images/qr-donate.jpeg');
                    @endphp
                    <div class="donate-qr-wrapper">
                        <h3>{{ __('donate.qr_title') }}</h3>
                        <p>{{ __('donate.qr_sub') }}</p>

                        <button type="button" class="qr-image-frame qr-clickable" onclick="openQrModal()" aria-label="{{ __('donate.qr_fullscreen') }}">
                            <img src="{{ $donateQrUrl }}" alt="Aapulki Donation UPI QR Code">
                        </button>

                        <div class="qr-actions-row">
                            <button type="button" class="btn-qr-fullscreen" onclick="openQrModal()">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="15 3 21 3 21 9"></polyline>
                                    <polyline points="9 21 3 21 3 15"></polyline>
                                    <line x1="21" y1="3" x2="14" y2="10"></line>
                                    <line x1="3" y1="21" x2="10" y2="14"></line>
                                </svg>
                                {{ __('donate.qr_fullscreen') }}
                            </button>
                        </div>

                        <div class="upi-apps-row">
                            <span>Google Pay</span> • <span>PhonePe</span> • <span>PayTM</span> • <span>BHIM</span>
                        </div>
                    </div>

                    <!-- Full-Screen Scannable QR Modal -->
                    <div id="qrFullscreenModal" class="qr-modal" role="dialog" aria-modal="true" aria-labelledby="qrModalTitle" onclick="if (event.target === this) closeQrModal()">
                        <div class="qr-modal-card">
                            <div class="qr-modal-head">
                                <h4 id="qrModalTitle">{{ __('donate.qr_title') }}</h4>
                                <button type="button" class="qr-modal-close" onclick="closeQrModal()" aria-label="{{ __('donate.qr_close') }}">✕</button>
                            </div>
                            <div class="qr-modal-body">
                                <img src="{{ $donateQrUrl }}" alt="Aapulki Donation UPI QR Code Full Screen">
                            </div>
                            <div class="qr-modal-foot">
                                <a href="{{ $donateQrUrl }}" download="Aapulki-Donate-QR.jpeg" class="btn-qr-download">{{ __('donate.qr_download') }}</a>
                                <button type="button" class="btn-qr-close-text" onclick="closeQrModal()">{{ __('donate.qr_close') }}</button>
                            </div>
                        </div>
                    </div>
                    <script>
                        function openQrModal() {
                            const modal = document.getElementById('qrFullscreenModal');
                            if (!modal) return;
                            modal.classList.add('open');
                            document.body.style.overflow = 'hidden';
                        }
                        function closeQrModal() {
                            const modal = document.getElementById('qrFullscreenModal');
                            if (!modal) return;
                            modal.classList.remove('open');
                            document.body.style.overflow = '';
                        }
                        document.addEventListener('keydown', function (e) {
                            if (e.key === 'Escape') closeQrModal();
                        });
                    </script>
                </div>
            </div>
        </section>

        <!-- Photo Gallery Preview -->
        <section class="gallery-section" id="gallery">
            <div class="container">
                <div class="section-head-center">
                    <span class="section-badge">{{ __('gallery.badge') }}</span>
                    <h3 class="section-title">{{ __('gallery.title') }}</h3>
                    <p class="section-subtext">{{ __('gallery.sub') }}</p>
                </div>

                <div class="gallery-grid">
                    @foreach ($galleryItems as $item)
                        <div class="gallery-card">
                            <img src="{{ $item->image_url }}" alt="{{ $item->t('title') }}">
                            <div class="gallery-overlay">
                                @if ($item->t('category'))
                                    <span class="gallery-cat-tag">{{ $item->t('category') }}</span>
                                @endif
                                <h4>{{ $item->t('title') }}</h4>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div style="text-align: center; margin-top: 2.25rem;">
                    <a href="{{ $galleryRoute }}" class="btn-primary" style="padding: 0.85rem 2rem; display: inline-flex; align-items: center; gap: 0.5rem;">
                        {{ __('cta.view_all_gallery') }} ({{ $totalGalleryCount }}) →
                    </a>
                </div>
            </div>
        </section>

        <!-- Contact, Inquiry Form & Map Section -->
        <section class="story-section" id="contact" style="background: #FFFFFF;">
            <div class="container">
                <div class="story-grid">
                    <div>
                        <span class="section-badge">{{ __('contact.badge') }}</span>
                        <h3 class="section-title">{{ __('contact.title') }}</h3>
                        <p>{{ __('contact.sub') }}</p>

                        <div style="margin-top: 1.5rem;">
                            <div class="footer-contact-item" style="color: var(--color-text-main); font-size: 1rem; margin-bottom: 1.25rem;">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z" />
                                </svg>
                                <div>
                                    <strong>{{ __('contact.office_address') }}</strong><br>
                                    {{ $settings['full_address'] ?? '' }}
                                </div>
                            </div>

                            <div class="footer-contact-item" style="color: var(--color-text-main); font-size: 1rem; margin-bottom: 1.25rem;">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z" />
                                </svg>
                                <div>
                                    <strong>{{ __('contact.helpline') }}</strong><br>
                                    +91 {{ $settings['phone_primary'] ?? '9922489394' }} / +91 {{ $settings['phone_secondary'] ?? '9422017762' }}
                                </div>
                            </div>

                            <div class="footer-contact-item" style="color: var(--color-text-main); font-size: 1rem; margin-bottom: 1.5rem;">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z" />
                                </svg>
                                <div>
                                    <strong>{{ __('contact.email') }}</strong><br>
                                    {{ $settings['email'] ?? 'help.aapulki@gmail.com' }}
                                </div>
                            </div>
                        </div>

                        <div style="border-radius: var(--radius-lg); overflow: hidden; box-shadow: var(--shadow-md); border: 1px solid rgba(0,0,0,0.08); height: 240px;">
                            <iframe title="Aapulki Pune Location"
                                src="{{ $settings['maps_embed_url'] ?? 'https://maps.google.com/maps?q=Gokhale%20Nagar%20Pune&t=&z=14&ie=UTF8&iwloc=&output=embed' }}"
                                width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy">
                            </iframe>
                        </div>
                    </div>

                    <!-- Dynamic Inquiry / Receipt Request Form -->
                    <div class="inquiry-card">
                        <div class="inquiry-card-head">
                            <h4>{{ __('form.title') }}</h4>
                            <p>{{ __('form.sub') }}</p>
                        </div>

                        @if (session('inquiry_success'))
                            <div class="inquiry-alert-success">{{ session('inquiry_success') }}</div>
                        @endif

                        @if ($errors->any())
                            <div class="inquiry-alert-error">{{ __('form.error') }}</div>
                        @endif

                        <form action="{{ $inquiryRoute }}" method="POST" class="inquiry-form-grid">
                            @csrf
                            <input type="text" name="website" value="" tabindex="-1" autocomplete="off" aria-hidden="true"
                                style="position:absolute;left:-9999px;opacity:0;height:0;width:0;pointer-events:none;">
                            <div class="inquiry-type-tabs" id="inquiryTypeTabs">
                                <label class="inquiry-type-tab {{ old('type', 'contact') === 'contact' ? 'active' : '' }}">
                                    <input type="radio" name="type" value="contact" @checked(old('type', 'contact') === 'contact')>
                                    {{ __('form.type_contact') }}
                                </label>
                                <label class="inquiry-type-tab {{ old('type') === 'donation_receipt' ? 'active' : '' }}">
                                    <input type="radio" name="type" value="donation_receipt" @checked(old('type') === 'donation_receipt')>
                                    {{ __('form.type_receipt') }}
                                </label>
                            </div>

                            <div class="inquiry-row-2">
                                <div class="inquiry-field">
                                    <label for="inq-name">{{ __('form.name') }}</label>
                                    <input id="inq-name" type="text" name="name" value="{{ old('name') }}" required placeholder="{{ __('form.name_ph') }}">
                                </div>
                                <div class="inquiry-field">
                                    <label for="inq-phone">{{ __('form.phone') }}</label>
                                    <input id="inq-phone" type="text" name="phone" value="{{ old('phone') }}" required placeholder="{{ __('form.phone_ph') }}">
                                </div>
                            </div>

                            <div class="inquiry-row-2">
                                <div class="inquiry-field">
                                    <label for="inq-email">{{ __('form.email') }}</label>
                                    <input id="inq-email" type="email" name="email" value="{{ old('email') }}" placeholder="name@example.com">
                                </div>
                                <div class="inquiry-field" id="txRefField">
                                    <label for="inq-tx">{{ __('form.tx') }}</label>
                                    <input id="inq-tx" type="text" name="transaction_id" value="{{ old('transaction_id') }}" placeholder="{{ __('form.tx_ph') }}">
                                </div>
                            </div>

                            <div class="inquiry-field">
                                <label for="inq-msg">{{ __('form.message') }}</label>
                                <textarea id="inq-msg" name="message" rows="3" placeholder="{{ __('form.message_ph') }}">{{ old('message') }}</textarea>
                            </div>

                            <button type="submit" class="btn-primary" style="justify-self: start; padding: 0.8rem 2rem;">
                                {{ __('form.submit') }}
                            </button>
                        </form>
                    </div>
                    <script>
                        document.querySelectorAll('#inquiryTypeTabs .inquiry-type-tab').forEach(tab => {
                            tab.addEventListener('click', () => {
                                document.querySelectorAll('#inquiryTypeTabs .inquiry-type-tab').forEach(t => t.classList.remove('active'));
                                tab.classList.add('active');
                            });
                        });
                    </script>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="site-footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col">
                    <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1rem;">
                        <img src="{{ $mediaUrl($settings['footer_logo'] ?? null, 'assets/images/logo.png') }}" alt="Aapulki Logo"
                            style="height: 48px; filter: brightness(1.1);">
                        <h3 style="margin-bottom: 0; color: #FFFFFF;">{{ $settings['site_name'] ?? 'आपुलकी' }}</h3>
                    </div>
                    <p>{{ __('footer.desc') }}</p>
                    <p style="font-size: 0.8rem; color: #7A726A;">
                        {{ __('footer.reg') }} {{ $settings['govt_badge_text'] ?? '' }}
                    </p>
                </div>

                <div class="footer-col">
                    <h3>{{ __('footer.links_title') }}</h3>
                    <ul class="footer-links">
                        <li><a href="#home">{{ __('nav.home') }}</a></li>
                        <li><a href="#about">{{ __('nav.about') }}</a></li>
                        <li><a href="#programs">{{ __('nav.programs') }}</a></li>
                        <li><a href="#relief">{{ __('nav.relief') }}</a></li>
                        <li><a href="#trustees">{{ __('nav.trustees') }}</a></li>
                        <li><a href="{{ $galleryRoute }}">{{ __('nav.gallery') }}</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h3>{{ __('footer.help_title') }}</h3>
                    <ul class="footer-links">
                        <li><a href="#donate">{{ __('footer.bank_info') }}</a></li>
                        <li><a href="#donate">{{ __('footer.qr_donate') }}</a></li>
                        <li><a href="#contact">{{ __('footer.receipt_process') }}</a></li>
                        <li><a href="{{ asset('assets/docs/Apulki-Brochure.pdf') }}" target="_blank" rel="noopener">{{ __('footer.brochure') }}</a></li>
                        <li><a href="{{ $settings['facebook_url'] ?? 'https://www.facebook.com/aapulkipune.org' }}" target="_blank" rel="noopener">{{ __('footer.facebook') }}</a></li>
                        <li><a href="{{ route('admin.login') }}">Admin Login</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h3>{{ __('footer.office') }}</h3>
                    <p>
                        {{ $settings['full_address'] ?? '' }}<br><br>
                        <strong>{{ __('footer.phone') }}</strong> {{ $settings['phone_primary'] ?? '9922489394' }} / {{ $settings['phone_secondary'] ?? '9422017762' }}<br>
                        <strong>{{ __('footer.email') }}</strong> {{ $settings['email'] ?? 'help.aapulki@gmail.com' }}
                    </p>
                </div>
            </div>

            <div class="footer-bottom">
                <div>
                    © {{ date('Y') }} {{ $settings['site_name'] ?? 'आपुलकी' }} (Aapulki Pune). {{ __('footer.rights') }}
                </div>
                <div>
                    {{ $settings['hero_quote'] ?? '' }}
                </div>
            </div>
        </div>
    </footer>

    <!-- Floating Direct WhatsApp Action -->
    <a href="https://api.whatsapp.com/send?phone={{ $settings['whatsapp_number'] ?? '919922489394' }}&text={{ urlencode($settings['whatsapp_message'] ?? '') }}"
        class="floating-whatsapp" target="_blank" rel="noopener" title="WhatsApp" aria-label="WhatsApp">
        <svg viewBox="0 0 32 32" width="28" height="28" fill="currentColor">
            <path d="M16.01 2.002c-7.72 0-14 6.28-14 14 0 2.51.66 4.94 1.91 7.08L2 30l7.15-1.87c2.07 1.13 4.41 1.73 6.86 1.73 7.72 0 14-6.28 14-14s-6.28-13.86-14-13.86zm0 25.56c-2.14 0-4.23-.57-6.06-1.65l-.43-.26-4.5 1.18 1.2-4.39-.28-.46a11.58 11.58 0 0 1-1.78-6.12c0-6.43 5.23-11.66 11.66-11.66 6.43 0 11.66 5.23 11.66 11.66 0 6.43-5.23 11.66-11.66 11.66zm6.39-8.73c-.35-.18-2.07-1.02-2.39-1.14-.32-.12-.56-.18-.8.18-.24.35-.92 1.14-1.13 1.38-.2.24-.41.27-.76.09-.35-.18-1.48-.55-2.82-1.74-1.04-.93-1.75-2.08-1.95-2.43-.2-.35-.02-.54.15-.71.16-.16.35-.41.53-.62.18-.21.24-.35.35-.59.12-.24.06-.44-.03-.62-.09-.18-.8-1.92-1.1-2.63-.29-.7-.59-.6-.8-.61l-.69-.01c-.24 0-.62.09-.95.44-.32.35-1.24 1.21-1.24 2.95s1.27 3.43 1.45 3.67c.18.24 2.5 3.82 6.06 5.35.85.36 1.51.58 2.03.74.85.27 1.63.23 2.24.14.69-.1 2.07-.85 2.36-1.66.29-.82.29-1.52.2-1.66-.08-.15-.32-.24-.67-.42z"/>
        </svg>
    </a>

    <script src="{{ asset('assets/js/main.js?v=3.3') }}"></script>
</body>

</html>
