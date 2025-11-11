<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LogPenagihan extends Model
{
    use HasFactory;

    // Kolom yang diisi oleh Queue Job
    protected $fillable = [
        'utang_id',
        'tanggal_kirim',
        'status_kirim',
        'isi_pesan_terkirim',
        'respon_api',
    ];

    protected $casts = [
        'tanggal_kirim' => 'datetime',
    ];

    public function utang()
    {
        // Log Penagihan belongs to Utang
        return $this->belongsTo(Utang::class);
    }
}
