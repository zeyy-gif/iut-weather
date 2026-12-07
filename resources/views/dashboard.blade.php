<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('geocode') }}" class="flex items-center gap-3">
                        @csrf
                        <input
                            type="text"
                            name="place"
                            value="{{ old('place') }}"
                            placeholder="Ex: Dijon"
                            class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                        >
                        <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded-md hover:bg-gray-700">
                            Search
                        </button>
                    </form>

                    <x-input-error :messages="$errors->get('place')" class="mt-2" />

                    @if ($weatherData && isset($weatherData['main']))
                        <div class="mt-6 p-4 border rounded-lg bg-gray-50">
                            <h3 class="text-lg font-semibold">Weather in {{$city ?? $weatherData['name'] }}</h3>
                            <p class="mt-1">Temperature : {{ $weatherData['main']['temp'] }} °C</p>
                            <p>Conditions : {{ ucfirst($weatherData['weather'][0]['description']) }}</p>
                            <p class="mt-1">Temperature : {{ $weatherData['main']['temp'] }} °C</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>