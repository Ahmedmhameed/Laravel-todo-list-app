<?php

namespace App\Http\Controllers;

use App\Http\Requests\AvatarRequest;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Avatars (G35, G38). Upload and removal are of the signed-in user's own: no route takes a user
 * id. A file is streamed only to its owner and to current team mates (User::scopeAvatarVisibleTo).
 */
class AvatarController extends Controller
{
    public function __construct(private readonly UserService $users) {}

    /**
     * The address holds the file's random name, not a user id, so pictures cannot be listed by
     * counting. A guest, a user without access and a missing file get the same 404, so the answer
     * does not say whether there is a picture. Access is checked on every request (G39).
     */
    public function show(Request $request, string $file): StreamedResponse
    {
        $viewer = $request->user();

        abort_unless($viewer !== null, 404);

        $path = 'avatars/'.$file;

        abort_unless(
            User::query()->where('avatar_path', $path)->avatarVisibleTo($viewer)->exists() && Storage::disk('local')->exists($path),
            404,
        );

        // An image is not a page: without this the session would remember it as the previous one.
        $request->headers->set('X-Requested-With', 'XMLHttpRequest');

        return Storage::disk('local')->response($path, null, [
            'Cache-Control' => 'private, no-cache',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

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
