<?php

namespace App\Console\Commands;

use App\Models\Profile;
use App\Services\VaDelegateService;
use Illuminate\Console\Command;

class SyncVirtualAttendees extends Command
{
    protected $signature = 'va:sync-profiles';

    protected $description = 'Provision Bcommz virtual-attendee profiles in the Virtual Attendance dashboard';

    public function handle(VaDelegateService $delegates): int
    {
        $synced = 0;

        Profile::query()
            ->whereNotNull('email')
            ->orderBy('id')
            ->chunkById(200, function ($profiles) use ($delegates, &$synced) {
                foreach ($profiles as $profile) {
                    if ($delegates->syncVirtualAttendeeProfile($profile)) {
                        $synced++;
                    }
                }
            });

        $this->info("Synced {$synced} virtual attendee profile(s).");

        return 0;
    }
}
