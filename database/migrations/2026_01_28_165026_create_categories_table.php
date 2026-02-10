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
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Single Room, Double Room, Dormitory
            $table->boolean('status')->default(1); // 1 = active
            // $table->unsignedBigInteger('featured_room_id')->nullable;
            // $table->foreign('featured_room_id')
            //       ->references('id')
            //       ->on('rooms')
            //       ->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
