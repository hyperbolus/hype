<?php

namespace App\Models\Content;

use App\Models\IdeHelperMedia;
use App\Models\System\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @mixin IdeHelperMedia
 */
class Media extends Model
{
    public function owner(): BelongsTo {
        return $this->belongsTo(User::class, 'owner_id');
    }
}
