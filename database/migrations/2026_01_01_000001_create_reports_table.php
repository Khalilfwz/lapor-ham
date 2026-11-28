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
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();
            $table->string('ticket_code')->unique();
            $table->string('reporter_nik');
            $table->string('reporter_phone');
            $table->string('title');
            $table->string('category');
            $table->date('incident_date');
            $table->string('incident_location');
            $table->text('description');
            $table->string('evidence_path')->nullable();
            $table->string('status', 20)->default('pending')->index();
            $table->timestamps();

            $table->index('incident_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};