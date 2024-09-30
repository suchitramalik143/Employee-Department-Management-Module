<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SizeChart extends Model
{
    protected $table = 'size_charts';
    public $timestamps = true;
    protected $fillable = array('name','slug');

    public function details()
    {
        return $this->hasMany(SizeChartDetail::class, 'size_chart_id', 'id');
    }
}
