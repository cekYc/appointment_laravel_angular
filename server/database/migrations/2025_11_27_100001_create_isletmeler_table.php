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
        Schema::create('isletmeler', function (Blueprint $table) {
            $table->bigIncrements('isletme_id');
            $table->string('isim', 255);
            $table->string('telefon', 30)->nullable();
            $table->string('adres', 255)->nullable();
            // calisan_id nullable, ilişki calisanlar.calisan_id ile
            $table->unsignedBigInteger('calisan_id')->nullable();
            // zaman artışı (dakika cinsinden)
            $table->integer('zaman_artisi')->unsigned()->default(0);
            $table->timestamps();

            $table->foreign('calisan_id')
                ->references('calisan_id')
                ->on('calisanlar')
                ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('isletmeler', function (Blueprint $table) {
            $table->dropForeign(['calisan_id']);
        });
        Schema::dropIfExists('isletmeler');
    }
};
