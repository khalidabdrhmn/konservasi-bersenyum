<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\OrganizationProfile;
use App\Models\Program;
use App\Models\Gallery;
use App\Models\Post;
use App\Models\Member;
use App\Models\ManagementPeriod;

class HomeController extends Controller
{
    public function index()
    {
        $profile = OrganizationProfile::first();

        $programs = Program::query()
            ->with('programCategory')
            ->where(function ($query) {
                $query->where('publication_status', 'published')
                    ->orWhere(function ($legacy) {
                        $legacy->whereNull('publication_status')
                            ->where('status', 'published');
                    });
            })
            ->orderBy('sort_order')
            ->orderByDesc('created_at')
            ->take(3)
            ->get();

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
            ->orderByDesc('created_at')
            ->take(6)
            ->get();

        $activePeriod = ManagementPeriod::query()
            ->where(function ($query) {
                $query->where('status', 'active')
                    ->orWhere(function ($legacy) {
                        $legacy->whereNull('status')
                            ->where('is_active', true);
                    });
            })
            ->first();

        $members = Member::with('division')
            ->where('management_period_id', $activePeriod?->id)
            ->where('is_public', true)
            ->orderBy('position')
            ->orderBy('name')
            ->take(8)
            ->get();

        $posts = Post::query()
            ->where(function ($query) {
                $query->where('publication_status', 'published')
                    ->orWhere(function ($legacy) {
                        $legacy->whereNull('publication_status')
                            ->where('status', 'published');
                    });
            })
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->orderByDesc('published_at')
            ->take(3)
            ->get();

        $pengumuman = Post::query()
            ->where('post_type', 'pengumuman')
            ->where(function ($query) {
                $query->where('publication_status', 'published')
                    ->orWhere(function ($legacy) {
                        $legacy->whereNull('publication_status')
                            ->where('status', 'published');
                    });
            })
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->orderByDesc('published_at')
            ->take(3)
            ->get();

        $agenda = Post::query()
            ->where('post_type', 'agenda')
            ->where(function ($query) {
                $query->where('publication_status', 'published')
                    ->orWhere(function ($legacy) {
                        $legacy->whereNull('publication_status')
                            ->where('status', 'published');
                    });
            })
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->orderBy('published_at')
            ->take(3)
            ->get();

        return view('frontend.home', compact(
            'profile',
            'programs',
            'galleries',
            'activePeriod',
            'members',
            'posts',
            'pengumuman',
            'agenda'
        ));
    }
}
