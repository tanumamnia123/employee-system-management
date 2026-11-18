<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Company extends Model
{
    protected $fillable = [
        'name',
        'company_type',
    ];

    public function locations(): HasMany
    {
        return $this->hasMany(Location::class);
    }
}