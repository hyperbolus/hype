<?php

namespace App\Scripts;

use App\Actions\CalculateRatings;
use App\Actions\CalculateReputation;
use App\Actions\MacroMetadata;
use App\Actions\VerifyPremiumPatreon;
use App\Attributes\Script;
use App\Models\System\Setting;
use App\Models\System\User;
use App\Notifications\Announcement;
use Illuminate\Support\Facades\Notification;

#[Script]
class AssortedScripts
{
    #[Script(
        title: 'Mass Notify',
        description: 'WARNING: Sends a notification to EVERY USER!',
        permissions: ['role:admin'],
    )]
    public static function announce(
        #[Script(title: 'Message')]
        string $message,
        #[Script(title: 'Link', description: 'URL when notification is clicked')]
        ?string $link
    ): void
    {
        Notification::send(User::all(), new Announcement($message, $link));
    }

    #[Script(
        title: 'Notify User',
        description: 'Sends a notification to one user',
        permissions: ['role:admin'],
    )]
    public static function notify(
        #[Script(title: 'User')]
        int $id,
        #[Script(title: 'Message')]
        string $message,
        #[Script(title: 'Link', description: 'URL when notification is clicked')]
        ?string $link
    ): void
    {
        Notification::send(User::query()->findOrFail($id), new Announcement($message, $link));
    }

    #[Script(
        title: 'Set featured level',
        description: 'Set featured level. Please make sure level is added and has a banner.',
        permissions: ['role:admin', 'role:moderator'],
    )]
    public static function setFeaturedLevel(
        #[Script(title: 'Level ID')]
        int $id,
    ): void
    {
        $setting = Setting::query()->where('key', 'frontpage_level')->first();
        $setting->value = $id;
        $setting->save();
    }

    #[Script(
        title: 'Set featured review(s)',
        description: 'Set featured review comma-separated IDs',
        permissions: ['role:admin', 'role:moderator'],
    )]
    public static function setFeaturedReview(
        #[Script(title: 'Review ID(s)')]
        string $ids,
    ): void
    {
        $key = 'frontpage_review';

        $setting = Setting::query()->where('key', $key)->first();

        if (!$setting) {
            $setting = new Setting();
            $setting->key = $key;
        }

        $setting->value = $ids;
        $setting->save();
    }

    #[Script(
        title: 'Check Patreon',
        description: 'Runs a verification to see if a user is subscribed on Patreon',
        permissions: ['role:admin'],
    )]
    public static function patreonAudit(
        #[Script(title: 'User ID')]
        string $user_id,
    ): void
    {
        VerifyPremiumPatreon::check(User::query()->findOrFail($user_id));
    }

    #[Script(
        title: 'Change Username',
        description: 'Change account username. Request',
        permissions: ['role:admin'],
    )]
    public static function changeUsername(
        #[Script(title: 'Target User ID')]
        int $user_id,
        #[Script(title: 'New Username')]
        string $newName,
        #[Script(title: 'Reason')]
        ?string $reason = null,
        #[Script(title: 'Hidden', description: '0 or 1. Hides from username history')]
        bool $hidden = false,
    ): void
    {
        $user = User::query()->findOrFail($user_id);

        if (!$user) return;

        $user->changeName($newName, $reason, $hidden, auth()->check() ? auth()->user()->id : null);
    }

    #[Script(
        title: 'Recalculate Ratings',
        description: 'Runs the level rating calculation for all levels site-wide',
        permissions: ['role:admin'],
    )]
    public static function ratings(): void
    {
        CalculateRatings::all();
        CalculateRatings::rankings(true);
    }

    #[Script(
        title: 'Recalculate Reputations',
        description: 'Recount reputation scores for all users',
        permissions: ['role:admin'],
    )]
    public static function reputations(): void
    {
        CalculateReputation::all();
    }

    #[Script(
        title: 'Update Macros',
        description: 'imma be real i forgot what this one does...',
        permissions: ['role:admin'],
    )]
    public static function macros(): void
    {
        MacroMetadata::all();
    }
}
