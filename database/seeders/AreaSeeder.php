<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Area;
use Illuminate\Support\Facades\File;

class AreaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $path = public_path('master_data_db/areas.json');
        if (!File::exists($path)) {
            abort(404, "File not found.");
        }
        $data = File::json($path);
        
        foreach($data[2]['data'] as $item) {
            $area = new Area();
            $area->code = $item['area_code'];
            $area->name = $item['area_name'];
            $area->save();
        }
    }
}
