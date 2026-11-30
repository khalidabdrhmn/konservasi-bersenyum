<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Program;

class ProgramController extends Controller
{
    public function index()
    {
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
            ->paginate(9);

        return view('frontend.programs', compact('programs'));
    }

    public function show(Program $program)
    {
        $isPublished = $program->publication_status === 'published'
            || ($program->publication_status === null && $program->status === 'published');

        abort_unless($isPublished, 404);

        $program->load('programCategory');

        $relatedPrograms = Program::query()
            ->where(function ($query) {
                $query->where('publication_status', 'published')
                    ->orWhere(function ($legacy) {
                        $legacy->whereNull('publication_status')
                            ->where('status', 'published');
                    });
            })
            ->where('id', '!=', $program->id)
            ->where('category', $program->category)
            ->orderBy('sort_order')
            ->take(3)
            ->get();

        return view('frontend.programs-detail', compact(
            'program',
            'relatedPrograms'
        ));
    }
}
