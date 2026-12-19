
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();

            // Identitas tiket
            $table->string('ticket_number')->unique();

            // Relasi dengan tabel lain
            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('category_id')
                ->constrained('categories')
                ->restrictOnDelete();

            $table->foreignId('priority_id')
                ->constrained('priorities')
                ->restrictOnDelete();

            // Informasi keluhan
            $table->string('subject');
            $table->text('description');

            // Status tiket
            $table->string('status')->default('open');

            // Waktu penyelesaian
            $table->timestamp('resolved_at')->nullable();
            $table->timestamp('closed_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};