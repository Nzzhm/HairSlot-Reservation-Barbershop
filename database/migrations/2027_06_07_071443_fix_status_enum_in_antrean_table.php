<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB; // ← tambahkan ini

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE antrean MODIFY COLUMN status ENUM('menunggu','sedang_dilayani','finishing','selesai') DEFAULT 'menunggu'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE antrean MODIFY COLUMN status ENUM('menunggu','sedang dilayani','finishing','selesai') DEFAULT 'menunggu'");
    }
};