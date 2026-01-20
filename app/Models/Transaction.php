<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
USE Illuminate\Database\Eloquent\Factories\HasFactory;

class Transaction extends Model
{

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
