<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Laravel\Sanctum\HasApiTokens;

class Isletme extends Model
{
    use HasApiTokens;

    protected $table = 'isletmeler';
    protected $primaryKey = 'isletme_id';
    protected $fillable = ['isim','telefon','adres','kategori','fotograf','parola','zaman_artisi','calisan_id'];

    // Parola JSON response'da görünmesin
    protected $hidden = ['parola'];

    public function calisan()
    {
        return $this->belongsTo(Calisan::class, 'calisan_id', 'calisan_id');
    }

    public function calisanlar()
    {
        return $this->hasMany(Calisan::class, 'isletme_id', 'isletme_id');
    }

    public function randevular()
    {
        return $this->hasMany(Randevu::class, 'isletme_id', 'isletme_id');
    }
}
