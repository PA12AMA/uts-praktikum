<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Meja extends Model
{
    protected $primaryKey = 'id_meja';
    protected $fillable = ['nomor_meja', 'kapasitas'];

    public function kursis()
    {
        return $this->hasMany(Kursi::class, 'id_meja');
    }

    public function pesanans()
    {
        return $this->hasMany(Pesanan::class, 'id_meja');
    }
}