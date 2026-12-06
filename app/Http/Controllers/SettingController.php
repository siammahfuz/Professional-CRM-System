<?php
namespace App\Http\Controllers;
use App\Models\Setting; use App\Models\AuditLog; use Illuminate\Http\Request;
class SettingController extends Controller {
    public function index(){
        $settings = Setting::all()->pluck('value','key');
        return view('settings.index', compact('settings'));
    }
    public function update(Request $r){
        $data = $r->validate([
            'company_name'=>'nullable|string|max:191','company_email'=>'nullable|email|max:191','company_phone'=>'nullable|string|max:50','company_address'=>'nullable|string|max:255',
            'currency'=>'nullable|string|max:10','currency_symbol'=>'nullable|string|max:10','timezone'=>'nullable|string|max:64','date_format'=>'nullable|string|max:30','tax_rate'=>'nullable|numeric|min:0',
            'mail_from_name'=>'nullable|string|max:191','mail_from_address'=>'nullable|email|max:191',
        ]);
        foreach($data as $k=>$v){ Setting::set($k,$v,'general'); }
        AuditLog::create(['user_id'=>auth()->id(),'action'=>'updated','description'=>'Updated application settings','ip_address'=>$r->ip(),'user_agent'=>substr((string)$r->userAgent(),0,1000)]);
        return back()->with('success','Settings saved.');
    }
}