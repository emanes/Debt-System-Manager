<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
//use Illuminate\Notifications\Action;
use App\Models\Action;

class Debt extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'partner_id',
        'external_id',
        'description',
        'amount',
        'due_date',
        'is_paid',
    ];

    protected $casts = [
        'is_paid' => 'boolean',
    ];

    public function getFormattedDebt()
    {
        return [
            'id' => $this->attributes['id'],
            'customerId' => $this->attributes['customer_id'],
            'description' => $this->attributes['description'],
            'amount' => $this->attributes['amount'],
            'dueDate' => $this->attributes['due_date'],
            'isPaid' => $this->attributes['is_paid'],
        ];
    }

    public function actions()
    {
        return $this->hasMany(Action::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function latestAction()
    {
        return $this->hasOne(Action::class)->latestOfMany('action_date');
    }

    public function partner()
    {
        return $this->belongsTo(Partner::class);
    }


}
