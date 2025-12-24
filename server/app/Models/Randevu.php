<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Randevu extends Model
{
    protected $table = 'randevular';
    protected $primaryKey = 'randevu_id';
    protected $fillable = ['isletme_id','calisan_id','artis_miktari','baslangic_zamani','bitis_zamani','yapilacak_islem'];

    public function calisan()
    {
        return $this->belongsTo(Calisan::class, 'calisan_id', 'calisan_id');
    }

    public function isletme()
    {
        return $this->belongsTo(Isletme::class, 'isletme_id', 'isletme_id');
    }
}
