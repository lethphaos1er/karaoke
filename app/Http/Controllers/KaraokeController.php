<?php

namespace App\Http\Controllers;

use App\Services\KaraokeService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response as InertiaResponse;

class KaraokeController extends Controller
{
    public function showKaraoke(): InertiaResponse
    {
       return Inertia::render('Karaoke');
    }

    public function generateKaraoke(Request $request, KaraokeService $karaokeService): InertiaResponse
    {
        $validated = $request->validate([
            'count' => 'required|integer|min:1|max:20',
            'language' => 'required|string|in:fr,en,mix',
        ]);

        $song = $karaokeService->processSong([
            'artist' => 'Queen',
            'title' => 'Bohemian Rhapsody',
        ]);

        return Inertia::render('Karaoke', [
            'songs' => [$song],
            'filters' => $validated,
        ]);
    }
}