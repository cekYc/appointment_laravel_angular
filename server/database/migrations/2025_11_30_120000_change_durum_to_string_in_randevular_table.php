<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Önce boolean'ı integer'a çevir, sonra string'e
        Schema::table('randevular', function (Blueprint $table) {
            $table->string('durum', 20)->default('beklemede')->change();
        });

        // Mevcut 0/1 değerlerini string'e çevir
        DB::table('randevular')->where('durum', '0')->update(['durum' => 'beklemede']);
        DB::table('randevular')->where('durum', '1')->update(['durum' => 'onaylandi']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('randevular', function (Blueprint $table) {
            $table->boolean('durum')->default(false)->change();
        });
    }
};
