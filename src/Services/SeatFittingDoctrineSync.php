<?php

namespace Raikia\SeatCapitalTracker\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Raikia\SeatCapitalTracker\Models\DoctrineFit;
use Raikia\SeatCapitalTracker\Models\LinkedDoctrine;
use Seat\Eveapi\Models\Sde\InvType;

class SeatFittingDoctrineSync
{
    public const SOURCE_TYPE = 'seat_fitting';

    private EveAssetFlagMapper $flagMapper;

    public function __construct(EveAssetFlagMapper $flagMapper)
    {
        $this->flagMapper = $flagMapper;
    }

    public function available(): bool
    {
        return Schema::hasTable('crypta_tech_seat_fitting_doctrine')
            && Schema::hasTable('crypta_tech_seat_doctrine_fitting')
            && Schema::hasTable('crypta_tech_seat_fittings')
            && Schema::hasTable('crypta_tech_seat_fitting_items');
    }

    public function doctrines(string $query = ''): array
    {
        if (!$this->available()) {
            return [];
        }

        $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\%', '\_'], trim($query));

        return DB::table('crypta_tech_seat_fitting_doctrine')
            ->when($escaped !== '', fn ($builder) => $builder->where('name', 'like', '%' . $escaped . '%'))
            ->orderBy('name')
            ->limit(50)
            ->get(['id', 'name'])
            ->map(fn ($doctrine) => [
                'id' => (int) $doctrine->id,
                'text' => $doctrine->name,
                'name' => $doctrine->name,
            ])
            ->values()
            ->all();
    }

    public function linkDoctrine(int $sourceDoctrineId): ?LinkedDoctrine
    {
        if (!$this->available()) {
            return null;
        }

        $doctrine = DB::table('crypta_tech_seat_fitting_doctrine')->where('id', $sourceDoctrineId)->first(['id', 'name']);

        if (!$doctrine) {
            return null;
        }

        $linked = LinkedDoctrine::query()->updateOrCreate([
            'source_type' => self::SOURCE_TYPE,
            'source_doctrine_id' => (int) $doctrine->id,
        ], [
            'source_doctrine_name' => $doctrine->name,
        ]);

        $this->syncDoctrine((int) $doctrine->id);

        return $linked->refresh();
    }

    public function unlinkDoctrine(LinkedDoctrine $linkedDoctrine): void
    {
        DoctrineFit::query()
            ->where('source_type', $linkedDoctrine->source_type)
            ->where('source_doctrine_id', $linkedDoctrine->source_doctrine_id)
            ->delete();

        $linkedDoctrine->delete();
    }

    public function syncLinkedDoctrines(int $freshForSeconds = 0): void
    {
        if (!$this->available()) {
            return;
        }

        LinkedDoctrine::query()
            ->where('source_type', self::SOURCE_TYPE)
            ->when($freshForSeconds > 0, function ($query) use ($freshForSeconds) {
                $query->where(function ($freshnessQuery) use ($freshForSeconds) {
                    $freshnessQuery
                        ->whereNull('last_synced_at')
                        ->orWhere('last_synced_at', '<', now()->subSeconds($freshForSeconds));
                });
            })
            ->get()
            ->each(fn (LinkedDoctrine $linkedDoctrine) => $this->syncDoctrine((int) $linkedDoctrine->source_doctrine_id));
    }

    public function syncDoctrine(int $sourceDoctrineId): void
    {
        if (!$this->available()) {
            return;
        }

        $linked = LinkedDoctrine::query()
            ->where('source_type', self::SOURCE_TYPE)
            ->where('source_doctrine_id', $sourceDoctrineId)
            ->first();

        if (!$linked) {
            return;
        }

        $sourceDoctrine = DB::table('crypta_tech_seat_fitting_doctrine')->where('id', $sourceDoctrineId)->first(['id', 'name']);

        if (!$sourceDoctrine) {
            $this->unlinkDoctrine($linked);
            return;
        }

        $fittings = DB::table('crypta_tech_seat_fittings')
            ->join('crypta_tech_seat_doctrine_fitting', 'crypta_tech_seat_fittings.fitting_id', '=', 'crypta_tech_seat_doctrine_fitting.fitting_id')
            ->where('crypta_tech_seat_doctrine_fitting.doctrine_id', $sourceDoctrineId)
            ->orderBy('crypta_tech_seat_fittings.name')
            ->get([
                'crypta_tech_seat_fittings.fitting_id',
                'crypta_tech_seat_fittings.name',
                'crypta_tech_seat_fittings.ship_type_id',
            ]);

        $syncedFittingIds = [];

        foreach ($fittings as $fitting) {
            $payload = $this->payloadForFitting($sourceDoctrine->name, $fitting);

            if (!$payload) {
                continue;
            }

            $syncedFittingIds[] = (int) $fitting->fitting_id;

            DoctrineFit::query()->updateOrCreate([
                'source_type' => self::SOURCE_TYPE,
                'source_doctrine_id' => $sourceDoctrineId,
                'source_fitting_id' => (int) $fitting->fitting_id,
            ], $payload);
        }

        $staleFits = DoctrineFit::query()
            ->where('source_type', self::SOURCE_TYPE)
            ->where('source_doctrine_id', $sourceDoctrineId);

        if (count($syncedFittingIds) > 0) {
            $staleFits->whereNotIn('source_fitting_id', $syncedFittingIds);
        }

        $staleFits->delete();

        $linked->update([
            'source_doctrine_name' => $sourceDoctrine->name,
            'last_synced_at' => now(),
        ]);
    }

