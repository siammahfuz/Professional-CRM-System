<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Invoice extends Model {
    use HasFactory, SoftDeletes;
    protected $fillable = ['invoice_number','customer_id','quotation_id','deal_id','created_by','subject','issue_date','due_date','status','subtotal','discount_mode','discount_value','tax_rate','tax_amount','total','amount_paid','currency','terms','notes','paid_at'];
    protected $casts = ['issue_date'=>'date','due_date'=>'date','paid_at'=>'datetime','subtotal'=>'decimal:2','discount_value'=>'decimal:2','tax_rate'=>'decimal:2','tax_amount'=>'decimal:2','total'=>'decimal:2','amount_paid'=>'decimal:2'];
    public function customer(){ return $this->belongsTo(Customer::class); }
    public function quotation(){ return $this->belongsTo(Quotation::class); }
    public function deal(){ return $this->belongsTo(Deal::class); }
    public function creator(){ return $this->belongsTo(User::class,'created_by'); }
    public function items(){ return $this->hasMany(InvoiceItem::class)->orderBy('sort_order'); }
    public function getBalanceAttribute(){ return max(0, (float)$this->total - (float)$this->amount_paid); }
    public static function nextNumber(): string {
        $last = static::withTrashed()->max('id') + 1;
        return 'INV-'.str_pad((string)$last, 5, '0', STR_PAD_LEFT);
    }
}