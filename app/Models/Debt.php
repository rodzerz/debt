<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Debt extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'vards',
        'summa',
        'valuta',
        'datums_lidz',
        'apraksts',
    ];

    protected $casts = [
        'datums_lidz' => 'datetime',
    ];

   

    public function user()
    {
        return $this->belongsTo(User::class);
    }

  

    public function getDueStatusAttribute()
    {
        if (!$this->datums_lidz) {
            return null;
        }

       
        $daysLeft = now()->diffInDays($this->datums_lidz, false);

        if ($daysLeft > 10) {
            return null; 
        }

        if ($daysLeft >= 4 && $daysLeft <= 6) {
            return 'Vēl ir laiks';
             return 'blue';
        }

        if ($daysLeft >= 0 && $daysLeft <= 3) {
            return 'Termiņš tuvojas';
              return 'yellow';
        }

      
        return 'Termiņš ir pagājis';
          return 'red';
    }

    public function getIsDueSoonAttribute()
    {
        if (!$this->datums_lidz) {
            return false;
        }

        $daysLeft = now()->diffInDays($this->datums_lidz, false);

        return $daysLeft >= 0 && $daysLeft <= 3;
    }
}
