<?php

namespace App\Http\Controllers;

use App\Models\AboutSlide;
use App\Models\Campaign;
use App\Models\GalleryItem;
use App\Models\Inquiry;
use App\Models\Program;
use App\Models\SiteSetting;
use App\Models\Trustee;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $settings = SiteSetting::getAllCached();
        $slides = AboutSlide::active()->get();
        $programs = Program::active()->get();
        $campaign = Campaign::active()->first();
        $governingTrustees = Trustee::active()->where('type', 'governing_body')->get();
        $pillars = Trustee::active()->where('type', 'pillar')->get();
        $galleryItems = GalleryItem::active()->get();

        return view('home', compact(
            'settings',
            'slides',
            'programs',
            'campaign',
            'governingTrustees',
            'pillars',
            'galleryItems'
        ));
    }

    public function storeInquiry(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150'],
            'type' => ['required', 'in:contact,donation_receipt'],
            'amount' => ['nullable', 'string', 'max:50'],
            'transaction_id' => ['nullable', 'string', 'max:120'],
            'message' => ['nullable', 'string', 'max:2000'],
        ]);

        Inquiry::create($validated);

        return redirect('/#contact')->with(
            'inquiry_success',
            'तुमचा संदेश यशस्वीरित्या नोंदवला गेला आहे. आपुलकीची टीम लवकरच संपर्क साधेल.'
        );
    }
}

