<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    protected $fillable = [
        'organizer_id',
        'judul',
        'kategori_event',
        'deskripsi',
        'venue',
        'tanggal_event',
        'waktu_mulai',
        'banner',
        'status_event',
        'catatan_moderasi',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_event' => 'date',
        ];
    }

    public function organizer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'organizer_id');
    }

    public function categories(): HasMany
    {
        return $this->hasMany(TicketCategory::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function getBannerUrlAttribute(): string
    {
        if (! $this->banner) {
            return 'https://assets.loket.com/images/ss/1793172547_WZh70P.jpg';
        }

        if (str_starts_with($this->banner, 'http://') || str_starts_with($this->banner, 'https://') || str_starts_with($this->banner, '/')) {
            return $this->banner;
        }

        return asset($this->banner);
    }
}
