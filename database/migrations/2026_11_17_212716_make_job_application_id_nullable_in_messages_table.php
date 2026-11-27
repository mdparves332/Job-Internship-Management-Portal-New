<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('messages', function (Blueprint $table) {

            // Remove Job Application Foreign Key
            $table->dropForeign(['job_application_id']);

            // Make Job Application ID Optional
            $table->unsignedBigInteger('job_application_id')
                ->nullable()
                ->change();

        });
    }

    public function down(): void
    {
        Schema::table('messages', function (Blueprint $table) {

            // Restore the original relationship
            $table->unsignedBigInteger('job_application_id')
                ->nullable(false)
                ->change();

            $table->foreign('job_application_id')
                ->references('id')
                ->on('job_applications')
                ->cascadeOnDelete();

        });
    }
};
