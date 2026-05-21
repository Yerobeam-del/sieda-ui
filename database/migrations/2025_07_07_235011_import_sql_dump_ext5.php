<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

return new class extends Migration
{
    public function up(): void
    {
        $path = database_path('db_hutauruk5.sql');
        $sql = File::get($path);

        DB::unprepared($sql);
    }

    public function down(): void
    {
        // Optional: bisa DROP TABLE jika ingin rollback
        // DB::statement('DROP TABLE IF EXISTS users');
    }
};
