<!DOCTYPE html>
<html lang="mr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $settings['site_name'] ?? 'आपुलकी' }} पुणे - "जो जे वांच्छिल तो ते लाहो" | वंचित व निराधार मुलांचे पुनर्वसन</title>

    <meta name="description"
        content="आपुलकी - १९९५ पासून कार्यरत, शासनमान्य स्वयंसेवी संस्था. बालकाश्रम, बालसदन, बालगृह, सुधारगृह माजी विद्यार्थी-विद्यार्थिनी प्रणित संस्था. वंचित व निराधार मुलांचे पुनर्वसन, शिक्षण आणि स्वावलंबनासाठी समर्पित.">
    <meta name="keywords"
        content="आपुलकी, Aapulki Pune, NGO Pune, Child Rehabilitation Pune, अनाथालय मदत, निराधार मुलांचे पुनर्वसन, देणगी, Donation Pune NGO">

    <!-- Open Graph / Meta -->
    <meta property="og:title" content="आपुलकी (Aapulki) - वंचित व निराधार मुलांचे पुनर्वसन">
    <meta property="og:description"
        content="बदल शक्य आहे... गरज तुमच्या 'आपुलकी' ची. माजी सुधारगृह व बालकाश्रम विद्यार्थ्यांनी एकत्र येऊन उभारलेली महाराष्ट्रातील एकमेव चळवळ.">
    <meta property="og:image" content="{{ asset('assets/images/logo.png') }}">
    <meta property="og:type" content="website">

    <!-- Google Fonts: Mukta, Noto Serif Devanagari, Rozha One + Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Mukta:wght@400;500;600;700;800&family=Noto+Serif+Devanagari:wght@600;700;800&family=Plus+Jakarta+Sans:wght@500;600;700;800&family=Rozha+One&display=swap"
        rel="stylesheet">

    <!-- Main Stylesheet -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css?v=4.3') }}">
    <link rel="icon" type="image/png" href="{{ asset('assets/images/logo.png') }}">
</head>

