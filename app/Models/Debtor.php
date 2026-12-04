<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Debtor extends Model
{
    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }

    protected function casts(): array
    {
        return [
            'credit_limit' => 'decimal:2',
        ];
    }
}
