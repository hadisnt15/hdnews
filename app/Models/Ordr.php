<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ordr extends Model
{
    use HasFactory;
    protected $table = 'ordr';
    protected $fillable = ['OrdrRefNum','OrdrCrdCode','OrdrSlpCode','OrdrDocDate'];

    public function CrdCode(): BelongsTo
    {
        return $this->belongsTo(Ocrd::class, 'CrdCode','OrdrCrdCode');
    }

    public function SlpCode(): BelongsTo
    {
        return $this->belongsTo(Oslp::class, 'SlpCode', 'OrdrSlpCode');
    }

    public function OrdrRow(): HasMany
    {
        return $this->hasMany(Ordr1::class, 'OrdrId', 'id');
    }
}
