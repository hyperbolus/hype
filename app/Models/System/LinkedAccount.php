<?php

namespace App\Models\System;

use App\Models\IdeHelperLinkedAccount;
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
