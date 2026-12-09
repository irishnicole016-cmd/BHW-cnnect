
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('home_visits', function (Blueprint $table) {
            $table->id();

            // Resident relationship
            $table->foreignId('resident_id')
                ->constrained()
                ->restrictOnDelete();

            // Assigned BHW
            $table->foreignId('user_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            // Home Visit Information
            $table->date('visit_date');
            $table->time('visit_time')->nullable();
            $table->string('visit_purpose');
            $table->text('observations')->nullable();
            $table->text('assistance_provided')->nullable();

            // Visit Status
            $table->enum('status', [
                'Scheduled',
                'Completed',
                'Cancelled'
            ])->default('Scheduled');

            $table->text('remarks')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('home_visits');
    }
};
