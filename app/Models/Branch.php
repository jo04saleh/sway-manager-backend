<?php
// ─── Branch.php ───────────────────────────────────────────────────────────────
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Branch extends Model {
    protected $fillable = ['name','country','flag','currency','symbol','manager_id'];
    public function manager() { return $this->belongsTo(User::class, 'manager_id'); }
    public function clients() { return $this->hasMany(Client::class); }
    public function events()  { return $this->hasMany(Event::class); }
}