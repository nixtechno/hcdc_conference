<?php

/*
|--------------------------------------------------------------------------
| HCDC 2027 front-end demo data
|--------------------------------------------------------------------------
| Sample invitees for demonstrating invitation → registration → confirmation
| without the backend. Each key is a registration code (the tracking code
| bcommz puts in the invitation email). The pass type is set by the backend
| when the invitation is generated, so the registration page shows it but
| doesn't let the guest change it. All people and contact details here are
| fictitious. Remove this file once the pages are wired to the real API.
*/

return [

    'invitees' => [

        'HCDC-D7K2P' => [
            'type' => 'Delegate',
            'title' => 'Mrs',
            'firstname' => 'Amina',
            'lastname' => 'Bello',
            'position' => 'Programme Manager',
            'organisation' => 'Example Community Development Trust',
            'email' => 'amina.bello@example.com',
            'contactnumber' => '+234 803 000 0001',
            'address' => '12 Example Close, Wuse II',
            'city' => 'Abuja',
            'state' => 'FCT',
            'location' => 'Nigeria',
        ],

        'HCDC-V9X4Q' => [
            'type' => 'VIP',
            'title' => 'Hon',
            'firstname' => 'Chinedu',
            'lastname' => 'Okafor',
            'position' => 'Chairman, Board of Trustees',
            'organisation' => 'Example Host Communities Trust',
            'email' => 'chinedu.okafor@example.com',
            'contactnumber' => '+234 803 000 0002',
            'address' => '4 Sample Avenue, Old GRA',
            'city' => 'Port Harcourt',
            'state' => 'Rivers',
            'location' => 'Nigeria',
        ],

        'HCDC-S3M8T' => [
            'type' => 'Speaker',
            'title' => 'Dr',
            'firstname' => 'Ngozi',
            'lastname' => 'Adeyemi',
            'position' => 'Senior Research Fellow',
            'organisation' => 'Example Institute for Energy Policy',
            'email' => 'ngozi.adeyemi@example.com',
            'contactnumber' => '+234 803 000 0003',
            'address' => '27 Placeholder Road, Bodija',
            'city' => 'Ibadan',
            'state' => 'Oyo',
            'location' => 'Nigeria',
        ],

    ],

];
