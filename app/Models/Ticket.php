<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Ticket extends Model {
    use HasFactory, SoftDeletes;
    protected $fillable = ['ticket_number','subject','description','customer_id','contact_id','assigned_to','created_by','department','priority','status','due_at','resolved_at','closed_at'];
    protected $casts = ['due_at'=>'datetime','resolved_at'=>'datetime','closed_at'=>'datetime'];
    public function customer(){ return $this->belongsTo(Customer::class); }
    public function contact(){ return $this->belongsTo(Contact::class); }
    public function assignee(){ return $this->belongsTo(User::class,'assigned_to'); }
    public function creator(){ return $this->belongsTo(User::class,'created_by'); }
    public function comments(){ return $this->hasMany(TicketComment::class)->latest(); }
    public function activities(){ return $this->morphMany(Activity::class,'related'); }
    public static function nextNumber(): string {
        $last = static::withTrashed()->max('id') + 1;
        return 'TKT-'.str_pad((string)$last, 5, '0', STR_PAD_LEFT);
    }
}