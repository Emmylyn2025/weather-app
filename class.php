<?php
  //$key = getenv("api_key");


  class WeatherApp{
    private string $apikey;
    private string $baseUrl = "https://api.openweathermap.org/data/2.5/weather";

    public function __construct() {
      $this->apikey = getenv("api_key");
    }

    public function runapp(array $argv) {
      if (count($argv) < 2) {
        echo "Usage: php weather.php <city>\n";
        return;
      }

      //Get the city from the command line interface
      $city = $argv[1];

      //api url
      $url = $this->baseUrl . "?q=$city&appid=".$this->apikey."&units=metric";
      $response = file_get_contents($url);

      if ($response === FALSE) {
        echo "Error fetching weather data.\n";
        return;
      }

      //Get the response array
      $data = json_decode($response, true);

      if ($data["cod"] != 200) {
        echo "City not found.\n";
        exit;
      }

      echo "City: " . $data["name"] . "\n";
      echo "Temperature: " . $data["main"]["temp"] . "\n";
      echo "Country: " .$data["sys"]["country"]. "\n";
      echo "weather: " .$data["weather"][0]["description"];
    }
  }

  $app = new WeatherApp();
  $app->runapp($argv)
?>