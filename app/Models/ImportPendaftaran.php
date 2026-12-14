<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ImportPendaftaran extends Model
{
    protected $fillable = [
        'user_id',
        'nama_file',
        'total_data',
        'berhasil',
        'gagal',
        'status',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
