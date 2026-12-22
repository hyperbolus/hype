<?php

namespace App\Enums;

use App\Models\Social\Relationship;

enum RelationshipType: int
{
    case Follow = 5;
    case Block = 4;
    case Mute = 3;
    case Friend = 1;
    case Enemy = 2;

    public static function fromString(string $value): ?RelationshipType
    {
        return [
            'follow' => self::Follow,
            'block' => self::Block,
            'mute' => self::Mute,
            'friend' => self::Follow,
            'enemy' => self::Enemy,
        ][$value] ?? null;
    }

    public function isMutual(): bool
    {
        return in_array($this, Relationship::$mutual);
    }
}
