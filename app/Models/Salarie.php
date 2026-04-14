<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Salarie extends Model
{
    protected $table = 'salaries';

    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'telephone',
        'service_id',
    ];

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }
}
