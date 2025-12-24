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
        Schema::create('randevular', function (Blueprint $table) {
            $table->bigIncrements('randevu_id');
            $table->unsignedBigInteger('isletme_id');
            $table->unsignedBigInteger('calisan_id');
            // artış miktarı (dakika)
            $table->integer('artis_miktari')->unsigned()->default(0);
            $table->dateTime('baslangic_zamani');
            $table->dateTime('bitis_zamani')->nullable();
            $table->timestamps();

            $table->foreign('isletme_id')->references('isletme_id')->on('isletmeler')->onDelete('cascade');
            $table->foreign('calisan_id')->references('calisan_id')->on('calisanlar')->onDelete('cascade');

            $table->index(['calisan_id', 'baslangic_zamani']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('randevular', function (Blueprint $table) {
            $table->dropForeign(['isletme_id']);
            $table->dropForeign(['calisan_id']);
        });
        Schema::dropIfExists('randevular');
    }
};
