<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('antrean', function (Blueprint $table) {
            $table->enum('status', ['menunggu', 'sedang_dilayani', 'finishing', 'selesai'])
                  ->default('menunggu')
                  ->change();
        });
    }

    public function down(): void
    {
        Schema::table('antrean', function (Blueprint $table) {
            $table->enum('status', ['menunggu', 'selesai'])
                  ->default('menunggu')
                  ->change();
        });
    }
};