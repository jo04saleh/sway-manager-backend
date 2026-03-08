<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $fillable = ['branch_id', 'name', 'phone', 'city', 'notes'];

    public function branch() { return $this->belongsTo(Branch::class); }
    public function events() { return $this->hasMany(Event::class); }
}