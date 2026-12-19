<?php

namespace App\Http\Controllers;

use App\Models\StandAllocation;
use Illuminate\Support\Facades\Storage;

/**
 * Logos and booth photos for the public exhibition page. Only claimed stands, and only files that
 * are the stand's current logo or one of its photos, are served.
 */
class ExhibitionBoothController extends Controller
{
    private const DISK = 'local';

    public function media(string $stand, string $file)
    {
        $allocation = StandAllocation::where('stand', strtoupper($stand))->where('status', StandAllocation::CLAIMED)->first();
        abort_unless($allocation, 404);

        $path = 'exhibitor-booths/'.$allocation->id.'/'.basename($file);
        $current = $path === $allocation->logo_path || in_array($path, $allocation->photos ?: [], true);
        abort_unless($current && Storage::disk(self::DISK)->exists($path), 404);

        return Storage::disk(self::DISK)->response($path, null, [
            'Cache-Control' => 'public, max-age=3600',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
