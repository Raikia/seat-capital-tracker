<?php

namespace Raikia\SeatCapitalTracker\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Raikia\SeatCapitalTracker\Models\DoctrineFit;
use Raikia\SeatCapitalTracker\Models\TrackedEntity;
use Raikia\SeatCapitalTracker\Services\DoctrineFitParser;
use Raikia\SeatCapitalTracker\Services\SavedCharacterFittingDoctrineSource;
use Seat\Eveapi\Models\Alliances\Alliance;
use Seat\Eveapi\Models\Corporation\CorporationInfo;
use Seat\Eveapi\Models\Universe\UniverseName;
use Seat\Web\Http\Controllers\Controller;

class CapitalTrackerSettingsController extends Controller
{
    public function index()
    {
        $canSeeSupercaps = auth()->user()->can('seat-capital-tracker.see_supercaps');
        $entities = TrackedEntity::query()
            ->orderBy('entity_type')
            ->orderBy('name')
            ->get();
        $doctrineFits = DoctrineFit::query()
            ->when(!$canSeeSupercaps, fn ($query) => $query->where('ship_class', '!=', 'supercapital'))
            ->orderBy('ship_type_name')
            ->orderBy('name')
            ->get();

        return view('seat-capital-tracker::settings', compact('entities', 'doctrineFits', 'canSeeSupercaps'));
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

    public function storeDoctrineFit(Request $request, DoctrineFitParser $parser)
    {
        $data = $request->validate([
            'name' => 'nullable|string|max:255',
            'eft_text' => 'required|string',
        ]);
        $parsed = $this->parseDoctrineFit($parser, $data['eft_text'], $data['name'] ?? null);
        $this->authorizeDoctrineVisibility($parsed);

        DoctrineFit::create([
            'name' => $parsed['name'],
            'ship_type_id' => $parsed['ship_type_id'],
            'ship_type_name' => $parsed['ship_type_name'],
            'ship_group_id' => $parsed['ship_group_id'],
            'ship_class' => $parsed['ship_class'],
            'eft_text' => $data['eft_text'],
            'parsed_fit' => $parsed,
        ]);

        return redirect()->route('capital-tracker.settings')->with('success', 'Doctrine fit saved successfully.');
    }

    public function updateDoctrineFit(Request $request, DoctrineFit $doctrineFit, DoctrineFitParser $parser)
    {
        $this->authorizeDoctrineVisibility($doctrineFit);
        $data = $request->validate([
            'name' => 'nullable|string|max:255',
            'eft_text' => 'required|string',
        ]);
        $parsed = $this->parseDoctrineFit($parser, $data['eft_text'], $data['name'] ?? null);
        $this->authorizeDoctrineVisibility($parsed);

        $doctrineFit->update([
            'name' => $parsed['name'],
            'ship_type_id' => $parsed['ship_type_id'],
            'ship_type_name' => $parsed['ship_type_name'],
            'ship_group_id' => $parsed['ship_group_id'],
            'ship_class' => $parsed['ship_class'],
            'eft_text' => $data['eft_text'],
            'parsed_fit' => $parsed,
        ]);

        return redirect()->route('capital-tracker.settings')->with('success', 'Doctrine fit updated successfully.');
    }

    public function destroyDoctrineFit(DoctrineFit $doctrineFit)
    {
        $this->authorizeDoctrineVisibility($doctrineFit);
        $doctrineFit->delete();

        return redirect()->route('capital-tracker.settings')->with('success', 'Doctrine fit deleted successfully.');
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

    public function searchSavedFittings(Request $request, SavedCharacterFittingDoctrineSource $source)
    {
        $query = trim((string) $request->input('q', ''));

        return response()->json(['results' => $source->search($query)]);
    }

    public function showSavedFitting(int $fittingId, SavedCharacterFittingDoctrineSource $source)
    {
        $payload = $source->payload($fittingId);

        if (!$payload) {
            abort(404);
        }

        return response()->json($payload);
    }

    private function escapeLike(string $value): string
    {
        return str_replace(['\\', '%', '_'], ['\\\\', '\%', '\_'], $value);
    }

    private function parseDoctrineFit(DoctrineFitParser $parser, string $eftText, ?string $name): array
    {
        try {
            return $parser->parse($eftText, $name);
        } catch (\InvalidArgumentException $e) {
            throw ValidationException::withMessages(['eft_text' => $e->getMessage()]);
        }
    }

    private function authorizeDoctrineVisibility($doctrine): void
    {
        $shipClass = is_array($doctrine) ? ($doctrine['ship_class'] ?? null) : $doctrine->ship_class;

        if ($shipClass === 'supercapital' && !auth()->user()->can('seat-capital-tracker.see_supercaps')) {
            abort(403);
        }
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
