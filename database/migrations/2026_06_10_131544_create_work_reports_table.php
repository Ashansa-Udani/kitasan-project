<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('work_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            $table->string('report_no')->unique();
            $table->date('report_date');
            $table->date('work_date_start');
            $table->date('work_date_end');
            $table->string('worker_name');
            $table->text('work_description');
            $table->text('equipment_info')->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();
        });
    }
    public function down() { Schema::dropIfExists('work_reports'); }
};