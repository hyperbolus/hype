<?php

namespace App\Enums;

enum VisibilityType: int
{
    case Private = 0;
    case Public = 1;
    case Friends = 2;
    case Count = 3;

    public static function attributes(): array
    {
        return [self::Private->value, self::Public->value, self::Friends->value];
    }
}
