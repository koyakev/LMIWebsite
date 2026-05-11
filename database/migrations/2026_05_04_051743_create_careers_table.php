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
        Schema::create('careers', function (Blueprint $table) {
            $table->id();
            $table->string('position');
            $table->string('description');
            $table->text('qualifications');
            $table->integer('category');
            $table->integer('status')->default(1);
            $table->timestamps();
        });

        Schema::create('careers_category', function (Blueprint $table) {
            $table->id();
            $table->string('category');
            $table->integer('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('careers');
        Schema::dropIfExists('careers_category');
    }
};
