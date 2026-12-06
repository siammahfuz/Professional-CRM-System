<?php
namespace App\Http\Controllers;
use App\Models\Quotation; use App\Models\QuotationItem; use App\Models\Customer; use App\Models\Deal; use App\Models\Product; use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class QuotationController extends Controller {
    public function __construct(){
        $this->middleware('permission:view quotations')->only(['index','show']);
        $this->middleware('permission:create quotations')->only(['create','store']);
        $this->middleware('permission:edit quotations')->only(['edit','update']);
        $this->middleware('permission:delete quotations')->only(['destroy']);
    }
    public function index(Request $r){ $q=Quotation::with(['customer','creator'])->latest(); if($s=$r->search) $q->where(function($w) use($s){$w->where('quote_number','like',"%$s%")->orWhere('subject','like',"%$s%");}); if($r->filled('status')) $q->where('status',$r->status); $quotations=$q->paginate(15)->withQueryString(); return view('quotations.index',compact('quotations')); }
    public function create(){ return view('quotations.create',$this->fd()); }
    public function store(Request $r){
        $data=$this->val($r); $items=$this->valItems($r);
        $quote = DB::transaction(function() use($data,$items){
            $data['quote_number']=Quotation::nextNumber();
            $data['created_by']=auth()->id();
            $totals=$this->calcTotals($data,$items);
            $quote=Quotation::create(array_merge($data,$totals));
            foreach($items as $i=>$item){ $item['sort_order']=$i; $quote->items()->create($item); }
            return $quote;
        });
        $this->audit('created',$quote,"Created quotation: {$quote->quote_number}");
        return redirect()->route('quotations.show',$quote)->with('success','Quotation created.');
    }
    public function show(Quotation $quotation){ $quotation->load(['customer','deal','creator','items.product']); return view('quotations.show',compact('quotation')); }
    public function edit(Quotation $quotation){ $quotation->load('items'); return view('quotations.edit',array_merge($this->fd(),['quotation'=>$quotation])); }
    public function update(Request $r, Quotation $quotation){
        $data=$this->val($r); $items=$this->valItems($r);
        DB::transaction(function() use($quotation,$data,$items){
            $totals=$this->calcTotals($data,$items);
            $quotation->update(array_merge($data,$totals));
            $quotation->items()->delete();
            foreach($items as $i=>$item){ $item['sort_order']=$i; $quotation->items()->create($item); }
        });
        $this->audit('updated',$quotation,"Updated quotation: {$quotation->quote_number}");
        return redirect()->route('quotations.show',$quotation)->with('success','Quotation updated.');
    }
    public function destroy(Quotation $quotation){ $n=$quotation->quote_number; $this->audit('deleted',$quotation,"Deleted quotation: {$n}"); $quotation->delete(); return redirect()->route('quotations.index')->with('success','Quotation deleted.'); }
    public function pdf(Quotation $quotation){ $quotation->load(['customer','creator','items.product']); $pdf = Pdf::loadView('quotations.pdf', compact('quotation')); return $pdf->download($quotation->quote_number.'.pdf'); }
    public function status(Request $r, Quotation $quotation){ $r->validate(['status'=>'required|in:draft,sent,accepted,rejected,expired']); $quotation->update(['status'=>$r->status]); return back()->with('success','Quotation status updated.'); }
    private function fd(){ return ['customers'=>Customer::orderBy('name')->get(),'deals'=>Deal::orderByDesc('id')->get(),'products'=>Product::where('is_active',true)->orderBy('name')->get()]; }
    private function val(Request $r){ return $r->validate(['customer_id'=>'nullable|exists:customers,id','deal_id'=>'nullable|exists:deals,id','subject'=>'nullable|string|max:191','issue_date'=>'required|date','valid_until'=>'nullable|date','status'=>'required|in:draft,sent,accepted,rejected,expired','discount_mode'=>'required|in:fixed,percent','discount_value'=>'nullable|numeric|min:0','tax_rate'=>'nullable|numeric|min:0','currency'=>'nullable|string|max:10','terms'=>'nullable|string','notes'=>'nullable|string']); }
    private function valItems(Request $r){ return $r->validate(['items'=>'required|array|min:1','items.*.product_id'=>'nullable|exists:products,id','items.*.description'=>'required|string|max:255','items.*.quantity'=>'required|numeric|min:0.01','items.*.unit_price'=>'required|numeric|min:0','items.*.tax_rate'=>'nullable|numeric|min:0'])['items']; }
    private function calcTotals($data,$items){ $subtotal=0; foreach($items as $it){ $subtotal += ((float)$it['quantity'] * (float)$it['unit_price']); } $discount = ($data['discount_mode'] ?? 'fixed') === 'percent' ? $subtotal * ((float)($data['discount_value'] ?? 0)/100) : (float)($data['discount_value'] ?? 0); $discount=min($discount,$subtotal); $taxable=max(0,$subtotal-$discount); $taxRate=(float)($data['tax_rate'] ?? 0); $tax=$taxable*($taxRate/100); $total=$taxable+$tax; return ['subtotal'=>$subtotal,'discount_value'=>$data['discount_value'] ?? 0,'tax_rate'=>$taxRate,'tax_amount'=>$tax,'total'=>$total]; }
    private function audit($action,$model,$desc,$old=null,$new=null){ AuditLog::create(['user_id'=>auth()->id(),'action'=>$action,'auditable_type'=>get_class($model),'auditable_id'=>$model->id,'description'=>$desc,'old_values'=>$old,'new_values'=>$new,'ip_address'=>request()->ip(),'user_agent'=>substr((string)request()->userAgent(),0,1000)]); }
}