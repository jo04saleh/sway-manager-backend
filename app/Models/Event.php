<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'branch_id','client_id','event_date','start_time',
        'location','zone','guests','extras','status'
    ];

    public function branch()   { return $this->belongsTo(Branch::class); }
    public function client()   { return $this->belongsTo(Client::class); }
    public function contract() { return $this->hasOne(Contract::class); }
    public function payments() { return $this->hasManyThrough(Payment::class, Contract::class); }
    public function expenses() { return $this->hasMany(Expense::class); }
}