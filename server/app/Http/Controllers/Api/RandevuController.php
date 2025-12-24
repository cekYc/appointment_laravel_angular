<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RandevuController extends Controller
{
    // Telefon ile randevu sorgulama
    public function sorgulaTelefon(Request $request)
    {
        $request->validate([
            'telefon' => 'required|string|max:30',
        ]);

        $randevular = DB::table('randevular')
            ->join('isletmeler', 'randevular.isletme_id', '=', 'isletmeler.isletme_id')
            ->join('calisanlar', 'randevular.calisan_id', '=', 'calisanlar.calisan_id')
            ->where('randevular.telefon', $request->telefon)
            ->select(
                'randevular.randevu_id',
                'randevular.telefon',
                'isletmeler.isim as isletme_isim',
                'calisanlar.ad as calisan_ad',
                'calisanlar.soyad as calisan_soyad',
                'randevular.baslangic_zamani',
                'randevular.bitis_zamani',
                'randevular.durum'
            )
            ->orderBy('randevular.baslangic_zamani', 'desc')
            ->get();

        if ($randevular->isEmpty()) {
            return response()->json(['message' => 'Randevu bulunamadı.'], 404);
        }

        return response()->json(['randevular' => $randevular]);
    }

    // Tüm randevuları listele
    public function index(Request $request)
    {
        $query = DB::table('randevular')
            ->join('isletmeler', 'randevular.isletme_id', '=', 'isletmeler.isletme_id')
            ->join('calisanlar', 'randevular.calisan_id', '=', 'calisanlar.calisan_id')
            ->select(
                'randevular.*',
                'isletmeler.isim as isletme_isim',
                'calisanlar.ad as calisan_ad',
                'calisanlar.soyad as calisan_soyad'
            );

        if ($request->has('isletme_id')) {
            $query->where('randevular.isletme_id', $request->isletme_id);
        }
        if ($request->has('calisan_id')) {
            $query->where('randevular.calisan_id', $request->calisan_id);
        }
        if ($request->has('durum')) {
            $query->where('randevular.durum', $request->durum);
        }
        if ($request->has('tarih')) {
            $query->whereDate('randevular.baslangic_zamani', $request->tarih);
        }

        $randevular = $query->orderBy('baslangic_zamani', 'asc')->get();

        return response()->json(['randevular' => $randevular]);
    }

    // Yeni randevu oluştur
    public function store(Request $request)
    {
        $data = $request->validate([
            'isletme_id' => 'required|integer|exists:isletmeler,isletme_id',
            'calisan_id' => 'required|integer|exists:calisanlar,calisan_id',
            'telefon' => 'required|string|max:30',
            'alan_kisi' => 'nullable|string|max:100',
            'yapilacak_islem' => 'nullable|string|max:50',
            'baslangic_zamani' => 'required|date',
            'bitis_zamani' => 'required|date|after:baslangic_zamani',
        ]);

        return DB::transaction(function() use ($data) {
            $conflicts = DB::table('randevular')
                ->where('calisan_id', $data['calisan_id'])
                ->where(function($q) use ($data) {
                    $q->where('baslangic_zamani', '<', $data['bitis_zamani'])
                      ->where('bitis_zamani', '>', $data['baslangic_zamani']);
                })
                ->lockForUpdate()
                ->count();

            if ($conflicts > 0) {
                return response()->json(['message' => 'Seçilen zaman aralığı dolu.'], 409);
            }

            $id = DB::table('randevular')->insertGetId([
                'isletme_id' => $data['isletme_id'],
                'calisan_id' => $data['calisan_id'],
                'telefon' => $data['telefon'],
                'alan_kisi' => $data['alan_kisi'] ?? null,
                'yapilacak_islem' => $data['yapilacak_islem'] ?? null,
                'artis_miktari' => 0,
                'baslangic_zamani' => $data['baslangic_zamani'],
                'bitis_zamani' => $data['bitis_zamani'],
                'durum' => 'beklemede',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return response()->json(['randevu_id' => $id], 201);
        });
    }

    // Randevu güncelle
    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'durum' => 'required|string|in:beklemede,onaylandi,iptal',
        ]);

        $affected = DB::table('randevular')
            ->where('randevu_id', $id)
            ->update([
                'durum' => $data['durum'],
                'updated_at' => now(),
            ]);

        if ($affected === 0) {
            return response()->json(['message' => 'Randevu bulunamadı.'], 404);
        }

        return response()->json(['message' => 'Randevu durumu güncellendi.']);
    }

    // Randevu sil
    public function destroy($id)
    {
        $affected = DB::table('randevular')
            ->where('randevu_id', $id)
            ->delete();

        if ($affected === 0) {
            return response()->json(['message' => 'Randevu bulunamadı.'], 404);
        }

        return response()->json(['message' => 'Randevu silindi.']);
    }
}
