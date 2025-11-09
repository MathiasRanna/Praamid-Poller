<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FerryRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'ferry_date',
        'route',
        'time_from',
        'time_to',
        'vehicle_type',
        'locale',
        'notified',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
