<?php

namespace App\Models;

use App\Models\Ordr;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Oslp extends Model
{
    use HasFactory;
    protected $table = 'oslp';
    protected $fillable = ['SlpCode','SlpName','SlpPhoneNum'];

    public function OrdrRefNum(): HasMany
    {
        return $this->hasMany(Ordr::class, 'OrdrSlpCode', 'SlpCode');
    }
}
