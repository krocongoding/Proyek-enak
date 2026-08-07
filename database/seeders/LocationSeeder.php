<?php

namespace Database\Seeders;

use App\Models\Location;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    public function run(): void
    {
        Location::create([
            'name' => 'Seat 1',
            'address' => 'Jl. Gn. Agung 18 45141 Harjamukti Jawa Barat',
            'status' => true,
        ]);

        Location::create([
            'name' => 'Seat 2',
            'address' => 'Jl. Gn. Agung 18 45141 Harjamukti Jawa Barat',
            'status' => true,
        ]);

        Location::create([
            'name' => 'Seat 3',
            'address' => 'Jl. Gn. Agung 18 45141 Harjamukti Jawa Barat',
            'status' => true,
        ]);

        Location::create([
            'name' => 'Seat 4',
            'address' => 'Jl. Gn. Agung 18 45141 Harjamukti Jawa Barat',
            'status' => true,
        ]);
    }
}
