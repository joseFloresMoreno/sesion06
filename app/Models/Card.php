<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Card extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'number',
        'description',
        'image_url',
        'expansion_id',
    ];

    public function expansion()
    {
        return $this->belongsTo(Expansion::class);
    }
}
