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
        Schema::create('discounts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('business_unit_id')->nullable();
            $table->string('discount_code');
            $table->string('description')->nullable();
            $table->decimal('discount_1', 5, 2)->default(0);
            $table->decimal('discount_2', 5, 2)->default(0);
            $table->decimal('discount_3', 5, 2)->default(0);
            $table->timestamps();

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
        Schema::dropIfExists('discounts');
    }
};
