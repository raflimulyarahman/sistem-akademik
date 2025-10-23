<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Department extends Model
{
    protected $fillable = [
        'faculty_id',
        'name',
        'code',
        'slug',
    ];

    /**
     * Mendefinisikan Accessor & Mutator untuk atribut 'code'.
     */
    protected function code(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => strtoupper($value),
            set: fn ($value) => strtolower($value),
        );
    }

    /**
     * Mendefinisikan relasi "belongsTo" ke model Faculty.
     * Sebuah Department dimiliki oleh satu Faculty.
     */
    public function faculty(): BelongsTo
    {
        return $this->belongsTo(Faculty::class);
    }
}
