<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ordr1 extends Model
{
    use HasFactory;
    protected $table = 'ordr1';
    protected $fillable = ['OrdrId','ItmCode','Ordr1ItmQty'];

    public function OrdrHead(): BelongsTo
    {
        return $this->belongsTo(Ordr::class, 'id', 'OrdrId');
    }

    public function ItmCode(): BelongsTo
    {
        return $this->belongsTo(Oitm::class, 'ItmCode', 'ItmCode');
    }
}
