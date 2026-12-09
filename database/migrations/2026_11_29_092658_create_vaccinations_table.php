
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vaccinations', function (Blueprint $table) {
            $table->id();

            // Resident relationship
            $table->foreignId('resident_id')
                ->constrained()
                ->restrictOnDelete();

            // Vaccination Information
            $table->string('vaccine_name');
            $table->string('dose')->nullable();
            $table->date('vaccination_date');
            $table->date('next_dose_date')->nullable();

            // Administration Details
            $table->string('administered_by')->nullable();
            $table->string('health_facility')->nullable();

            // Status and Notes
            $table->enum('status', [
                'Completed',
                'Pending',
                'Missed'
            ])->default('Completed');

            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vaccinations');
    }
};
