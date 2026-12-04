<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Member extends Model
{
    protected $fillable = ['code', 'name', 'email', 'phone', 'joined_at'];

    protected $casts = ['joined_at' => 'date'];

    public function borrowings(): HasMany
    {
        return $this->hasMany(Borrowing::class);
    }
}
