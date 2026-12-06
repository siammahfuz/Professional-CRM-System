<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles, SoftDeletes;

    protected $fillable = [
        'name','email','password','phone','avatar','job_title','department_id','team_id',
        'is_active','must_change_password','last_login_at','timezone'
    ];

    protected $hidden = ['password','remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'must_change_password' => 'boolean',
        ];
    }

    public function department(){ return $this->belongsTo(Department::class); }
    public function team(){ return $this->belongsTo(Team::class); }
    public function ownedLeads(){ return $this->hasMany(Lead::class, 'assigned_to'); }
    public function tasks(){ return $this->hasMany(Task::class, 'assigned_to'); }
    public function deals(){ return $this->hasMany(Deal::class, 'owner_id'); }
    public function tickets(){ return $this->hasMany(Ticket::class, 'assigned_to'); }
    public function activities(){ return $this->hasMany(Activity::class, 'user_id'); }

    public function scopeActive($q){ return $q->where('is_active', true); }

    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar) return asset('storage/'.$this->avatar);
        $name = urlencode($this->name);
        return "https://ui-avatars.com/api/?name={$name}&background=0d6efd&color=fff&size=128";
    }
}