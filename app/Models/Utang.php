<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Utang extends Model
{
    use HasFactory;

    protected $guarded = ['id'];
    protected $casts = [
        'tanggal_jatuh_tempo' => 'date', // Otomatis menjadikannya objek Carbon
    ];

    public function debitur()
    {
        // Utang belongs to Debitur
        return $this->belongsTo(Debitur::class);
    }
}
