<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\User;
use App\Models\Notebook;


class Note extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = [
        'user_id',
        'uuid',
        'title',
        'text',
        'notebook_id',
    ];
    //protected $guerded = [];
    public function getRouteKeyName()
    {
        return 'uuid';
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function notebook()
    {
        return $this->belongsTo(Notebook::class);
    }
}
