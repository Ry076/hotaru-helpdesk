
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assignments', function (Blueprint $table) {
            $table->id();

            // Relasi dengan tiket
            $table->foreignId('ticket_id')
                ->constrained('tickets')
                ->restrictOnDelete();

            // Petugas yang menerima tugas
            $table->foreignId('staff_id')
                ->constrained('users')
                ->restrictOnDelete();

            // Admin yang memberikan tugas
            $table->foreignId('assigned_by')
                ->constrained('users')
                ->restrictOnDelete();

            // Informasi penugasan
            $table->timestamp('assigned_at')->useCurrent();
            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assignments');
    }
};