<?php

namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class User extends Authenticable 
{
    
      protected $fillable =[
        'name',
        'email',
        'password',
        'role_id'
    ];

    protected $hidden=[
        'password',
        'remember_token'
    ];

    public function role():BelongsTo{
        return $this->belongsTo(Role::class);
    }
    
    public function hasRole(string $slug):bool{
        return $this->role?->slug===$slug;
    }

    public function hasPermission(string $permission):bool{
        return $this->role
        ? $this->role->permission()
        ->where('slug',$permission)->exists()
        :false;
    }
   
}
