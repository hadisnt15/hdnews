<?php

namespace App\Models;

use App\Models\Ordr;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Ocrd extends Model
{
    use HasFactory;
    protected $table = 'ocrd';
    protected $fillable = ['CrdCode','CrdName','CrdAddress','CrdProvince','CrdCity','CrdPerson','CrdPhoneNum','CrdTermin','CrdLimit'];

    public function OrdrRefNum(): HasMany
    {
        return $this->hasMany(Ordr::class, 'OrdrCrdCode', 'CrdCode');
    }
}
