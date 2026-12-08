<?php

namespace App\Models;

use App\Support\ImageUpload;
use Illuminate\Database\Eloquent\Model;

/**
 * Mitra Kami: ditampilkan di beranda (logo + nama).
 */
class Partner extends Model
{
    protected $fillable = [
        'name',
        'logo',
        'order',
    ];

    protected $casts = [
        'order' => 'integer',
    ];

    /** URL logo ('' bila kosong / file tidak ditemukan). */
    public function getLogoUrlAttribute(): string
    {
        return ImageUpload::exists($this->logo) ? ImageUpload::url($this->logo) : '';
    }
}
