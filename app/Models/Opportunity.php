<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Opportunity extends Model {
    use HasFactory, SoftDeletes;
    protected $fillable = ['name','customer_id','lead_id','owner_id','product_id','expected_revenue','probability','expected_close_date','stage','status','description','next_step'];
    protected $casts = ['expected_revenue'=>'decimal:2','expected_close_date'=>'date','probability'=>'integer'];
    public function customer(){ return $this->belongsTo(Customer::class); }
    public function lead(){ return $this->belongsTo(Lead::class); }
    public function owner(){ return $this->belongsTo(User::class,'owner_id'); }
    public function product(){ return $this->belongsTo(Product::class); }
    public function activities(){ return $this->morphMany(Activity::class,'related'); }
}