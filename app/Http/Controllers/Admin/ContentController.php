<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AboutSlide;
use App\Models\Campaign;
use App\Models\GalleryItem;
use App\Models\Inquiry;
use App\Models\Program;
use App\Models\Trustee;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContentController extends Controller
{
    // --- Gallery ---
    public function galleryIndex(): View
    {
        $items = GalleryItem::orderBy('sort_order')->orderByDesc('id')->get();
        return view('admin.gallery', compact('items'));
    }

    public function galleryStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:100'],
            'image' => ['required', 'image', 'max:4096'],
            'sort_order' => ['nullable', 'integer'],
        ]);

        $path = $request->file('image')->store('gallery', 'public');

        GalleryItem::create([
            'title' => $validated['title'],
            'category' => $validated['category'] ?? null,
            'image_path' => $path,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('success', 'Gallery item added.');
    }

    public function galleryToggle(GalleryItem $item): RedirectResponse
    {
        $item->update(['is_active' => ! $item->is_active]);
        return back()->with('success', 'Gallery visibility updated.');
    }

    public function galleryDestroy(GalleryItem $item): RedirectResponse
    {
        $item->delete();
        return back()->with('success', 'Gallery item deleted.');
    }

    // --- Programs ---
    public function programsIndex(): View
    {
        $programs = Program::orderBy('sort_order')->orderBy('id')->get();
        return view('admin.programs', compact('programs'));
    }

    public function programsStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'icon' => ['required', 'string', 'max:20'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'features_text' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer'],
        ]);

        $features = collect(preg_split("/\r\n|\n|\r/", $validated['features_text'] ?? ''))
            ->map(fn ($line) => trim($line))
            ->filter()
            ->values()
            ->all();

        Program::create([
            'icon' => $validated['icon'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'features' => $features,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('success', 'Program added.');
    }

    public function programsUpdate(Request $request, Program $program): RedirectResponse
    {
        $validated = $request->validate([
            'icon' => ['required', 'string', 'max:20'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'features_text' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer'],
        ]);

        $features = collect(preg_split("/\r\n|\n|\r/", $validated['features_text'] ?? ''))
            ->map(fn ($line) => trim($line))
            ->filter()
            ->values()
            ->all();

        $program->update([
            'icon' => $validated['icon'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'features' => $features,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', 'Program updated.');
    }

    public function programsDestroy(Program $program): RedirectResponse
    {
        $program->delete();
        return back()->with('success', 'Program deleted.');
    }

    // --- Campaigns ---
    public function campaignsIndex(): View
    {
        $campaigns = Campaign::orderByDesc('is_featured')->orderBy('sort_order')->get();
        return view('admin.campaigns', compact('campaigns'));
    }

    public function campaignsStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'badge' => ['required', 'string', 'max:100'],
            'date_label' => ['nullable', 'string', 'max:120'],
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'image' => ['required', 'image', 'max:4096'],
            'stat1_val' => ['nullable', 'string', 'max:40'],
            'stat1_lbl' => ['nullable', 'string', 'max:80'],
            'stat2_val' => ['nullable', 'string', 'max:40'],
            'stat2_lbl' => ['nullable', 'string', 'max:80'],
            'stat3_val' => ['nullable', 'string', 'max:40'],
            'stat3_lbl' => ['nullable', 'string', 'max:80'],
        ]);

        $stats = collect([1, 2, 3])->map(fn ($i) => [
            'value' => $validated["stat{$i}_val"] ?? '',
            'label' => $validated["stat{$i}_lbl"] ?? '',
        ])->filter(fn ($s) => $s['value'] !== '' || $s['label'] !== '')->values()->all();

        if ($request->boolean('is_featured')) {
            Campaign::query()->update(['is_featured' => false]);
        }

        Campaign::create([
            'badge' => $validated['badge'],
            'date_label' => $validated['date_label'] ?? null,
            'title' => $validated['title'],
            'content' => $validated['content'],
            'image_path' => $request->file('image')->store('campaigns', 'public'),
            'stats' => $stats,
            'is_featured' => $request->boolean('is_featured', true),
            'is_active' => true,
        ]);

        return back()->with('success', 'Campaign added.');
    }

    public function campaignsFeature(Campaign $campaign): RedirectResponse
    {
        Campaign::query()->update(['is_featured' => false]);
        $campaign->update(['is_featured' => true, 'is_active' => true]);
        return back()->with('success', 'Featured campaign updated.');
    }

    public function campaignsDestroy(Campaign $campaign): RedirectResponse
    {
        $campaign->delete();
        return back()->with('success', 'Campaign deleted.');
    }

    // --- Trustees ---
    public function trusteesIndex(): View
    {
        $trustees = Trustee::orderBy('type')->orderBy('sort_order')->get();
        return view('admin.trustees', compact('trustees'));
    }

    public function trusteesStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'role' => ['nullable', 'string', 'max:255'],
            'note' => ['nullable', 'string', 'max:255'],
            'initials' => ['nullable', 'string', 'max:5'],
            'type' => ['required', 'in:governing_body,pillar'],
            'sort_order' => ['nullable', 'integer'],
        ]);

        Trustee::create([
            ...$validated,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => true,
        ]);

        return back()->with('success', 'Trustee / Pillar added.');
    }

    public function trusteesDestroy(Trustee $trustee): RedirectResponse
    {
        $trustee->delete();
        return back()->with('success', 'Entry deleted.');
    }

    // --- About Slides ---
    public function slidesIndex(): View
    {
        $slides = AboutSlide::orderBy('sort_order')->get();
        return view('admin.slides', compact('slides'));
    }

    public function slidesStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'subtitle' => ['nullable', 'string', 'max:120'],
            'tag' => ['required', 'string', 'max:120'],
            'description' => ['required', 'string', 'max:255'],
            'image' => ['required', 'image', 'max:4096'],
            'sort_order' => ['nullable', 'integer'],
        ]);

        AboutSlide::create([
            'title' => $validated['title'],
            'subtitle' => $validated['subtitle'] ?? null,
            'tag' => $validated['tag'],
            'description' => $validated['description'],
            'image_path' => $request->file('image')->store('slides', 'public'),
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => true,
        ]);

        return back()->with('success', 'Showcase slide added.');
    }

    public function slidesDestroy(AboutSlide $slide): RedirectResponse
    {
        $slide->delete();
        return back()->with('success', 'Slide deleted.');
    }

    // --- Inquiries ---
    public function inquiriesIndex(): View
    {
        $inquiries = Inquiry::latest()->get();
        return view('admin.inquiries', compact('inquiries'));
    }

    public function inquiriesMarkRead(Inquiry $inquiry): RedirectResponse
    {
        $inquiry->update(['is_read' => true]);
        return back()->with('success', 'Marked as read.');
    }

    public function inquiriesDestroy(Inquiry $inquiry): RedirectResponse
    {
        $inquiry->delete();
        return back()->with('success', 'Inquiry deleted.');
    }
}

