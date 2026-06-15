<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('estimates', function (Blueprint $table) {
            $table->id();
            $table->string('estimate_no')->unique();
            $table->string('branch_no')->nullable();
            $table->string('rank_code', 5)->nullable();
            $table->integer('order_month')->nullable();
            $table->integer('sales_month')->nullable();
            $table->string('client_name')->nullable();
            $table->string('site_name')->nullable();
            $table->string('work_name');
            $table->string('contract_type')->nullable(); // 保守,修理,工事,機器,点検整備
            $table->string('estimator')->nullable();
            $table->decimal('amount_estimate', 12, 2)->nullable();
            $table->decimal('cost_estimate', 12, 2)->nullable();
            $table->decimal('gross_profit_estimate', 12, 2)->nullable();
            $table->decimal('amount_decided', 12, 2)->nullable();
            $table->decimal('gross_profit_decided', 12, 2)->nullable();
            $table->date('created_date')->nullable();
            $table->text('follow_up')->nullable();
            $table->text('remarks')->nullable();
            $table->string('status')->default('draft');
            $table->timestamps();
        });
    }
    public function down() { Schema::dropIfExists('estimates'); }
};