<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Result extends Model
{
    protected $fillable = [
        'type',
        'amount',
        'rate',
        'years',
        'monthly_payment',
        'email'
    ];
}