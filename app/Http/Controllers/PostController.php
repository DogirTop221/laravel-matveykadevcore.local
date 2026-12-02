<?php

namespace App\Http\Controllers;

class PostController extends Controller
{
    public function show($id)
    {
        return 'Пост №' . $id;
    }

    public function all()
    {
        return 'all posts';
    }
}
