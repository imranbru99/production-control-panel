<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0201_supply', function (Blueprint $table) {
            $table->id();
            $table->string('item_name');
            $table->unsignedInteger('pack_qty')->default(0);
            $table->unsignedInteger('lead_days')->default(0);
            $table->boolean('preferred')->default(false);
            $table->string('contact_name');
            $table->string('tax_number');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0201_supply');
    }
};
