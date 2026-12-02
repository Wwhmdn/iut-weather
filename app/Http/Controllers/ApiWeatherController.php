<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;



class DashboardController extends Controller
{
    //
    public function __invoke(Request $request)
    {
        // call the API to get the weather data based on the place with the link 
        $response = ("https://api.openweathermap.org/data/2.5/weather?lat={lat}&lon={lon}&appid={API key}");
        $weatherData = json_decode($response, true);

        $lon = $request->get('longitude');
        $lat = $request->get('latitude');


}