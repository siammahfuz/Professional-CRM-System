<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class QuotationItem extends Model {
    use HasFactory;
    protected $fillable = ['quotation_id','product_id','description','quantity','unit_price','tax_rate','line_total','sort_order'];
    protected $casts = ['quantity'=>'decimal:2','unit_price'=>'decimal:2','tax_rate'=>'decimal:2','line_total'=>'decimal:2'];
    public function quotation(){ return $this->belongsTo(Quotation::class); }
    public function product(){ return $this->belongsTo(Product::class); }
}