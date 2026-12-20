<?php

namespace App\Http\Controllers\Dashboards\User;

use App\Dashboards\UserDashboard;
use Illuminate\Contracts\Support\Responsable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class DashboardRelationshipController extends Controller
{
    public function show(Request $request): Responsable
    {
        $request->user()->load(['sentRelationships', 'receivedRelationships']);

        // standalone, floating, one-way, unary, labelled, unilateral, asserted
        return UserDashboard::page('settings.relationships', [
            'accepted' => $request->user()->acceptedRelationships->groupBy('pivot.type')->map(function ($r) {
                return $r->mapWithKeys(function ($user) {
                    return [$user->id => $user];
                });
            }),
            'unilateral' => $request->user()->unilateralRelationships->groupBy('pivot.type')->map(function ($r) {
                return $r->mapWithKeys(function ($user) {
                    return [$user->id => $user];
                });
            }),
            'pending' => [
                'sent' => $request->user()->sentRelationships->groupBy('pivot.type')->map(function ($r) {
                    return $r->mapWithKeys(function ($user) {
                        return [$user->id => $user];
                    });
                }),
                'received' => $request->user()->receivedRelationships->groupBy('pivot.type')->map(function ($r) {
                    return $r->mapWithKeys(function ($user) {
                        return [$user->id => $user];
                    });
                }),
            ],
        ]);
    }
}
