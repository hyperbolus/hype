<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin IdeHelperLinkedAccount
 */
class LinkedAccount extends Model
{
    protected $casts = [
        'expires_at' => 'datetime',
    ];
}
