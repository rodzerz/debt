<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Debt extends Model
{
    protected $fillable = [
        'user_id',
        'vards',
        'summa',
        'valuta',
        'datums_lidz',
        'apraksts',
    ];

    /** @var array<string,string> */
    protected $casts = [
        'datums_lidz' => 'date',
        'summa' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
