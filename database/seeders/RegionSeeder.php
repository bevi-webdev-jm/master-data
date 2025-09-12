<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Region;
use Illuminate\Support\Facades\File;

class RegionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $path = public_path('master_data_db/regions.json');
        if (!File::exists($path)) {
            abort(404, "File not found.");
        }
        $data = File::json($path);

        foreach($data[2]['data'] as $item) {
            $region = new Region([
                'name'  => $item['region_name'],
            ]);
            $region->save();
        }
    }
}
