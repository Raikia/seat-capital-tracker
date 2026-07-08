<?php

namespace Raikia\SeatCapitalTracker\Listeners;

use Raikia\SeatCapitalTracker\Services\SeatFittingDoctrineSync;

class SyncSeatFittingFit
{
    private SeatFittingDoctrineSync $sync;

    public function __construct(SeatFittingDoctrineSync $sync)
    {
        $this->sync = $sync;
    }

    public function handle($event): void
    {
        $fittingId = (int) optional($event->fitting ?? null)->fitting_id;

        if ($fittingId > 0) {
            $this->sync->syncDoctrinesForFitting($fittingId);
        }
    }
}
