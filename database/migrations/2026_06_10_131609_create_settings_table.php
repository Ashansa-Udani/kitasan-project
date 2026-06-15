<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->text('value')->nullable();
        });
        DB::table('settings')->insert([
            ['key' => 'min_profit_rate', 'value' => '0.20'],
            ['key' => 'company_name', 'value' => '株式会社 北三工業'],
        ]);
    }
    public function down() { Schema::dropIfExists('settings'); }
};