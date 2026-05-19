<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $primaryKey = 'id_menu';
    protected $fillable = ['nama_menu', 'kategori', 'harga'];

    public function detailPesanans()
    {
        return $this->hasMany(DetailPesanan::class, 'id_menu');
    }
}