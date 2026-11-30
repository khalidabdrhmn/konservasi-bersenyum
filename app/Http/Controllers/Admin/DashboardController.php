<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Program;
use App\Models\Gallery;
use App\Models\Post;
use App\Models\Member;
use App\Models\ManagementPeriod;
use App\Models\Position;
use App\Models\ContactMessage;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    // Menampilkan halaman dashboard
    public function index()
    {
        return view('admin.dashboard');
    }

    // Mengambil statistik dashboard menggunakan AJAX
    public function statistics(Request $request)
    {
        // Statistik program
        $totalPrograms = Program::count();

        $publishedPrograms = Program::query()
            ->where(function ($query) {
                $query->where('publication_status', 'published')
                    ->orWhere(function ($legacy) {
                        $legacy->whereNull('publication_status')
                            ->where('status', 'published');
                    });
            })
            ->count();

        $draftPrograms = Program::query()
            ->where(function ($query) {
                $query->where('publication_status', 'draft')
                    ->orWhere(function ($legacy) {
                        $legacy->whereNull('publication_status')
                            ->where('status', 'draft');
                    });
            })
            ->count();


        // Statistik galeri
        $totalGalleries = Gallery::count();

        $publishedGalleries = Gallery::query()
            ->where(function ($query) {
                $query->where('publication_status', 'published')
                    ->orWhere(function ($legacy) {
                        $legacy->whereNull('publication_status')
                            ->where('status', 'published');
                    });
            })
            ->count();

        $draftGalleries = Gallery::query()
            ->where(function ($query) {
                $query->where('publication_status', 'draft')
                    ->orWhere(function ($legacy) {
                        $legacy->whereNull('publication_status')
                            ->where('status', 'draft');
                    });
            })
            ->count();

        $totalPosts = Post::count();
        $totalMembers = Member::count();
        $totalPeriods = ManagementPeriod::count();
        $totalPositions = Position::count();
        $newMessages = ContactMessage::where('status', 'new')->count();


        // Program terbaru
        $latestPrograms = Program::latest()
            ->take(5)
            ->get([
                'id',
                'title',
                'category',
                'status',
                'created_at'
            ]);


        // Galeri terbaru
        $latestGalleries = Gallery::latest()
            ->take(5)
            ->get([
                'id',
                'title',
                'status',
                'event_date',
                'created_at'
            ]);


        return response()->json([

            'success' => true,

            'statistics' => [
                'total_programs' => $totalPrograms,
                'published_programs' => $publishedPrograms,
                'draft_programs' => $draftPrograms,

                'total_galleries' => $totalGalleries,
                'published_galleries' => $publishedGalleries,
                'draft_galleries' => $draftGalleries,
                'total_posts' => $totalPosts,
                'total_members' => $totalMembers,
                'total_periods' => $totalPeriods,
                'total_positions' => $totalPositions,
                'new_messages' => $newMessages,
            ],

            'latest_programs' => $latestPrograms,

            'latest_galleries' => $latestGalleries,

        ]);
    }
}