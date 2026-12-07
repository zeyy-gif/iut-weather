<?php

namespace App\Http\Controllers;

use App\Services\OpenWeatherService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ApiWeatherController extends Controller
{
    public function __invoke(Request $request, OpenWeatherService $weather): JsonResponse
    {
        // On failure, Laravel returns a 422 JSON response with the error messages.
        $validated = $request->validate([
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
        ]);

        $data = $weather->currentWeather((float) $validated['latitude'], (float) $validated['longitude']);

        if ($data === null) {
            // 502 Bad Gateway: our API works, the upstream service failed.
            return response()->json(['message' => 'Service météo indisponible.'], 502);
        }

        return response()->json($data);
    }
}