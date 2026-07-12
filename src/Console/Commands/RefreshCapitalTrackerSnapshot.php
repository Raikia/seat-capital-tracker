<?php

namespace Raikia\SeatCapitalTracker\Console\Commands;

use Illuminate\Console\Command;
use Raikia\SeatCapitalTracker\Jobs\RefreshCapitalTrackerSnapshot as RefreshCapitalTrackerSnapshotJob;

class RefreshCapitalTrackerSnapshot extends Command
{
    protected $signature = 'seat-capital-tracker:refresh';

    protected $description = 'Queue a Capital Tracker dashboard snapshot refresh.';

    public function handle(): int
    {
        RefreshCapitalTrackerSnapshotJob::dispatch();

        $this->info('Capital Tracker dashboard refresh job queued.');

        return self::SUCCESS;
    }
}
