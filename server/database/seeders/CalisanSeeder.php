<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Calisan;

class CalisanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Calisan::create([
            'ad' => 'Ahmet',
            'soyad' => 'Yılmaz',
            'baslangic_saati' => '09:00:00',
            'bitis_saati' => '17:00:00',
        ]);
    }
}
