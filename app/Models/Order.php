<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'user_id',
        'event_id',
        'ticket_category_id',
        'nama_pemesan',
        'email_pemesan',
        'no_hp_pemesan',
        'nomor_identitas',
        'tanggal_lahir',
        'jenis_kelamin',
        'quantity',
        'kode_promo',
        'diskon',
        'total_harga',
        'metode_pembayaran',
        'status_pembayaran',
        'refund_method',
        'refund_account',
        'refund_reason',
        'refund_requested_at',
        'refund_processed_at',
        'payment_note',
        'payment_submitted_at',
        'paid_at',
        'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
            'payment_submitted_at' => 'datetime',
            'paid_at' => 'datetime',
            'expires_at' => 'datetime',
            'refund_requested_at' => 'datetime',
            'refund_processed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(TicketCategory::class, 'ticket_category_id');
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }

    public function isWaitingAdminConfirmation(): bool
    {
        return $this->status_pembayaran === 'Belum Bayar' && $this->payment_submitted_at !== null;
    }

    public function hasUsedTickets(): bool
    {
        return $this->tickets->contains('status_tiket', 'Sudah Digunakan');
    }

    public function canRequestRefund(): bool
    {
        return $this->status_pembayaran === 'Sudah Bayar' && ! $this->hasUsedTickets();
    }

    public static function expireOverdueOrders(): void
    {
        $overdue = self::where('status_pembayaran', 'Belum Bayar')
            ->whereNull('payment_submitted_at')
            ->whereNotNull('expires_at')
            ->where('expires_at', '<', now())
            ->get();

        foreach ($overdue as $order) {
            DB::transaction(function () use ($order) {
                $locked = self::lockForUpdate()->find($order->id);
                if (! $locked || $locked->status_pembayaran !== 'Belum Bayar') {
                    return;
                }

                if ($locked->kode_promo) {
                    Promo::where('kode', $locked->kode_promo)
                        ->where('terpakai', '>', 0)
                        ->decrement('terpakai');
                }

                $locked->update(['status_pembayaran' => 'Dibatalkan']);
            });
        }
    }
}
