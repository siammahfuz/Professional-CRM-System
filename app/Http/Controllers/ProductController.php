<?php
namespace App\Http\Controllers;
use App\Models\Product; use App\Models\ProductCategory; use App\Models\AuditLog;
use Illuminate\Http\Request;
class ProductController extends Controller {
    public function __construct(){
        $this->middleware('permission:view products')->only(['index','show']);
        $this->middleware('permission:create products')->only(['create','store']);
        $this->middleware('permission:edit products')->only(['edit','update']);
        $this->middleware('permission:delete products')->only(['destroy']);
    }
    public function index(Request $r){ $q=Product::with('category')->latest(); if($s=$r->search) $q->where(function($w) use($s){$w->where('name','like',"%$s%")->orWhere('sku','like',"%$s%");}); if($r->filled('type')) $q->where('type',$r->type); $products=$q->paginate(15)->withQueryString(); return view('products.index',compact('products')); }
    public function create(){ return view('products.create',['categories'=>ProductCategory::where('is_active',true)->orderBy('name')->get()]); }
    public function store(Request $r){ $p=Product::create($this->val($r)); $this->audit('created',$p,"Created product: {$p->name}"); return redirect()->route('products.index')->with('success','Product created.'); }
    public function show(Product $product){ $product->load('category'); return view('products.show',compact('product')); }
    public function edit(Product $product){ return view('products.edit',['product'=>$product,'categories'=>ProductCategory::where('is_active',true)->orderBy('name')->get()]); }
    public function update(Request $r, Product $product){ $old=$product->toArray(); $product->update($this->val($r)); $this->audit('updated',$product,"Updated product: {$product->name}",$old,$product->toArray()); return redirect()->route('products.index')->with('success','Product updated.'); }
    public function destroy(Product $product){ $name=$product->name; $this->audit('deleted',$product,"Deleted product: {$name}"); $product->delete(); return redirect()->route('products.index')->with('success','Product deleted.'); }
    private function val(Request $r){ $data=$r->validate(['name'=>'required|string|max:191','sku'=>'nullable|string|max:100|unique:products,sku,'.(($r->route('product')?->id) ?? 'NULL'),'category_id'=>'nullable|exists:product_categories,id','type'=>'required|in:product,service','price'=>'required|numeric|min:0','cost'=>'nullable|numeric|min:0','tax_rate'=>'nullable|numeric|min:0','unit'=>'nullable|string|max:50','description'=>'nullable|string','is_active'=>'nullable|boolean']); $data['is_active']=$r->boolean('is_active'); if(!$r->isMethod('put') && !$r->isMethod('patch')) { $data['is_active']=$r->boolean('is_active',true); } return $data; }
    private function audit($action,$model,$desc,$old=null,$new=null){ AuditLog::create(['user_id'=>auth()->id(),'action'=>$action,'auditable_type'=>get_class($model),'auditable_id'=>$model->id,'description'=>$desc,'old_values'=>$old,'new_values'=>$new,'ip_address'=>request()->ip(),'user_agent'=>substr((string)request()->userAgent(),0,1000)]); }
}