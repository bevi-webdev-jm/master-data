<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Channel;
use Illuminate\Support\Facades\File;

class ChannelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $path = public_path('master_data_db/classifications.json');
        if (!File::exists($path)) {
            abort(404, "File not found.");
        }
        $data = File::json($path);
        
        foreach($data[2]['data'] as $item) {
            $channel = new Channel();
            $channel->code = $item['classification_code'];
            $channel->name = $item['classification_name'];
            $channel->save();
        }
    }
}
