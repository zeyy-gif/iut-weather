<?php

namespace App\Http\Controllers;

use App\Http\Requests\GeocodeRequest;
use App\Services\OpenWeatherService;
use Illuminate\Http\RedirectResponse;

class GeocodeController extends Controller
{
    // GeocodeRequest validates "place" before this method runs.
    public function __invoke(GeocodeRequest $request, OpenWeatherService $weather): RedirectResponse
    {
        $location = $weather->geocode($request->validated('place'));

        if ($location === null) {
            // Back to the form with an error message and the previous input.
            return back()
                ->withErrors(['place' => 'Ville introuvable (ou service indisponible).'])
                ->withInput();
        }

        // Post/Redirect/Get: the coordinates go in the URL, so the page can be refreshed or shared.
        return redirect()->route('dashboard', [
            'latitude' => $location['lat'],
            'longitude' => $location['lon'],
            'city' => $location['name'],
        ]);
    }
}