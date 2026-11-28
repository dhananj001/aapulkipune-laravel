<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AboutSlide;
use App\Models\Campaign;
use App\Models\GalleryItem;
use App\Models\Inquiry;
use App\Models\Program;
use App\Models\Trustee;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'counts' => [
                'slides' => AboutSlide::count(),
                'programs' => Program::count(),
                'campaigns' => Campaign::count(),
                'trustees' => Trustee::count(),
                'gallery' => GalleryItem::count(),
                'unread_inquiries' => Inquiry::where('is_read', false)->count(),
            ],
            'recentInquiries' => Inquiry::latest()->take(5)->get(),
        ]);
    }
}

