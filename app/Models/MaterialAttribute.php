<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaterialAttribute extends Model
{
    protected $table = 'material_attributes';
    public $timestamps = true;
    protected $fillable = array('material_id','name','price');
    
    public function attribute()
    {
        return $this->belongsTo(Material::class, 'id', 'material_id');
    }
}
