<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([PermissionSeeder::class]);
        $this->call([RoleSeeder::class]);

        $this->call([CompanySeeder::class]);
        $this->call([UserSeeder::class]);

        $this->call([SystemSettingSeeder::class]);

        $this->call([BusinessUnitSeeder::class]);
        $this->call([AreaSeeder::class]);
        $this->call([ChannelSeeder::class]);
        $this->call([DiscountSeeder::class]);
        $this->call([RegionSeeder::class]);
        $this->call([InvoiceTermSeeder::class]);
        $this->call([ProductSeeder::class]);
        $this->call([PriceCodeSeeder::class]);
        $this->call([AccountSeeder::class]);
        // $this->call([BranchSeeder::class]);
    }
}
