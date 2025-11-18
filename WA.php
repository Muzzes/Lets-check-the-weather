<?php
$cityName = isset($_GET['cityName']) ? 
$_GET['cityName'] : "Borough";

// Database connection
$serverName = "sql301.infinityfree.com";
$userName = "if0_38247851";
$password = "";
$conn = new mysqli($serverName, $userName, $password);

if (!$conn) {
    echo json_encode(["error" => "Database connection failed: " . mysqli_connect_error()]);
    exit();
}

// Create the database if it doesn't exist
$createDatabase = "CREATE DATABASE IF NOT EXISTS if0_38247851_weather";
if (!mysqli_query($conn, $createDatabase)) {
    echo json_encode(["error" => "Failed to create database: " . mysqli_error($conn)]);
    exit();
}

// Select the database
mysqli_select_db($conn, 'if0_38247851_weather');

// Create the table if it doesn't exist
$createTable = "CREATE TABLE IF NOT EXISTS w_data (
    humidity VARCHAR(255),
    wind VARCHAR(250),
    pressure VARCHAR(225),
    city_name VARCHAR(225),
    date INT,
    cloud VARCHAR(225),
    temperature FLOAT(6),
    icon VARCHAR(3)
)";
if (!mysqli_query($conn, $createTable)) {
    echo json_encode(["error" => "Failed to create table: " . mysqli_error($conn)]);
    exit();
}

// Check if data exists for the city
$selectAllData = "SELECT * FROM w_data WHERE city_name = '$cityName'";
$result = mysqli_query($conn, $selectAllData);
// If no data exists, fetch new data from the OpenWeather API
if (mysqli_num_rows($result) == 0) {
    $apiKey = "5c55685faf445014c05433ae728803cb";
    $url = "https://api.openweathermap.org/data/2.5/weather?q=" . urlencode($cityName) . "&appid=$apiKey" ."&units=metric";
    $response = file_get_contents($url);
    $data = json_decode($response, true);

    if (isset($data['main'])) {
        $humidity = $data["main"]["humidity"];
        $wind = $data["wind"]["speed"];
        $pressure = $data["main"]["pressure"];
        $cloud = $data["weather"][0]["description"];
        $date = time();
        $temperature = $data["main"]["temp"];
        $icon = $data["weather"][0]["icon"];

        // Insert the fetched data into the database
        $insertData = "Insert INTO w_data (humidity, wind, pressure, city_name, date, cloud, temperature, icon)
                       VALUES ('$humidity', '$wind', '$pressure', '$cityName', '$date', '$cloud', '$temperature', '$icon')";
                       
        //Replace the fetched data
        $replacetData = "REPLACE INTO w_data (humidity, wind, pressure, city_name, date, cloud, temperature, icon)
                       VALUES ('$humidity', '$wind', '$pressure', '$cityName', '$date', '$cloud', '$temperature', '$icon')";
        if (!mysqli_query($conn, $insertData)) {
            echo json_encode(["error" => "Failed to insert data: " . mysqli_error($conn)]);
            exit();
        }

        // Return the fetched data
        echo json_encode([
            "city_name" => $cityName,
            "humidity" => $humidity,
            "wind" => $wind,
            "pressure" => $pressure,
            "cloud" => $cloud,
            "date" =>  $date,
            "temp" => $temperature,
            "icon" => $icon
        ]);
    } else {
        echo json_encode(["error" => "Failed to fetch data from API"]);
    }
} else {
    // Fetch the data from the database
    $data = mysqli_fetch_assoc($result);

    echo json_encode([
        "city_name" => $data['city_name'],
        "humidity" => $data['humidity'],
        "wind" => $data['wind'],
        "pressure" => $data['pressure'],
        "cloud" => $data['cloud'],
        "date" => $data['date'],
        "temp" => $data["temperature"],
        "icon" => $data["icon"]

    ]);
}

mysqli_close($conn);
?>