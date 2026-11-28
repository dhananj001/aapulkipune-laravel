@extends('admin.layout')
@section('title', 'Settings & Hero')

@push('styles')
<style>
    .settings-row {
        display: grid;
        grid-template-columns: 340px 1fr;
        gap: 32px;
        padding: 28px 0;
        border-bottom: 1px solid var(--border);
        align-items: start;
    }
    .settings-row:first-of-type { padding-top: 8px; }
    .settings-row:last-of-type { border-bottom: none; }
    .settings-meta h2 { font-size: 16px; font-weight: 600; margin-bottom: 4px; }
    .settings-meta p { font-size: 13px; color: var(--muted); }
    .settings-panel {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius-card);
        padding: 20px;
    }
    .preview-img {
        width: 140px;
        height: 90px;
        object-fit: cover;
        border-radius: 6px;
        border: 1px solid var(--border);
        margin-top: 10px;
    }
    .settings-pills {
        display: flex;
        gap: 8px;
        overflow-x: auto;
        padding-bottom: 12px;
        margin-bottom: 16px;
        border-bottom: 1px solid var(--border);
        -webkit-overflow-scrolling: touch;
    }
    .settings-pill {
        white-space: nowrap;
        padding: 6px 14px;
        border-radius: 999px;
        background: var(--surface);
        border: 1px solid var(--border);
        color: var(--muted);
        text-decoration: none;
        font-size: 13px;
        font-weight: 500;
    }
    .settings-pill:hover { color: var(--text); border-color: var(--control); }
    .sticky-save-bar {
        position: sticky;
        bottom: 12px;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(8px);
        border: 1px solid var(--border);
        border-radius: var(--radius-card);
        padding: 12px 16px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-top: 12px;
        z-index: 20;
    }
    @media (max-width: 960px) {
        .settings-row { grid-template-columns: 1fr; gap: 12px; padding: 20px 0; }
        .settings-panel { padding: 16px; }
        .sticky-save-bar { bottom: calc(70px + env(safe-area-inset-bottom)); }
    }
</style>
@endpush

@section('content')
<div class="page-head">
    <div>
        <h1>Settings &amp; Hero</h1>
        <p>Update organization contact info, hero headline, origin story, and bank/UPI donation details.</p>
    </div>
</div>

<nav class="settings-pills" aria-label="Settings sections">
    <a href="#sec-org" class="settings-pill">Organization</a>
    <a href="#sec-hero" class="settings-pill">Hero &amp; Stats</a>
    <a href="#sec-about" class="settings-pill">Origin Story</a>
    <a href="#sec-donate" class="settings-pill">Bank &amp; UPI QR</a>
</nav>

