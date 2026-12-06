<?php
namespace App\Http\Controllers;
use App\Models\Invoice; use App\Models\InvoiceItem; use App\Models\Customer; use App\Models\Quotation; use App\Models\Deal; use App\Models\Product; use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceController extends Controller {
    public function __construct(){
        $this->middleware('permission:view invoices')->only(['index','show']);
        $this->middleware('permission:create invoices')->only(['create','store']);
        $this->middleware('permission:edit invoices')->only(['edit','update']);
        $this->middleware('permission:delete invoices')->only(['destroy']);
    }
    public function index(Request $r){ $q=Invoice::with(['customer','creator'])->latest(); if($s=$r->search) $q->where(function($w) use($s){$w->where('invoice_number','like',"%$s%")->orWhere('subject','like',"%$s%");}); if($r->filled('status')) $q->where('status',$r->status); $invoices=$q->paginate(15)->withQueryString(); return view('invoices.index',compact('invoices')); }
    public function create(){ return view('invoices.create',$this->fd()); }
    public function store(Request $r){
        $data=$this->val($r); $items=$this->valItems($r);
        $invoice = DB::transaction(function() use($data,$items){
            $data['invoice_number']=Invoice::nextNumber();
            $data['created_by']=auth()->id();
            $totals=$this->calcTotals($data,$items);
            $invoice=Invoice::create(array_merge($data,$totals));
            foreach($items as $i=>$item){ $item['sort_order']=$i; $invoice->items()->create($item); }
            return $invoice;
        });
        $this->audit('created',$invoice,"Created invoice: {$invoice->invoice_number}");
        return redirect()->route('invoices.show',$invoice)->with('success','Invoice created.');
    }
    public function show(Invoice $invoice){ $invoice->load(['customer','quotation','deal','creator','items.product']); return view('invoices.show',compact('invoice')); }
    public function edit(Invoice $invoice){ $invoice->load('items'); return view('invoices.edit',array_merge($this->fd(),['invoice'=>$invoice])); }
    public function update(Request $r, Invoice $invoice){
        $data=$this->val($r); $items=$this->valItems($r);
        DB::transaction(function() use($invoice,$data,$items){
            $totals=$this->calcTotals($data,$items);
            $invoice->update(array_merge($data,$totals));
            $invoice->items()->delete();
            foreach($items as $i=>$item){ $item['sort_order']=$i; $invoice->items()->create($item); }
        });
        $this->audit('updated',$invoice,"Updated invoice: {$invoice->invoice_number}");
        return redirect()->route('invoices.show',$invoice)->with('success','Invoice updated.');
    }
    public function destroy(Invoice $invoice){ $n=$invoice->invoice_number; $this->audit('deleted',$invoice,"Deleted invoice: {$n}"); $invoice->delete(); return redirect()->route('invoices.index')->with('success','Invoice deleted.'); }
    public function pdf(Invoice $invoice){ $invoice->load(['customer','creator','items.product']); $pdf = Pdf::loadView('invoices.pdf', compact('invoice')); return $pdf->download($invoice->invoice_number.'.pdf'); }
    public function status(Request $r, Invoice $invoice){
        $r->validate(['status'=>'required|in:draft,sent,paid,partially_paid,overdue,cancelled','amount_paid'=>'nullable|numeric|min:0']);
        $data=['status'=>$r->status];
        if($r->filled('amount_paid')) $data['amount_paid']=$r->amount_paid;
        if($r->status==='paid'){ $data['amount_paid']=$invoice->total; $data['paid_at']=now(); }
        if($r->status!=='paid' && $invoice->paid_at) $data['paid_at']=null;
        $invoice->update($data);
        return back()->with('success','Invoice status updated.');
    }
    private function fd(){ return ['customers'=>Customer::orderBy('name')->get(),'quotations'=>Quotation::orderByDesc('id')->get(),'deals'=>Deal::orderByDesc('id')->get(),'products'=>Product::where('is_active',true)->orderBy('name')->get()]; }
    private function val(Request $r){ return $r->validate(['customer_id'=>'required|exists:customers,id','quotation_id'=>'nullable|exists:quotations,id','deal_id'=>'nullable|exists:deals,id','subject'=>'nullable|string|max:191','issue_date'=>'required|date','due_date'=>'nullable|date','status'=>'required|in:draft,sent,paid,partially_paid,overdue,cancelled','discount_mode'=>'required|in:fixed,percent','discount_value'=>'nullable|numeric|min:0','tax_rate'=>'nullable|numeric|min:0','currency'=>'nullable|string|max:10','terms'=>'nullable|string','notes'=>'nullable|string','amount_paid'=>'nullable|numeric|min:0']); }
    private function valItems(Request $r){ return $r->validate(['items'=>'required|array|min:1','items.*.product_id'=>'nullable|exists:products,id','items.*.description'=>'required|string|max:255','items.*.quantity'=>'required|numeric|min:0.01','items.*.unit_price'=>'required|numeric|min:0','items.*.tax_rate'=>'nullable|numeric|min:0'])['items']; }
    private function calcTotals($data,$items){ $subtotal=0; foreach($items as $it){ $subtotal += ((float)$it['quantity'] * (float)$it['unit_price']); } $discount = ($data['discount_mode'] ?? 'fixed') === 'percent' ? $subtotal * ((float)($data['discount_value'] ?? 0)/100) : (float)($data['discount_value'] ?? 0); $discount=min($discount,$subtotal); $taxable=max(0,$subtotal-$discount); $taxRate=(float)($data['tax_rate'] ?? 0); $tax=$taxable*($taxRate/100); $total=$taxable+$tax; return ['subtotal'=>$subtotal,'discount_value'=>$data['discount_value'] ?? 0,'tax_rate'=>$taxRate,'tax_amount'=>$tax,'total'=>$total,'amount_paid'=>$data['amount_paid'] ?? 0]; }
    private function audit($action,$model,$desc,$old=null,$new=null){ AuditLog::create(['user_id'=>auth()->id(),'action'=>$action,'auditable_type'=>get_class($model),'auditable_id'=>$model->id,'description'=>$desc,'old_values'=>$old,'new_values'=>$new,'ip_address'=>request()->ip(),'user_agent'=>substr((string)request()->userAgent(),0,1000)]); }
}