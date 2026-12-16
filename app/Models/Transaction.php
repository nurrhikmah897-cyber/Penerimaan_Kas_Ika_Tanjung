<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['kode_transaksi', 'tanggal_transaksi', 'nama_pelanggan', 'no_whatsapp_pelanggan', 'keterangan', 'total_transaksi', 'status_pembayaran', 'kesimpulan_kode', 'user_id'])]
class Transaction extends Model
{
    protected function casts(): array
    {
        return [
            'tanggal_transaksi' => 'date',
            'total_transaksi' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class)->latest('tanggal_pembayaran');
    }

    public function conclusion(): BelongsTo
    {
        return $this->belongsTo(Conclusion::class, 'kesimpulan_kode', 'kode_kesimpulan');
    }

    public function whatsappNotifications(): HasMany
    {
        return $this->hasMany(WhatsappNotification::class)->latest();
    }

    public function totalDibayar(): float
    {
        return (float) $this->payments->sum('jumlah_pembayaran');
    }

    public function sisaPembayaran(): float
    {
        return max(0, (float) $this->total_transaksi - $this->totalDibayar());
    }
}
