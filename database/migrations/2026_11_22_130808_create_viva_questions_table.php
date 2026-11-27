<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('viva_questions', function (Blueprint $table) {
            $table->id();

            // Question Information
            $table->text('question');

            // Question Category
            $table->string('category');

            // Active or Inactive Question
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('viva_questions');
    }
};
