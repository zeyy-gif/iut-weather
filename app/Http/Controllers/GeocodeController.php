<?php

namespace App\Http\Controllers;

use App\Http\Requests\GeocodeRequest;
use App\Services\OpenWeatherService;
use Illuminate\Http\RedirectResponse;

class GeocodeController extends Controller
{
    // GeocodeRequest validates "place" 
    public function __invoke(GeocodeRequest $request, OpenWeatherService $weather): RedirectResponse
    {
        $location = $weather->geocode($request->validated('place'));

        if ($location === null) {
            //Errors if the city isn't found
            return back()
                ->withErrors(['place' => 'Ville introuvable.'])
                ->withInput();
        }

        // Gives the info to the dashboard
        return redirect()->route('dashboard', [
            'latitude' => $location['lat'],
            'longitude' => $location['lon'],
            'city' => $location['name'],
        ]);
    }
}