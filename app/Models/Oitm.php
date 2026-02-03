<?php

namespace App\Models;

use App\Models\Ordr1;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Oitm extends Model
{
    use HasFactory;
    protected $table = 'oitm';
    protected $fillable = ['ItmCode','ItmName','ItmFrgnName','ItmUomCode','ItmSegment','ItmType','ItmSeries','ItmKimap','ItmBrand','ItmProfitCenter','ItmProject'];

    public function OrdrRow(): HasMany
    {
        return $this->hasMany(Ordr1::class, 'ItmCode', 'ItmCode');
    }
}
