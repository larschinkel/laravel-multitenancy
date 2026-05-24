<?php

namespace Database\Seeders;

use Database\Seeders\Tenants\Bar\DaySeeder as BarDaySeeder;
use Database\Seeders\Tenants\Foo\DaySeeder as FooDaySeeder;
use Illuminate\Database\Seeder;
use LogicException;

class TenantDatabaseSeeder extends Seeder
{
    /**
     * Seed the tenant application's database.
     */
    public function run(): void
    {
        $tenantId = tenant('id');

        match ($tenantId) {
            'foo' => $this->call(FooDaySeeder::class),
            'bar' => $this->call(BarDaySeeder::class),
            default => throw new LogicException("No tenant day seeder is defined for [{$tenantId}]."),
        };
    }
}