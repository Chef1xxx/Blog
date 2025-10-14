import './home.js'


$(document).ready(function () {
  if (navigator.geolocation) {
    navigator.geolocation.getCurrentPosition(
      function (position) {
        const lat = position.coords.latitude;
        const lon = position.coords.longitude;
        getWeather(lat, lon);
      },
      function (error) {
        $("#location").text("Ошибка определения местоположения: " + error.message);
      }
    );
  } else {
    $("#location").text("Геолокация не поддерживается вашим браузером.");
  }
});

function getWeather(lat, lon) {
  const apiKey = "e64109f06f2d8173125bc67309536b31";
  const url = `https://api.openweathermap.org/data/2.5/weather?lat=${lat}&lon=${lon}&appid=${apiKey}&units=metric&lang=ru`;

  $.ajax({
    url: url,
    method: "GET",
    success: function (data) {
      const city = data.name;
      const temp = data.main.temp;
      const description = data.weather[0].description;

      $("#location").text(`Вы здесь: ${city}`);
      $("#weather").html(`Температура: ${temp}°C<br>Погода: ${description}`);
    },
    error: function (xhr, status, error) {
      $("#weather").text("Ошибка получения данных о погоде: " + error);
    }
  });
}
