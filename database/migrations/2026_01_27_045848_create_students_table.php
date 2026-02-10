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
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('guardian_name')->nullable();
            $table->string('contact')->nullable();
            $table->string('guardian_contact')->nullable();
            $table->string('institute_name')->nullable();
            $table->string('department')->nullable();
            $table->string('course')->nullable();
            $table->text('address')->nullable();
            $table->string('photo')->nullable();
            $table->boolean('can_view_fees')->default(true);
            $table->boolean('can_request_leave')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
