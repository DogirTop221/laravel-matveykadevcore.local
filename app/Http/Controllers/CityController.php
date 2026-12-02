<?php

namespace App\Http\Controllers;

class CityController extends Controller
{
    public function show($name)
    {
        return 'Город: ' . $name;
    }
}
