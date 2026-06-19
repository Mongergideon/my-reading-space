<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->string('course_code', 20)->nullable()->after('name');
            $table->string('color', 20)->default('#6366f1')->after('course_code');
            $table->string('icon', 50)->default('book')->after('color');
            $table->integer('question_count')->default(0)->after('icon');
        });
    }

    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn(['course_code', 'color', 'icon', 'question_count']);
        });
    }
};
