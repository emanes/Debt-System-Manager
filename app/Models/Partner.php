<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Partner extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'mail',
        'phone',
        'ref_name',
        'ref_surname',
    ];

    public function debts()
    {
        return $this->hasMany(Debt::class);
    }
}
