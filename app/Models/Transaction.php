<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = ['payment_id', 'type', 'amount', 'reference'];

    public function payment()
    {
        return $this->belongsTo(Payment::class);
    }
}
