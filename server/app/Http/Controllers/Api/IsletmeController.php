<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Isletme;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class IsletmeController extends Controller
{
    public function index()
    {
        $isletmeler = Isletme::with('calisanlar')->get();
        return response()->json(['isletmeler' => $isletmeler]);
    }

    public function show($id)
    {
        $isletme = Isletme::with('calisanlar')->find($id);

        if (!$isletme) {
            return response()->json(['message' => 'İşletme bulunamadı.'], 404);
        }

        return response()->json(['isletme' => $isletme]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'isim' => 'required|string|max:255',
            'telefon' => 'required|string|regex:/^5\d{9}$/',
            'adres' => 'nullable|string|max:255',
            'kategori' => 'nullable|string|max:100',
            'fotograf' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'parola' => 'required|string|min:6',
            'calisan_id' => 'nullable|integer|exists:calisanlar,calisan_id',
            'zaman_artisi' => 'nullable|integer|min:0',
        ], [
            'telefon.regex' => 'Geçerli bir Türkiye telefon numarası girin (05xxxxxxxxx).',
        ]);

        // Aynı isim ve telefon ile kayıt var mı kontrol et
        $mevcutIsletme = Isletme::where('telefon', $data['telefon'])->first();

        if ($mevcutIsletme) {
            return response()->json([
                'message' => 'Bu telefon numarası ile kayıtlı işletme zaten mevcut.'
            ], 409);
        }

        $fotografPath = null;
        if ($request->hasFile('fotograf')) {
            $fotografPath = $request->file('fotograf')->store('isletmeler', 'public');
        }

        $isletme = Isletme::create([
            'isim' => $data['isim'],
            'telefon' => $data['telefon'],
            'adres' => $data['adres'] ?? null,
            'kategori' => $data['kategori'] ?? null,
            'fotograf' => $fotografPath,
            'parola' => Hash::make($data['parola']),
            'calisan_id' => $data['calisan_id'] ?? null,
            'zaman_artisi' => $data['zaman_artisi'] ?? 0,
        ]);

        return response()->json(['isletme' => $isletme], 201);
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'telefon' => 'required|string|regex:/^5\d{9}$/',
            'parola' => 'required|string',
        ], [
            'telefon.regex' => 'Geçerli bir Türkiye telefon numarası girin (05xxxxxxxxx).',
        ]);

        $isletme = Isletme::where('telefon', $data['telefon'])->first();

        if (!$isletme || !Hash::check($data['parola'], $isletme->parola)) {
            return response()->json(['message' => 'Telefon veya parola hatalı.'], 401);
        }

        // Eski tokenları sil (tek cihaz girişi için)
        $isletme->tokens()->delete();

        // Yeni token oluştur
        $token = $isletme->createToken('isletme-token')->plainTextToken;

        return response()->json([
            'message' => 'Giriş başarılı.',
            'isletme' => $isletme,
            'token' => $token,
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Çıkış yapıldı.']);
    }

    public function profil(Request $request)
    {
        $isletme = $request->user();
        $isletme->load('calisanlar', 'randevular');

        return response()->json(['isletme' => $isletme]);
    }

    public function update(Request $request)
    {
        $isletme = $request->user();

        $data = $request->validate([
            'isim' => 'nullable|string|max:255',
            'telefon' => 'nullable|string|max:30',
            'adres' => 'nullable|string|max:255',
            'kategori' => 'nullable|string|max:100',
            'fotograf' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'parola' => 'nullable|string|min:6',
            'zaman_artisi' => 'nullable|integer|min:0',
        ]);

        if ($request->hasFile('fotograf')) {
            if ($isletme->fotograf) {
                Storage::disk('public')->delete($isletme->fotograf);
            }
            $data['fotograf'] = $request->file('fotograf')->store('isletmeler', 'public');
        }

        if (isset($data['parola'])) {
            $data['parola'] = Hash::make($data['parola']);
        }

        $isletme->update($data);

        return response()->json([
            'message' => 'İşletme güncellendi.',
            'isletme' => $isletme
        ]);
    }
}
