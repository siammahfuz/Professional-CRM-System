<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class EmailLog extends Model {
    use HasFactory;
    protected $fillable = ['email_template_id','to_email','to_name','subject','body','related_type','related_id','user_id','status','error_message','sent_at'];
    protected $casts = ['sent_at'=>'datetime'];
    public function template(){ return $this->belongsTo(EmailTemplate::class,'email_template_id'); }
    public function user(){ return $this->belongsTo(User::class); }
    public function related(){ return $this->morphTo(); }
}