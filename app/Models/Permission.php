<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Permission extends Model
{
   protected $fillable=[
    'name',
    'slug',
    'description'
   ];

   //a role belongs to many permission
   public function roles():BelongsToMany{
    return $this->belongsToMany(Role::class,'role_permissions')
    ->withTimestamps();
   }
}
