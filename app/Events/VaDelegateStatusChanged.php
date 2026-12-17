<?php

namespace App\Events;

use App\Models\VaDelegate;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class VaDelegateStatusChanged
{
    use Dispatchable, SerializesModels;

    public VaDelegate $delegate;
    public string $oldStatus;
    public string $newStatus;

    public function __construct(VaDelegate $delegate, string $oldStatus, string $newStatus)
    {
        $this->delegate  = $delegate;
        $this->oldStatus = $oldStatus;
        $this->newStatus = $newStatus;
    }
}
