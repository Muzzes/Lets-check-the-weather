let city = document.getElementById("city");
let date = document.getElementById("date");
let temperature = document.getElementById("degree");
let cloud = document.getElementById("clouds")
let wind = document.getElementById("km")
let humidity = document.getElementById("per")
let input = document.getElementById("input")
let button = document.getElementById("search")
let press = document.getElementById("hpa")
let API_Key = "5c55685faf445014c05433ae728803cb";
let searchBar = document.getElementById("searchBar")
let img = document.getElementById("png")
let time = document.getElementById("time")


async function Datafetch(cityName) {

    let data;
    if (navigator.onLine) {
        console.log("Online")
        const response = await fetch("http://meejanweatherapp.wuaze.com/Prototype3/WA.php?cityName="+ cityName);
        data = await response.json();
        // Save data to localStorage
        localStorage.setItem(cityName, JSON.stringify(data));
    }
    
    else {
        console.log("Offline")
        // Offline: Retrieve data from localStorage
        data = JSON.parse(localStorage.getItem(cityName));
    }


console.log(data);
console.log(data.city_name);

city.textContent = data.city_name;
temperature.textContent = Math.round(data.temp)+" °C";
cloud.textContent = data.cloud;
wind.textContent = data.wind+" m/s";
humidity.textContent = data.humidity+" %";
press.textContent = data.pressure+"m/b";
timestamp = data.date;
timezone = new Date(timestamp*1000);
localtime = timezone.toLocaleDateString("en-US", {
    weekday : "short",
    year:"numeric",
    month : "2-digit",
    day : "2-digit"
});
time.textContent = localtime;

let icon=data.icon;
img.src = "https://openweathermap.org/img/wn/"+icon+"@4x.png";
}
Datafetch('Borough');

button.addEventListener("click", function(){
    Datafetch(searchBar.value);
})
