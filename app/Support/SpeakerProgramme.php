<?php

namespace App\Support;

/** The choices on the speaker form (/speaker-registration): breakout tracks and session formats. */
class SpeakerProgramme
{
    /** The six breakout sessions from the draft programme: value => [name, hall and time]. */
    public const TRACKS = [
        'inclusion' => ['Inclusion: Prosperity for All', 'Main Hall · 10:15'],
        'sustainability' => ['Sustainability: Sustaining the Promise', 'Main Hall · 13:45'],
        'governance' => ['Governance & Trustee Effectiveness', 'Hall A · 10:15'],
        'delivery' => ['Delivering the Promise', 'Hall A · 13:45'],
        'energy' => ['Energy Security & Transition', 'Hall B · 10:15'],
        'climate' => ['Climate Resilience & Well-being', 'Hall B · 13:45'],
    ];

    public const FORMATS = ['Technical paper', 'Panel discussion', 'Keynote or plenary address', 'Poster presentation'];

    public const ABSTRACT_WORDS = 300;

    public const BIO_WORDS = 150;

    public static function trackName(?string $track): string
    {
        return self::TRACKS[$track][0] ?? (string) $track;
    }

    public static function words(?string $text): int
    {
        $text = trim((string) $text);

        return $text === '' ? 0 : count(preg_split('/\s+/u', $text));
    }
}
