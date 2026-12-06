<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class PipelineStage extends Model {
    use HasFactory;
    protected $fillable = ['name','position','color','probability','is_won','is_lost','is_active'];
    protected $casts = ['is_won'=>'boolean','is_lost'=>'boolean','is_active'=>'boolean'];
    public function deals(){ return $this->hasMany(Deal::class)->orderBy('position'); }
    public function scopeActive($q){ return $q->where('is_active',true)->orderBy('position'); }
}