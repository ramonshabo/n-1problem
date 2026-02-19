<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $table = 'suppliers';
    protected $guarded = [];

    public function barang(){
        return $this->hasMany(Barang::class,'supplier_id','supplier_id');
    }
}
