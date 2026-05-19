<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    protected $primaryKey = 'id_pelanggan';
    protected $fillable = ['nama', 'no_telp'];

    public function pesanans()
    {
        return $this->hasMany(Pesanan::class, 'id_pelanggan');
    }
}