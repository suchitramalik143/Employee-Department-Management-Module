<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Material extends Model
{
    protected $table = 'materials';
    public $timestamps = true;
    protected $fillable = array('title','slug','image','status','type');
    
    public function attribute()
    {
        return $this->hasMany(MaterialAttribute::class, 'material_id', 'id');
    }
}
