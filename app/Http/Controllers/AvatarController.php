<?php

namespace App\Http\Controllers;

use App\Http\Requests\AvatarRequest;
use App\Services\UserService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;

/**
 * The signed-in user's own avatar (G35). No route takes a user id.
 */
class AvatarController extends Controller
{
    public function __construct(private readonly UserService $users) {}

    public function store(AvatarRequest $request): RedirectResponse
    {
        /** @var UploadedFile $file */
        $file = $request->file('avatar');

        $this->users->replaceAvatar($request->user(), $file);

        return back()->with('status', 'Avatar updated.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $this->users->removeAvatar($request->user());

        return back()->with('status', 'Avatar removed.');
    }
}
