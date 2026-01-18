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
         Schema::create('pricing_plans', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('description');
            $table->string('price');
            $table->string('billing_period')->nullable();
            $table->string('billing_cycle')->nullable();
            $table->boolean('highlight')->default(false);
            $table->json('features'); // Store features as a JSON array
            $table->string('button_label');
            $table->string('button_link');
            $table->string('button_variant')->default('solid');
            $table->timestamps();
         });


          
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pricing_plans');
    }
};
