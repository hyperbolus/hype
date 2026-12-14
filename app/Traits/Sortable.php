<?php

namespace App\Traits;

use App\FilterBuilder;

trait Sortable
{
    public function getSortableAttributes(): array
    {
        return [FilterBuilder::SORT_BY_DEFAULT];
    }

    public function getSortableFilters(): array
    {
        return [];
    }
}
