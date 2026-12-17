<?php

namespace Database\Seeders;

use App\Models\Invite;
use Illuminate\Database\Seeder;

/**
 * Sample invitations for trying the registration flow locally. The people are fictitious.
 * Run: php artisan db:seed --class=InviteSampleSeeder (not part of DatabaseSeeder).
 */
class InviteSampleSeeder extends Seeder
{
    public function run()
    {
        $people = [
            ['Delegate', 'Mrs', 'Amina', 'Bello', 'Programme Manager', 'Example Community Development Trust', 'amina.bello@example.com', '+234 803 000 0001', '12 Example Close, Wuse II', 'Abuja', 'FCT'],
            ['VIP', 'Hon', 'Chinedu', 'Okafor', 'Chairman, Board of Trustees', 'Example Host Communities Trust', 'chinedu.okafor@example.com', '+234 803 000 0002', '4 Sample Avenue, Old GRA', 'Port Harcourt', 'Rivers'],
            ['Speaker', 'Dr', 'Ngozi', 'Adeyemi', 'Senior Research Fellow', 'Example Institute for Energy Policy', 'ngozi.adeyemi@example.com', '+234 803 000 0003', '27 Placeholder Road, Bodija', 'Ibadan', 'Oyo'],
        ];

        foreach ($people as [$type, $title, $first, $last, $position, $organisation, $email, $phone, $address, $city, $state]) {
            if (Invite::where('email', $email)->exists()) {
                continue;
            }
            $invite = new Invite(compact('type', 'title', 'position', 'organisation', 'email', 'address', 'city', 'state') + [
                'firstname' => $first, 'lastname' => $last, 'contactnumber' => $phone, 'location' => 'Nigeria',
            ]);
            $invite->code = Invite::generateCode();
            $invite->save();
        }
    }
}
