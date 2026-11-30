<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Gallery;

class GalleryController extends Controller
{
    public function index()
    {
        $galleries = Gallery::query()
            ->with('items')
            ->where(function ($query) {
                $query->where('publication_status', 'published')
                    ->orWhere(function ($legacy) {
                        $legacy->whereNull('publication_status')
                            ->where('status', 'published');
                    });
            })
            ->orderBy('sort_order')
            ->orderByDesc('event_date')
            ->paginate(12);

        return view('frontend.galleries', compact('galleries'));
    }

    public function show(Gallery $gallery)
    {
        $isPublished = $gallery->publication_status === 'published'
            || ($gallery->publication_status === null && $gallery->status === 'published');

        abort_unless($isPublished, 404);

        $gallery->load('items');

        return view('frontend.gallery-detail', compact('gallery'));
    }
}
