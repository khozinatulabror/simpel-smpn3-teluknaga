<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            LayananAdministrasiSeeder::class,
        ]);

        User::updateOrCreate(
            ['email' => 'demo@smpn3teluknaga.sch.id'],
            [
                'name' => 'Administrator Demo',
                'password' => 'DemoSIMPEL2026!',
                'role' => 'admin',
            ]
        );
    }
}
