<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('viva_invitation_questions', function (Blueprint $table) {
            $table->id();

            // Viva Invitation
            $table->foreignId('viva_invitation_id')
                ->constrained('viva_invitations')
                ->cascadeOnDelete();

            // Selected Question
            $table->foreignId('viva_question_id')
                ->constrained('viva_questions')
                ->restrictOnDelete();

            // Question Order
            $table->unsignedInteger('question_order');

            // Student Answer
            $table->longText('answer')->nullable();

            // Answer Submission Time
            $table->dateTime('answered_at')->nullable();

            $table->timestamps();

            // Same question cannot be assigned twice in one Viva
            $table->unique(
                ['viva_invitation_id', 'viva_question_id'],
                'viva_invitation_question_unique'
            );

            // Avoid duplicate question order in one Viva
            $table->unique(
                ['viva_invitation_id', 'question_order'],
                'viva_invitation_order_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('viva_invitation_questions');
    }
};
