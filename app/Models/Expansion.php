<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Expansion extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'year',
        'numbercard',
    ];

    public function cards()
    {
        return $this->hasMany(Card::class);
    }
}
