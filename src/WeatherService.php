<?php

   namespace Fordp\LaravelLearnPhpFinal;

   use GuzzleHttp\Client;

    class WeatherService
    {

      private Client $client;

      public function __construct(
         private readonly string $apiKey = '71aa924efd4e1631501ccd383e43a8a0',
         private readonly string $apiUrl ='https://api.openweathermap.org/data/2.5/weather',

      )
      {
         $this->client = new Client();
      }

      public function getWeather(string $city): array
      {
        $response = $this->client->get($this->apiUrl, [

            'query' => [
               'q' => $city,
               'appid' => $this->apiKey,
               'units' => 'imperial',
            ]

         ]);

         $weatherData = json_decode($response->getBody()->getContents(), true);

         return [
            'city' => $weatherData['name'],
            'temperature' => $weatherData['main']['temp'],
            'description' => $weatherData['weather'][0]['description'],
            'humidity' => $weatherData['main']['humidity']
         ];
      }
    }