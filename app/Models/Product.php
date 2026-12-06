<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Product extends Model {
    use HasFactory, SoftDeletes;
    protected $fillable = ['name','sku','category_id','type','price','cost','tax_rate','unit','description','is_active'];
    protected $casts = ['price'=>'decimal:2','cost'=>'decimal:2','tax_rate'=>'decimal:2','is_active'=>'boolean'];
    public function category(){ return $this->belongsTo(ProductCategory::class,'category_id'); }
}