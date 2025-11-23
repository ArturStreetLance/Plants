<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plant_plant_protection_product', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('plant_id');
            $table->unsignedBigInteger('plant_protection_product_id');
            $table->timestamps();

            $table->foreign('plant_id', 'ppp_plant_fk')
                ->references('id')
                ->on('plants')
                ->onDelete('cascade');
            $table->foreign('plant_protection_product_id', 'ppp_product_fk')
                ->references('id')
                ->on('plant_protection_products')
                ->onDelete('cascade');

            $table->unique(['plant_id', 'plant_protection_product_id'], 'plant_product_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plant_plant_protection_product');
    }
};
