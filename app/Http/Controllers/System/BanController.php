<?php

namespace App\Http\Controllers\System;

use App\Http\Controllers\Controller;
use App\Models\System\Ban;
use Illuminate\Contracts\Support\Responsable;

class BanController extends Controller
{
    public function index(): Responsable
    {
        return page('Bans/Index', [
            'bans' => Ban::query()->with(['bannable', 'creator'])->latest()->get(),
            'sorting' => sorting(Ban::class),
        ])->meta('Bans', 'View banned users');
    }
}
