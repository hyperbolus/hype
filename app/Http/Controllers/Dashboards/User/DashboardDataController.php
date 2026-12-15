<?php

namespace App\Http\Controllers\Dashboards\User;

use App\Dashboards\UserDashboard;
use App\Models\Content\Review;
use Illuminate\Contracts\Support\Responsable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Str;

class DashboardDataController extends Controller
{
    public function show(Request $request): Responsable
    {
        return UserDashboard::page('settings.data', [
            'reviews' => $request->user()->reviews()->count(),
        ]);
    }

    public function export(Request $request) {
        // Force download, stream and chunk hopefully prevents OOM for Panopticon/NJ/whoever
        return response()->streamDownload(function () use (&$request) {
            $fields = ['id', 'level_id', 'level.name', 'level.creator', 'rating_overall', 'rating_visuals', 'rating_gameplay'];

            if ($request->boolean('options.review')) $fields[] = 'review';

            $fields = [...$fields, 'created_at'];

            $out = fopen('php://output', 'w');
            fputcsv($out, $fields);

            $request->user()
                ->reviews()
                ->select(array_filter($fields, fn ($key) => !Str::startsWith($key, 'level.')))
                ->with('level:id,name,creator')
                ->lazyById()->each(function ($r) use (&$out, &$fields) {
                $data = array_map(function ($key) use (&$r) {
                    if (Str::startsWith($key, 'level.')) {
                        $nestKey = Str::after($key, 'level.');
                        return $r->level->{$nestKey} ?? '';
                    } else {
                        return $r->{$key} ?? '';
                    }
                }, $fields);
                fputcsv($out, $data);
            });

            fclose($out);
        }, $request->user()->name . '_ratings_' . now()->format('Y_m_d') . '.csv', [
            'Content-Type' => 'text/csv',
        ]);
    }
}
