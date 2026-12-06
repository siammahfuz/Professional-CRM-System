<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class EmailTemplate extends Model {
    use HasFactory, SoftDeletes;
    protected $fillable = ['name','subject','body','category','is_active','created_by'];
    protected $casts = ['is_active'=>'boolean'];
    public function creator(){ return $this->belongsTo(User::class,'created_by'); }
    public function logs(){ return $this->hasMany(EmailLog::class); }
}