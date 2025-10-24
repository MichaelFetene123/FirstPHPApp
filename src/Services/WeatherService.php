<?php

namespace App\Services;

use GuzzleHttp\Client;

class WeatherService
{
    private Client $client;

    private string $apiKey;
    private string $apiUrl;

    public function __construct(?string $apiKey = null, string $apiUrl = 'https://api.openweathermap.org/data/2.5/weather')
    {
        // prefer constructor argument, then environment variable, then fallback (not recommended)
        $this->apiKey = $apiKey ?? getenv('OPENWEATHER_API_KEY') ?: '';
        $this->apiUrl = $apiUrl;

        $this->client = new Client();
    }

    public function getWeather(string $city): array
    {
        if (empty($this->apiKey)) {
            throw new \RuntimeException('OpenWeather API key not provided. Set the OPENWEATHER_API_KEY environment variable or pass the key as the first constructor argument.');
        }
        $response = $this->client->get($this->apiUrl, [
            'query' => [
                'q' => $city,
                'appid' => $this->apiKey,
                'units' => 'metric',
            ],
            // NOTE: For local Windows environments without a configured CA bundle,
            // you can disable verification temporarily. DO NOT use this in production.
            'verify' => false,
        ]);

        $weatherData = json_decode($response->getBody()->getContents(), true);

        return [
            'city' => $weatherData['name'] ?? null,
            'temperature' => $weatherData['main']['temp'] ?? null,
            'description' => $weatherData['weather'][0]['description'] ?? null,
            'humidity' => $weatherData['main']['humidity'] ?? null,
        ];
    }
}
