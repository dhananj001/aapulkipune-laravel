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
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ContentController extends Controller
{
    public const GALLERY_CATEGORIES = [
        'student_felicitation' => ['mr' => 'विद्यार्थी सन्मान', 'en' => 'Student Felicitation'],
        'institutional_aid' => ['mr' => 'संस्था सहाय्य', 'en' => 'Institutional Aid'],
        'community_visits' => ['mr' => 'मान्यवर भेट', 'en' => 'Community Visits'],
        'flood_relief' => ['mr' => 'पूर मदत कार्य', 'en' => 'Flood Relief'],
        'education' => ['mr' => 'शिक्षण व प्रशिक्षण', 'en' => 'Education & Training'],
        'events' => ['mr' => 'कार्यक्रम व संमेलन', 'en' => 'Events & Gatherings'],
        'other' => ['mr' => 'इतर उपक्रम', 'en' => 'Other Activities'],
    ];

    // --- Gallery ---
    public function galleryIndex(): View
    {
        $items = GalleryItem::orderBy('sort_order')->orderByDesc('id')->get();
        $categories = self::GALLERY_CATEGORIES;
        return view('admin.gallery', compact('items', 'categories'));
    }

    public function galleryStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title_mr' => ['required', 'string', 'max:255'],
            'title_en' => ['nullable', 'string', 'max:255'],
            'category_preset' => ['nullable', 'string', 'max:60'],
            'category_mr' => ['nullable', 'string', 'max:100'],
            'category_en' => ['nullable', 'string', 'max:100'],
            'image' => ['required', 'image', 'max:4096'],
            'sort_order' => ['nullable', 'integer'],
        ]);

        $preset = $validated['category_preset'] ?? '';
        if ($preset !== '' && isset(self::GALLERY_CATEGORIES[$preset])) {
            $category = self::GALLERY_CATEGORIES[$preset];
        } else {
            $category = [
                'mr' => $validated['category_mr'] ?? '',
                'en' => $validated['category_en'] ?? '',
            ];
        }

        GalleryItem::create([
            'title' => ['mr' => $validated['title_mr'], 'en' => $validated['title_en'] ?? ''],
            'category' => $category,
            'image_path' => $request->file('image')->store('gallery', 'public'),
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
            'title_mr' => ['required', 'string', 'max:255'],
            'title_en' => ['nullable', 'string', 'max:255'],
            'description_mr' => ['required', 'string'],
            'description_en' => ['nullable', 'string'],
            'features_mr' => ['nullable', 'string'],
            'features_en' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer'],
        ]);

        $parseLines = fn (?string $text) => collect(preg_split("/\r\n|\n|\r/", $text ?? ''))
            ->map(fn ($line) => trim($line))
            ->filter()
            ->values()
            ->all();

        Program::create([
            'icon' => $validated['icon'],
            'title' => ['mr' => $validated['title_mr'], 'en' => $validated['title_en'] ?? ''],
            'description' => ['mr' => $validated['description_mr'], 'en' => $validated['description_en'] ?? ''],
            'features' => ['mr' => $parseLines($validated['features_mr'] ?? ''), 'en' => $parseLines($validated['features_en'] ?? '')],
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('success', 'Program added.');
    }

    public function programsUpdate(Request $request, Program $program): RedirectResponse
    {
        $validated = $request->validate([
            'icon' => ['required', 'string', 'max:20'],
            'title_mr' => ['required', 'string', 'max:255'],
            'title_en' => ['nullable', 'string', 'max:255'],
            'description_mr' => ['required', 'string'],
            'description_en' => ['nullable', 'string'],
            'features_mr' => ['nullable', 'string'],
            'features_en' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer'],
        ]);

        $parseLines = fn (?string $text) => collect(preg_split("/\r\n|\n|\r/", $text ?? ''))
            ->map(fn ($line) => trim($line))
            ->filter()
            ->values()
            ->all();

        $program->update([
            'icon' => $validated['icon'],
            'title' => ['mr' => $validated['title_mr'], 'en' => $validated['title_en'] ?? ''],
            'description' => ['mr' => $validated['description_mr'], 'en' => $validated['description_en'] ?? ''],
            'features' => ['mr' => $parseLines($validated['features_mr'] ?? ''), 'en' => $parseLines($validated['features_en'] ?? '')],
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
            'badge_mr' => ['required', 'string', 'max:100'],
            'badge_en' => ['nullable', 'string', 'max:100'],
            'date_label_mr' => ['nullable', 'string', 'max:120'],
            'date_label_en' => ['nullable', 'string', 'max:120'],
            'title_mr' => ['required', 'string', 'max:255'],
            'title_en' => ['nullable', 'string', 'max:255'],
            'content_mr' => ['required', 'string'],
            'content_en' => ['nullable', 'string'],
            'image' => ['required', 'image', 'max:4096'],
            'stat1_val' => ['nullable', 'string', 'max:40'],
            'stat1_lbl' => ['nullable', 'string', 'max:80'],
            'stat2_val' => ['nullable', 'string', 'max:40'],
            'stat2_lbl' => ['nullable', 'string', 'max:80'],
            'stat3_val' => ['nullable', 'string', 'max:40'],
            'stat3_lbl' => ['nullable', 'string', 'max:80'],
        ]);

        $statsList = collect([1, 2, 3])->map(fn ($i) => [
            'value' => $validated["stat{$i}_val"] ?? '',
            'label' => $validated["stat{$i}_lbl"] ?? '',
        ])->filter(fn ($s) => $s['value'] !== '' || $s['label'] !== '')->values()->all();

        if ($request->boolean('is_featured')) {
            Campaign::query()->update(['is_featured' => false]);
        }

        Campaign::create([
            'badge' => ['mr' => $validated['badge_mr'], 'en' => $validated['badge_en'] ?? ''],
            'date_label' => ['mr' => $validated['date_label_mr'] ?? '', 'en' => $validated['date_label_en'] ?? ''],
            'title' => ['mr' => $validated['title_mr'], 'en' => $validated['title_en'] ?? ''],
            'content' => ['mr' => $validated['content_mr'], 'en' => $validated['content_en'] ?? ''],
            'image_path' => $request->file('image')->store('campaigns', 'public'),
            'stats' => ['mr' => $statsList, 'en' => $statsList],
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
            'name_mr' => ['required', 'string', 'max:255'],
            'name_en' => ['nullable', 'string', 'max:255'],
            'role_mr' => ['nullable', 'string', 'max:255'],
            'role_en' => ['nullable', 'string', 'max:255'],
            'note_mr' => ['nullable', 'string', 'max:255'],
            'note_en' => ['nullable', 'string', 'max:255'],
            'initials' => ['nullable', 'string', 'max:5'],
            'type' => ['required', 'in:governing_body,pillar'],
            'sort_order' => ['nullable', 'integer'],
            'photo' => ['nullable', 'image', 'max:4096'],
        ]);

        $photoPath = $request->hasFile('photo')
            ? $request->file('photo')->store('trustees', 'public')
            : null;

        Trustee::create([
            'name' => ['mr' => $validated['name_mr'], 'en' => $validated['name_en'] ?? ''],
            'role' => ['mr' => $validated['role_mr'] ?? '', 'en' => $validated['role_en'] ?? ''],
            'note' => ['mr' => $validated['note_mr'] ?? '', 'en' => $validated['note_en'] ?? ''],
            'initials' => $validated['initials'] ?? null,
            'photo_path' => $photoPath,
            'type' => $validated['type'],
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => true,
        ]);

        return back()->with('success', 'Trustee / Pillar added.');
    }

    public function trusteesUpdate(Request $request, Trustee $trustee): RedirectResponse
    {
        $validated = $request->validate([
            'name_mr' => ['required', 'string', 'max:255'],
            'name_en' => ['nullable', 'string', 'max:255'],
            'role_mr' => ['nullable', 'string', 'max:255'],
            'role_en' => ['nullable', 'string', 'max:255'],
            'note_mr' => ['nullable', 'string', 'max:255'],
            'note_en' => ['nullable', 'string', 'max:255'],
            'initials' => ['nullable', 'string', 'max:5'],
            'type' => ['required', 'in:governing_body,pillar'],
            'sort_order' => ['nullable', 'integer'],
            'photo' => ['nullable', 'image', 'max:4096'],
        ]);

        $photoPath = $trustee->photo_path;

        if ($request->boolean('remove_photo') && $photoPath) {
            if (!str_starts_with($photoPath, 'assets/')) {
                Storage::disk('public')->delete($photoPath);
            }
            $photoPath = null;
        }

        if ($request->hasFile('photo')) {
            if ($photoPath && !str_starts_with($photoPath, 'assets/')) {
                Storage::disk('public')->delete($photoPath);
            }
            $photoPath = $request->file('photo')->store('trustees', 'public');
        }

        $trustee->update([
            'name' => ['mr' => $validated['name_mr'], 'en' => $validated['name_en'] ?? ''],
            'role' => ['mr' => $validated['role_mr'] ?? '', 'en' => $validated['role_en'] ?? ''],
            'note' => ['mr' => $validated['note_mr'] ?? '', 'en' => $validated['note_en'] ?? ''],
            'initials' => $validated['initials'] ?? null,
            'photo_path' => $photoPath,
            'type' => $validated['type'],
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('success', 'Member updated.');
    }

    public function trusteesDestroy(Trustee $trustee): RedirectResponse
    {
        if ($trustee->photo_path && !str_starts_with($trustee->photo_path, 'assets/')) {
            Storage::disk('public')->delete($trustee->photo_path);
        }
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
            'title_mr' => ['required', 'string', 'max:120'],
            'title_en' => ['nullable', 'string', 'max:120'],
            'subtitle_mr' => ['nullable', 'string', 'max:120'],
            'subtitle_en' => ['nullable', 'string', 'max:120'],
            'tag_mr' => ['required', 'string', 'max:120'],
            'tag_en' => ['nullable', 'string', 'max:120'],
            'description_mr' => ['required', 'string', 'max:255'],
            'description_en' => ['nullable', 'string', 'max:255'],
            'image' => ['required', 'image', 'max:4096'],
            'sort_order' => ['nullable', 'integer'],
        ]);

        AboutSlide::create([
            'title' => ['mr' => $validated['title_mr'], 'en' => $validated['title_en'] ?? ''],
            'subtitle' => ['mr' => $validated['subtitle_mr'] ?? '', 'en' => $validated['subtitle_en'] ?? ''],
            'tag' => ['mr' => $validated['tag_mr'], 'en' => $validated['tag_en'] ?? ''],
            'description' => ['mr' => $validated['description_mr'], 'en' => $validated['description_en'] ?? ''],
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
