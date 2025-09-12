<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\BusinessUnit;
use Illuminate\Support\Facades\File;

class BusinessUnitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $path = public_path('master_data_db/companies.json');
        if (!File::exists($path)) {
            abort(404, "File not found.");
        }
        $data = File::json($path);
        
        foreach($data[2]['data'] as $item) {
            $businessUnit = new BusinessUnit();
            $businessUnit->code = $item['name'];
            $businessUnit->name = $item['name'];
            $businessUnit->save();
        }
    }
}
