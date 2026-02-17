<?php 
//$apikey = getenv("api_key");

//If the city is not given
// if ($argc < 2) {
//     echo "Usage: php weather.php <city>\n";
//     exit;
// }

//Get the city from the command line interface
//$city = $argv[1];

//Request to get the weather infomation from openweathermap
// $url = "https://api.openweathermap.org/data/2.5/weather?q=$city&appid=$apikey&units=metric";

//$response = file_get_contents($url);

// if ($response === FALSE) {
//     echo "Error fetching weather data.\n";
//     exit;
// }

//Get the response array
//$data = json_decode($response, true);
//print_r($data);

// if ($data["cod"] != 200) {
//     echo "City not found.\n";
//     exit;
// }

// echo "City: " . $data["name"] . "\n";
// echo "Temperature: " . $data["main"]["temp"] . "\n";
// echo "Country: " .$data["sys"]["country"]. "\n";
// echo "weather: " .$data["weather"][0]["description"]
?>