<?php

namespace App\Models;

use App\Http\Controllers\BarangController;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $table='barangs';
    protected $guarded =[];

    public function kategori(){
        return $this->belongsTo(Kategori::class,'kategori_id','kategori_id');
    }

    public function supplier(){
        return $this->belongsTo(Supplier::class,'supplier_id','supplier_id');
    }
}
