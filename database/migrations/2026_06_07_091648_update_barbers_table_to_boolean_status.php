<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('barbers', function (Blueprint $table) {
            $table->dropColumn('status');
        });

        Schema::table('barbers', function (Blueprint $table) {
            $table->boolean('aktif')->default(true)->after('nama');
        });
    }

    public function down(): void
    {
        Schema::table('barbers', function (Blueprint $table) {
            $table->dropColumn('aktif');
            $table->enum('status', ['tersedia', 'melayani', 'istirahat'])->default('tersedia');
        });
    }
};