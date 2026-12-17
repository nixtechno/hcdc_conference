<?php

namespace App\Observers;

use App\Models\Profile;
use App\Services\VaDelegateService;

class ProfileObserver
{
    protected VaDelegateService $delegates;

    public function __construct(VaDelegateService $delegates)
    {
        $this->delegates = $delegates;
    }

    public function saved(Profile $profile): void
    {
        $this->delegates->syncVirtualAttendeeProfile($profile);
    }

    public function restored(Profile $profile): void
    {
        $this->delegates->syncVirtualAttendeeProfile($profile);
    }
}
