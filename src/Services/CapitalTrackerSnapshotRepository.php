<?php

namespace Raikia\SeatCapitalTracker\Services;

use Illuminate\Http\Request;
use Raikia\SeatCapitalTracker\Jobs\RefreshCapitalTrackerSnapshot;
use Raikia\SeatCapitalTracker\Models\CapitalTrackerSnapshot;

class CapitalTrackerSnapshotRepository
{
    public const DASHBOARD_KEY = 'dashboard';

    public function __construct(
        private CapitalPilotDashboard $dashboard,
        private CapitalShipCatalog $catalog,
        private SeatFittingDoctrineSync $seatFitting
    ) {
    }

    public function current(): ?CapitalTrackerSnapshot
    {
        return CapitalTrackerSnapshot::query()
            ->where('key', self::DASHBOARD_KEY)
            ->first();
    }

    public function dispatchRefresh(): void
    {
        RefreshCapitalTrackerSnapshot::dispatch();
    }

    public function refresh(): CapitalTrackerSnapshot
    {
        $snapshot = CapitalTrackerSnapshot::query()->firstOrNew([
            'key' => self::DASHBOARD_KEY,
        ]);

        $snapshot->fill([
            'started_at' => now(),
            'failed_at' => null,
            'error' => null,
        ])->save();

        try {
            $this->seatFitting->syncLinkedDoctrines(0);

            $payload = [
                'generated_at' => now()->toIso8601String(),
                'with_supercaps' => $this->buildPayload(true),
                'without_supercaps' => $this->buildPayload(false),
            ];

            $snapshot->fill([
                'payload' => $this->normalizePayload($payload),
                'completed_at' => now(),
                'failed_at' => null,
                'error' => null,
            ])->save();

            return $snapshot->refresh();
        } catch (\Throwable $e) {
            $snapshot->fill([
                'failed_at' => now(),
                'error' => $e->getMessage(),
            ])->save();

            throw $e;
        }
    }

    public function dashboardData(bool $includeSupercaps): array
    {
        $snapshot = $this->current();
        $payload = $snapshot?->payload;
        $key = $includeSupercaps ? 'with_supercaps' : 'without_supercaps';

        if (!is_array($payload) || !isset($payload[$key])) {
            $this->dispatchRefresh();

            return [
                'pilots' => collect(),
                'hulls' => collect(),
                'summary' => $this->emptySummary($includeSupercaps),
                'freshness' => $this->emptyFreshness(),
                'shipGroups' => $this->catalog->groupColumns($includeSupercaps),
                'snapshotStatus' => $this->status($snapshot),
            ];
        }

        return [
            'pilots' => collect($payload[$key]['pilots'] ?? []),
            'hulls' => collect($payload[$key]['hulls'] ?? []),
            'summary' => $payload[$key]['summary'] ?? $this->emptySummary($includeSupercaps),
            'freshness' => $payload[$key]['freshness'] ?? $this->emptyFreshness(),
            'shipGroups' => $payload[$key]['ship_groups'] ?? $this->catalog->groupColumns($includeSupercaps),
            'snapshotStatus' => $this->status($snapshot),
        ];
    }

    public function fleetHelper(array $names, bool $includeSupercaps, array $composition = []): array
    {
        $snapshot = $this->current();
        $payload = $snapshot?->payload;
        $key = $includeSupercaps ? 'with_supercaps' : 'without_supercaps';

        if (!is_array($payload) || !isset($payload[$key])) {
            $this->dispatchRefresh();

            $result = $this->dashboard->fleetHelperFromHulls($names, collect(), $composition);
            $result['snapshot_ready'] = false;
            $result['snapshot_completed_at'] = null;

            return $result;
        }

        if (!array_key_exists('fleet_hulls', $payload[$key])) {
            $this->dispatchRefresh();
        }

        $result = $this->dashboard->fleetHelperFromHulls(
            $names,
            collect($payload[$key]['fleet_hulls'] ?? $payload[$key]['hulls'] ?? []),
            $composition
        );
        $result['snapshot_ready'] = array_key_exists('fleet_hulls', $payload[$key]);
        $result['snapshot_completed_at'] = $snapshot?->completed_at?->toIso8601String();

        return $result;
    }

    public function compactFleetHelperResult(array $result): array
    {
        $result['hulls'] = $this->compactHulls($result['hulls'] ?? []);

        return $result;
    }

