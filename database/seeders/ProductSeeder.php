<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\ProductDetail;
use App\Models\Brand;
use App\Models\Category;
use App\Models\BusinessUnit;
use Illuminate\Support\Facades\File;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $path = public_path('master_data_db/products.json');
        if (!File::exists($path)) {
            abort(404, "File not found.");
        }
        $data = File::json($path);

        foreach($data[2]['data'] as $item) {
            $product = new Product();
            $product->stock_code = $item['stock_code'];
            $product->description = $item['description'];
            $product->size = $item['size'] ?? NULL;
            $product->bar_code = $item['bar_code'] ?? NULL;
            $product->core_group = $item['core_group'] ?? NULL;
            $product->status = $item['status'] ?? 'active';
            
            // Find or create brand
            $brand = Brand::firstOrCreate(
                ['code' => $item['brand']],
                ['name' => $item['brand']]
            );
            $product->brand_id = $brand->id ?? NULL;

            // Find or create category
            if(!empty($item['category'])) {
                $category = Category::firstOrCreate(
                    ['name' => $item['category']]
                );
            }
            $product->category_id = $category->id ?? NULL;

            $product->save();

            foreach(BusinessUnit::all() as $bu) {
                $productDetail = new ProductDetail([
                    'product_id' => $product->id,
                    'business_unit_id' => $bu->id,
                    'weight' => $item['weight'] ?? 0,
                    'volume' => $item['volume'] ?? 0,
                    'pallet' => $item['pallet'] ?? NULL,
                    'stock_uom' => $item['stock_uom'] ?? NULL,
                    'order_uom' => $item['order_uom'] ?? NULL,
                    'other_uom' => $item['other_uom'] ?? NULL,
                    'order_uom_conversion' => $item['order_uom_conversion'] ?? NULL,
                    'other_uom_conversion' => $item['other_uom_conversion'] ?? NULL,
                    'order_uom_operation' => $item['order_uom_operation'] ?? NULL,
                    'other_uom_operation' => $item['other_uom_operation'] ?? NULL,
                ]);
                $productDetail->save();
            }

        }
    }
}
