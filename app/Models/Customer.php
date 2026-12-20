<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Builder;

class Customer extends User
{
    protected $table = 'users';

    protected static function booted(): void
    {
        static::addGlobalScope('customer', function (Builder $query) {
            $query->where('role', 'customer');
        });
    }
}