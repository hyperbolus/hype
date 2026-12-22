<?php

namespace App\Http\Controllers\System;

use App\Enums\RelationshipType;
use App\Http\Controllers\Controller;
use App\Models\Social\Relationship;
use App\Models\System\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RelationshipController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'user_id' => [
                'required',
                // No tulpas, sorry
                Rule::exists('users', 'id'),
                // No selfcest, sorry
                Rule::notIn([$request->user()->id]),
            ],
            'type' => ['required', Rule::enum(RelationshipType::class)],
        ]);

        $type = RelationshipType::from($data['type']);

        if ($type->isMutual()) {
            $inverse = Relationship::query()
                ->where('type', $type)
                ->where('from_id', $data['user_id'])
                ->where('to_id', $request->user()->id)
                ->first();

            // Other person already send a request, accept it and create both relationships
            if ($inverse) {
                $inverse->accepted = true;
                $inverse->save();

                Relationship::query()->upsert([
                    'from_id' => $request->user()->id,
                    'to_id' => $data['user_id'],
                    'type' => $type,
                    'accepted' => true,
                ], ['from_id', 'to_id', 'type'], ['from_id', 'to_id', 'type', 'accepted']);

                return back();
            }
        }

        Relationship::query()->upsert([
            'from_id' => $request->user()->id,
            'to_id' => $data['user_id'],
            'type' => $type,
        ], ['from_id', 'to_id', 'type'], ['from_id', 'to_id', 'type']);

        return back();
    }

    public function update(Request $request, Relationship $relationship)
    {
        //
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user === $request->user()->id) invalid('user', 'No selfcest');

        $type = $request->validate([
            'type' => ['required', 'integer', Rule::enum(RelationshipType::class)],
        ]);

        $type = RelationshipType::from($type['type']);

        Relationship::query()
            ->where('type', $type)
            ->where('from_id', $request->user()->id)
            ->where('to_id', $user->id)
            ->delete();

        if ($type->isMutual()) {
            Relationship::query()
                ->where('type', $type)
                ->where('to_id', $request->user()->id)
                ->where('from_id', $user->id)
                ->delete();
        }

        return back();
    }
}
