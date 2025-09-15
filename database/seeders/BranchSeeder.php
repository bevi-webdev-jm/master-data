<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Branch;
use App\Models\Account;
use App\Models\Region;
use App\Models\Area;
use App\Models\Channel;
use Illuminate\Support\Facades\File;
use JsonMachine\Items;

class BranchSeeder extends Seeder
{
    private const CHUNK_SIZE = 500;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $path = public_path('master_data_db/branches.json');

        if (!File::exists($path)) {
            abort(404, "File not found.");
        }

        $branches = Items::fromFile($path, ['pointer' => '/2/data']);

        $branchesToInsert = [];
        foreach ($branches as $item) {
            // Corrected lines: Access object properties with -> instead of []
            $account = Account::where('account_code', $item->account_code)->first();
            $region = Region::where('name', $item->region)->first();
            $channel = Channel::where('code', $item->channel)->first();
            $area = Area::where('code', $item->area_code)->first();

            $branchesToInsert[] = [
                'account_id' => $account->id ?? NULL,
                'region_id' => $region->id ?? NULL,
                'area_id' => $area->id ?? NULL,
                'channel_id' => $channel->id ?? NULL,
                'branch_code' => $item->branch_code,
                'branch_name' => $item->branch_name
            ];

            // If we reach the chunk size, insert the batch and reset
            if (count($branchesToInsert) >= self::CHUNK_SIZE) {
                Branch::insert($branchesToInsert);
                $branchesToInsert = [];
            }
        }

        // Insert any remaining records
        if (!empty($branchesToInsert)) {
            Branch::insert($branchesToInsert);
        }
    }
}