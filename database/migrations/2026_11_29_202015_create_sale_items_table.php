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
        Schema::create('sale_items', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->integer('quantity')->default(1);
            $table->decimal('unit_price' , 10 ,2);
            $table->decimal('subtotal' , 10 ,2);
            $table->timestamps();
            $table->softDeletes();


            
              $table->uuid('sale_id');
            $table->foreign('sale_id')->references('id')->on('sales')->cascadeOnDelete();

            
              $table->uuid('product_id');
            $table->foreign('product_id')->references('id')->on('products')->cascadeOnDelete();


        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sale_items');
    }
};
