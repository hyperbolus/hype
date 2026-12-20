<?php

namespace App\Http\Controllers\System;

use App\Enums\RelationshipType;
use App\Http\Controllers\Controller;
use App\Models\Content\Playlist;
use App\Models\Content\Post;
use App\Models\Content\Review;
use App\Models\Content\Video;
use App\Models\System\User;
use Illuminate\Contracts\Support\Responsable;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(): Responsable
    {
        return page('Users/Index', [
            'users' => sorting(User::profile()->withCount('reviews'))
                ->where('created_at', '<', now()->subDay())
                ->paginatorOptions(18, 1, 18 * 2)
                ->paginate(),
            'sorting' => sorting(User::class),
        ])->meta('Member List', 'Browse the list of registered Hyperbolus users');
    }

    public function relationships(User $user, string $type): Responsable
    {
        $q = match ($type) {
            'friends' => $user->friends(),
            'enemies' => $user->enemies(),
            'followers' => $user->followers(),
            'following' => $user->following(),
            default => null,
        };

        if (!$q) abort(404);

        $visibility = $user->getAttribute($type . '_visibility');

        if (!(auth()->check() && auth()->user()->id === $user->id)) {
            if ($visibility === 0 || $visibility === 3) {
                abort(403);
            } else if ($user->getAttribute($type . '_visibility') === 2) {
                if (!(auth()->check() && $user->hasRelationshipTo(auth()->user(), RelationshipType::Friend))) abort(403);
            }
        }

        return page('Users/Sections/Relationships', [
            'profile' => $user->withRelationships()->loadCount(['threads', 'posts', 'playlists', 'videos', 'reviews', 'names']),
            'users' => sorting($q->getQuery())
                ->paginatorOptions(18, 1, 18 * 2)
                ->paginate(),
            'sorting' => sorting($q->getQuery()),
            'type' => $type,
        ])->meta($user->name, 'View user relationships')
            ->breadcrumbs([
                crumb('Users', route('users.index'))
            ]);
    }

    public function show(User $user): Responsable
    {
        $relationshipCounts = [];

        if (auth()->check() && $user->id === auth()->user()->id) {
            $relationshipCounts = $user->controlledRelationships;
        } else {
            foreach ($user->controlledRelationships as $type) {
                $visibility = $user->getAttribute($type . '_visibility');
                if ($visibility === 1 || $visibility === 3 || $visibility === null) $relationshipCounts[] = $type;
                if ($visibility === 2) {
                    if (!auth()->check()) continue;
                    if ($user->hasRelationshipTo(auth()->user(), RelationshipType::Friend)) $relationshipCounts[] = $type;
                }
            }
        }

        // TODO: appends
        return page('Users/Show', [
            'profile' => $user->withRelationships()->loadCount([...$relationshipCounts, 'threads', 'posts', 'playlists', 'videos', 'reviews', 'names']),
            'comments' => $user->comments()->latest()->paginate(10, ['*'], 'comments'),
            'curve' => Review::curve($user)
        ])->meta($user->name, $user->bio ?? 'This user has no bio.')
            ->breadcrumbs([
                crumb('Users', route('users.index'))
            ]);
    }

    public function reviews(Request $request, User $user): Responsable
    {
        $reviews = Review::query()->where('user_id', $user->id);

        $ranges = [
            'difficulty' => (string) $request->string('difficulty', '0-100'),
            'overall' => (string) $request->string('overall', '0-10'),
            'visuals' => (string) $request->string('visuals', '0-10'),
            'gameplay' => (string) $request->string('gameplay', '0-10'),
        ];

        if ($ranges['difficulty'] == '0-100') unset($ranges['difficulty']);
        if ($ranges['overall'] == '0-10') unset($ranges['overall']);
        if ($ranges['visuals'] == '0-10') unset($ranges['visuals']);
        if ($ranges['gameplay'] == '0-10') unset($ranges['gameplay']);

        foreach ($ranges as $key => $range) {
            $reviews->whereBetween('rating_' . $key, clampRange($range, 0, $key === 'difficulty' ? 100 : 10));
        }

        return page('Users/Sections/Reviews', [
            'profile' => $user->withRelationships()->loadCount(['threads', 'posts', 'playlists', 'videos', 'reviews']),
            'reviews' => sorting($reviews)->latest()
                ->filters()
                ->removeFilter('following')
                ->with('level')
                ->append($ranges)
                ->paginatorOptions(10, 1, 30)
                ->paginate(),
            'curve' => Review::curve($user),
            'sorting' => sorting(Review::class)->filters()->removeFilter('following')->append($ranges)
        ])->meta('Reviews', $user->name . '\'s Level Reviews')
            ->breadcrumbs([
                crumb('Users', route('users.index')),
                crumb($user->name, route('users.show', $user->id)),
            ]);
    }

    public function videos(User $user): Responsable
    {
        $videos = sorting(Video::query())
            ->where('user_id', $user->id)
            ->paginatorOptions(12, 1, 30);
        $paginate = $videos->paginate();

        return page('Users/Sections/Videos', [
            'profile' => $user->withRelationships()->loadCount(['threads', 'posts', 'playlists', 'videos', 'reviews']),
            'videos' => $paginate,
            'sorting' => $videos
        ])->meta('Videos', $user->name . ' has added ' . $paginate->total() . ' to the site')
            ->breadcrumbs([
                crumb('Users', route('users.index')),
                crumb($user->name, route('users.show', $user->id)),
            ]);
    }

    public function playlists(User $user): Responsable
    {
        $playlists = sorting(Playlist::class)->with('owner')->where('owner_id', $user->id);

        if (auth()->check()) {
            if (auth()->id() !== $user->id && !auth()->user()->hasAnyRole(['moderator', 'admin'])) {
                $playlists->where('visibility', 'public');
            }
        } else {
            $playlists->where('visibility', 'public');
        }

        $playlists = $playlists->paginate(10);

        return page('Users/Sections/Playlists', [
            'profile' => $user->withRelationships()->loadCount(['threads', 'posts', 'playlists', 'videos', 'reviews']),
            'playlists' => $playlists,
            'sorting' => sorting(Playlist::class)
        ])->meta('Playlists', $user->name . ' has ' . $playlists->total() . ' playlists')
            ->breadcrumbs([
                crumb('Users', route('users.index')),
                crumb($user->name, route('users.show', $user->id)),
            ]);
    }

    public function posts(User $user): Responsable
    {
        // TODO: trashed should be automatic
        $posts = sorting(Post::query()->withoutTrashed())
            ->where('author_id', $user->id)
            ->with(['author', 'thread'])
            ->paginate(10);

        return page('Users/Sections/Posts', [
            'profile' => $user->withRelationships()->loadCount(['threads', 'posts', 'playlists', 'videos', 'reviews']),
            'posts' => $posts,
            'sorting' => sorting(Post::class)
        ])->meta('Posts', $user->name . ' has ' . $posts->total() . ' posts')
            ->breadcrumbs([
                crumb('Users', route('users.index')),
                crumb($user->name, route('users.show', $user->id)),
            ]);
    }
}
