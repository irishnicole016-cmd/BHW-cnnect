
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('health_visits', function (Blueprint $table) {
            $table->id();

            // Resident relationship
            $table->foreignId('resident_id')
                ->constrained()
                ->restrictOnDelete();

            // BHW who recorded the visit
            $table->foreignId('user_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            // Visit Information
            $table->date('visit_date');
            $table->string('visit_type');
            $table->text('reason_for_visit')->nullable();
            $table->text('observations')->nullable();
            $table->text('action_taken')->nullable();

            // Referral Information
            $table->boolean('referred')->default(false);
            $table->string('referral_facility')->nullable();

            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('health_visits');
    }
};
