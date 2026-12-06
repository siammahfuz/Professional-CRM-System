<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Task extends Model {
    use HasFactory, SoftDeletes;
    protected $fillable = ['title','description','assigned_to','created_by','related_type','related_id','priority','status','due_date','due_time','completed_at','reminder_at','reminder_sent'];
    protected $casts = ['due_date'=>'date','completed_at'=>'datetime','reminder_at'=>'datetime','reminder_sent'=>'boolean'];
    public function assignee(){ return $this->belongsTo(User::class,'assigned_to'); }
    public function creator(){ return $this->belongsTo(User::class,'created_by'); }
    public function related(){ return $this->morphTo(); }
    public function scopePending($q){ return $q->whereIn('status',['pending','in_progress']); }
    public function scopeOverdue($q){ return $q->whereNotIn('status',['completed','cancelled'])->whereDate('due_date','<',now()); }
}