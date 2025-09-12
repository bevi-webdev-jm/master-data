<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\InvoiceTerm;
use Illuminate\Support\Facades\File;

class InvoiceTermSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $path = public_path('master_data_db/invoice_terms.json');
        if (!File::exists($path)) {
            abort(404, "File not found.");
        }
        $data = File::json($path);

        foreach($data[2]['data'] as $item) {
            $invoice_term = new InvoiceTerm([
                'code'  => $item['term_code'],
                'description'  => $item['description'],
                'discount'  => $item['discount'] ?? 0,
                'discount_days'  => $item['discount_days'] ?? 0,
                'due_days'  => $item['due_days'] ?? 0,
            ]);
            $invoice_term->save();
        }
    }
}
