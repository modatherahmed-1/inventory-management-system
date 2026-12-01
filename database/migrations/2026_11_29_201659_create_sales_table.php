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
        Schema::create('sales', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->decimal('total_amount' , 10 ,2);
            $table->string('status')->default('pending');
            $table->timestamps();
            $table->softDeletes();


              $table->uuid('customer_id')->nullable();

            $table->foreign('customer_id')->references('id')->on('customers')->nullOnDelete();


           $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};
