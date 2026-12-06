<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Deal extends Model {
    use HasFactory, SoftDeletes;
    protected $fillable = ['title','company_id','contact_id','customer_id','pipeline_stage_id','owner_id','created_by','value','currency','probability','expected_close_date','actual_close_date','status','lost_reason','notes','position'];
    protected $casts = ['value'=>'decimal:2','expected_close_date'=>'date','actual_close_date'=>'date','probability'=>'integer'];
    public function company(){ return $this->belongsTo(Company::class); }
    public function contact(){ return $this->belongsTo(Contact::class); }
    public function customer(){ return $this->belongsTo(Customer::class); }
    public function stage(){ return $this->belongsTo(PipelineStage::class,'pipeline_stage_id'); }
    public function owner(){ return $this->belongsTo(User::class,'owner_id'); }
    public function creator(){ return $this->belongsTo(User::class,'created_by'); }
    public function activities(){ return $this->morphMany(Activity::class,'related'); }
    public function tasks(){ return $this->morphMany(Task::class,'related'); }
    public function notes(){ return $this->morphMany(Note::class,'noteable'); }
    public function quotations(){ return $this->hasMany(Quotation::class); }
}