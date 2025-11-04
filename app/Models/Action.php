<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Action extends Model
{
    use HasFactory;

    protected $hidden = [
        'debt',
    ];

    protected $fillable = [
        'debt_id',
        'customer_id',
        'description',
        'action_date',
    ];

    public function debt()
    {
        return $this->belongsTo(Debt::class);
    }




}
