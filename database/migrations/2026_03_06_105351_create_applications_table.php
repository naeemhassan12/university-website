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
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('father_name')->nullable();
            $table->string('cnic')->nullable();
            $table->date('dob')->nullable();
            $table->string('email');
            $table->string('phone');
            $table->string('qualification')->nullable();
            $table->string('board')->nullable();
            $table->integer('passing_year')->nullable();
            $table->integer('total_marks')->nullable();
            $table->integer('obtained_marks')->nullable();
            $table->string('department')->nullable();
            $table->string('program');
            $table->string('status')->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
