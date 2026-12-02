<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller;

class UserController extends Controller
{
    public function show($name)
    {
        return 'Имя: ' . $name;
    }

    public function all()
    {
        return 'all users';
    }

    public function info()
    {
        return 'user info';
    }
    public function showName($name)
    {
        return $name;
    }

    // №2
    public function showFull($surname, $name)
    {
        return 'Фамилия: ' . $surname . ', имя: ' . $name;
    }
}
