<?php

namespace App\Http\Middleware;

use App\Actions\Statistics;
use App\Hype;
use App\Models\Content\Playlist;
use App\Models\System\Message;
use App\Models\System\Setting;
use App\Models\System\User;
use App\Wiki;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Inertia\Middleware;
use Tightenco\Ziggy\Ziggy;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     *
     * @param Request $request
     * @return string|null
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Defines the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     *
     * @param Request $request
     * @return array
     */
    public function share(Request $request): array
    {
        $firstLoad = $request->hasHeader('X-Inertia') ? [] : [
            'statistics' => [
                'counts' => Statistics::all(),
                'patreon' => Statistics::patreon()
            ],
            'settings' => (function () use ($request) {
                $settings = Setting::query()->where('public', '=', true)->get()->map(function (Setting $setting) {
                    $setting->makeHidden(['key']);
                    if ($setting->type === 4) {
                        $setting->value = json_decode($setting->value);
                    }

                    return $setting;
                })->groupBy('site')->mapWithKeys(function ($group) {
                    return $group->keyBy('key');
                });

                $settings['_report_reasons'] = config('hyperbolus.report_reasons');
                $settings['_wiki'] = [
                    'namespaces' => Wiki::$namespaces,
                    'languages' => Wiki::$languages,
                    'defaultNamespace' => Wiki::$defaultNamespace,
                    'defaultLanguage' => Wiki::$defaultLang,
                ];
                $settings['_subsite'] = Hype::getSubsite();

                return $settings;
            })(),
            // TODO: This is for SSR, try to see if we can forego this entirely because its BIG
            'ziggy' => function () use ($request) {
                return array_merge((new Ziggy)->toArray(), [
                    'location' => $request->url(),
                ]);
            },
            'asset_url' => config('app.asset_url'),
        ];

        return array_merge(parent::share($request), array_filter([
            'app' => function () use ($firstLoad, $request) {
                return [
                    'patron' => User::query()->where('premium_expires_at', '>', now())->inRandomOrder()->first(),
                    'auth' => auth()->check(),
                    'flash' => $request->session()->get('flash', []),
                    'csrf' => csrf_token(),
                    ...$firstLoad,
                ];
            },
            'user' => function () use ($request) {
                if (!$request->user()) {
                    return null;
                }

                return array_merge($request->user()->itsMe()->toArray(), [
                    'impersonating' => app('impersonate')->isImpersonating(),
                    'two_factor_enabled' => !is_null($request->user()->two_factor_secret),
                    //'linked_accounts' => $request->user()->accounts,
                    'roles' => $request->user()->roles->pluck('name'),
                    'relationships' => $request->user()->relationships()->get()->groupBy(function ($relationship) {
                        return $relationship->pivot->type;
                    })->map(function ($relationship) {
                        return $relationship->keyBy('id');
                    }),
                    'notifications' => (function () use ($request) {
                        $user = $request->user();
                        /**
                         * @type User $user
                         */
                        return $user->unreadNotifications()->get();
                    })(),
                    'messages' => Message::query()->where('recipient_id', '=', $request->user()->id)->where('read_at', '=', null)->count(),
                    'playlists' => $request->user()->playlists()->with(['levels' => function ($query) {
                        $query->select('levels.id');
                    }])->get()->each(function (Playlist $playlist) {
                        $playlist->setAttribute('levelIDs', $playlist->levels->modelKeys());
                    }),
                ]);
            },
            'errors' => [],
            'errorBags' => function () {
                return collect(optional(Session::get('errors'))->getBags() ?: [])->mapWithKeys(function ($bag, $key) {
                    return [$key => $bag->messages()];
                })->all();
            },
            'auth' => auth()->check(),
        ]));
    }
}
