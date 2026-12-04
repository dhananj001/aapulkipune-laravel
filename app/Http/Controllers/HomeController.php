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
        $settings = SiteSetting::getLocalizedAll();
        $slides = AboutSlide::active()->get();
        $programs = Program::active()->get();
        $campaign = Campaign::active()->first();
        $governingTrustees = Trustee::active()->where('type', 'governing_body')->get();
        $pillars = Trustee::active()->where('type', 'pillar')->get();
        $galleryItems = GalleryItem::active()->take(3)->get();
        $totalGalleryCount = GalleryItem::active()->count();

        return view('home', compact(
            'settings',
            'slides',
            'programs',
            'campaign',
            'governingTrustees',
            'pillars',
            'galleryItems',
            'totalGalleryCount'
        ));
    }

    public function gallery(Request $request): View
    {
        $settings = SiteSetting::getLocalizedAll();
        $allItems = GalleryItem::active()->get();

        $categories = $allItems
            ->map(fn (GalleryItem $item) => $item->t('category'))
            ->filter(fn ($cat) => is_string($cat) && trim($cat) !== '')
            ->unique()
            ->values();

        $activeCategory = $request->query('category');

        $galleryItems = $activeCategory
            ? $allItems->filter(fn (GalleryItem $item) => $item->t('category') === $activeCategory)->values()
            : $allItems;

        return view('gallery', compact('settings', 'galleryItems', 'categories', 'activeCategory'));
    }

    public function storeInquiry(Request $request): RedirectResponse
    {
        $redirectTarget = app()->getLocale() === 'en' ? '/en#contact' : '/#contact';

        // Silent honeypot check: bots that fill the hidden "website" field are ignored.
        if ($request->filled('website')) {
            return redirect($redirectTarget)->with('inquiry_success', __('form.success'));
        }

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

        return redirect($redirectTarget)->with(
            'inquiry_success',
            __('form.success')
        );
    }
}
