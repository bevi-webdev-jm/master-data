<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\PriceCode;
use App\Models\PriceCodeProduct;
use App\Models\BusinessUnit;
use App\Models\Product;
use Illuminate\Support\Facades\File;

class PriceCodeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $path = public_path('master_data_db/price_codes.json');
        if (!File::exists($path)) {
            abort(404, "File not found.");
        }
        $data = File::json($path);

        foreach($data[2]['data'] as $item) {
            $priceCode = PriceCode::firstOrCreate([
                'code' => $item['code']
            ]);

            $bu = BusinessUnit::where('code', $item['name'])->first();
            $product = Product::where('stock_code', $item['stock_code'])->first();
            
            $priceCodeProduct = PriceCodeProduct::firstOrCreate([
                'price_code_id' => $priceCode->id,
                'business_unit_id' => $bu->id ?? NULL,
                'product_id' => $product->id ?? NULL,
            ], [
                'price' => $item['selling_price'] ?? 0,
                'price_basis' => $item['price_basis'] ?? NULL,
                'currency' => $item['currency'] ?? 'PHP',
            ]);
        }
    }
}
