<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
class NotificationController extends Controller {
    public function index(){ $notifications = auth()->user()->notifications()->paginate(20); return view('notifications.index', compact('notifications')); }
    public function read(string $id){ $n = auth()->user()->notifications()->where('id',$id)->firstOrFail(); $n->markAsRead(); return back(); }
    public function readAll(){ auth()->user()->unreadNotifications->markAsRead(); return back()->with('success','All notifications marked as read.'); }
}