<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengajuan extends Model
{
    use HasFactory;

    protected $fillable = [
        'no_pengajuan',
        'jenis',
        'tanggal',
        'kode_transaksi',
        'nominal',
        'dokumen_pendukung',
        'status',
        'catatan_admin',
        'approved_at',
        'approved_by',
        'user_id',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'nominal' => 'decimal:2',
            'approved_at' => 'datetime',
        ];
    }

    /**
     * User / Staff yang mengajukan
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Admin yang menyetujui / mereview pengajuan
     */
    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Item rincian transaksi pengajuan
     */
    public function details()
    {
        return $this->hasMany(PengajuanDetail::class);
    }

    /**
     * Riwayat status pengajuan (Audit Trail)
     */
    public function histories()
    {
        return $this->hasMany(PengajuanHistory::class)->orderBy('created_at', 'asc');
    }

    /**
     * Cek apakah pengajuan memiliki riwayat penolakan sebelumnya
     */
    public function hasRejectionHistory(): bool
    {
        return $this->histories()->where('status', 'Ditolak')->exists();
    }

    /**
     * Cek apakah status sudah disetujui (Approved / Selesai)
     */
    public function isApproved(): bool
    {
        return in_array($this->status, ['Selesai', 'Approved', 'Disetujui']);
    }

    /**
     * Cek apakah status masih menunggu verifikasi
     */
    public function isPending(): bool
    {
        return in_array($this->status, ['Menunggu', 'Pending']);
    }

    /**
     * Cek apakah ditolak
     */
    public function isRejected(): bool
    {
        return in_array($this->status, ['Ditolak', 'Rejected']);
    }
}
