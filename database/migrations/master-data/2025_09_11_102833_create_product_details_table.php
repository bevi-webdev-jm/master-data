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
        Schema::create('product_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_id')->nullable();
            $table->unsignedBigInteger('business_unit_id')->nullable();
            $table->decimal('weight', 10, 2)->nullable();
            $table->decimal('volume', 10, 2)->nullable();
            $table->integer('pallet')->nullable();
            $table->string('stock_uom')->nullable();
            $table->string('order_uom')->nullable();
            $table->string('other_uom')->nullable();
            $table->integer('order_uom_conversion')->nullable();
            $table->integer('other_uom_conversion')->nullable();
            $table->string('order_uom_operation')->nullable();
            $table->string('other_uom_operation')->nullable();
            $table->timestamps();

            $table->foreign('product_id')
                ->references('id')->on('products')
                ->onDelete('cascade');

            $table->foreign('business_unit_id')
                ->references('id')->on('business_units')
                ->onDelete('cascade');

            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_details');
    }
};
