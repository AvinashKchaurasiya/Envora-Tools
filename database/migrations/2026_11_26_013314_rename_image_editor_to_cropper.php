<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('tools')->where('editor', 'image-editor')->where('name', 'Image Editor')
            ->update(['name' => 'Cropper']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('tools')->where('editor', 'image-editor')->where('name', 'Cropper')
            ->update(['name' => 'Image Editor']);
    }
};
