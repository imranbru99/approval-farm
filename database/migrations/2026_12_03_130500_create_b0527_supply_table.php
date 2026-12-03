<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0527_supply', function (Blueprint $table) {
            $table->id();
            $table->string('supplier_name');
            $table->string('sku_code');
            $table->unsignedInteger('lead_days')->default(0);
            $table->string('contact_name');
            $table->date('contract_until')->nullable();
            $table->text('supply_note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0527_supply');
    }
};
