<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Calisan;

class CalisanController extends Controller
{
    public function index(Request $request)
    {
        $query = Calisan::with('isletme');

        if ($request->has('isletme_id')) {
            $query->where('isletme_id', $request->isletme_id);
        }

        $calisanlar = $query->get();

        return response()->json(['calisanlar' => $calisanlar]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'ad' => 'required|string|max:100',
            'soyad' => 'required|string|max:100',
            'isletme_id' => 'nullable|integer|exists:isletmeler,isletme_id',
            'baslangic_saati' => 'nullable|date_format:H:i:s',
            'bitis_saati' => 'nullable|date_format:H:i:s',
        ]);

        $calisan = Calisan::create([
            'ad' => $data['ad'],
            'soyad' => $data['soyad'],
            'isletme_id' => $data['isletme_id'] ?? null,
            'baslangic_saati' => $data['baslangic_saati'] ?? null,
            'bitis_saati' => $data['bitis_saati'] ?? null,
        ]);

        return response()->json(['calisan' => $calisan], 201);
    }

    public function destroy($isletme_id, $id)
    {
        $calisan = Calisan::where('calisan_id', $id)
            ->where('isletme_id', $isletme_id)
            ->first();

        if (!$calisan) {
            return response()->json(['message' => 'Çalışan bulunamadı veya bu işletmeye ait değil.'], 404);
        }

        $calisan->delete();

        return response()->json(['message' => 'Çalışan başarıyla silindi.']);
    }

    public function update(Request $request, $isletme_id, $id)
    {
        $calisan = Calisan::where('calisan_id', $id)
            ->where('isletme_id', $isletme_id)
            ->first();

        if (!$calisan) {
            return response()->json(['message' => 'Çalışan bulunamadı veya bu işletmeye ait değil.'], 404);
        }

        $data = $request->validate([
            'ad' => 'sometimes|string|max:100',
            'soyad' => 'sometimes|string|max:100',
            'baslangic_saati' => 'nullable|date_format:H:i:s',
            'bitis_saati' => 'nullable|date_format:H:i:s',
        ]);

        $calisan->update($data);

        return response()->json(['calisan' => $calisan, 'message' => 'Çalışan başarıyla güncellendi.']);
    }
}
