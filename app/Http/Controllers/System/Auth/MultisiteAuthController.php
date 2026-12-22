<?php

namespace App\Http\Controllers\System\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\Support\Responsable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Cookie;

class MultisiteAuthController extends Controller
{
    public function __invoke(Request $request): Responsable
    {
        abort_if(!$request->hasValidSignature(), 400, 'Insecure URL');

        // Like a passport! Except Passport is a Laravel product, so let's not confuse anyone.
        $visa = Cache::get('auth::migration.' . $request->string('token'));

        // If our URL is signed, this should never happen; otherwise, we fucked up!
        abort_if(!$visa, 400, 'Invalid Token');

        // Some little check. Not foolproof, but can stand in the way of migration URL theft
        // IPs are an unreliable substitute for this check for various reasons
        abort_if($request->userAgent() !== $visa['agent'], 400, 'Insecure Origin');

        // Invalidate the migration token to prevent replay attacks from session thieves
        Cache::forget('auth::migration.' . $request->string('token'));

        // Set the session. Both domains should now share one session.
        // NOTE: They are the SAME session! If one is logged out, the other is as well.
        // NOTE: Because we manually set cookies, this does NOT fire login events!
        session()->setId($visa['session']);
        session()->start();

        // If we should also mirror the user's "remember me" cookie from the origin site
        if ($visa['remember']) {
            // TODO: Try to use protected SessionGuard::queueRecallerCookie instead of reimplementing
            $user = $request->user();
            $recaller = $user->getAuthIdentifier().'|'.$user->getRememberToken().'|'.$user->getAuthPassword();

            // NOTE: Technically, this will extend the expiration for *this* cookie; not the other.
            // TODO: You can *set* the remember duration, but not *get* it; so we hardcode it.
            Cookie::queue(Cookie::make(auth()->getRecallerName(), $recaller, 576000));
        }

        return redirect('/');
    }
}
