<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('finance_records', function (Blueprint $table) {
            $table->id();

             $table->string('subject')->nullable();
            $table->string('head')->nullable();
            $table->integer('month')->nullable();
            $table->integer('s_no')->nullable();
            $table->string('dr_cr_code')->nullable();
            $table->string('head_code')->nullable();
            $table->string('program')->nullable();
            $table->string('project')->nullable();
            $table->string('sub_project')->nullable();
            $table->string('object')->nullable();
            $table->string('item')->nullable();
            $table->string('funding')->nullable();
            $table->string('dr_cr')->nullable();
            $table->decimal('cash_xe', 15, 2)->nullable();
            $table->string('head_account')->nullable();
            $table->string('imprest_acc_no')->nullable();
            $table->decimal('cash', 15, 2)->nullable();
            $table->decimal('xe', 15, 2)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('finance_records');
    }
};
