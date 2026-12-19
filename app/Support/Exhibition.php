<?php

namespace App\Support;

use App\Models\StandAllocation;
use App\Models\StandRequest;

/**
 * The exhibition hall's stands, matching the floor plan in public/assets/js/exhibition-floor-plan.js:
 * Type A stands A01–A04 (9 m², 3 × 3 m) and Type B stands B01–B40 (6 m², 2 × 3 m).
 */
class Exhibition
{
    public static function standIds(): array
    {
        return array_merge(
            array_map(fn ($n) => sprintf('A%02d', $n), range(1, 4)),
            array_map(fn ($n) => sprintf('B%02d', $n), range(1, 40))
        );
    }

    public static function exists(?string $id): bool
    {
        return in_array($id, self::standIds(), true);
    }

    public static function type(string $id): string
    {
        return $id[0];
    }

    public static function area(string $id): int
    {
        return $id[0] === 'A' ? 9 : 6;
    }

    /** "Stand B07 · Type B · 6 m²" */
    public static function label(string $id): string
    {
        return 'Stand '.$id.' · Type '.self::type($id).' · '.self::area($id).' m²';
    }

    /** Stands that are free to request: not allocated to anyone yet. */
    public static function freeStandIds(): array
    {
        return array_values(array_diff(self::standIds(), StandAllocation::pluck('stand')->all()));
    }

    /** Values the public stand request form accepts for "Preferred stand". */
    public static function preferenceOptions(): array
    {
        return array_merge(['Any Type A', 'Any Type B'], self::freeStandIds());
    }

    /**
     * Everything the host admin's stands and stand requests pages work from, in the shape
     * public/assets/js/host-exhibition.js expects. Sent with the page and after every change.
     */
    public static function hostState(): array
    {
        $stands = StandAllocation::orderBy('stand')->get()->mapWithKeys(fn (StandAllocation $a) => [$a->stand => [
            'status' => $a->status,
            'company' => $a->company,
            'contact' => $a->contact_name,
            'email' => $a->email,
            'phone' => $a->phone,
            'rate' => $a->rate,
            'code' => $a->claim_code,
            'request' => $a->stand_request_id ? 'r'.$a->stand_request_id : null,
            'sent' => optional($a->code_sent_at)->format('j M'),
            'claimed' => optional($a->claimed_at)->format('j M Y'),
            'date' => ($a->claimed_at ?? $a->code_sent_at ?? $a->created_at)->format('j M'),
        ]]);

        $requests = StandRequest::latest()->latest('id')->get()->map(fn (StandRequest $r) => [
            'id' => 'r'.$r->id,
            'key' => $r->id,
            'company' => $r->company,
            'contact' => $r->contact_name,
            'email' => $r->email,
            'phone' => $r->phone,
            'sector' => $r->sector ?: 'Not given',
            'preferred' => $r->preferred_stand ?: 'Not sure yet',
            'requirements' => $r->requirements,
            'status' => $r->status,
            'stand' => $r->stand,
            'date' => $r->created_at->format('j M'),
            'decided' => optional($r->decided_at)->format('j M'),
        ]);

        return ['stands' => (object) $stands->all(), 'requests' => $requests->values()->all()];
    }

    /**
     * Allocated stands for the public exhibition page: [id => null until claimed, then the booth
     * profile the exhibitor fills in on the exhibitor portal].
     */
    public static function publicAllocations(): array
    {
        return StandAllocation::get()
            ->mapWithKeys(fn (StandAllocation $a) => [$a->stand => $a->status === StandAllocation::CLAIMED ? self::boothProfile($a) : null])
            ->all();
    }

    /** What the public sees of a claimed booth. Images are served by ExhibitionBoothController. */
    public static function boothProfile(StandAllocation $a): array
    {
        $media = fn ($path) => route('exhibition.booth.media', ['stand' => $a->stand, 'file' => basename($path)]);

        return [
            'company' => $a->company,
            'website' => $a->website,
            'site' => $a->website ? preg_replace('#^https?://(www\.)?#i', '', rtrim($a->website, '/')) : null,
            'about' => $a->about,
            'logo' => $a->logo_path ? $media($a->logo_path) : null,
            'photos' => array_map($media, $a->photos ?: []),
            'contact' => array_filter([
                'name' => $a->booth_contact_name,
                'role' => $a->booth_contact_role,
                'email' => $a->booth_contact_email,
                'phone' => $a->booth_contact_phone,
            ]),
        ];
    }
}
