<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CcAddressModal extends Model
{
    protected $table = 'cc_address';
    public $timestamps = true;
    protected $fillable = array('support_escalation_role_id','cc_address');

}
