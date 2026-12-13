<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TicketCategory extends Model
{
    protected $fillable = [
        'event_id',
        'nama_kategori',
        'harga',
        'deskripsi_benefit',
        'kuota',
        'terjual',
        'status_kategori',
    ];

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function sisaKuota(): int
    {
        return max(0, $this->kuota - $this->terjual);
    }
}
