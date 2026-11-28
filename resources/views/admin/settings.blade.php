@extends('admin.layout')
@section('title', 'Site Settings & Hero')

@section('content')
<form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="card">
        <h3 style="margin-bottom:1rem;">General & Contact Info</h3>
        <div class="form-grid">
            <div class="field"><label>Site Name</label><input type="text" name="site_name" value="{{ $settings['site_name'] ?? '' }}"></div>
            <div class="field"><label>Site Tagline</label><input type="text" name="site_tagline" value="{{ $settings['site_tagline'] ?? '' }}"></div>
            <div class="field"><label>Govt Badge Text</label><input type="text" name="govt_badge_text" value="{{ $settings['govt_badge_text'] ?? '' }}"></div>
            <div class="field"><label>Short Address (Top Bar)</label><input type="text" name="address" value="{{ $settings['address'] ?? '' }}"></div>
            <div class="field"><label>Full Address</label><input type="text" name="full_address" value="{{ $settings['full_address'] ?? '' }}"></div>
            <div class="field"><label>Primary Phone</label><input type="text" name="phone_primary" value="{{ $settings['phone_primary'] ?? '' }}"></div>
            <div class="field"><label>Secondary Phone</label><input type="text" name="phone_secondary" value="{{ $settings['phone_secondary'] ?? '' }}"></div>
            <div class="field"><label>Email</label><input type="email" name="email" value="{{ $settings['email'] ?? '' }}"></div>
            <div class="field"><label>WhatsApp Number (with 91)</label><input type="text" name="whatsapp_number" value="{{ $settings['whatsapp_number'] ?? '' }}"></div>
            <div class="field"><label>Facebook URL</label><input type="url" name="facebook_url" value="{{ $settings['facebook_url'] ?? '' }}"></div>
        </div>
    </div>

    <div class="card">
        <h3 style="margin-bottom:1rem;">Hero Section</h3>
        <div class="form-grid">
            <div class="field"><label>Hero Quote</label><input type="text" name="hero_quote" value="{{ $settings['hero_quote'] ?? '' }}"></div>
            <div class="field"><label>Hero Info Badge</label><input type="text" name="hero_info" value="{{ $settings['hero_info'] ?? '' }}"></div>
            <div class="field"><label>Headline Line 1</label><input type="text" name="hero_title_line1" value="{{ $settings['hero_title_line1'] ?? '' }}"></div>
            <div class="field"><label>Headline Line 2</label><input type="text" name="hero_title_line2" value="{{ $settings['hero_title_line2'] ?? '' }}"></div>
        </div>
        <div class="field"><label>Hero Narrative</label><textarea name="hero_narrative" rows="3">{{ $settings['hero_narrative'] ?? '' }}</textarea></div>
        <div class="field"><label>Replace Hero Background Image (optional)</label><input type="file" name="hero_image_file" accept="image/*"></div>
        <div class="form-grid">
            @for ($i = 1; $i <= 4; $i++)
                <div class="field"><label>Stat {{ $i }} Number</label><input type="text" name="hero_stat_{{ $i }}_num" value="{{ $settings["hero_stat_{$i}_num"] ?? '' }}"></div>
                <div class="field"><label>Stat {{ $i }} Label</label><input type="text" name="hero_stat_{{ $i }}_label" value="{{ $settings["hero_stat_{$i}_label"] ?? '' }}"></div>
            @endfor
        </div>
    </div>

    <div class="card">
        <h3 style="margin-bottom:1rem;">About Story</h3>
        <div class="form-grid">
            <div class="field"><label>Badge</label><input type="text" name="about_badge" value="{{ $settings['about_badge'] ?? '' }}"></div>
            <div class="field"><label>Title</label><input type="text" name="about_title" value="{{ $settings['about_title'] ?? '' }}"></div>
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

    <div class="card">
        <h3 style="margin-bottom:1rem;">Donation & Bank Details</h3>
        <div class="form-grid">
            <div class="field"><label>Donate Title</label><input type="text" name="donate_title" value="{{ $settings['donate_title'] ?? '' }}"></div>
            <div class="field"><label>Bank Name</label><input type="text" name="bank_name" value="{{ $settings['bank_name'] ?? '' }}"></div>
            <div class="field"><label>Account Name</label><input type="text" name="bank_account_name" value="{{ $settings['bank_account_name'] ?? '' }}"></div>
            <div class="field"><label>Bank & Branch</label><input type="text" name="bank_branch" value="{{ $settings['bank_branch'] ?? '' }}"></div>
            <div class="field"><label>Account Number</label><input type="text" name="bank_account_number" value="{{ $settings['bank_account_number'] ?? '' }}"></div>
            <div class="field"><label>IFSC Code</label><input type="text" name="bank_ifsc" value="{{ $settings['bank_ifsc'] ?? '' }}"></div>
        </div>
        <div class="field"><label>Donate Description</label><textarea name="donate_desc" rows="2">{{ $settings['donate_desc'] ?? '' }}</textarea></div>
        <div class="field"><label>Receipt Note</label><textarea name="donate_note" rows="2">{{ $settings['donate_note'] ?? '' }}</textarea></div>
        <div class="field"><label>Replace UPI QR Code Image (optional)</label><input type="file" name="donate_qr_file" accept="image/*"></div>
    </div>

    <button type="submit" class="btn btn-primary" style="padding:0.8rem 2rem; font-size:1rem;">Save All Settings</button>
</form>
@endsection

