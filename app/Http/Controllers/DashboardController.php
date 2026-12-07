<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $lat = $request->query('latitude');
        $lon = $request->query('longitude');
        $weatherData = null;

        if ($lat && $lon) {
            $weatherData = Http::get('https://api.openweathermap.org/data/2.5/weather', [
                'lat' => $lat,
                'lon' => $lon,
                'units' => 'metric',
                'lang' => 'fr',
                'appid' => config('services.openweather.key'),
            ])->json();
        }

        return view('dashboard', [
            'weatherData' => $weatherData,
            'city' => $request->query('city')
        ]);
    }
}