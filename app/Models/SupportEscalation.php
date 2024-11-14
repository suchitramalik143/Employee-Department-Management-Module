<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SupportEscalation extends Model
{
    protected $table = 'support_escalation_rule';
    public $timestamps = true;
    protected $fillable = array('to_address','unit','value');
    public function values()
    {
        return $this->hasMany(CcAddressModal::class, 'support_escalation_role_id', 'id');
    }

}
