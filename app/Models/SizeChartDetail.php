<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SizeChartDetail extends Model
{
    protected $table = 'size_chart_details';
    public $timestamps = true;
    protected $fillable = array('size_chart_id','internal_dia','circumference');
}
