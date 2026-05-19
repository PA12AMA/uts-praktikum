<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Kursi extends Model
{
    protected $primaryKey = 'id_kursi';
    protected $fillable = ['id_meja', 'nomor_kursi', 'kursi_panjang'];

    public function meja()
    {
        return $this->belongsTo(Meja::class, 'id_meja');
    }
}