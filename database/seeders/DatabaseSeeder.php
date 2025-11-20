<?php

namespace Database\Seeders;

use App\Models\Consultation;
use App\Models\Service;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            ServiceSeeder::class,
            AdminUserSeeder::class,
        ]);

    $services = Service::all();
    $maxServices = max(1, min(4, $services->count()));


    if (env('SEED_CONSULTATIONS', false)) {
        Consultation::factory()
            ->count(5)
            ->create()
            ->each(function (Consultation $consultation) use ($services, $maxServices) {
                $consultation->services()->attach(
                    $services->random(rand(1, $maxServices))->pluck('id')->all()
                );
            });
    }
    }
}
