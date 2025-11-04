<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // 'tenant' সংযোগ ব্যবহার করে বিদ্যমান 'items' টেবিল আপডেট করুন
        Schema::connection('tenant')->table('items', function (Blueprint $table) {
            // FIX: 'unit_price' কলামের পরে image_path যোগ করা হলো
            $table->string('image_path')->nullable()->after('unit_price'); 
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('tenant')->table('items', function (Blueprint $table) {
            $table->dropColumn('image_path');
        });
    }
};

