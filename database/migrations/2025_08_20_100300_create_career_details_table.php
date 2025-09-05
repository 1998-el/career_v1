<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('career_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('current_job_title')->nullable();
            $table->string('current_company')->nullable();
            $table->integer('years_of_experience')->default(0);
            $table->string('industry')->nullable();
            $table->json('skills')->nullable();
            $table->string('education_level')->nullable();
            $table->json('certifications')->nullable();
            $table->json('preferred_job_types')->nullable();
            $table->integer('salary_expectation')->nullable();
            $table->string('location_preference')->nullable();
            $table->enum('remote_work_preference', ['onsite', 'remote', 'hybrid', 'flexible'])->default('flexible');
            $table->text('career_goals')->nullable();
            $table->string('resume_path')->nullable();
            $table->string('portfolio_url')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('career_details');
    }
};
