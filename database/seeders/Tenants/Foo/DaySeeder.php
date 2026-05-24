<?php

namespace Database\Seeders\Tenants\Foo;

use App\Models\Day;
use Illuminate\Database\Seeder;

class DaySeeder extends Seeder
{
    /**
     * Seed the foo tenant's days.
     */
    public function run(): void
    {
        $timestamp = now();

        Day::query()->upsert([
            ['date' => '2026-06-01', 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['date' => '2026-06-02', 'created_at' => $timestamp, 'updated_at' => $timestamp],
            ['date' => '2026-06-03', 'created_at' => $timestamp, 'updated_at' => $timestamp],
        ], ['date'], ['updated_at']);
    }
}