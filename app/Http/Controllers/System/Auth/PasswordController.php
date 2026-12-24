<?php

namespace App\Http\Controllers\System\Auth;

use function __;
use App\Hype;
use function back;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class PasswordController extends Controller
{
    /**
     * Update the user's password.
     *
     * @param Request $request
     * @return RedirectResponse
     *
     */
    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();
        $input = $request->all();

        Validator::make($request->all(), [
            'current_password' => ['required', 'string'],
            'password' => Hype::passwordRules(),
        ])->after(function ($validator) use ($user, $input) {
            if (! isset($input['current_password']) || ! Hash::check($input['current_password'], $user->password)) {
                $validator->errors()->add('current_password', __('The provided password does not match your current password.'));
            }
        })->validateWithBag('updatePassword');

        $user->forceFill([
            'password' => Hash::make($input['password']),
        ])->save();

        return back()->with('status', 'password-updated');
    }
}
