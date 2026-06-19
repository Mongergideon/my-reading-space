<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_progress', function (Blueprint $table) {
            $table->id();
            $table->string('user_identifier', 100);
            $table->string('user_name', 100)->nullable();
            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade');
            $table->foreignId('section_id')->nullable()->constrained('sections')->onDelete('set null');
            $table->integer('total_attempts')->default(0);
            $table->decimal('best_score', 5, 2)->default(0);
            $table->decimal('avg_score', 5, 2)->default(0);
            $table->decimal('last_score', 5, 2)->default(0);
            $table->integer('total_questions_answered')->default(0);
            $table->integer('total_correct')->default(0);
            $table->timestamp('last_attempt_at')->nullable();
            $table->timestamps();

            $table->unique(['user_identifier', 'category_id', 'section_id'], 'unique_user_progress');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_progress');
    }
};
