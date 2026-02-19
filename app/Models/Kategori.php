<?php

namespace App\Models;

use App\Http\Controllers\BarangController;
use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    protected $table = "kategoris";
    protected $guarded = [];

    public function barang(){
        return $this->hasMany(Barang::class,'kategori_id','kategori_id');
    }
}
