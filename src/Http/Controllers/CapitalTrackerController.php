<?php

namespace Raikia\SeatCapitalTracker\Http\Controllers;

use Illuminate\Http\Request;
use Raikia\SeatCapitalTracker\Jobs\RefreshCapitalTrackerSnapshot;
use Raikia\SeatCapitalTracker\Services\CapitalPilotDashboard;
use Raikia\SeatCapitalTracker\Services\CapitalTrackerSnapshotRepository;
use Seat\Web\Http\Controllers\Controller;

class CapitalTrackerController extends Controller
{
    public function index(Request $request, CapitalTrackerSnapshotRepository $snapshots)
    {
        $canSeeSupercaps = auth()->user()->can('seat-capital-tracker.see_supercaps');
        $data = $snapshots->dashboardData($canSeeSupercaps);
        $pilots = $data['pilots'];
        $hulls = $data['hulls'];
        $summary = $data['summary'];
        $freshness = $data['freshness'];
        $shipGroups = $data['shipGroups'];
        $snapshotStatus = $data['snapshotStatus'];
        $class = $request->get('class');
        $ownership = $request->get('ownership');

        return view('seat-capital-tracker::index', compact('pilots', 'hulls', 'summary', 'freshness', 'shipGroups', 'class', 'ownership', 'canSeeSupercaps', 'snapshotStatus'));
    }

    public function fleetHelper(Request $request, CapitalPilotDashboard $dashboard, CapitalTrackerSnapshotRepository $snapshots)
    {
        $data = $request->validate([
            'characters' => 'required|array',
            'characters.*' => 'nullable|string|max:255',
        ]);
        $canSeeSupercaps = auth()->user()->can('seat-capital-tracker.see_supercaps');

        return response()->json(
            $snapshots->fleetHelper($data['characters'], $canSeeSupercaps)
                ?: $dashboard->fleetHelper($data['characters'], $canSeeSupercaps)
        );
    }

    public function refresh(Request $request)
    {
        RefreshCapitalTrackerSnapshot::dispatch();

        return redirect()
            ->route('capital-tracker.index')
            ->with('success', 'Capital Tracker dashboard refresh queued.');
    }
}
