<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('viva_invitations', function (Blueprint $table) {

            $table->id();

            // Related Job Application
            $table->foreignId('job_application_id')
                ->unique()
                ->constrained('job_applications')
                ->cascadeOnDelete();

            // Viva Type: Offline or Online
            $table->string('viva_type');

            // Viva Schedule
            $table->date('viva_date');
            $table->time('viva_time');

            // Offline Viva Location
            $table->text('location')->nullable();

            // Additional Instructions
            $table->text('instructions')->nullable();

            // Online Viva Settings
            $table->unsignedInteger('duration_minutes')->default(15);
            $table->unsignedInteger('total_questions')->default(10);

            // Online Exam Timing
            $table->dateTime('started_at')->nullable();
            $table->dateTime('deadline_at')->nullable();
            $table->dateTime('submitted_at')->nullable();

            // Invitation Status
            $table->string('status')->default('Scheduled');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('viva_invitations');
    }
};
