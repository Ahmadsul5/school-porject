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
    Schema::create('timetable_lessons', function (Blueprint $table) {
        $table->id();
        $table->foreignId('timetable_id')
            ->constrained('timetables')
            ->cascadeOnDelete();
        $table->string('day');
        $table->unsignedTinyInteger('period');
        $table->string('subject')->nullable();
        $table->timestamps();
        $table->unique(['timetable_id', 'day', 'period']);
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('timetable_lessons');
    }
};
