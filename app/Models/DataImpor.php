<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DataImpor extends Model
{
    protected $table = 'data_impors';

    protected $fillable = [
        'user_id',
        'batch_id',
        'nama_file',
        'tanggal',
        'nik',
        'nama_kepala_keluarga',
        'jenis_layanan',
        'alamat',
        'status',
        'is_valid',
        'keterangan',
    ];

    protected $casts = [
        'tanggal' => 'datetime',
        'is_valid' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}