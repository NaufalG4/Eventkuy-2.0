<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Promo extends Model
{
    protected $fillable = [
        'kode',
        'deskripsi',
        'tipe_diskon',
        'nilai_diskon',
        'kuota',
        'terpakai',
        'berlaku_sampai',
        'aktif',
    ];

    protected function casts(): array
    {
        return [
            'berlaku_sampai' => 'date',
            'aktif' => 'boolean',
        ];
    }

    public function hasBeenUsedBy(int $userId): bool
    {
        return Order::where('user_id', $userId)
            ->where('kode_promo', $this->kode)
            ->whereNotIn('status_pembayaran', ['Dibatalkan', 'Direfund'])
            ->exists();
    }

    public function isValid(): bool
    {
        if (! $this->aktif) {
            return false;
        }
        if ($this->terpakai >= $this->kuota) {
            return false;
        }
        if ($this->berlaku_sampai && $this->berlaku_sampai->endOfDay()->isPast()) {
            return false;
        }

        return true;
    }

    public function calculateDiscount(int $subtotal): int
    {
        if ($subtotal <= 0) {
            return 0;
        }

        if ($this->tipe_diskon === 'persen') {
            return min($subtotal, (int) round($subtotal * $this->nilai_diskon / 100));
        }

        return min($subtotal, (int) $this->nilai_diskon);
    }
}
