<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

// This service is responsible for communicating with the OpenWeather API so that the rest of the application doesn't have to deal with HTTP requests or caching.
class OpenWeatherService
{
    public function geocode(string $place): ?array
    {
        $locations = $this->get('/geo/1.0/direct', ['q' => $place, 'limit' => 1]);

        return $locations[0] ?? null;
    }

   // This method retrieves the current weather data for a given latitude and longitude. It uses caching to avoid making unnecessary requests to the OpenWeather API. 
    public function currentWeather(float $latitude, float $longitude): ?array // ?array = the method can return an array or null if the request fails or if the data is not found. The method takes two float parameters: latitude and longitude, which are used to specify the location for which the weather data is requested.
    {
        
        $lat = round($latitude, 2);
        $lon = round($longitude, 2);

        // Returns the cached value, or runs the closure and stores its result for the TTL.
        return Cache::remember( // Cache::remember is a method provided by Laravel to store and retrieve data from the cache. 
            "openweather:current:{$lat}:{$lon}",
            config('services.openweather.cache_ttl'),
            fn () => $this->get('/data/2.5/weather', [
                'lat' => $lat,
                'lon' => $lon,
                'units' => 'metric',
                'lang' => 'fr',
            ]),
        );
    }

      private function get(string $path, array $query = []): ?array
    {
        try {
            $response = Http::baseUrl(config('services.openweather.base_url')) // sets the base URL for the OpenWeather API using the value from the configuration file.
                ->timeout(5)
                ->get($path, $query + ['appid' => config('services.openweather.key')]);
        } catch (ConnectionException) {
            Log::warning('OpenWeather unreachable', ['path' => $path]);

            return null;
        }
        if ($response->failed()) {
            Log::warning('OpenWeather returned an error', [
                'path' => $path,
                'status' => $response->status(),
            ]);

            return null;
        }

        return $response->json();
    }
}