    public function status(?CapitalTrackerSnapshot $snapshot = null): array
    {
        $snapshot ??= $this->current();
        $completedAt = $snapshot?->completed_at;
        $startedAt = $snapshot?->started_at;
        $failedAt = $snapshot?->failed_at;

        return [
            'exists' => filled($snapshot?->payload),
            'refreshing' => $snapshot?->isRefreshing() ?? false,
            'completed_at' => $completedAt?->toIso8601String(),
            'completed_display' => $completedAt ? $completedAt->diffForHumans() : 'Never',
            'completed_title' => $completedAt ? $completedAt->toDayDateTimeString() : 'No dashboard snapshot has completed yet.',
            'started_at' => $startedAt?->toIso8601String(),
            'failed_at' => $failedAt?->toIso8601String(),
            'failed_display' => $failedAt ? $failedAt->diffForHumans() : null,
            'error' => $snapshot?->error,
            'stale' => !$completedAt || $completedAt->lt(now()->subHours(2)),
        ];
    }

    private function buildPayload(bool $includeSupercaps): array
    {
        $request = new Request();

        return [
            'pilots' => $this->compactPilots($this->dashboard->pilots($request, $includeSupercaps)),
            'hulls' => $this->compactHulls($this->dashboard->hulls($request, $includeSupercaps)),
            'fleet_hulls' => $this->compactHulls($this->dashboard->accountHulls($includeSupercaps)),
            'summary' => $this->dashboard->summary($includeSupercaps),
            'freshness' => $this->dashboard->freshness(),
            'ship_groups' => $this->catalog->groupColumns($includeSupercaps),
        ];
    }

    private function compactPilots(iterable $pilots): array
    {
        return collect($pilots)
            ->map(function (array $pilot) {
                $pilot['assets'] = collect($pilot['assets'] ?? [])
                    ->map(fn (array $asset) => $this->compactAsset($asset))
                    ->values()
                    ->all();
                $pilot['assets_by_group'] = collect($pilot['assets_by_group'] ?? [])
                    ->map(fn (array $assets) => collect($assets)
                        ->map(fn (array $asset) => $this->compactAsset($asset))
                        ->values()
                        ->all())
                    ->all();
                $pilot['readiness_by_group'] = collect($pilot['readiness_by_group'] ?? [])
                    ->map(function (array $readiness) {
                        $readiness['assets'] = collect($readiness['assets'] ?? [])
                            ->map(fn (array $asset) => $this->compactAsset($asset))
                            ->values()
                            ->all();

                        return $readiness;
                    })
                    ->all();

                return $pilot;
            })
            ->values()
            ->all();
    }

    private function compactHulls(iterable $hulls): array
    {
        return collect($hulls)
            ->map(function (array $hull) {
                $hull['doctrine_match'] = $this->compactDoctrineMatch($hull['doctrine_match'] ?? []);
                unset($hull['fit_items']);

                return $hull;
            })
            ->values()
            ->all();
    }

    private function compactAsset(array $asset): array
    {
        unset($asset['fit_items'], $asset['doctrine_match']);

        return $asset;
    }

    private function compactDoctrineMatch(array $match): array
    {
        return [
            'has_doctrine' => (bool) ($match['has_doctrine'] ?? false),
            'matched' => (bool) ($match['matched'] ?? false),
            'name' => $match['name'] ?? 'No Doctrine',
            'percent' => (int) ($match['percent'] ?? 0),
            'doctrine_id' => $match['doctrine_id'] ?? null,
            'doctrine_name' => $match['doctrine_name'] ?? $match['name'] ?? null,
        ];
    }

    private function normalizePayload(array $payload): array
    {
        return json_decode(json_encode($payload, JSON_THROW_ON_ERROR), true, 512, JSON_THROW_ON_ERROR);
    }

    private function emptySummary(bool $includeSupercaps): array
    {
        $summary = [
            'tracked_entities' => 0,
            'pilots' => 0,
            'capital_assets' => 0,
            'with_assets' => 0,
            'total_hulls' => 0,
        ];

        if ($includeSupercaps) {
            $summary['supercapital_assets'] = 0;
            $summary['supercarrier_assets'] = 0;
            $summary['titan_assets'] = 0;
        }

        return $summary;
    }

    private function emptyFreshness(): array
    {
        return collect(['Skills', 'Assets', 'Locations', 'Current Ship'])
            ->map(fn (string $label) => [
                'label' => $label,
                'updated_at' => null,
                'display' => 'No snapshot',
                'title' => 'Dashboard snapshot has not completed yet.',
                'stale' => true,
            ])
            ->all();
    }
}
