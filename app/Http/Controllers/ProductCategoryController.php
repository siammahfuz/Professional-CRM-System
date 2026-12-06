<?php
namespace App\Http\Controllers;
use App\Models\ProductCategory; use Illuminate\Http\Request;
class ProductCategoryController extends Controller {
    public function index(){ $categories = ProductCategory::withCount('products')->latest()->get(); return view('product_categories.index', compact('categories')); }
    public function create(){ return view('product_categories.create'); }
    public function store(Request $r){ $data=$r->validate(['name'=>'required|string|max:191','description'=>'nullable|string','is_active'=>'nullable|boolean']); $data['is_active']=$r->boolean('is_active',true); ProductCategory::create($data); return redirect()->route('product-categories.index')->with('success','Category created.'); }
    public function edit(ProductCategory $product_category){ return view('product_categories.edit',['category'=>$product_category]); }
    public function update(Request $r, ProductCategory $product_category){ $data=$r->validate(['name'=>'required|string|max:191','description'=>'nullable|string','is_active'=>'nullable|boolean']); $data['is_active']=$r->boolean('is_active'); $product_category->update($data); return redirect()->route('product-categories.index')->with('success','Category updated.'); }
    public function destroy(ProductCategory $product_category){ $product_category->delete(); return redirect()->route('product-categories.index')->with('success','Category deleted.'); }
}