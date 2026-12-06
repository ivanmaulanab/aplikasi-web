<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Peminjaman extends Model
{
    use HasFactory;

    protected $table = 'peminjamans';

    protected $fillable = [
        'user_id',
        'nama_peminjam',
        'nama_barang',
        'tanggal_pinjam',
        'status',
        'jumlah',
        'keperluan',
        'document_path',
        'rejection_reason',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pinjam' => 'date',
            'jumlah' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
