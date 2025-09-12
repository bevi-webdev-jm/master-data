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
        Schema::create('accounts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('business_unit_id')->nullable();
            $table->unsignedBigInteger('discount_id')->nullable();
            $table->unsignedBigInteger('price_code_id')->nullable();
            $table->unsignedBigInteger('invoice_term_id')->nullable();
            $table->string('account_code');
            $table->string('account_name');
            $table->string('short_name')->nullable();
            $table->timestamps();

            $table->foreign('business_unit_id')
                ->references('id')->on('business_units')
                ->onDelete('cascade');

            $table->foreign('discount_id')
                ->references('id')->on('discounts')
                ->onDelete('cascade');

            $table->foreign('price_code_id')
                ->references('id')->on('price_codes')
                ->onDelete('cascade');

            $table->foreign('invoice_term_id')
                ->references('id')->on('invoice_terms')
                ->onDelete('cascade');

            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounts');
    }
};
