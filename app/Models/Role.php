<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    protected $fillable=[
        'name',
        'slug'
    ];

//one role can have many user
    public function users():HasMany 
    {
        return $this->hasMany(User::class);
    }

 //a role can have many permission
    public function permission():BelongsToMany{
        return $this->belongsToMany(Permission::class,'role_permissions')
        ->withTimestamps();
    }    


}
