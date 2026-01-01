<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Notebook extends Model
{
   public $fillable = [
        'user_id',
        'name',
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
