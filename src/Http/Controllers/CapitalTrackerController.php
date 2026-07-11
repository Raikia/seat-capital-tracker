<?php

namespace Raikia\SeatCapitalTracker\Http\Controllers;

use Illuminate\Http\Request;
use Raikia\SeatCapitalTracker\Services\CapitalPilotDashboard;
use Raikia\SeatCapitalTracker\Services\CapitalShipCatalog;
use Raikia\SeatCapitalTracker\Services\SeatFittingDoctrineSync;
use Seat\Web\Http\Controllers\Controller;

class CapitalTrackerController extends Controller
{
    public function index(Request $request, CapitalPilotDashboard $dashboard, CapitalShipCatalog $catalog, SeatFittingDoctrineSync $seatFitting)
    {
        $seatFitting->syncLinkedDoctrines(60);

        $canSeeSupercaps = auth()->user()->can('seat-capital-tracker.see_supercaps');
        $pilots = $dashboard->pilots($request, $canSeeSupercaps);
        $hulls = $dashboard->hulls($request, $canSeeSupercaps);
        $summary = $dashboard->summary($canSeeSupercaps);
        $freshness = $dashboard->freshness();
        $shipGroups = $catalog->groupColumns($canSeeSupercaps);
        $class = $request->get('class');
        $ownership = $request->get('ownership');

        return view('seat-capital-tracker::index', compact('pilots', 'hulls', 'summary', 'freshness', 'shipGroups', 'class', 'ownership', 'canSeeSupercaps'));
    }

    public function fleetHelper(Request $request, CapitalPilotDashboard $dashboard)
    {
        $data = $request->validate([
            'characters' => 'required|array',
            'characters.*' => 'nullable|string|max:255',
        ]);

        return response()->json($dashboard->fleetHelper(
            $data['characters'],
            auth()->user()->can('seat-capital-tracker.see_supercaps')
        ));
    }
}
