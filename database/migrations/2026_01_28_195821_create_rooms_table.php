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
            $table->foreignId('category_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->string('name'); // e.g. Single Room - A1
            $table->integer('total_space')->nullable(); // in sq ft
            $table->integer('floor');
            $table->integer('number_of_rooms');
            $table->string('room_no'); // <-- after number_of_rooms
            $table->boolean('attached_bathroom')->default(false);
            $table->decimal('price', 10, 2);
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->enum('status', ['available', 'booked'])->default('available');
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


//  $table->string('room_no')->unique();
//             $table->integer('capacity');
//             $table->integer('occupied')->default(0);
//             $table->boolean('is_locked')->default(false);
//             $table->string('category');                  // AC / Non-AC / Single / Double
//             $table->decimal('fee_per_bed', 8, 2);
//             $table->enum('status', ['available', 'full'])
//                   ->default('available');