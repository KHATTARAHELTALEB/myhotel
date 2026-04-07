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
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
             $table->string('photo')->nullable();
            $table->integer("room_number");
            $table->string("type");
            $table->integer("price_per_night");
    $table->foreignId('statu_id')->default(1)->constrained()->onDelete('cascade');

            $table->string("floor");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
