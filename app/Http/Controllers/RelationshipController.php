<?php

namespace App\Http\Controllers;

use App\Enums\RelationshipType;
use App\Models\Relationship;
use App\Models\System\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RelationshipController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'user_id' => [
                'required',
                // No tulpas, sorry
                Rule::exists('users', 'id'),
                // No selfcest, sorry
                Rule::notIn([$request->user()->id]),
            ],
            'type' => ['required', Rule::in(RelationshipType::cases())],

        ]);

        Relationship::query()->upsert([
            'from_id' => $request->user()->id,
            'to_id' => $request->integer('user_id'),
            'type' => $request->integer('type'),
        ], ['from_id', 'to_id', 'type'], ['from_id', 'to_id', 'type']);

        return back();
    }

    public function update(Request $request, Relationship $relationship)
    {
        //
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        $request->validate([
            'user_id' => [
                'required',
                Rule::exists('users', 'id'),
                Rule::notIn([$request->user()->id]),
            ],
            'type' => ['required', Rule::in(RelationshipType::cases())],

        ]);

        Relationship::query()
            ->where('type', $request->integer('type'))
            ->where('from_id', $request->user()->id)
            ->where('to_id', $user->id)
            ->delete();

        return back();
    }
}
