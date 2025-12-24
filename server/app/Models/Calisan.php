<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Calisan extends Model
{
    protected $table = 'calisanlar';
    protected $primaryKey = 'calisan_id';

    protected $fillable = ['ad','soyad','baslangic_saati','bitis_saati','isletme_id'];

    public function isletme()
    {
        return $this->belongsTo(Isletme::class, 'isletme_id', 'isletme_id');
    }

    public function randevular()
    {
        return $this->hasMany(Randevu::class, 'calisan_id', 'calisan_id');
    }
}
