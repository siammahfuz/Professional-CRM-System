<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Company extends Model {
    use HasFactory, SoftDeletes;
    protected $fillable = ['name','industry','website','phone','email','address','city','state','country','postal_code','notes','owner_id'];
    public function owner(){ return $this->belongsTo(User::class,'owner_id'); }
    public function contacts(){ return $this->hasMany(Contact::class); }
    public function leads(){ return $this->hasMany(Lead::class); }
    public function customers(){ return $this->hasMany(Customer::class); }
    public function deals(){ return $this->hasMany(Deal::class); }
}