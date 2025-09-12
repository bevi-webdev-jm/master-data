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
        Schema::create('price_code_products', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('price_code_id')->nullable();
            $table->unsignedBigInteger('business_unit_id')->nullable();
            $table->unsignedBigInteger('product_id')->nullable();
            $table->decimal('price', 15, 2)->default(0);
            $table->string('price_basis')->nullable();
            $table->string('currency')->nullable();
            $table->timestamps();

            $table->foreign('price_code_id')
                ->references('id')->on('price_codes')
                ->onDelete('cascade');

            $table->foreign('business_unit_id')
                ->references('id')->on('business_units')
                ->onDelete('cascade');
            
            $table->foreign('product_id')
                ->references('id')->on('products')
                ->onDelete('cascade');

            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('price_code_products');
    }
};
