<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->string('recovery_pin')->nullable();
            $table->unsignedTinyInteger('recovery_pin_attempts')->default(0);
            $table->timestamp('recovery_pin_locked_until')->nullable();
        });

        Schema::table('companies', function (Blueprint $table) {
            $table->string('recovery_pin')->nullable();
            $table->unsignedTinyInteger('recovery_pin_attempts')->default(0);
            $table->timestamp('recovery_pin_locked_until')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn([
                'recovery_pin',
                'recovery_pin_attempts',
                'recovery_pin_locked_until',
            ]);
        });

        Schema::table('companies', function (Blueprint $table) {
            $table->dropColumn([
                'recovery_pin',
                'recovery_pin_attempts',
                'recovery_pin_locked_until',
            ]);
        });
    }
};
