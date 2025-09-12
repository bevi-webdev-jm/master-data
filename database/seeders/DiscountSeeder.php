<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Discount;
use App\Models\BusinessUnit;
use Illuminate\Support\Facades\File;

class DiscountSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $path = public_path('master_data_db/discounts.json');
        if (!File::exists($path)) {
            abort(404, "File not found.");
        }
        $data = File::json($path);
        
        foreach($data[2]['data'] as $item) {
            $bu = BusinessUnit::where('code', $item['name'])
                ->first();

            $discount = new Discount([
                'business_unit_id' => $bu->id ?? NULL,
                'discount_code' => $item['discount_code'],
                'description' => $item['description'],
                'discount_1' => $item['discount_1'],
                'discount_2' => $item['discount_2'],
                'discount_3' => $item['discount_3'],
            ]);
            $discount->save();
        }
    }
}
