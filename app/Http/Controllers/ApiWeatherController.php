<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ApiWeatherController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
        ]);

        $response = Http::get('https://api.openweathermap.org/data/2.5/weather', [
            'lat' => $validated['latitude'],
            'lon' => $validated['longitude'],
            'units' => 'metric',
            'lang' => 'fr',
            'appid' => config('services.openweather.key'),
        ]);

        return response()->json($response->json(), $response->status());
    }
}    