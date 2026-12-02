<?php

namespace App\Http\Controllers;

use App\Http\Requests\GeocodeRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Http;

class GeocodeController extends Controller
{
    public function __invoke(GeocodeRequest $request): RedirectResponse
    {
        $locations = Http::get('https://api.openweathermap.org/geo/1.0/direct', [
            'q' => $request->validated('place'),
            'limit' => 1,
            'appid' => config('services.openweather.key'),
        ])->json();

        if (empty($locations[0])) {
            return back()->withErrors(['place' => 'Ville introuvable.'])->withInput();
        }

        return redirect()->route('dashboard', [
            'latitude' => $locations[0]['lat'],
            'longitude' => $locations[0]['lon'],
            'city' => $locations[0]['name'],
        ]);
    }
}