    public function syncDoctrinesForFitting(int $sourceFittingId): void
    {
        if (!$this->available()) {
            return;
        }

        LinkedDoctrine::query()
            ->where('source_type', self::SOURCE_TYPE)
            ->whereIn('source_doctrine_id', function ($query) use ($sourceFittingId) {
                $query->select('doctrine_id')
                    ->from('crypta_tech_seat_doctrine_fitting')
                    ->where('fitting_id', $sourceFittingId);
            })
            ->get()
            ->each(fn (LinkedDoctrine $linkedDoctrine) => $this->syncDoctrine((int) $linkedDoctrine->source_doctrine_id));
    }

    private function payloadForFitting(string $sourceDoctrineName, object $fitting): ?array
    {
        $shipType = InvType::query()->with('group')->find((int) $fitting->ship_type_id);

        if (!$shipType || !array_key_exists((int) $shipType->groupID, CapitalShipCatalog::SHIP_GROUPS)) {
            return null;
        }

        $sourceItems = DB::table('crypta_tech_seat_fitting_items')
            ->where('fitting_id', (int) $fitting->fitting_id)
            ->orderBy('flag')
            ->orderBy('fitting_item_id')
            ->get(['type_id', 'flag', 'quantity']);

        $types = InvType::query()
            ->with('group')
            ->whereIn('typeID', $sourceItems->pluck('type_id')->unique()->values()->all() ?: [0])
            ->get()
            ->keyBy('typeID');

        $items = $sourceItems
            ->map(function ($item) use ($types) {
                $type = $types->get((int) $item->type_id);

                if (!$type) {
                    return null;
                }

                return [
                    'type_id' => (int) $type->typeID,
                    'type_name' => $type->typeName,
                    'quantity' => max(1, (int) $item->quantity),
                    'slot_group' => $this->flagMapper->slotGroup((int) $item->flag),
                ];
            })
            ->filter()
            ->values()
            ->all();

        $parsed = [
            'name' => $fitting->name,
            'ship_type_id' => (int) $shipType->typeID,
            'ship_type_name' => $shipType->typeName,
            'ship_group_id' => (int) $shipType->groupID,
            'ship_class' => CapitalShipCatalog::SHIP_GROUPS[(int) $shipType->groupID] ?? 'capital',
            'items' => $items,
            'validation' => [
                'skipped' => [],
                'skipped_lines' => 0,
                'valid_items' => count($items),
            ],
        ];

        return [
            'name' => $fitting->name,
            'ship_type_id' => (int) $shipType->typeID,
            'ship_type_name' => $shipType->typeName,
            'ship_group_id' => (int) $shipType->groupID,
            'ship_class' => $parsed['ship_class'],
            'eft_text' => $this->eftText($shipType->typeName, $fitting->name, $items),
            'parsed_fit' => $parsed,
            'source_doctrine_name' => $sourceDoctrineName,
            'source_synced_at' => now(),
        ];
    }

    private function eftText(string $shipName, string $fitName, array $items): string
    {
        $groups = collect($items)->groupBy('slot_group');
        $order = ['Low Slots', 'Medium Slots', 'High Slots', 'Rigs', 'Subsystem Slots', 'Drone Bay', 'Cargo', 'Fighter Bay', 'Fighter Tubes'];
        $sections = [];

        foreach ($order as $slotGroup) {
            $section = $groups->get($slotGroup, collect())
                ->map(fn (array $item) => $item['quantity'] > 1
                    ? $item['type_name'] . ' x' . $item['quantity']
                    : $item['type_name'])
                ->values()
                ->all();

            if (count($section) > 0) {
                $sections[] = implode(PHP_EOL, $section);
            }
        }

        return '[' . $shipName . ', ' . $fitName . ']' . PHP_EOL . implode(PHP_EOL . PHP_EOL, $sections);
    }
}
