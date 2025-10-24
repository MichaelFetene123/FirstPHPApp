<?php
use App\Services\WeatherService;

require_once __DIR__ . '/vendor/autoload.php';

// city from first CLI arg or default
$city = $argv[1] ?? 'vienna';

// api key from second CLI arg or env var
$apiKey = $argv[2] ?? getenv('OPENWEATHER_API_KEY') ?: null;

$weatherService = new WeatherService($apiKey);

$weather = $weatherService->getWeather($city);

var_dump($weather);
?>