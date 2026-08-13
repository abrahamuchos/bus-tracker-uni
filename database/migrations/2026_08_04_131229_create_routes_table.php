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
        Schema::create('routes', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('polyline_encoded');

            $table->string('origin_name')->nullable();
            $table->decimal('origin_lat', 10 , 7);
            $table->decimal('origin_lng', 10 , 7);

            $table->string('destination_name')->nullable();
            $table->decimal('destination_lat', 10 , 7);
            $table->decimal('destination_lng', 10 , 7);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('routes');
    }
};
