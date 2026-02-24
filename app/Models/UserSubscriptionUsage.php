<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserSubscriptionUsage extends Model
{
    use HasFactory;

    protected $table = 'user_subscription_usage';

    protected $fillable = ['user_id', 'requests_used', 'requests_limit', 'period_start', 'period_end'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
