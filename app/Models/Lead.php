<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Lead extends Model {
    use HasFactory, SoftDeletes;
    protected $fillable = ['first_name','last_name','email','phone','company_name','company_id','lead_source_id','assigned_to','created_by','status','score','estimated_value','next_follow_up','position','website','address','city','country','notes','converted_at','converted_customer_id'];
    protected $casts = ['next_follow_up'=>'date','converted_at'=>'datetime','estimated_value'=>'decimal:2','score'=>'integer'];
    public function company(){ return $this->belongsTo(Company::class); }
    public function source(){ return $this->belongsTo(LeadSource::class,'lead_source_id'); }
    public function assignee(){ return $this->belongsTo(User::class,'assigned_to'); }
    public function creator(){ return $this->belongsTo(User::class,'created_by'); }
    public function convertedCustomer(){ return $this->belongsTo(Customer::class,'converted_customer_id'); }
    public function activities(){ return $this->morphMany(Activity::class,'related'); }
    public function tasks(){ return $this->morphMany(Task::class,'related'); }
    public function notes(){ return $this->morphMany(Note::class,'noteable'); }
    public function getFullNameAttribute(){ return trim($this->first_name.' '.$this->last_name); }
    public function scopeStatus($q,$s){ return $q->where('status',$s); }
}