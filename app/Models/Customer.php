<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Customer extends Model {
    use HasFactory, SoftDeletes;
    protected $fillable = ['name','type','email','phone','company_id','owner_id','category','industry','website','address','city','state','country','postal_code','tax_number','status','notes'];
    public function company(){ return $this->belongsTo(Company::class); }
    public function owner(){ return $this->belongsTo(User::class,'owner_id'); }
    public function contacts(){ return $this->hasMany(Contact::class); }
    public function deals(){ return $this->hasMany(Deal::class); }
    public function opportunities(){ return $this->hasMany(Opportunity::class); }
    public function invoices(){ return $this->hasMany(Invoice::class); }
    public function quotations(){ return $this->hasMany(Quotation::class); }
    public function tickets(){ return $this->hasMany(Ticket::class); }
    public function activities(){ return $this->morphMany(Activity::class,'related'); }
    public function notes(){ return $this->morphMany(Note::class,'noteable'); }
    public function getTotalRevenueAttribute(){ return $this->invoices()->where('status','paid')->sum('total'); }
}