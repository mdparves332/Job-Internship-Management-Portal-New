<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admin_messages', function (Blueprint $table) {
            $table->id();

            // Message Receiver
            $table->string('recipient_type'); // Student or Company
            $table->unsignedBigInteger('recipient_id');
            $table->string('recipient_name');

            // Message Information
            $table->string('message_type')->default('Message'); // Message or Warning
            $table->string('subject');
            $table->text('message');

            // Read Status
            $table->boolean('is_read')->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admin_messages');
    }
};
