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
        Schema::create('calisanlar', function (Blueprint $table) {
            $table->bigIncrements('calisan_id');
            $table->string('ad', 100);
            $table->string('soyad', 100);
            $table->time('baslangic_saati')->nullable();
            $table->time('bitis_saati')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('calisanlar');
    }
};
