<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            SettingsSeeder::class,
            CatalogueSeeder::class,
            WordpressContentSeeder::class,
            MenuAndRedirectSeeder::class,
            EmailTemplateSeeder::class,
            DesignUpgradeSeeder::class,
            SuperAdminSeeder::class,
        ]);
    }
}
