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

            // Foreign key ke tabel users (default dari constrained())
            $table->foreignId('user_id')
                  ->constrained()
                  ->onDelete('cascade');

            // Foreign key ke tabel job_vacancies
            $table->foreignId('job_id')
                  ->constrained('job_vacancies')
                  ->onDelete('cascade');

            // File CV (nama/filepath), status, dan timestamp
            $table->string('cv'); // file CV
            $table->string('status')->default('Pending');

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
