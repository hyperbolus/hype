<?php

namespace App\Models\Content;

use App\Models\IdeHelperRevisionText;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @mixin IdeHelperRevisionText
 */
class RevisionText extends Model
{
    protected $table = 'revision_text';

    public function revision(): BelongsTo
    {
        return $this->belongsTo(ModelRevision::class, 'revision_id');
    }
}
