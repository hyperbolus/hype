<?php

namespace App\Actions;

use App\Models\Content\Review;
use App\Models\Game\Level;
use App\Models\System\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class CalculateRatings
{
    const int CHART_THRESHOLD = 5;
    const int WEIGHT_THRESHOLD = 15;

    private static function score(float $avg, float $count, int $scale = 10): float
    {
        $threshold = self::WEIGHT_THRESHOLD;
        $all_avg = 6;
        $confidence = 10;
        $theta = 0.44;

        // Don't weight after $threshold reached
        if ($count < $threshold) {
            return lerp($avg, ($avg * $count + $confidence * $all_avg) / ($count + $confidence), $theta);
        } else {
            return $avg;
        }
    }

    public static function rankings(bool $force = false)
    {
        // Multiple levels can occupy one rank, they tie, the amount is joint_ranked.
        // The next rank is the previous, tied, rank + number of tied levels occupying that rank.
        // ex. #1 no tie, #2 3-way tie, next rank is #5
        // As such, it is possible for the top 100 "rankings" to contain more than 100 "levels".
        // The frontend will only show the rank badge if the level's rank <= 100
        // But levels ranked beyond #100 may still have a filled-in rank
        // Since in the DB we need to select levels, we need to guess how many to check

        // CAUTION: Still, it remains possible, though unlikely, for a rank <= 100 to have any number of levels
        // So we set a limit with decent headroom for this. ex. Level is rank #100 (999-way tie)
        // NOTE: As the site grows this might need adjusting
        $limit = 200;

        // Because this is fairly expensive to do on every request we'll cache it.
        // TODO@optimization: When a rating is submitted, force invalidate/regenerate cache so it is never out of date?
        $rankings = Cache::get('levels:rankings');

        if (!$rankings || $force) {
            // We only rank by overall
            // TODO@maybe: Rank by all types of ratings? They don't get used muc though
            $top = Level::query()
                ->select(['id', 'name', 'rating_overall'])
                ->withCount('reviews')
                ->orderByDesc('rating_overall')
                ->orderByDesc('reviews_count')
                ->limit($limit)
                ->get();

            for ($i = 0; $i < $top->count(); $i++) {
                // Check if current level score matches previous level score. If equal they tie for that rank.
                if ($i > 0 && $top[$i]['rating_overall'] === $top[$i - 1]['rating_overall']) {
                    // Copy rank of tied level before.
                    // This will cascade for further score ties in a chain of n-way ties.
                    $rank = $top[$i - 1]['rank'];
                } else {
                    // Ranks start at 1 not 0, so we add 1
                    $rank = $i + 1;
                }

                $top[$i] = [
                    'id' => $top[$i]->id,
                    'rating_overall' => $top[$i]['rating_overall'],
                    'rank' => $rank,
                ];
            }

            Cache::put('levels:rankings', $top, now()->addHour());
            $rankings = $top;
        }

        return $rankings;
    }

    public static function rank(int $id, bool $force = false): array
    {
        $rankings = self::rankings($force);

        if ($rankings->where('id', $id)->count() > 0) {
            $rank = $rankings->where('id', $id)->first()['rank'];
            return [
                'rank' => $rankings->where('id', $id)->first()['rank'],
                'joint_ranked' => $rankings->where('rank', $rank)->count()
            ];
        }

        return [];
    }

    public static function all(?array $ids = null): void
    {
        $threshold = self::CHART_THRESHOLD;
        $chunk_select = 4000;
        $chunk_update = 1000;
        $columns = ['gameplay', 'visuals', 'overall'];

        // Reset all level averages
        Level::withoutTimestamps(function () use ($ids) {
            $q = Level::query();

            if (is_array($ids)) {
                $q = $q->whereIn('id', $ids);
            }

            $q->update([
                'rating_gameplay' => null,
                'rating_visuals' => null,
                'rating_overall' => null
            ]);
        });

        $levels = [];

        $counts = array_fill_keys($columns, []);
        $totals = array_fill_keys($columns, []);

        // TODO@optimize: take two k:v arrays one for list of banned_at > now() one for weight IS NOT <default>
        $users = User::query()
            ->select(['id', 'weight', 'banned_at'])
            ->whereHas('reviews')
            ->get()
            ->keyBy('id');

        $q = Review::query();

        if (is_array($ids)) {
            $q = $q->whereIn('level_id', $ids);
        }

        $q->select(['id', 'rating_gameplay', 'rating_visuals', 'rating_overall', 'weight', 'level_id', 'user_id'])
            ->chunk($chunk_select, function (Collection $reviews) use (&$users, &$counts, &$totals, &$levels, &$columns) {
                for ($i = 0, $count = $reviews->count(); $i < $count; $i++) {
                    $review = $reviews[$i];
                    $level_id = $review->level_id;
                    $levels[] = $level_id;

                    // If we haven't seen this level yet
                    array_map(function ($column) use (&$totals, &$counts, &$level_id) {
                        if (!array_key_exists($level_id, $counts[$column])) $counts[$column][$level_id] = 0;
                        if (!array_key_exists($level_id, $totals[$column])) $totals[$column][$level_id] = 0;
                    }, $columns);

                    $weight = 0;

                    // Get review's user and set their weight based on column or if banned set to 0
                    if ($users->has($reviews[$i]->user_id)) {
                        $user = $users->get($reviews[$i]->user_id);
                        $weight = $user->banned_at === null ? $user->weight : 0;
                    }

                    // Review's weight trumps all weights
                    $weight = $review->weight ?? $weight;

                    // Tally up weighted scores
                    array_map(function ($column) use (&$totals, &$counts, &$level_id, &$review, &$weight) {
                        // Don't accumulate if rating was null
                        if ($review['rating_' . $column] !== null) {
                            $counts[$column][$level_id] += $weight;
                            $totals[$column][$level_id] += $review['rating_' . $column] * $weight;
                        }
                    }, $columns);
                }
            });

        // try to free from memory
        $users = null;

        $updates = [];

        // average our review tallies if the count is over threshold
        for ($i = 0, $count = count($levels); $i < $count; $i++) {
            $id = $levels[$i];

            $update = [
                'id' => $levels[$i],
                'rating_gameplay' => null,
                'rating_gameplay_weighted' => null,
                'rating_visuals' => null,
                'rating_visuals_weighted' => null,
                'rating_overall' => null,
                'rating_overall_weighted' => null,
            ];

            array_map(function ($c) use (&$counts, &$totals, &$id, &$threshold, &$update) {
                // If review count passes threshold, then calculate the final average score
                if ($counts[$c][$id] >= $threshold) {
                    $avg = $totals[$c][$id] / $counts[$c][$id];
                    $update['rating_' . $c] = self::score($avg, $counts[$c][$id]);
                    // $update['rating_' . $c . '_weighted'] = self::score($avg, $counts[$c][$id]);
                }
            }, $columns);

            $updates[] = $update;

            if ($i % $chunk_update === 0 || $i + 1 >= $count) {
                Level::withoutTimestamps(function () use (&$updates) {
                    Level::query()->upsert(
                        $updates,
                        'id',
                        ['rating_gameplay', 'rating_visuals', 'rating_overall']
                    );
                });

                $updates = [];
            }
        }
    }

    public static function level(Level $level): void
    {
        self::all([$level->id]);
    }
}
