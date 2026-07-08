<?php

namespace Raikia\SeatCapitalTracker\Listeners;

use Raikia\SeatCapitalTracker\Services\SeatFittingDoctrineSync;

class SyncSeatFittingDoctrine
{
    private SeatFittingDoctrineSync $sync;

    public function __construct(SeatFittingDoctrineSync $sync)
    {
        $this->sync = $sync;
    }

    public function handle($event): void
    {
        $doctrineId = (int) optional($event->doctrine ?? null)->id;

        if ($doctrineId > 0) {
            $this->sync->syncDoctrine($doctrineId);
        }
    }
}
