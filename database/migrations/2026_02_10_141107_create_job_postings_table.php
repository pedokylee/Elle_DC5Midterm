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
        Schema::create('job_postings', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('company');
            $table->text('description');
            $table->string('location');
            $table->string('salary_range')->nullable();
            $table->enum('employment_type', ['Full-time', 'Part-time', 'Contract', 'Remote', 'Internship']);
            $table->string('category')->nullable();
            $table->text('requirements')->nullable();
            $table->text('benefits')->nullable();
            $table->foreignId('posted_by')->constrained('users')->onDelete('cascade');
            $table->enum('status', ['active', 'inactive', 'closed', 'draft'])->default('active');
            $table->integer('views_count')->default(0);
            $table->integer('applications_count')->default(0);
            $table->boolean('is_featured')->default(false);
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_postings');
    }
};