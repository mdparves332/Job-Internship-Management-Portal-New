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
        Schema::create('complaints', function (Blueprint $table) {

            $table->id();

            // Complaint Reporter
            $table->string('reporter_type');
            $table->unsignedBigInteger('reporter_id');
            $table->string('reporter_name');

            // Accused Person or Company
            $table->string('accused_type');
            $table->unsignedBigInteger('accused_id');
            $table->string('accused_name');

            // Complaint Information
            $table->string('category');
            $table->text('description');

            // Admin Management
            $table->string('status')->default('Pending');
            $table->text('admin_response')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('complaints');
    }
};