<form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="settings-row" id="sec-org">
        <div class="settings-meta">
            <h2>Organization &amp; Contact</h2>
            <p>Shown in the top announcement bar, header, contact section, and floating WhatsApp button.</p>
            <div style="display:flex; gap:12px; margin-top:12px; align-items:center;">
                @if (!empty($settings['site_logo']))
                    <div>
                        <span style="display:block; font-size:11px; color:var(--muted); margin-bottom:4px;">Navbar Logo</span>
                        <img src="{{ str_starts_with($settings['site_logo'], 'assets/') ? asset($settings['site_logo']) : asset('storage/' . $settings['site_logo']) }}" style="height:44px; width:auto; border:1px solid var(--border); border-radius:6px; padding:4px; background:#fff;" alt="Navbar Logo">
                    </div>
                @endif
                @if (!empty($settings['footer_logo']))
                    <div>
                        <span style="display:block; font-size:11px; color:var(--muted); margin-bottom:4px;">Footer / Favicon</span>
                        <img src="{{ str_starts_with($settings['footer_logo'], 'assets/') ? asset($settings['footer_logo']) : asset('storage/' . $settings['footer_logo']) }}" style="height:44px; width:auto; border:1px solid var(--border); border-radius:6px; padding:4px; background:#141312;" alt="Footer Logo">
                    </div>
                @endif
            </div>
        </div>
        <div class="settings-panel">
            <div class="form-grid">
                <div class="field"><label>Replace Navbar Logo</label><input type="file" name="site_logo_file" accept="image/*"></div>
                <div class="field"><label>Replace Footer / Favicon Logo</label><input type="file" name="footer_logo_file" accept="image/*"></div>
            </div>
            <div class="form-grid">
                <div class="field"><label>Site Name (Marathi)</label><input type="text" name="site_name" value="{{ $settings['site_name'] ?? '' }}"></div>
                <div class="field"><label>Site Name (English)</label><input type="text" name="site_name__en" value="{{ $settings['site_name__en'] ?? '' }}"></div>
                <div class="field"><label>Tagline (Marathi)</label><input type="text" name="site_tagline" value="{{ $settings['site_tagline'] ?? '' }}"></div>
                <div class="field"><label>Tagline (English)</label><input type="text" name="site_tagline__en" value="{{ $settings['site_tagline__en'] ?? '' }}"></div>
                <div class="field"><label>Govt Badge (Marathi)</label><input type="text" name="govt_badge_text" value="{{ $settings['govt_badge_text'] ?? '' }}"></div>
                <div class="field"><label>Govt Badge (English)</label><input type="text" name="govt_badge_text__en" value="{{ $settings['govt_badge_text__en'] ?? '' }}"></div>
                <div class="field"><label>Short Address (Marathi)</label><input type="text" name="address" value="{{ $settings['address'] ?? '' }}"></div>
                <div class="field"><label>Short Address (English)</label><input type="text" name="address__en" value="{{ $settings['address__en'] ?? '' }}"></div>
                <div class="field"><label>Full Address (Marathi)</label><input type="text" name="full_address" value="{{ $settings['full_address'] ?? '' }}"></div>
                <div class="field"><label>Full Address (English)</label><input type="text" name="full_address__en" value="{{ $settings['full_address__en'] ?? '' }}"></div>
                <div class="field"><label>Primary Phone</label><input type="text" name="phone_primary" value="{{ $settings['phone_primary'] ?? '' }}"></div>
                <div class="field"><label>Secondary Phone</label><input type="text" name="phone_secondary" value="{{ $settings['phone_secondary'] ?? '' }}"></div>
                <div class="field"><label>Email</label><input type="email" name="email" value="{{ $settings['email'] ?? '' }}"></div>
                <div class="field"><label>WhatsApp Number (with 91)</label><input type="text" name="whatsapp_number" value="{{ $settings['whatsapp_number'] ?? '' }}"></div>
                <div class="field"><label>Facebook URL</label><input type="url" name="facebook_url" value="{{ $settings['facebook_url'] ?? '' }}"></div>
            </div>
        </div>
    </div>

    <div class="settings-row" id="sec-hero">
        <div class="settings-meta">
            <h2>Hero Banner &amp; Key Metrics</h2>
            <p>First screen visitors see. Keep the headline concise (2 lines) for mobile readability.</p>
            @if (!empty($settings['hero_image']))
                <img src="{{ str_starts_with($settings['hero_image'], 'assets/') ? asset($settings['hero_image']) : asset('storage/' . $settings['hero_image']) }}" class="preview-img" alt="Current hero">
            @endif
        </div>
        <div class="settings-panel">
            <div class="form-grid">
                <div class="field"><label>Hero Quote (Marathi)</label><input type="text" name="hero_quote" value="{{ $settings['hero_quote'] ?? '' }}"></div>
                <div class="field"><label>Hero Quote (English)</label><input type="text" name="hero_quote__en" value="{{ $settings['hero_quote__en'] ?? '' }}"></div>
                <div class="field"><label>Hero Info Badge (Marathi)</label><input type="text" name="hero_info" value="{{ $settings['hero_info'] ?? '' }}"></div>
                <div class="field"><label>Hero Info Badge (English)</label><input type="text" name="hero_info__en" value="{{ $settings['hero_info__en'] ?? '' }}"></div>
                <div class="field"><label>Headline Line 1 (Marathi)</label><input type="text" name="hero_title_line1" value="{{ $settings['hero_title_line1'] ?? '' }}"></div>
                <div class="field"><label>Headline Line 1 (English)</label><input type="text" name="hero_title_line1__en" value="{{ $settings['hero_title_line1__en'] ?? '' }}"></div>
                <div class="field"><label>Headline Line 2 (Marathi)</label><input type="text" name="hero_title_line2" value="{{ $settings['hero_title_line2'] ?? '' }}"></div>
                <div class="field"><label>Headline Line 2 (English)</label><input type="text" name="hero_title_line2__en" value="{{ $settings['hero_title_line2__en'] ?? '' }}"></div>
            </div>
            <div class="form-grid">
                <div class="field"><label>Hero Narrative (Marathi)</label><textarea name="hero_narrative" rows="3">{{ $settings['hero_narrative'] ?? '' }}</textarea></div>
                <div class="field"><label>Hero Narrative (English)</label><textarea name="hero_narrative__en" rows="3">{{ $settings['hero_narrative__en'] ?? '' }}</textarea></div>
            </div>
            <div class="field"><label>Replace Hero Background Image</label><input type="file" name="hero_image_file" accept="image/*"></div>
            <div class="form-grid">
                @for ($i = 1; $i <= 4; $i++)
                    <div class="field"><label>Stat {{ $i }} Number (MR / EN)</label>
                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:6px;">
                            <input type="text" name="hero_stat_{{ $i }}_num" value="{{ $settings["hero_stat_{$i}_num"] ?? '' }}" placeholder="MR">
                            <input type="text" name="hero_stat_{{ $i }}_num__en" value="{{ $settings["hero_stat_{$i}_num__en"] ?? '' }}" placeholder="EN">
                        </div>
                    </div>
                    <div class="field"><label>Stat {{ $i }} Label (MR / EN)</label>
                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:6px;">
                            <input type="text" name="hero_stat_{{ $i }}_label" value="{{ $settings["hero_stat_{$i}_label"] ?? '' }}" placeholder="MR">
                            <input type="text" name="hero_stat_{{ $i }}_label__en" value="{{ $settings["hero_stat_{$i}_label__en"] ?? '' }}" placeholder="EN">
                        </div>
                    </div>
                @endfor
            </div>
        </div>
    </div>

    <div class="settings-row" id="sec-about">
        <div class="settings-meta">
            <h2>Origin Story (आमची ओळख)</h2>
            <p>The 1995 founding narrative, society support callout, and quote ribbon.</p>
        </div>
        <div class="settings-panel">
            <div class="form-grid">
                <div class="field"><label>Badge</label><input type="text" name="about_badge" value="{{ $settings['about_badge'] ?? '' }}"></div>
                <div class="field"><label>Section Title</label><input type="text" name="about_title" value="{{ $settings['about_title'] ?? '' }}"></div>
            </div>
            <div class="field"><label>Paragraph 1</label><textarea name="about_p1" rows="2">{{ $settings['about_p1'] ?? '' }}</textarea></div>
            <div class="field"><label>Paragraph 2</label><textarea name="about_p2" rows="2">{{ $settings['about_p2'] ?? '' }}</textarea></div>
            <div class="field"><label>Paragraph 3</label><textarea name="about_p3" rows="2">{{ $settings['about_p3'] ?? '' }}</textarea></div>
            <div class="form-grid">
                <div class="field"><label>Highlight Box Title</label><input type="text" name="about_highlight_title" value="{{ $settings['about_highlight_title'] ?? '' }}"></div>
                <div class="field"><label>Showcase Quote</label><input type="text" name="about_quote" value="{{ $settings['about_quote'] ?? '' }}"></div>
            </div>
            <div class="field"><label>Highlight Box Text</label><textarea name="about_highlight_text" rows="2">{{ $settings['about_highlight_text'] ?? '' }}</textarea></div>
        </div>
    </div>

    <div class="settings-row" id="sec-donate">
        <div class="settings-meta">
            <h2>Donation &amp; Bank Details</h2>
            <p>Bank transfer details, IFSC code, and scannable UPI QR code shown in the Donate section.</p>
            @if (!empty($settings['donate_qr_image']))
                <img src="{{ str_starts_with($settings['donate_qr_image'], 'assets/') ? asset($settings['donate_qr_image']) : asset('storage/' . $settings['donate_qr_image']) }}" style="width:110px; height:110px; object-fit:contain; border:1px solid var(--border); border-radius:6px; margin-top:10px; background:#fff;" alt="Current QR">
            @endif
        </div>
        <div class="settings-panel">
            <div class="form-grid">
                <div class="field"><label>Donate Title</label><input type="text" name="donate_title" value="{{ $settings['donate_title'] ?? '' }}"></div>
                <div class="field"><label>Bank Name</label><input type="text" name="bank_name" value="{{ $settings['bank_name'] ?? '' }}"></div>
                <div class="field"><label>Account Name</label><input type="text" name="bank_account_name" value="{{ $settings['bank_account_name'] ?? '' }}"></div>
                <div class="field"><label>Bank &amp; Branch</label><input type="text" name="bank_branch" value="{{ $settings['bank_branch'] ?? '' }}"></div>
                <div class="field"><label>Account Number</label><input type="text" name="bank_account_number" value="{{ $settings['bank_account_number'] ?? '' }}"></div>
                <div class="field"><label>IFSC Code</label><input type="text" name="bank_ifsc" value="{{ $settings['bank_ifsc'] ?? '' }}"></div>
            </div>
            <div class="field"><label>Donate Description</label><textarea name="donate_desc" rows="2">{{ $settings['donate_desc'] ?? '' }}</textarea></div>
            <div class="field"><label>Receipt Note</label><textarea name="donate_note" rows="2">{{ $settings['donate_note'] ?? '' }}</textarea></div>
            <div class="field"><label>Replace UPI QR Code Image</label><input type="file" name="donate_qr_file" accept="image/*"></div>
        </div>
    </div>

    <div class="sticky-save-bar">
        <span style="font-size:13px; color:var(--muted);">Changes go live immediately after saving.</span>
        <button type="submit" class="btn btn-primary" style="padding:0 22px;">Save all settings</button>
    </div>
</form>
@endsection
