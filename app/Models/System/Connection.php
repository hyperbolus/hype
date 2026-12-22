<?php

namespace App\Models\System;

use App\Models\IdeHelperConnection;
use Illuminate\Database\Eloquent\Model;

/**
 * @mixin IdeHelperConnection
 */
class Connection extends Model
{
    protected $hidden = [
        'data',
        'refresh',
        'token',
        'token_expires_at',
    ];
}
