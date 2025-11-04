<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Models\Company;

class AddImagePathToExistingTenants extends Command
{
    protected $signature = 'tenants:add-image-path';
    protected $description = 'Add image_path column to items table for all tenant databases';

    public function handle()
    {
        $tenants = Company::all();
        
        foreach ($tenants as $tenant) {
            $dbName = $tenant->database_name;
            $this->line("Processing tenant DB: {$dbName}");

            Config::set('database.connections.tenant.database', $dbName);
            DB::purge('tenant');
            DB::reconnect('tenant');

            try {
                if (!Schema::connection('tenant')->hasTable('items')) {
                    $this->line(" - items table not found, skipping.");
                    continue;
                }

                if (!Schema::connection('tenant')->hasColumn('items', 'image_path')) {
                    Schema::connection('tenant')->table('items', function ($table) {
                        $table->string('image_path')->nullable()->after('unit_price');
                    });
                    $this->info(" - image_path column added successfully after unit_price");
                } else {
                    $this->line(" - image_path already exists");
                }
            } catch (\Exception $e) {
                $this->error(" - Error processing {$dbName}: " . $e->getMessage());
            }
        }

        $this->info('Migration completed for all tenant databases.');
    }
}