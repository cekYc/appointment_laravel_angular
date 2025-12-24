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
        Schema::table('calisanlar', function (Blueprint $table) {
            $table->unsignedBigInteger('isletme_id')->nullable()->after('calisan_id');
            $table->foreign('isletme_id')->references('isletme_id')->on('isletmeler')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('calisanlar', function (Blueprint $table) {
            $table->dropForeign(['isletme_id']);
            $table->dropColumn('isletme_id');
        });
    }
};
