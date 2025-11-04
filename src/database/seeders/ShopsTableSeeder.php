<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ShopsTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('shops')->insert([
            [
                'name' => 'Shop 1',
                'db_host' => '127.0.0.1',
                'db_port' => '3306',
                'db_name' => 'shop1_db',
                'db_username' => 'root',
                'db_password' => 'password',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Shop 2',
                'db_host' => '127.0.0.1',
                'db_port' => '3306',
                'db_name' => 'shop2_db',
                'db_username' => 'root',
                'db_password' => 'password',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
