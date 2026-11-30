<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\ManagementPeriod;
use App\Models\Division;
use Illuminate\Http\Request;

class KepengurusanController extends Controller
{
    public function index(Request $request)
    {
        $activePeriod = ManagementPeriod::query()
            ->where(function ($query) {
                $query->where('status', 'active')
                    ->orWhere(function ($legacy) {
                        $legacy->whereNull('status')
                            ->where('is_active', true);
                    });
            })
            ->first();

        $selectedPeriod = $request->filled('period')
            ? ManagementPeriod::find($request->query('period'))
            : $activePeriod;

        $members = Member::with(['period', 'division'])
            ->where('management_period_id', $selectedPeriod?->id)
            ->where('is_public', true)
            ->orderBy('position')
            ->orderBy('name')
            ->get();

        $periods = ManagementPeriod::orderByDesc('start_date')->get();

        return view('frontend.kepengurusan', compact(
            'activePeriod',
            'selectedPeriod',
            'members',
            'periods'
        ));
    }
}