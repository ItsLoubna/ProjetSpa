<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'service_id',
        'name',
        'email',
        'phone',
        'date',
        'time',
        'message',
        'status',
        'room',
    ];

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }
}