<body>
    @php
        $mediaUrl = fn (?string $path, string $fallback = 'assets/images/hero_immersive.jpg') =>
            $path ? (str_starts_with($path, 'assets/') ? asset($path) : asset('storage/' . $path)) : asset($fallback);
    @endphp

    <!-- Top Notification & Quick Help Bar -->
    <div class="top-notice-bar">
        <div class="container top-notice-content">
            <div style="display: flex; align-items: center; gap: 0.75rem; flex-wrap: wrap;">
                <span class="badge-govt">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor">
                        <path
                            d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm-2 16l-4-4 1.41-1.41L10 14.17l6.59-6.59L18 9l-8 8z" />
                    </svg>
                    {{ $settings['govt_badge_text'] ?? 'महाराष्ट्र शासन मान्यता प्राप्त संस्था' }}
                </span>
                <span>{{ $settings['address'] ?? 'पद्मालय, १०१/९५६, गोखलेनगर, पुणे ४११०१६' }}</span>
            </div>

            <div class="top-contact-links">
                <a href="tel:+91{{ $settings['phone_primary'] ?? '9922489394' }}">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor">
                        <path
                            d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z" />
                    </svg>
                    {{ $settings['phone_primary'] ?? '9922489394' }} / {{ $settings['phone_secondary'] ?? '9422017762' }}
                </a>
                <a href="mailto:{{ $settings['email'] ?? 'help.aapulki@gmail.com' }}">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor">
                        <path
                            d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z" />
                    </svg>
                    {{ $settings['email'] ?? 'help.aapulki@gmail.com' }}
                </a>
            </div>
        </div>
    </div>

    <!-- Primary Header & Navigation -->
    <header class="site-header">
        <div class="container header-container">
            <a href="{{ route('home') }}" class="brand-wrapper" title="आपुलकी - मुख्य पान">
                <img src="{{ asset('assets/images/aapulkilogoshort.png') }}" alt="Aapulki Pune Logo" class="brand-logo">
                <div class="brand-text">
                    <h1>{{ $settings['site_name'] ?? 'आपुलकी' }}</h1>
                    <p>{{ $settings['site_tagline'] ?? 'बालकाश्रम व सुधारगृह माजी विद्यार्थी प्रणित संस्था' }}</p>
                </div>
            </a>

            <!-- Desktop Nav -->
            <nav>
                <ul class="nav-menu" id="navMenu">
                    <li><a href="#home" class="nav-link active">मुख्य पान</a></li>
                    <li><a href="#about" class="nav-link">आमची ओळख</a></li>
                    <li><a href="#programs" class="nav-link">कार्यक्षेत्र</a></li>
                    <li><a href="#relief" class="nav-link">पूर मदत कार्य</a></li>
                    <li><a href="#trustees" class="nav-link">विश्वस्त</a></li>
                    <li><a href="#gallery" class="nav-link">गॅलरी</a></li>
                    <li><a href="#contact" class="nav-link">संपर्क</a></li>
                </ul>
            </nav>

            <div class="header-actions">
                <a href="#donate" class="btn-donate-nav">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                        <path
                            d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" />
                    </svg>
                    मदत करा (Donate)
                </a>
                <button class="mobile-toggle" id="mobileToggle" aria-label="Toggle navigation">
                    ☰
                </button>
            </div>
        </div>
    </header>

    <main>
        <!-- Immersive Full-Viewport Hero Section -->
        <section class="immersive-hero" id="home">
            <div class="hero-bg-media">
                <img src="{{ $mediaUrl($settings['hero_image'] ?? null, 'assets/images/hero_immersive.jpg') }}"
                    alt="Aapulki Children Education & Rehabilitation" class="hero-bg-photo">
                <div class="hero-overlay-dark"></div>
            </div>

            <div class="container hero-container-cinematic">
                <div class="hero-content-wrapper">
                    <div class="hero-badge-capsule">
                        <span class="badge-quote">{{ $settings['hero_quote'] ?? '❝ जो जे वांच्छिल तो ते लाहो ❞' }}</span>
                        <span class="badge-separator">|</span>
                        <span class="badge-info">{{ $settings['hero_info'] ?? '१९९५ पासून अखंड सेवारत • शासनमान्य संस्था' }}</span>
                    </div>

                    <h1 class="hero-main-title">
                        {{ $settings['hero_title_line1'] ?? 'बदल शक्य आहे.' }}<br>
                        {!! str_replace('"आपुलकी"', '<span class="title-highlight">"आपुलकी"</span>', e($settings['hero_title_line2'] ?? 'गरज तुमच्या "आपुलकी" ची.')) !!}
                    </h1>

                    <p class="hero-narrative">
                        {{ $settings['hero_narrative'] ?? '' }}
                    </p>

                    <div class="hero-actions-row">
                        <a href="#donate" class="btn-hero-donate">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                                <path
                                    d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" />
                            </svg>
                            सहकार्याचा हात द्या (Donate)
                        </a>
                        <a href="#about" class="btn-hero-story">
                            संस्थेची संपूर्ण कथा वाचा
                        </a>
                        <a href="tel:+91{{ $settings['phone_primary'] ?? '9922489394' }}" class="btn-hero-contact">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                                <path
                                    d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z" />
                            </svg>
                            हेल्पलाईन: {{ $settings['phone_primary'] ?? '9922489394' }}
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
                        <span class="section-badge">{{ $settings['about_badge'] ?? 'आमची प्रेरणा व मूळ' }}</span>
                        <h3 class="section-title">{{ $settings['about_title'] ?? '' }}</h3>

                        <p>{{ $settings['about_p1'] ?? '' }}</p>
                        <p>{{ $settings['about_p2'] ?? '' }}</p>
                        <p>{{ $settings['about_p3'] ?? '' }}</p>

                        <div class="story-highlight-box">
                            <h4>{{ $settings['about_highlight_title'] ?? '' }}</h4>
                            <p>{{ $settings['about_highlight_text'] ?? '' }}</p>
                        </div>
                    </div>

                    <div class="story-showcase">
                        <div class="showcase-stage">
                            @foreach ($slides as $index => $slide)
                                <div class="stage-slide {{ $index === 0 ? 'active' : '' }}" id="slide-{{ $slide->id }}">
                                    <div class="stage-frame">
                                        <img src="{{ $slide->image_url }}" alt="{{ $slide->title }}">
                                        <div class="stage-overlay-meta">
                                            <div class="meta-tag">
                                                <span class="live-dot"></span>
                                                <span>{{ $slide->tag }}</span>
                                            </div>
                                            <p class="meta-desc">{{ $slide->description }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="showcase-dock">
                            @foreach ($slides as $index => $slide)
                                <button type="button" class="dock-thumb-btn {{ $index === 0 ? 'active' : '' }}"
                                    data-target="slide-{{ $slide->id }}" aria-label="{{ $slide->title }}">
                                    <img src="{{ $slide->image_url }}" alt="{{ $slide->title }}">
                                    <div class="dock-info">
                                        <strong>{{ $slide->title }}</strong>
                                        <span>{{ $slide->subtitle }}</span>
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
                    <span class="section-badge">आमचे कार्यक्षेत्र</span>
                    <h3 class="section-title">वंचितांना स्वावलंबी बनवणारे उपक्रम</h3>
                    <p class="section-subtext">प्रत्येक मुलाला सन्मानाने, सुरक्षेने आणि ज्ञानाने संपन्न आयुष्य जगता यावे
                        यासाठी राबवले जाणारे प्रकल्प</p>
                </div>

                <div class="programs-grid">
                    @foreach ($programs as $program)
                        <div class="program-card">
                            <div class="program-icon-box">{{ $program->icon }}</div>
                            <h3>{{ $program->title }}</h3>
                            <p>{{ $program->description }}</p>
                            @if (!empty($program->features))
                                <ul class="program-features-list">
                                    @foreach ($program->features as $feature)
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
            <section class="case-study-section" id="relief">
                <div class="container">
                    <div class="case-card">
                        <div class="case-media">
                            <img src="{{ $campaign->image_url }}" alt="{{ $campaign->title }}">
                            <span class="case-badge">{{ $campaign->badge }}</span>
                        </div>
                        <div class="case-content">
                            @if ($campaign->date_label)
                                <span class="case-date">{{ $campaign->date_label }}</span>
                            @endif
                            <h3>{{ $campaign->title }}</h3>
                            @foreach (preg_split("/\r\n|\n|\r/", $campaign->content) as $para)
                                @if (trim($para) !== '')
                                    <p>{{ $para }}</p>
                                @endif
                            @endforeach

                            @if (!empty($campaign->stats))
                                <div class="case-stats-row">
                                    @foreach ($campaign->stats as $stat)
                                        <div class="case-stat-item">
                                            <strong>{{ $stat['value'] ?? '' }}</strong>
                                            <span>{{ $stat['label'] ?? '' }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            <div>
                                <a href="#donate" class="btn-primary" style="padding: 0.7rem 1.4rem; font-size: 0.9rem;">
                                    अशा कार्याला मदत पाठवा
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
                    <span class="section-badge">पारदर्शक नेतृत्व</span>
                    <h3 class="section-title">संस्थेचे कार्यकारणी मंडळ</h3>
                    <p class="section-subtext">ज्यांनी स्वतः या वेदना अनुभवल्या, तेच आज संस्थेचे धुरा सांभाळत आहेत</p>
                </div>

                <div class="trustees-grid">
                    @foreach ($governingTrustees as $trustee)
                        <div class="trustee-card">
                            <div class="trustee-avatar">{{ $trustee->initials ?: mb_substr($trustee->name, 0, 2) }}</div>
                            <div class="trustee-name">{{ $trustee->name }}</div>
                            <div class="trustee-role">{{ $trustee->role }}</div>
                            <div class="trustee-note">{{ $trustee->note }}</div>
                        </div>
                    @endforeach
                </div>

                @if ($pillars->isNotEmpty())
                    <div class="pillars-box">
                        <div class="pillars-title">संस्थेचे आदरणीय आधारस्तंभ :</div>
                        <div class="pillars-names">
                            @foreach ($pillars as $pillar)
                                <span class="pillar-tag">{{ $pillar->name }}</span>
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
                        <span class="section-badge">{{ $settings['donate_badge'] ?? 'मदत व देणगी' }}</span>
                        <h3 class="donate-title">{{ $settings['donate_title'] ?? '' }}</h3>
                        <p class="donate-desc">{{ $settings['donate_desc'] ?? '' }}</p>

                        <div class="bank-details-card">
                            <div class="bank-header">
                                <h4>अधिकृत बँक खाते तपशील (Bank Transfer / NEFT / IMPS)</h4>
                                <span style="font-size: 0.8rem; color: #F8C471;">{{ $settings['bank_name'] ?? 'Axis Bank' }}</span>
                            </div>
                            <div class="bank-grid">
                                <div class="bank-row">
                                    <label>खाते नाव (Account Name)</label>
                                    <p>{{ $settings['bank_account_name'] ?? 'AAPULKI' }}</p>
                                </div>
                                <div class="bank-row">
                                    <label>बँक व शाखा (Bank & Branch)</label>
                                    <p>{{ $settings['bank_branch'] ?? 'Axis Bank – S.B. Road, Pune' }}</p>
                                </div>
                                <div class="bank-row">
                                    <label>खाते क्रमांक (A/C Number)</label>
                                    <p>
                                        {{ $settings['bank_account_number'] ?? '' }}
                                        <button class="btn-copy"
                                            onclick="copyText('{{ $settings['bank_account_number'] ?? '' }}', this)">Copy</button>
                                    </p>
                                </div>
                                <div class="bank-row">
                                    <label>आयएफएससी कोड (IFSC Code)</label>
                                    <p>
                                        {{ $settings['bank_ifsc'] ?? '' }}
                                        <button class="btn-copy"
                                            onclick="copyText('{{ $settings['bank_ifsc'] ?? '' }}', this)">Copy</button>
                                    </p>
                                </div>
                            </div>
                        </div>

                        <p style="font-size: 0.85rem; color: #A69E96;">
                            * {{ $settings['donate_note'] ?? '' }}
                        </p>
                    </div>

                    <div class="donate-qr-wrapper">
                        <h3>QR कोड स्कॅन करून मदत करा</h3>
                        <p>कोणत्याही UPI App द्वारे (GPay, PhonePe, Paytm)</p>

                        <div class="qr-image-frame">
                            <img src="{{ $mediaUrl($settings['donate_qr_image'] ?? null, 'assets/images/qr-donate.jpeg') }}"
                                alt="Aapulki Donation UPI QR Code">
                        </div>

                        <div class="upi-apps-row">
                            <span>Google Pay</span> • <span>PhonePe</span> • <span>PayTM</span> • <span>BHIM</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Photo Gallery Preview -->
        <section class="gallery-section" id="gallery">
            <div class="container">
                <div class="section-head-center">
                    <span class="section-badge">कार्यदर्शन</span>
                    <h3 class="section-title">आपुलकीचे सामाजिक कार्य क्षणचित्रे</h3>
                    <p class="section-subtext">प्रत्यक्ष फिल्डवर जाऊन केलेले मदतकार्य, मान्यवरांच्या भेटी आणि कौतुक क्षण</p>
                </div>

                <div class="gallery-grid">
                    @foreach ($galleryItems as $item)
                        <div class="gallery-card">
                            <img src="{{ $item->image_url }}" alt="{{ $item->title }}">
                            <div class="gallery-overlay">
                                <h4>{{ $item->title }}</h4>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- Contact, Inquiry Form & Map Section -->
        <section class="story-section" id="contact" style="background: #FFFFFF;">
            <div class="container">
                <div class="story-grid">
                    <div>
                        <span class="section-badge">थेट संवाद</span>
                        <h3 class="section-title">आपुलकीशी संपर्क साधा</h3>
                        <p>आपल्या परिसरातील गरजू, निराधार बालकांविषयी माहिती देण्यासाठी, देणगी पावतीसाठी किंवा प्रत्यक्ष भेट देऊन सहकार्य करण्यासाठी आमच्याशी संपर्क साधा.</p>

                        <div style="margin-top: 1.5rem;">
                            <div class="footer-contact-item"
                                style="color: var(--color-text-main); font-size: 1rem; margin-bottom: 1.25rem;">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor">
                                    <path
                                        d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z" />
                                </svg>
                                <div>
                                    <strong>कार्यालय पत्ता:</strong><br>
                                    {{ $settings['full_address'] ?? 'पद्मालय, १०१/९५६, गोखलेनगर, पुणे - ४११०१६, महाराष्ट्र.' }}
                                </div>
                            </div>

                            <div class="footer-contact-item"
                                style="color: var(--color-text-main); font-size: 1rem; margin-bottom: 1.25rem;">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor">
                                    <path
                                        d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z" />
                                </svg>
                                <div>
                                    <strong>हेल्पलाईन व संपर्क क्रमांक:</strong><br>
                                    +91 {{ $settings['phone_primary'] ?? '9922489394' }} / +91 {{ $settings['phone_secondary'] ?? '9422017762' }}
                                </div>
                            </div>

                            <div class="footer-contact-item" style="color: var(--color-text-main); font-size: 1rem; margin-bottom: 1.5rem;">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor">
                                    <path
                                        d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z" />
                                </svg>
                                <div>
                                    <strong>ई-मेल:</strong><br>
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
                    <div style="background: #FFFBF7; border: 1px solid rgba(211, 84, 0, 0.14); border-radius: var(--radius-lg); padding: 2rem; box-shadow: var(--shadow-sm);">
                        <h4 style="margin-bottom: 0.5rem; font-size: 1.25rem; color: var(--color-text-main);">संदेश किंवा देणगी पावती विनंती</h4>
                        <p style="font-size: 0.9rem; color: var(--color-text-muted); margin-bottom: 1.25rem;">तुमचा तपशील भरा, आमची टीम तुम्हाला संपर्क करेल.</p>

                        @if (session('inquiry_success'))
                            <div style="background: #E8F8F0; border: 1px solid #27AE60; color: #1E8449; padding: 0.85rem 1rem; border-radius: 8px; margin-bottom: 1rem; font-weight: 600;">
                                {{ session('inquiry_success') }}
                            </div>
                        @endif

                        @if ($errors->any())
                            <div style="background: #FDEDEC; border: 1px solid #E74C3C; color: #C0392B; padding: 0.85rem 1rem; border-radius: 8px; margin-bottom: 1rem; font-size: 0.9rem;">
                                कृपया आवश्यक माहिती तपासा.
                            </div>
                        @endif

                        <form action="{{ route('inquiries.store') }}" method="POST" style="display: grid; gap: 1rem;">
                            @csrf
                            <div>
                                <label style="display:block; font-size: 0.85rem; font-weight: 600; margin-bottom: 0.35rem;">प्रकार (Type)</label>
                                <select name="type" style="width: 100%; padding: 0.65rem 0.85rem; border: 1px solid #DCD6CE; border-radius: 8px; font-family: inherit; background: #fff;">
                                    <option value="contact" @selected(old('type') === 'contact')>सामान्य संपर्क / मदत माहिती</option>
                                    <option value="donation_receipt" @selected(old('type') === 'donation_receipt')>देणगी पावती विनंती (Donation Receipt)</option>
                                </select>
                            </div>

                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem;">
                                <div>
                                    <label style="display:block; font-size: 0.85rem; font-weight: 600; margin-bottom: 0.35rem;">पूर्ण नाव *</label>
                                    <input type="text" name="name" value="{{ old('name') }}" required
                                        style="width: 100%; padding: 0.65rem 0.85rem; border: 1px solid #DCD6CE; border-radius: 8px; font-family: inherit;">
                                </div>
                                <div>
                                    <label style="display:block; font-size: 0.85rem; font-weight: 600; margin-bottom: 0.35rem;">मोबाईल क्रमांक *</label>
                                    <input type="text" name="phone" value="{{ old('phone') }}" required
                                        style="width: 100%; padding: 0.65rem 0.85rem; border: 1px solid #DCD6CE; border-radius: 8px; font-family: inherit;">
                                </div>
                            </div>

                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem;">
                                <div>
                                    <label style="display:block; font-size: 0.85rem; font-weight: 600; margin-bottom: 0.35rem;">ई-मेल (ऐच्छिक)</label>
                                    <input type="email" name="email" value="{{ old('email') }}"
                                        style="width: 100%; padding: 0.65rem 0.85rem; border: 1px solid #DCD6CE; border-radius: 8px; font-family: inherit;">
                                </div>
                                <div>
                                    <label style="display:block; font-size: 0.85rem; font-weight: 600; margin-bottom: 0.35rem;">रक्कम / ट्रान्झॅक्शन आयडी (ऐच्छिक)</label>
                                    <input type="text" name="transaction_id" value="{{ old('transaction_id') }}" placeholder="उदा. ₹1000 / UPI Ref"
                                        style="width: 100%; padding: 0.65rem 0.85rem; border: 1px solid #DCD6CE; border-radius: 8px; font-family: inherit;">
                                </div>
                            </div>

                            <div>
                                <label style="display:block; font-size: 0.85rem; font-weight: 600; margin-bottom: 0.35rem;">संदेश</label>
                                <textarea name="message" rows="3"
                                    style="width: 100%; padding: 0.65rem 0.85rem; border: 1px solid #DCD6CE; border-radius: 8px; font-family: inherit;">{{ old('message') }}</textarea>
                            </div>

                            <button type="submit" class="btn-primary" style="justify-self: start; padding: 0.75rem 1.75rem; border: none; cursor: pointer;">
                                संदेश पाठवा
                            </button>
                        </form>
                    </div>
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
                        <img src="{{ asset('assets/images/logo.png') }}" alt="Aapulki Logo"
                            style="height: 48px; filter: brightness(1.1);">
                        <h3 style="margin-bottom: 0; color: #FFFFFF;">{{ $settings['site_name'] ?? 'आपुलकी' }}</h3>
                    </div>
                    <p>
                        बालकाश्रम, बालसदन, बालगृह, सुधारगृह माजी विद्यार्थी-विद्यार्थिनी प्रणित स्वयंसेवी संस्था.
                        १९९५ पासून निराधार बालकांना शिक्षणातून स्वावलंबनाचा मार्ग दाखवणारी संस्था.
                    </p>
                    <p style="font-size: 0.8rem; color: #7A726A;">
                        नोंदणीकृत: {{ $settings['govt_badge_text'] ?? 'महाराष्ट्र शासन मान्यता प्राप्त' }}
                    </p>
                </div>

                <div class="footer-col">
                    <h3>महत्त्वाच्या लिंक्स</h3>
                    <ul class="footer-links">
                        <li><a href="#home">मुख्य पान</a></li>
                        <li><a href="#about">आमची ओळख व मूळ</a></li>
                        <li><a href="#programs">आमचे उपक्रम</a></li>
                        <li><a href="#relief">पूर मदत कार्य</a></li>
                        <li><a href="#trustees">विश्वस्त व आधारस्तंभ</a></li>
                        <li><a href="#gallery">फोटो गॅलरी</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h3>मदत व कायदेशीर</h3>
                    <ul class="footer-links">
                        <li><a href="#donate">बँक खात्याची माहिती</a></li>
                        <li><a href="#donate">QR कोड द्वारे देणगी</a></li>
                        <li><a href="#contact">पावती मिळवण्याची प्रक्रिया</a></li>
                        <li><a href="{{ $settings['facebook_url'] ?? 'https://www.facebook.com/aapulkipune.org' }}" target="_blank" rel="noopener">फेसबुक पेज</a></li>
                        <li><a href="{{ route('admin.login') }}">Admin Login</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h3>कार्यालय</h3>
                    <p>
                        {{ $settings['full_address'] ?? 'पद्मालय, १०१/९५६, गोखलेनगर, पुणे - ४११०१६, महाराष्ट्र' }}<br><br>
                        <strong>फोन:</strong> {{ $settings['phone_primary'] ?? '9922489394' }} / {{ $settings['phone_secondary'] ?? '9422017762' }}<br>
                        <strong>ईमेल:</strong> {{ $settings['email'] ?? 'help.aapulki@gmail.com' }}
                    </p>
                </div>
            </div>

            <div class="footer-bottom">
                <div>
                    © {{ date('Y') }} आपुलकी (Aapulki Pune). सर्व हक्क सुरक्षित.
                </div>
                <div>
                    {{ $settings['hero_quote'] ?? '"जो जे वांच्छिल तो ते लाहो"' }}
                </div>
            </div>
        </div>
    </footer>

    <!-- Floating Direct WhatsApp Action -->
    <a href="https://api.whatsapp.com/send?phone={{ $settings['whatsapp_number'] ?? '919922489394' }}&text={{ urlencode($settings['whatsapp_message'] ?? 'नमस्कार, मला आपुलकी संस्थेविषयी अधिक माहिती हवी आहे.') }}"
        class="floating-whatsapp" target="_blank" rel="noopener" title="आपुलकीशी व्हॉट्सॲपवर संपर्क साधा" aria-label="WhatsApp">
        <svg viewBox="0 0 32 32" width="28" height="28" fill="currentColor">
            <path d="M16.01 2.002c-7.72 0-14 6.28-14 14 0 2.51.66 4.94 1.91 7.08L2 30l7.15-1.87c2.07 1.13 4.41 1.73 6.86 1.73 7.72 0 14-6.28 14-14s-6.28-13.86-14-13.86zm0 25.56c-2.14 0-4.23-.57-6.06-1.65l-.43-.26-4.5 1.18 1.2-4.39-.28-.46a11.58 11.58 0 0 1-1.78-6.12c0-6.43 5.23-11.66 11.66-11.66 6.43 0 11.66 5.23 11.66 11.66 0 6.43-5.23 11.66-11.66 11.66zm6.39-8.73c-.35-.18-2.07-1.02-2.39-1.14-.32-.12-.56-.18-.8.18-.24.35-.92 1.14-1.13 1.38-.2.24-.41.27-.76.09-.35-.18-1.48-.55-2.82-1.74-1.04-.93-1.75-2.08-1.95-2.43-.2-.35-.02-.54.15-.71.16-.16.35-.41.53-.62.18-.21.24-.35.35-.59.12-.24.06-.44-.03-.62-.09-.18-.8-1.92-1.1-2.63-.29-.7-.59-.6-.8-.61l-.69-.01c-.24 0-.62.09-.95.44-.32.35-1.24 1.21-1.24 2.95s1.27 3.43 1.45 3.67c.18.24 2.5 3.82 6.06 5.35.85.36 1.51.58 2.03.74.85.27 1.63.23 2.24.14.69-.1 2.07-.85 2.36-1.66.29-.82.29-1.52.2-1.66-.08-.15-.32-.24-.67-.42z"/>
        </svg>
    </a>

    <script src="{{ asset('assets/js/main.js?v=3.3') }}"></script>
</body>

</html>

