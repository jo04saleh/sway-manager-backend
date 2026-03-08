<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryItem extends Model
{
    protected $fillable = ['branch_id','name','unit','min_qty'];
    public function branch()     { return $this->belongsTo(Branch::class); }
    public function operations() { return $this->hasMany(InventoryOperation::class); }
}