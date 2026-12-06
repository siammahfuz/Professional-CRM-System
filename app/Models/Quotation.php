<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Quotation extends Model {
    use HasFactory, SoftDeletes;
    protected $fillable = ['quote_number','customer_id','deal_id','created_by','subject','issue_date','valid_until','status','subtotal','discount_mode','discount_value','tax_rate','tax_amount','total','currency','terms','notes'];
    protected $casts = ['issue_date'=>'date','valid_until'=>'date','subtotal'=>'decimal:2','discount_value'=>'decimal:2','tax_rate'=>'decimal:2','tax_amount'=>'decimal:2','total'=>'decimal:2'];
    public function customer(){ return $this->belongsTo(Customer::class); }
    public function deal(){ return $this->belongsTo(Deal::class); }
    public function creator(){ return $this->belongsTo(User::class,'created_by'); }
    public function items(){ return $this->hasMany(QuotationItem::class)->orderBy('sort_order'); }
    public function invoices(){ return $this->hasMany(Invoice::class); }
    public static function nextNumber(): string {
        $last = static::withTrashed()->max('id') + 1;
        return 'QT-'.str_pad((string)$last, 5, '0', STR_PAD_LEFT);
    }
}