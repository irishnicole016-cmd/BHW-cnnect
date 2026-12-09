
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('residents', function (Blueprint $table) {
            $table->id();

            // Household relationship/Cnnrcts
            $table->foreignId('household_id')
                ->constrained()
                ->cascadeOnDelete();

            // Personal Information
            $table->string('first_name');
            $table->string('middle_name')->nullable();
            $table->string('last_name');
            $table->string('suffix')->nullable();
            $table->date('birth_date');
            $table->enum('sex', ['Male', 'Female']);
            $table->string('civil_status')->nullable();

            // Contact Information
            $table->string('contact_number')->nullable();
            $table->string('address')->nullable();

            // Additional Information
            $table->string('occupation')->nullable();
            $table->string('emergency_contact')->nullable();
            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('residents');
    }
};
