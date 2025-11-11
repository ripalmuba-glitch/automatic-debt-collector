<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Debitur extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function utangs()
    {
        // Debitur has many Utang
        return $this->hasMany(Utang::class);
    }
}
