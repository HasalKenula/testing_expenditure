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
        Schema::create('supplementary_records', function (Blueprint $table) {
            $table->id();

             $table->string('order_number')->nullable();
        $table->integer('year')->nullable();
        $table->string('month')->nullable();

        $table->string('head')->nullable();
        $table->string('program')->nullable();
        $table->string('project')->nullable();
        $table->string('subproject')->nullable();

        $table->string('object')->nullable();
        $table->string('subobject')->nullable();

        $table->decimal('fr66p', 15, 2)->default(0);
        $table->decimal('fr66m', 15, 2)->default(0);

        $table->decimal('supplementary_amount', 15, 2)->default(0);
        
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('supplementary_records');
    }
};
