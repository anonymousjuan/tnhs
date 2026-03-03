<?php
namespace App\Models;

use App\Models\Scopes\UserScope;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    // ...
    protected static function booted()
    {
        static::addGlobalScope(new UserScope);
    }
}
