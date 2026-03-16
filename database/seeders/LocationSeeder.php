<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class LocationSeeder extends Seeder
{
    public function run(): void
    {
        // Country
        $indiaId = DB::table('locations')->insertGetId([
            'name' => 'India',
            'slug' => 'india',
            'parent_id' => null,
            'text' => 'Country in South Asia',

        ]);

        // States
        $delhiId = DB::table('locations')->insertGetId([
            'name' => 'Delhi',
            'slug' => 'delhi',
            'parent_id' => $indiaId,
            'text' => 'National Capital Territory of India',

        ]);

        $upId = DB::table('locations')->insertGetId([
            'name' => 'Uttar Pradesh',
            'slug' => 'uttar-pradesh',
            'parent_id' => $indiaId,
            'text' => 'State in northern India',

        ]);

        $maharashtraId = DB::table('locations')->insertGetId([
            'name' => 'Maharashtra',
            'slug' => 'maharashtra',
            'parent_id' => $indiaId,
            'text' => 'State in western India',

        ]);

        // Cities
        DB::table('locations')->insert([
            [
                'name' => 'New Delhi',
                'slug' => 'new-delhi',
                'parent_id' => $delhiId,
                'text' => 'Capital city of India',
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Noida',
                'slug' => 'noida',
                'parent_id' => $upId,
                'text' => 'City in Uttar Pradesh',
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Lucknow',
                'slug' => 'lucknow',
                'parent_id' => $upId,
                'text' => 'Capital of Uttar Pradesh',
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Mumbai',
                'slug' => 'mumbai',
                'parent_id' => $maharashtraId,
                'text' => 'Financial capital of India',
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
