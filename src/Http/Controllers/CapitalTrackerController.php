<?php

namespace Raikia\SeatCapitalTracker\Http\Controllers;

use Illuminate\Http\Request;
use Raikia\SeatCapitalTracker\Jobs\RefreshCapitalTrackerSnapshot;
use Raikia\SeatCapitalTracker\Services\CapitalPilotDashboard;
use Raikia\SeatCapitalTracker\Services\CapitalShipCatalog;
use Raikia\SeatCapitalTracker\Services\CapitalTrackerSnapshotRepository;
use Raikia\SeatCapitalTracker\Services\DoctrineFitMatcher;
use Seat\Web\Http\Controllers\Controller;

class CapitalTrackerController extends Controller
{
    public function index(Request $request, CapitalTrackerSnapshotRepository $snapshots, CapitalShipCatalog $catalog)
    {
        $canSeeSupercaps = auth()->user()->can('seat-capital-tracker.see_supercaps');
        $data = $snapshots->dashboardData($canSeeSupercaps);
        $pilots = $data['pilots'];
        $hulls = $data['hulls'];
        $summary = $data['summary'];
        $freshness = $data['freshness'];
        $shipGroups = $data['shipGroups'];
        $snapshotStatus = $data['snapshotStatus'];
        $fleetCategories = $catalog->hullCategories($canSeeSupercaps);
        $class = $request->get('class');
        $ownership = $request->get('ownership');

        return view('seat-capital-tracker::index', compact('pilots', 'hulls', 'summary', 'freshness', 'shipGroups', 'fleetCategories', 'class', 'ownership', 'canSeeSupercaps', 'snapshotStatus'));
    }

    public function fleetHelper(Request $request, CapitalTrackerSnapshotRepository $snapshots)
    {
        $data = $request->validate([
            'characters' => 'required|array',
            'characters.*' => 'nullable|string|max:255',
            'fleet_composition' => 'nullable|array',
            'fleet_composition.*.name' => 'nullable|string|max:255',
            'fleet_composition.*.location' => 'nullable|string|max:255',
            'fleet_composition.*.ship_type' => 'nullable|string|max:255',
            'fleet_composition.*.ship_class' => 'nullable|string|max:255',
        ]);
        $canSeeSupercaps = auth()->user()->can('seat-capital-tracker.see_supercaps');

        return response()->json($snapshots->compactFleetHelperResult(
            $snapshots->fleetHelper($data['characters'], $canSeeSupercaps, $data['fleet_composition'] ?? [])
        ));
    }

    public function showFit(Request $request, CapitalPilotDashboard $dashboard)
    {
        $data = $request->validate([
            'lookup' => 'required|array',
            'lookup.character_id' => 'required|integer',
            'lookup.item_id' => 'nullable|integer',
            'lookup.source' => 'nullable|string|max:50',
            'lookup.type_id' => 'nullable|integer',
        ]);
        $hull = $dashboard->hullByIdentity($data['lookup'], auth()->user()->can('seat-capital-tracker.see_supercaps'));

        abort_if(!$hull, 404);

        return response()->json([
            'fit' => $this->fitPayload($hull),
        ]);
    }

    public function compareFit(Request $request, CapitalPilotDashboard $dashboard, DoctrineFitMatcher $matcher)
    {
        $data = $request->validate([
            'ship_type_name' => 'nullable|string|max:255',
            'ship_name' => 'nullable|string|max:255',
            'lookup' => 'nullable|array',
            'lookup.character_id' => 'required_with:lookup|integer',
            'lookup.item_id' => 'nullable|integer',
            'lookup.source' => 'nullable|string|max:50',
            'lookup.type_id' => 'nullable|integer',
            'current_fit' => 'nullable|array',
            'current_fit.ship_type_id' => 'required_without:lookup|integer',
            'current_fit.ship_type_name' => 'nullable|string|max:255',
            'current_fit.fitting_name' => 'nullable|string|max:255',
            'current_fit.items' => 'nullable|array',
        ]);
        $hull = isset($data['lookup'])
            ? $dashboard->hullByIdentity($data['lookup'], auth()->user()->can('seat-capital-tracker.see_supercaps'))
            : null;
        $fit = $hull ? $this->fitPayload($hull) : ($data['current_fit'] ?? []);

        abort_if(empty($fit['ship_type_id']), 404);

        $hull = [
            'type_id' => (int) $fit['ship_type_id'],
            'type_name' => $fit['ship_type_name'] ?? $data['ship_type_name'] ?? 'Ship',
            'name' => $data['ship_name'] ?? $fit['fitting_name'] ?? ($fit['ship_type_name'] ?? 'Ship'),
            'fit_items' => $fit['items'] ?? [],
        ];
        $match = $matcher->bestMatch($hull, auth()->user()->can('seat-capital-tracker.see_supercaps'));

        return response()->json([
            'compare' => [
                'ship_type_name' => $hull['type_name'],
                'ship_name' => $hull['name'],
                'doctrine_name' => $match['doctrine_name'] ?? $match['name'] ?? 'Doctrine',
                'percent' => $match['percent'] ?? 0,
                'doctrine_fit' => $match['doctrine_fit'] ?? null,
                'doctrine_options' => $match['doctrine_options'] ?? [],
                'current_fit' => $fit,
                'diff' => $match['diff'] ?? [],
            ],
        ]);
    }

    private function fitPayload(array $hull): array
    {
        return [
            'ship_type_id' => $hull['type_id'],
            'ship_type_name' => $hull['type_name'],
            'fitting_name' => $hull['name'] ?: $hull['type_name'],
            'items' => $hull['fit_items'] ?? [],
        ];
    }

    public function refresh(Request $request)
    {
        RefreshCapitalTrackerSnapshot::dispatch();

        return redirect()
            ->route('capital-tracker.index')
            ->with('success', 'Capital Tracker dashboard refresh queued.');
    }
}
