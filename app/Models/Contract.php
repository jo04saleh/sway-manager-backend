<?php
// Contract.php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Contract extends Model {
    protected $fillable = ['event_id','party_one','total_price','deposit','remaining','issued_at'];
    public function event()    { return $this->belongsTo(Event::class); }
    public function payments() { return $this->hasMany(Payment::class); }
}