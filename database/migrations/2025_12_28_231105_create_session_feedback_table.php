<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('session_feedback', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mentoring_session_id')->constrained('mentoring_sessions')->cascadeOnDelete()->unique();
            $table->unsignedTinyInteger('rating');
            $table->text('comment')->nullable();
            $table->string('resolution');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('session_feedback');
    }
};
