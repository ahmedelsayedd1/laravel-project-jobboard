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
            $table->foreignId('user_id')->constrained()->cascadeOnDeleteOnDelete();
            $table->foreignId('job_id')->constrained()->cascadeOnDelete();
            $table->string('resume_path')->nullable();
            $table->string('resume_original_name')->nullable();
            $table->text('cover-letter')->nullable();
            $table->string('candidate-name');
            $table->string('candidate-phone')->nullable();
            $table->string('candidate-email');
            $table->enum('status',['approved','pending','rejected'])->default('pending');
            $table->timestamps();

            $table->unique(['job_id','candidate-email']);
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
