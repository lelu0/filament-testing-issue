<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Son extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'dad_id'];

    public function dad()
    {
        return $this->belongsTo(Dad::class);
    }
}
