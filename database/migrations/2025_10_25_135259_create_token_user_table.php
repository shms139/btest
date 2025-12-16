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

        Schema::create('token_user', function (Blueprint $table) {
            $table->id();
            $table->uuid('user_id');
            $table->uuid('uu_id')->unique(); // UUID للتوكن
            $table->string('token')->unique(); // التوكن المشفر
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('token_user');

    }
};
