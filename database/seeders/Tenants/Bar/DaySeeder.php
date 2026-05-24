<?php

namespace Database\Seeders\Tenants\Bar;

use Illuminate\Database\Seeder;

class DaySeeder extends Seeder
{
    /**
     * Seed the bar tenant's days.
     */
    public function run(): void
    {
        $timestamp = now();
        $barDayModel = 'App\\Models\\Tenants\\Bar\\Day';

        $barDayModel::query()->upsert([
            ['date' => '2026-07-10', 'visible' => true, 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['date' => '2026-07-11', 'visible' => false, 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['date' => '2026-07-12', 'visible' => true, 'created_at' => $timestamp, 'updated_at' => $timestamp],
        ], ['date'], ['visible', 'updated_at']);
    }
}