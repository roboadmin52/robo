<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentLog extends Model
{
    use HasFactory;

    protected $table = 'payments_log';

    protected $fillable = ['user_id', 'stripe_id', 'amount', 'currency', 'status', 'payment_method'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
