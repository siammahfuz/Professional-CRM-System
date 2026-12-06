<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Activity extends Model {
    use HasFactory, SoftDeletes;
    protected $fillable = ['subject','type','description','related_type','related_id','user_id','assigned_to','scheduled_at','completed_at','duration_minutes','outcome','status'];
    protected $casts = ['scheduled_at'=>'datetime','completed_at'=>'datetime'];
    public function user(){ return $this->belongsTo(User::class,'user_id'); }
    public function assignee(){ return $this->belongsTo(User::class,'assigned_to'); }
    public function related(){ return $this->morphTo(); }
}