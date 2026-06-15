<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('contract_no')->unique();
            $table->string('branch_no')->nullable();
            $table->string('department')->nullable();
            $table->string('person')->nullable();
            $table->string('estimate_no')->nullable();
            $table->string('invoice_no')->nullable();
            $table->string('client_code')->nullable();
            $table->string('client_name')->nullable();
            $table->string('site_code')->nullable();
            $table->string('site_name')->nullable();
            $table->string('project_name');
            $table->string('work_type'); // 修理,点整,機器,工事
            $table->decimal('contract_amount', 12, 2);
            $table->decimal('cost_amount', 12, 2)->nullable();
            $table->decimal('actual_cost', 12, 2)->nullable();
            $table->decimal('profit_rate', 5, 4)->nullable();
            $table->integer('issue_month')->nullable();
            $table->date('work_complete_date')->nullable();
            $table->date('payment_due_date')->nullable();
            $table->date('payment_date')->nullable();
            $table->date('sales_date')->nullable();
            $table->string('po_number')->nullable();
            $table->string('closing_date', 10)->nullable();
            $table->string('decision', 10)->nullable();
            $table->string('status')->default('open');
            $table->timestamps();
        });
    }
    public function down() { Schema::dropIfExists('orders'); }
};