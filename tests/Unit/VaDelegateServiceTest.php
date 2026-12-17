<?php

namespace Tests\Unit;

use App\Services\VaDelegateService;
use PHPUnit\Framework\TestCase;

class VaDelegateServiceTest extends TestCase
{
    public function test_it_recognizes_virtual_attendee_profile_types(): void
    {
        $service = new VaDelegateService();

        $this->assertTrue($service->isVirtualAttendeeType('VIRTUAL ATTENDEE'));
        $this->assertTrue($service->isVirtualAttendeeType('virtual-attendee'));
        $this->assertFalse($service->isVirtualAttendeeType('DELEGATE'));
    }
}
