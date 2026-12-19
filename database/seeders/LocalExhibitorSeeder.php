<?php

namespace Database\Seeders;

use App\Models\Profile;
use App\Models\StandAllocation;
use App\Support\Exhibition;
use Illuminate\Database\Seeder;

/**
 * A claimed exhibition stand for trying the exhibitor portal locally, with a few scanned visitors
 * (all fictitious). Sign in at /exhibitor-portal with:
 *   email:       exhibitor@hcdc.test
 *   access code: EXH-HCDC27
 * Run: php artisan db:seed --class=LocalExhibitorSeeder (refuses to run in production).
 */
class LocalExhibitorSeeder extends Seeder
{
    private const EMAIL = 'exhibitor@hcdc.test';

    private const CODE = 'EXH-HCDC27';

    public function run()
    {
        if (app()->environment('production')) {
            $this->command->error('LocalExhibitorSeeder is for local development and will not run in production.');

            return;
        }

        $allocation = StandAllocation::where('email', self::EMAIL)->first();
        if (! $allocation) {
            $taken = StandAllocation::pluck('stand')->all();
            $stand = in_array('B12', $taken, true) ? collect(Exhibition::standIds())->first(fn ($id) => ! in_array($id, $taken, true)) : 'B12';
            $allocation = new StandAllocation(['stand' => $stand, 'email' => self::EMAIL]);
        }
        $allocation->fill(['company' => 'Example Energy Services Ltd', 'contact_name' => 'Kemi Example', 'phone' => '+234 800 000 0000']);
        $allocation->claim_code = self::CODE;
        $allocation->status = StandAllocation::CLAIMED;
        $allocation->claimed_at = $allocation->claimed_at ?: now();
        $allocation->code_sent_at = $allocation->code_sent_at ?: now();
        $allocation->save();

        $visitors = [
            ['HCDC-DEMA2', 'Mrs', 'Amina', 'Bello', 'Example Community Development Trust', 'Programme Lead', -26],
            ['HCDC-DEMB3', 'Mr', 'Chidi', 'Okafor', 'Example Pipelines Ltd', 'Community Relations Manager', -25],
            ['HCDC-DEMC4', 'Dr', 'Halima', 'Yusuf', 'Example University', 'Research Fellow', -2],
            ['HCDC-DEMD5', 'Engr', 'Tunde', 'Bakare', 'Example Gas Services', 'Project Engineer', -1],
        ];
        foreach ($visitors as $i => [$code, $title, $first, $last, $org, $position, $hours]) {
            $profile = Profile::where('tracking_code', $code)->first() ?: Profile::forceCreate([
                'title' => $title, 'firstname' => $first, 'lastname' => $last, 'email' => strtolower("$first.$last.demo@example.com"),
                'organisation' => $org, 'position' => $position, 'contactnumber' => '+234 800 000 01'.($i + 10), 'tracking_code' => $code, 'type' => 'Delegate',
            ]);
            $allocation->scans()->firstOrCreate(['profile_id' => $profile->id], ['badge_code' => $code, 'scanned_at' => now()->addHours($hours)]);
        }
        // A registered visitor not scanned yet, to try a scan with (their badge QR holds HCDC-DEME6).
        Profile::where('tracking_code', 'HCDC-DEME6')->first() ?: Profile::forceCreate([
            'title' => 'Ms', 'firstname' => 'Ngozi', 'lastname' => 'Eze', 'email' => 'ngozi.eze.demo@example.com',
            'organisation' => 'Example Host Community Forum', 'position' => 'Secretary', 'tracking_code' => 'HCDC-DEME6', 'type' => 'Delegate',
        ]);

        $this->command->info('Exhibitor stand '.$allocation->stand.' ready: sign in at /exhibitor-portal with the email and access code in this seeder.');
    }
}
