<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    /**
     * G38: avatars uploaded to the public disk move to the private one. The paths stay.
     */
    public function up(): void
    {
        $this->move('public', 'local');
    }

    public function down(): void
    {
        $this->move('local', 'public');
    }

    private function move(string $from, string $to): void
    {
        foreach (DB::table('users')->whereNotNull('avatar_path')->pluck('avatar_path') as $path) {
            $source = Storage::disk($from);

            if (! $source->exists($path)) {
                continue;
            }

            if (! Storage::disk($to)->put($path, (string) $source->get($path))) {
                throw new RuntimeException("Could not move the avatar {$path}.");
            }

            $source->delete($path);
        }
    }
};
