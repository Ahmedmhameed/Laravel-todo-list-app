<?php

namespace App\Http\Controllers;

use App\Exceptions\AccountDeletionBlockedException;
use App\Exceptions\UnconfirmedAccountDeletionException;
use App\Rules\CurrentPassword;
use App\Services\UserService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Deleting your own account (P3-01, G31). The password proves it is you; the counts prove you
 * saw what goes. The rules are UserService::deleteAccount's.
 */
class AccountController extends Controller
{
    public function destroy(Request $request, UserService $users): RedirectResponse
    {
        $request->validateWithBag('deleteAccount', [
            'current_password' => ['bail', 'required', 'string', new CurrentPassword],
        ]);

        try {
            $users->deleteAccount($request->user(), $request->only(['independent', 'teams']));
        } catch (AccountDeletionBlockedException $exception) {
            return back()->withErrors(['account' => $exception->getMessage()], 'deleteAccount');
        } catch (UnconfirmedAccountDeletionException) {
            return back()->withErrors(['account' => 'What would be deleted has changed. Check the new numbers and confirm again.'], 'deleteAccount');
        }

        // Not logout(): that saves a new remember token, which would write the deleted user back.
        Auth::logoutCurrentDevice();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', 'Your account has been deleted.');
    }
}
