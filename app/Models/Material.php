<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Material extends Model
{
    protected $table = 'materials';
    public $timestamps = true;
    protected $fillable = array('title','slug','image','status','type','unit','code');

    public function attributes()
    {
        return $this->hasMany(MaterialAttribute::class, 'material_id', 'id');
    }
    public function options()
    {
        return $this->hasMany(MaterialOption::class, 'material_id', 'id');
    }
    public function priceLogs()
{
    return $this->hasMany(MaterialPriceLog::class, 'material_id', 'id');
}

}
