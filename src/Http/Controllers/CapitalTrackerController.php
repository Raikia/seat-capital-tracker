<?php

namespace Raikia\SeatCapitalTracker\Http\Controllers;

use Illuminate\Http\Request;
use Raikia\SeatCapitalTracker\Services\CapitalPilotDashboard;
use Raikia\SeatCapitalTracker\Services\CapitalShipCatalog;
use Seat\Web\Http\Controllers\Controller;

class CapitalTrackerController extends Controller
{
    public function index(Request $request, CapitalPilotDashboard $dashboard, CapitalShipCatalog $catalog)
    {
        $canSeeSupercaps = auth()->user()->can('seat-capital-tracker.see_supercaps');
        $pilots = $dashboard->pilots($request, $canSeeSupercaps);
        $hulls = $dashboard->hulls($request, $canSeeSupercaps);
        $summary = $dashboard->summary($canSeeSupercaps);
        $freshness = $dashboard->freshness();
        $shipGroups = $catalog->groupColumns($canSeeSupercaps);
        $search = $request->get('search');
        $class = $request->get('class');
        $ownership = $request->get('ownership');

        return view('seat-capital-tracker::index', compact('pilots', 'hulls', 'summary', 'freshness', 'shipGroups', 'search', 'class', 'ownership', 'canSeeSupercaps'));
    }
}
