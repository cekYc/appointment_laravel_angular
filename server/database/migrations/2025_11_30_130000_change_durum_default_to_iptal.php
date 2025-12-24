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
        Schema::table('randevular', function (Blueprint $table) {
            $table->string('durum', 20)->default('iptal')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('randevular', function (Blueprint $table) {
            $table->string('durum', 20)->default('beklemede')->change();
        });
    }
};
