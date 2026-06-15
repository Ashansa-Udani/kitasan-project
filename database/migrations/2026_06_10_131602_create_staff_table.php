<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        Schema::create('staff', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->boolean('available')->default(true);
            $table->timestamps();
        });
        // Insert default staff
        DB::table('staff')->insert([
            ['name' => '北風', 'available' => true],
            ['name' => '北風友美', 'available' => true],
        ]);
    }
    public function down() { Schema::dropIfExists('staff'); }
};