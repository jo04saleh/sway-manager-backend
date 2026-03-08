<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    protected $fillable = ['branch_id','event_id','type','amount','note','expense_date'];
    public function branch() { return $this->belongsTo(Branch::class); }
    public function event()  { return $this->belongsTo(Event::class); }
}