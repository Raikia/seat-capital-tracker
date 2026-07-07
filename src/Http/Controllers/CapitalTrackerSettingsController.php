<?php

namespace Raikia\SeatCapitalTracker\Http\Controllers;

use Illuminate\Http\Request;
use Raikia\SeatCapitalTracker\Models\TrackedEntity;
use Seat\Eveapi\Models\Alliances\Alliance;
use Seat\Eveapi\Models\Corporation\CorporationInfo;
use Seat\Eveapi\Models\Universe\UniverseName;
use Seat\Web\Http\Controllers\Controller;

class CapitalTrackerSettingsController extends Controller
{
    public function index()
    {
        $entities = TrackedEntity::query()
            ->orderBy('entity_type')
            ->orderBy('name')
            ->get();

        return view('seat-capital-tracker::settings', compact('entities'));
    }

    public function storeEntity(Request $request)
    {
        $data = $request->validate([
            'entity_id' => 'required|integer|min:1',
            'entity_type' => 'required|in:corporation,alliance',
            'name' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        $name = $data['name'] ?: optional(UniverseName::find((int) $data['entity_id']))->name;

        TrackedEntity::updateOrCreate([
            'entity_id' => (int) $data['entity_id'],
            'entity_type' => $data['entity_type'],
        ], [
            'name' => $name,
            'notes' => $data['notes'] ?? null,
        ]);

        return redirect()->route('capital-tracker.settings')->with('success', 'Tracked entity saved successfully.');
    }

    public function destroyEntity(TrackedEntity $entity)
    {
        $entity->delete();

        return redirect()->route('capital-tracker.settings')->with('success', 'Tracked entity removed successfully.');
    }

    public function searchCorporations(Request $request)
    {
        $query = trim((string) $request->input('q', ''));

        if (strlen($query) < 2) {
            return response()->json(['results' => []]);
        }

        $escapedQuery = $this->escapeLike($query);

        $results = CorporationInfo::player()
            ->where('name', 'like', '%' . $escapedQuery . '%')
            ->orderBy('name')
            ->limit(100)
            ->get(['corporation_id', 'name', 'ticker', 'alliance_id'])
            ->sort(function ($left, $right) use ($query) {
                return $this->compareSearchLabels($left->name, $right->name, $query);
            })
            ->take(20)
            ->map(function ($corporation) {
                $suffix = $corporation->ticker ? sprintf(' [%s]', $corporation->ticker) : '';

                return [
                    'id' => $corporation->corporation_id,
                    'text' => $corporation->name . $suffix,
                    'name' => $corporation->name,
                    'type' => 'corporation',
                ];
            })
            ->values();

        return response()->json(['results' => $results]);
    }

    public function searchAlliances(Request $request)
    {
        $query = trim((string) $request->input('q', ''));

        if (strlen($query) < 2) {
            return response()->json(['results' => []]);
        }

        $escapedQuery = $this->escapeLike($query);

        $results = Alliance::query()
            ->where('name', 'like', '%' . $escapedQuery . '%')
            ->orderBy('name')
            ->limit(100)
            ->get(['alliance_id', 'name', 'ticker'])
            ->sort(function ($left, $right) use ($query) {
                return $this->compareSearchLabels($left->name, $right->name, $query);
            })
            ->take(20)
            ->map(function ($alliance) {
                $suffix = $alliance->ticker ? sprintf(' [%s]', $alliance->ticker) : '';

                return [
                    'id' => $alliance->alliance_id,
                    'text' => $alliance->name . $suffix,
                    'name' => $alliance->name,
                    'type' => 'alliance',
                ];
            })
            ->values();

        return response()->json(['results' => $results]);
    }

    private function escapeLike(string $value): string
    {
        return str_replace(['\\', '%', '_'], ['\\\\', '\%', '\_'], $value);
    }

    private function compareSearchLabels(string $left, string $right, string $query): int
    {
        $query = mb_strtolower($query);
        $left = mb_strtolower($left);
        $right = mb_strtolower($right);

        $leftStarts = str_starts_with($left, $query);
        $rightStarts = str_starts_with($right, $query);

        if ($leftStarts !== $rightStarts) {
            return $leftStarts ? -1 : 1;
        }

        return $left <=> $right;
    }
}
