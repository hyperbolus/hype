<?php

namespace App\Models\System;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin IdeHelperSubscription
 */
class Subscription extends Model
{
    protected $fillable = [
        'subscriber_id',
        'subscribable_id',
        'subscribable_type',
        'email'
    ];

    protected $casts = [
      'email' => 'boolean'
    ];
}
