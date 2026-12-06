<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Contact extends Model {
    use HasFactory, SoftDeletes;
    protected $fillable = ['first_name','last_name','email','phone','mobile','designation','company_id','customer_id','owner_id','address','city','country','birthday','notes'];
    protected $casts = ['birthday'=>'date'];
    public function company(){ return $this->belongsTo(Company::class); }
    public function customer(){ return $this->belongsTo(Customer::class); }
    public function owner(){ return $this->belongsTo(User::class,'owner_id'); }
    public function deals(){ return $this->hasMany(Deal::class); }
    public function activities(){ return $this->morphMany(Activity::class,'related'); }
    public function notes(){ return $this->morphMany(Note::class,'noteable'); }
    public function getFullNameAttribute(){ return trim($this->first_name.' '.$this->last_name); }
}