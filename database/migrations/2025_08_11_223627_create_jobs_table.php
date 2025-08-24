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
        Schema::create('jobs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->text('description');
            $table->text('requirements');
            $table->text('benefits')->nullable();
            $table->string('keywords');
            $table->string('location');
            $table->unsignedBigInteger('category_id')->nullable();
            $table->string('title');
            $table->string('salary-range')->nullable();
            $table->enum('work-type',['remote','on-site'])->default('on-site');
            $table->date('deadline')->nullable();
            $table->string('company-logo')->nullable();
            $table->enum('status',['approved','pending','rejected'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jobs');
    }
};
