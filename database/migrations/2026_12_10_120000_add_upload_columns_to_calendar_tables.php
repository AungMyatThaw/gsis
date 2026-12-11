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
        Schema::table('calendar_categories', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique()->after('name');
        });

        Schema::table('academic_calendars', function (Blueprint $table) {
            $table->string('folder', 250)->nullable()->after('title');
            $table->string('pdf_path', 500)->nullable()->after('folder');
            $table->string('image_path', 500)->nullable()->after('pdf_path');
            $table->timestamp('updated_at')->nullable()->after('created_at');
            $table->string('file_path', 500)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('academic_calendars', function (Blueprint $table) {
            $table->dropColumn(['folder', 'pdf_path', 'image_path', 'updated_at']);
        });

        Schema::table('calendar_categories', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn('slug');
        });
    }
};
