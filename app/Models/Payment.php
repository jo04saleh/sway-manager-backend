<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = ['contract_id','branch_id','amount','method','note','paid_at'];
    public function contract() { return $this->belongsTo(Contract::class); }
}