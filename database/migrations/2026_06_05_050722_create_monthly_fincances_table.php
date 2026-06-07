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
        Schema::create('monthly_fincances', function (Blueprint $table) {
            $table->id();

             $table->string('subject')->nullable();
            $table->string('one_head')->nullable();
            $table->string('month')->nullable();
            $table->string('sn')->nullable();
            $table->string('dr_cr_code')->nullable();
            $table->string('two_head')->nullable();

            $table->string('program')->nullable();
            $table->string('project')->nullable();
            $table->string('sub_project')->nullable();
            $table->string('object')->nullable();
            $table->string('item')->nullable();
            $table->string('funding')->nullable();

            $table->string('dr_cr')->nullable();

            $table->decimal('cash_xe', 18, 2)->default(0);

            $table->string('three_head')->nullable();
            $table->string('imprest_acc_no')->nullable();

            $table->decimal('cash', 18, 2)->default(0);
            $table->decimal('xe', 18, 2)->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('monthly_fincances');
    }
};
