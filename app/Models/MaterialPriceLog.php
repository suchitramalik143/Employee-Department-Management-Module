<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaterialPriceLog extends Model
{
    protected $table = 'material_price_logs';
    public $timestamps = true;
    protected $fillable = array('material_id','attribute_id','price','source');

    public function material()
    {
        return $this->belongsTo(Material::class,'id','material_id');
    }

}
