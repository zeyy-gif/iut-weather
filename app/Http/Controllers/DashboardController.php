<?php

namespace App\Http\Controllers;

use App\Services\OpenWeatherService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    // Laravel creates and injects OpenWeatherService automatically (dependency injection).
    public function __invoke(Request $request, OpenWeatherService $weather): View
    {
        $lat = $request->query('latitude');
        $lon = $request->query('longitude');
        $weatherData = null;

        // is_numeric() accepts "0", unlike a simple if ($lat && $lon), and rejects text.
        if (is_numeric($lat) && is_numeric($lon)) {
            $weatherData = $weather->currentWeather((float) $lat, (float) $lon);

            if ($weatherData === null) {
                // Displayed by <x-input-error> in the view.
                return view('dashboard', ['weatherData' => null])
                    ->withErrors(['place' => 'Service météo indisponible, réessayez plus tard.']);
            }
        }

        return view('dashboard', ['weatherData' => $weatherData]);
    }
}