<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('library_folder', function (Blueprint $table) {
            $table->index(['access_type', 'folder_name'], 'library_folder_type_name_idx');
            $table->index(['access_type', 'created_at'], 'library_folder_type_created_idx');
        });

        Schema::table('libraries', function (Blueprint $table) {
            $table->index(['library_folder_id', 'book_name'], 'libraries_folder_book_name_idx');
            $table->index(['library_folder_id', 'created_at'], 'libraries_folder_created_idx');
        });
    }

    public function down(): void
    {
        Schema::table('libraries', function (Blueprint $table) {
            $table->dropIndex('libraries_folder_book_name_idx');
            $table->dropIndex('libraries_folder_created_idx');
        });

        Schema::table('library_folder', function (Blueprint $table) {
            $table->dropIndex('library_folder_type_name_idx');
            $table->dropIndex('library_folder_type_created_idx');
        });
    }
};
