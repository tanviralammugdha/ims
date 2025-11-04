<?php


namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Models\Company; // adjust model namespace

class AddImagePathToExistingTenants extends Command
{
    protected $signature = 'tenants:add-image-path';
    protected $description = 'Add image_path column to items table for all tenant databases if missing';

    public function handle()
    {
        $tenants = Company::all(); // প্রতিটি কোম্পানির DB নাম ফিল্ড ধরবে
        foreach ($tenants as $tenant) {
            $dbName = $tenant->db_name; // আপনার ফিল্ড নাম অনুযায়ী বদলান

            $this->line("Processing tenant DB: {$dbName}");

            Config::set('database.connections.tenant.database', $dbName);
            DB::purge('tenant');
            DB::reconnect('tenant');

            try {
                if (! Schema::connection('tenant')->hasTable('items')) {
                    $this->line(" - items table not found, skipping.");
                    continue;
                }

                if (! Schema::connection('tenant')->hasColumn('items', 'image_path')) {
                    Schema::connection('tenant')->table('items', function ($table) {
                        $table->string('image_path')->nullable()->after('some_column'); // adjust after column
                    });
                    $this->info(" - image_path added to items");
                } else {
                    $this->line(" - image_path already exists");
                }
            } catch (\Exception $e) {
                $this->error(" - error on {$dbName}: " . $e->getMessage());
            }
        }

        $this->info('Done.');
    }
}