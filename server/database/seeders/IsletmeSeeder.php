<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Isletme;
use App\Models\Calisan;

class IsletmeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $isletme = Isletme::create([
            'isim' => 'Örnek İşletme',
            'telefon' => '05001234567',
            'adres' => 'Test Mah. No:1',
            'zaman_artisi' => 0,
        ]);

        // Var olan çalışanlara bu işletmeyi ata (eğer isletme_id boşsa)
        Calisan::whereNull('isletme_id')->update(['isletme_id' => $isletme->isletme_id]);
    }
}
