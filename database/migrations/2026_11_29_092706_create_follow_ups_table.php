
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('follow_ups', function (Blueprint $table) {
            $table->id();

            // Resident relationship
            $table->foreignId('resident_id')
                ->constrained()
                ->restrictOnDelete();

            // BHW assigned to the follow-up
            $table->foreignId('user_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            // Follow-up Information
            $table->date('follow_up_date');
            $table->string('purpose');
            $table->text('instructions')->nullable();

            // Monitoring Status
            $table->enum('status', [
                'Pending',
                'Completed',
                'Missed'
            ])->default('Pending');

            $table->date('completed_date')->nullable();
            $table->text('remarks')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('follow_ups');
    }
};
