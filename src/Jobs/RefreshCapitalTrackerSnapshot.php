<?php

namespace Raikia\SeatCapitalTracker\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Raikia\SeatCapitalTracker\Services\CapitalTrackerSnapshotRepository;

class RefreshCapitalTrackerSnapshot implements ShouldQueue, ShouldBeUnique
{
    public const UNIQUE_ID = 'seat-capital-tracker:refresh-dashboard';

    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public int $timeout = 1800;
    public int $tries = 1;
    public int $uniqueFor = 1800;

    public function handle(CapitalTrackerSnapshotRepository $snapshots): void
    {
        $snapshot = $snapshots->refresh();

        logger()->info('Capital Tracker dashboard snapshot refresh completed.', [
            'completed_at' => optional($snapshot->completed_at)->toIso8601String(),
        ]);
    }

    public function failed(\Throwable $e): void
    {
        logger()->error('Capital Tracker dashboard snapshot refresh failed.', [
            'attempts' => $this->job && method_exists($this->job, 'attempts') ? $this->job->attempts() : null,
            'error' => $e->getMessage(),
            'exception' => get_class($e),
        ]);
    }

    public function uniqueId(): string
    {
        return self::UNIQUE_ID;
    }

    public function tags(): array
    {
        return ['seat-capital-tracker', 'refresh'];
    }
}
