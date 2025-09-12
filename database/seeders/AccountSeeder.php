<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Account;
use App\Models\InvoiceTerm;
use App\Models\BusinessUnit;
use App\Models\Discount;
use App\MOdels\PriceCode;
use Illuminate\Support\Facades\File;

class AccountSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $path = public_path('master_data_db/accounts.json');
        if (!File::exists($path)) {
            abort(404, "File not found.");
        }
        $data = File::json($path);

        foreach($data[2]['data'] as $item) {
            $invoice_term = InvoiceTerm::where('code', $item['term_code'])->first();
            $bu = BusinessUnit::where('name', $item['name'])->first();
            $discount = Discount::where('discount_code', $item['discount_code'])->first();
            $price_code = PriceCode::where('code', $item['price_code'])->first();

            $account = new Account([
                'business_unit_id' => $bu->id ?? NULL,
                'discount_id' => $discount->id ?? NULL,
                'price_code_id' => $price_code->id ?? NULL,
                'invoice_term_id' => $invoice_term->id ?? NULL,
                'account_code' => $item['account_code'],
                'account_name' => $item['account_name'],
                'short_name' => $item['short_name'],
            ]);
            $account->save();
        }
    }
}
