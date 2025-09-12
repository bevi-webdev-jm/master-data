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
use JsonStreamingParser\ListenerInterface;
use JsonStreamingParser\Parser;

class BranchSeeder extends Seeder implements ListenerInterface
{
    private $branchesToInsert = [];
    private $path;
    private $currentKey;
    private $inDataArray = false;
    private $objectDepth = 0;
    private $branchData;
    private const CHUNK_SIZE = 500;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->path = public_path('master_data_db/branches.json');

        if (!File::exists($this->path)) {
            abort(404, "File not found.");
        }

        $stream = fopen($this->path, 'r');
        $parser = new Parser($stream, $this);
        $parser->parse();
        fclose($stream);

        // Insert any remaining items that didn't form a full chunk
        if (!empty($this->branchesToInsert)) {
            Branch::insert($this->branchesToInsert);
        }
    }

    // Listener methods for the parser
    public function startDocument() {}
    public function endDocument() {}
    public function startObject() {
        $this->objectDepth++;
        if ($this->inDataArray && $this->objectDepth === 3) {
            $this->branchData = [];
        }
    }

    public function endObject() {
        $this->objectDepth--;
        if ($this->inDataArray && $this->objectDepth === 2) {
            $this->processBranchData();
        }
    }

    public function startArray() {}
    public function endArray() {}

    public function key($key) {
        $this->currentKey = $key;
        if ($this->currentKey === 'data' && $this->objectDepth === 1) {
            $this->inDataArray = true;
        }
    }

    public function value($value) {
        if ($this->inDataArray && $this->objectDepth === 3 && $this->branchData !== null) {
            $this->branchData[$this->currentKey] = $value;
        }
    }

    private function processBranchData()
    {
        $item = $this->branchData;
        
        // Check if the required keys exist before trying to access them
        if (isset($item['account_code'], $item['region'], $item['channel'], $item['area_code'])) {
            $account = Account::where('account_code', $item['account_code'])->first();
            $region = Region::where('name', $item['region'])->first();
            $channel = Channel::where('code', $item['channel'])->first();
            $area = Area::where('code', $item['area_code'])->first();
    
            $this->branchesToInsert[] = [
                'account_id' => $account->id ?? NULL,
                'region_id' => $region->id ?? NULL,
                'area_id' => $area->id ?? NULL,
                'channel_id' => $channel->id ?? NULL,
                'branch_code' => $item['branch_code'],
                'branch_name' => $item['branch_name']
            ];
    
            // If we reach the chunk size, insert the batch
            if (count($this->branchesToInsert) >= self::CHUNK_SIZE) {
                Branch::insert($this->branchesToInsert);
                $this->branchesToInsert = []; // Reset the array
            }
        }
    }

    public function whitespace($whitespace) {}
}
