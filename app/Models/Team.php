<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Team extends Model {
    use HasFactory, SoftDeletes;
    protected $fillable = ['name','description','department_id','manager_id','is_active'];
    protected $casts = ['is_active'=>'boolean'];
    public function department(){ return $this->belongsTo(Department::class); }
    public function manager(){ return $this->belongsTo(User::class,'manager_id'); }
    public function members(){ return $this->hasMany(User::class); }
}