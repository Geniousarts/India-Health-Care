<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FacilitySeeder extends Seeder
{
    public function run(): void
    {
        DB::table('facilities')->insert([
            [
                'name' => '24x7 Emergency',
                'icon' => 'fa fa-ambulance',
                'description' => '24 hours emergency medical services available.',
                'status' => 1,
            ],
            [
                'name' => 'ICU',
                'icon' => 'fa fa-heartbeat',
                'description' => 'Advanced intensive care unit facility.',
                'status' => 1,
            ],
            [
                'name' => 'Pharmacy',
                'icon' => 'fa fa-medkit',
                'description' => 'In-house pharmacy with all essential medicines.',
                'status' => 1,
            ],
            [
                'name' => 'Laboratory',
                'icon' => 'fa fa-flask',
                'description' => 'Fully equipped diagnostic laboratory.',
                'status' => 1,
            ],
            [
                'name' => 'Ambulance',
                'icon' => 'fa fa-truck-medical',
                'description' => 'Emergency ambulance service available.',
                'status' => 1,
            ],
        ]);
    }
}
