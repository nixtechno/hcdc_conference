<?php

namespace Tests\Unit;

use Database\Seeders\RolesAndPermissionsSeeder;
use PHPUnit\Framework\TestCase;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

/** Every permission the code checks must be created by RolesAndPermissionsSeeder. */
class PermissionListTest extends TestCase
{
    public function test_every_checked_permission_is_seeded(): void
    {
        $root = dirname(__DIR__, 2);
        $used = [];
        foreach (['app', 'routes', 'resources/views'] as $dir) {
            $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root.'/'.$dir, RecursiveDirectoryIterator::SKIP_DOTS));
            foreach ($files as $file) {
                if (! str_ends_with($file->getFilename(), '.php')) {
                    continue;
                }
                $code = file_get_contents($file->getPathname());
                preg_match_all('/permission:([A-Za-z0-9_|.\-]+)/', $code, $m);
                foreach ($m[1] as $list) {
                    $used = array_merge($used, explode('|', $list));
                }
                preg_match_all('/@(?:can|cannot)\([\'"]([^\'"]+)[\'"]/', $code, $m);
                $used = array_merge($used, $m[1]);
            }
        }

        $missing = array_values(array_diff(array_unique($used), RolesAndPermissionsSeeder::PERMISSIONS));
        sort($missing);

        $this->assertSame([], $missing, 'Add these to RolesAndPermissionsSeeder::PERMISSIONS: '.implode(', ', $missing));
    }
}
