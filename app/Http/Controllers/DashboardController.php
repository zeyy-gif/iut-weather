<?php

namespace App\Http\Controllers;

use App\Services\OpenWeatherService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request, OpenWeatherService $weather): View
    { 
        $lat = $request->query('latitude');
        $lon = $request->query('longitude');
        $weatherData = null;

        if (is_numeric($lat) && is_numeric($lon)) {
            $weatherData = $weather->currentWeather((float) $lat, (float) $lon);
            //gets the weather info 

            if ($weatherData === null) {
               //gives the info to the dashboard
                return view('dashboard', ['weatherData' => null])
                    ->withErrors(['place' => 'Service météo indisponible, réessayez plus tard.']);
            }
        }
        return view('dashboard', ['weatherData' => $weatherData, 'city'=>$request->query('city')]);
    }
}