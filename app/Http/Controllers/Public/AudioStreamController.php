<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Track;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use App\Service\Public\AudioStreamService;

class AudioStreamController extends Controller
{
    public function stream(Track $track, AudioStreamService $streamService): BinaryFileResponse
    {
        $streamData = $streamService->getStreamData($track);

        while (ob_get_level() > 0) {
            ob_end_clean();
        }

        return response()->file($streamData['path'], [
            'Content-Type' => $streamData['mimeType'],
            'Accept-Ranges' => 'bytes',
            'Cache-Control' => 'no-cache, private',
        ]);
    }
    public function recordHistory(Request $request, Track $track, AudioStreamService $streamService): JsonResponse
    {
        $user = $request->user();

        if (!$user) {
            return response()->json(['status' => 'guest_ignored'], 200);
        }

        $validated = $request->validate([
            'played_duration_ms' => ['required', 'integer', 'min:1000'],
        ]);

        $streamService->recordListeningHistory(
            $user,
            $track,
            (int) $validated['played_duration_ms']
        );

        return response()->json([
            'status' => 'success',
            'message' => 'История прослушивания обновлена',
        ]);
    }
}
