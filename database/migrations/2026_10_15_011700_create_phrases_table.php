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
        Schema::create('phrases', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('level')->default(3)->index();
            $table->unsignedTinyInteger('stage')->default(1)->index();
            $table->string('text', 255);
            $table->string('emoji', 32);
            $table->boolean('is_sensible')->default(true)->index();
            $table->string('fun_feedback', 255)->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('phrases');
    }
};
