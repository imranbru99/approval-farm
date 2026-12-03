<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0527_record', function (Blueprint $table) {
            $table->id();
            $table->string('field_code');
            $table->string('crop_name');
            $table->boolean('irrigated')->default(false);
            $table->decimal('balance_due', 12, 2)->default(0);
            $table->date('renewal_on')->nullable();
            $table->string('source_name');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0527_record');
    }
};
