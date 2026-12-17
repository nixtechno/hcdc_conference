<?php

namespace Database\Seeders;

use App\Constants\DelegateStatus;
use App\Models\VaDelegate;
use App\Models\VaEvent;
use App\Models\VaPoll;
use App\Models\VaPollOption;
use App\Models\VaSession;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class VirtualAttendanceSeeder extends Seeder
{
    public function run(): void
    {
        // ── Event ─────────────────────────────────────────────────────────────

        $event = VaEvent::firstOrCreate(
            ['title' => 'Tech Summit 2026'],
            [
                'tagline'      => "Shape the future. Build what's next.",
                'description'  => 'A premier virtual summit bringing together innovators, developers, and leaders across Africa and beyond to discuss technology, product, and the future of digital work.',
                'start_date'   => '2026-07-15',
                'end_date'     => '2026-07-16',
                'status'       => 'live',
                'location'     => 'Virtual',
                'organizer'    => 'Bcommz',
                'ticket_price' => 5000,
                'currency'     => 'NGN',
                'cover_image'  => null,
                'tags'         => ['technology', 'innovation', 'africa'],
            ]
        );

        // ── Sessions ──────────────────────────────────────────────────────────

        $sessions = [
            [
                'title'          => 'Opening Keynote: The Next Decade of Tech in Africa',
                'speaker'        => 'Amina Okafor',
                'speaker_title'  => 'CEO, NexTech Labs',
                'speaker_avatar' => '/images/speakers/amina-okafor.png',
                'description'    => 'A sweeping look at how African technology ecosystems are reshaping global conversations about innovation, infrastructure, and impact.',
                'youtube_id'     => 'dQw4w9WgXcQ',
                'date'           => '2026-07-15',
                'start_time'     => '09:00',
                'end_time'       => '10:00',
                'status'         => 'live',
                'track'          => 'Keynote',
            ],
            [
                'title'          => 'Building Scalable APIs with Laravel',
                'speaker'        => 'Chukwuemeka Eze',
                'speaker_title'  => 'Principal Engineer, Paystack',
                'speaker_avatar' => '/images/speakers/chukwuemeka-eze.png',
                'description'    => 'Deep dive into structuring Laravel APIs for high-traffic products — from route organisation to caching strategies and Sanctum token auth.',
                'youtube_id'     => null,
                'date'           => '2026-07-15',
                'start_time'     => '10:30',
                'end_time'       => '11:30',
                'status'         => 'upcoming',
                'track'          => 'Engineering',
            ],
            [
                'title'          => 'Vue 3 in Production: Lessons from the Field',
                'speaker'        => 'Fatima Al-Hassan',
                'speaker_title'  => 'Frontend Lead, Flutterwave',
                'speaker_avatar' => '/images/speakers/fatima-al-hassan.png',
                'description'    => 'Real-world patterns for Vue 3 apps — Pinia state design, async patterns, performance tuning, and what the team wished they knew from day one.',
                'youtube_id'     => null,
                'date'           => '2026-07-15',
                'start_time'     => '12:00',
                'end_time'       => '13:00',
                'status'         => 'upcoming',
                'track'          => 'Frontend',
            ],
            [
                'title'          => 'Mobile-First: Designing for Africa\'s Next Billion Users',
                'speaker'        => 'Seun Adeyemi',
                'speaker_title'  => 'Product Designer, Interswitch',
                'speaker_avatar' => '/images/speakers/seun-adeyemi.png',
                'description'    => 'How to design products that work on low-end Android devices, patchy networks, and diverse language contexts.',
                'youtube_id'     => null,
                'date'           => '2026-07-16',
                'start_time'     => '09:00',
                'end_time'       => '10:00',
                'status'         => 'upcoming',
                'track'          => 'Product & Design',
            ],
        ];

        $createdSessions = [];
        foreach ($sessions as $data) {
            $createdSessions[] = VaSession::firstOrCreate(
                ['va_event_id' => $event->id, 'title' => $data['title']],
                array_merge($data, ['va_event_id' => $event->id])
            );
        }

        // ── Polls (on the live session) ───────────────────────────────────────

        $liveSession = $createdSessions[0];

        $pollData = [
            [
                'question' => 'Which area of tech do you work in?',
                'options'  => ['Backend / APIs', 'Frontend / UI', 'Mobile', 'DevOps / Infra', 'Product / Design'],
            ],
            [
                'question' => 'What is your biggest technical challenge right now?',
                'options'  => ['Scaling infrastructure', 'Hiring talent', 'Managing technical debt', 'Security & compliance'],
            ],
        ];

        foreach ($pollData as $pd) {
            $poll = VaPoll::firstOrCreate(
                ['va_session_id' => $liveSession->id, 'question' => $pd['question']],
                ['va_session_id' => $liveSession->id, 'question' => $pd['question'], 'status' => 'active']
            );

            if ($poll->wasRecentlyCreated) {
                foreach ($pd['options'] as $label) {
                    VaPollOption::create(['va_poll_id' => $poll->id, 'label' => $label]);
                }
            }
        }

        // ── Delegates ─────────────────────────────────────────────────────────

        $delegates = [
            [
                'name'      => 'Temi Adeyinka',
                'email'     => 'temi@demo.com',
                'password'  => 'password',
                'company'   => 'Acme Corp',
                'job_title' => 'Software Engineer',
                'paid'      => true,
                'status'    => DelegateStatus::PAID,
            ],
            [
                'name'      => 'Kolade Bello',
                'email'     => 'kolade@demo.com',
                'password'  => 'password',
                'company'   => 'StartupNG',
                'job_title' => 'Product Manager',
                'paid'      => false,
                'status'    => DelegateStatus::VERIFIED,
            ],
        ];

        foreach ($delegates as $d) {
            $nameParts = explode(' ', trim($d['name']));
            $initials  = strtoupper(substr($nameParts[0], 0, 1) . substr($nameParts[1] ?? '', 0, 1));
            $tag       = strtoupper(substr(preg_replace('/\s+/', '', $d['name']), 0, 6));

            VaDelegate::firstOrCreate(
                ['email' => $d['email']],
                [
                    'va_event_id'     => $event->id,
                    'name'            => $d['name'],
                    'email'           => $d['email'],
                    'password'        => Hash::make($d['password']),
                    'company'         => $d['company'],
                    'job_title'       => $d['job_title'],
                    'avatar_initials' => $initials,
                    'verified'        => true,
                    'paid'            => $d['paid'],
                    'paid_at'         => $d['paid'] ? now() : null,
                    'payment_reference' => $d['paid'] ? 'SEED-' . strtoupper(Str::random(8)) : null,
                    'qr_code'         => $d['paid'] ? "DP-QR-{$tag}-SEED-" . strtoupper(Str::random(4)) : null,
                    'status'          => $d['status'],
                ]
            );
        }

        $this->command->info('Virtual Attendance seeded.');
        $this->command->table(
            ['Role', 'Email', 'Password', 'Access'],
            [
                ['Paid delegate (full portal)', 'temi@demo.com',   'password', 'Portal + Sessions + QR + Certificate'],
                ['Verified (no payment)',        'kolade@demo.com', 'password', 'Login → redirected to /payment'],
            ]
        );
    }
}
