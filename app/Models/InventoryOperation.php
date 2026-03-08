<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryOperation extends Model
{
    protected $fillable = ['inventory_item_id','event_id','type','qty','note','operation_date'];
    public function item()  { return $this->belongsTo(InventoryItem::class, 'inventory_item_id'); }
    public function event() { return $this->belongsTo(Event::class); }
}