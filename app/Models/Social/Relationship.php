<?php

namespace App\Models\Social;

use App\Enums\RelationshipType;
use App\Models\IdeHelperRelationship;
use App\Models\System\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @mixin IdeHelperRelationship
 */
class Relationship extends Model
{
    protected $casts = [
        'type' => RelationshipType::class,
    ];

    public static array $mutual = [
        RelationshipType::Enemy,
        RelationshipType::Friend,
    ];

    protected $fillable = [
        'from_id',
        'to_id',
        'type',
        'accepted',
        'category',
    ];

    public static function exists(RelationshipType $type, int $from, int $to): bool
    {
        return Relationship::query()
            ->where('type', $type)
            ->where('from_id', $from)
            ->where('to_id', $to)
            ->exists();
    }

    public function to(): BelongsTo
    {
        return $this->belongsTo(User::class, 'to_id', 'id');
    }

    public function from(): BelongsTo
    {
        return $this->belongsTo(User::class, 'from_id', 'id');
    }
}
