<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CityController;
use App\Http\Controllers\CategoryController;
//use App\Http\Controllers\ArticleController;
// 15-25 Маршруты
Route::get('/', function () {
    return '!!!';
});
Route::get('/', function () {
    return 'home page';
});
Route::get('/about', function () {
    return 'about page';
});
Route::get('/posts', function () {
    return 'posts list';
});
Route::get('/post/{id}', function () {
    return '';
});
Route::get('/post/{id}', function ($id) {
    return 'post ' . $id;
});
Route::get('/post/{catId}/{postId}', function ($catId, $postId) {
    return $catId . ' ' . $postId;
});
Route::get('/posts/page/{page}', function ($page) {
    return 'page number ' . $page;
});
Route::get('/posts/page/{page?}', function ($page) {
    return 'page number ' . $page;
});
Route::get('/posts/page/{page?}', function ($page = 1) {
    return 'page number ' . $page;
});
Route::get('/post/{id}', function ($id) {
    return 'post ' . $id;
});
Route::get('/post/{id}', function ($id) {
    return 'post ' . $id;
})->where('id', '[0-9]+');
Route::get('/post/{slug}/{id}', function ($slug, $id) {
    return 'post ' . $slug . ' ' . $id;
});
Route::get('/post/{slug}/{id}', function ($slug, $id) {
    return 'post ' . $slug . ' ' . $id;
})->where('slug', '[a-z0-9_-]+')->where('id', '[0-9]+');
Route::get('/post/{slug}/{id}', function ($slug, $id) {
    return 'post ' . $slug . ' ' . $id;
})->where([
    'slug' => '[a-z0-9_-]+',
    'id' => '[0-9]+',
]);
Route::get('/post/{id}', function ($id) {
    return 'post ' . $id;
})->whereNumber('id');
Route::get('/post/{slug}', function ($slug) {
    return 'post ' . $slug;
})->whereAlpha('slug');
Route::get('/post/{slug}', function ($slug) {
    return 'post ' . $slug;
})->whereAlphaNumeric('slug');
Route::get('/users/{order}', function ($order) {
    return 'sort: ' . $order;
})->whereIn('order', ['name', 'surname', 'age']);
Route::get('/post/{id}', function ($id) {
    return '!!!'; // only if numeric
});
Route::get('/post/{id}', function ($id) {
    return $id;
});
Route::get('/post/all', function () {
    return 'all';
});
Route::get('/post/all', function () {
    return 'all';
});
Route::get('/post/{id}', function ($id) {
    return $id;
});
Route::get('/post/{id}', function ($id) {
    return $id;
})->whereNumber('id');
Route::get('/post/all', function () {
    return 'all';
});
//23 страница снизу задания или не знаю что это
Route::get('/user/all', function () {
    return 'all';
});
Route::get('/user/{id}', function ($id) {
    return $id;
});
Route::get('/page', function () {
    return 'page';
});
Route::get('/page/about', function () {
    return 'about';
});
Route::get('/page/{num}', function ($num) {
    return 'num';
});
Route::get('/user', function () {
    return 'user';
});
Route::get('/user/all', function () {
    return 'all';
});
Route::get('/user/{id?}', function ($id = null) {
    return $id;
});
Route::get('/user/all', function () {
    return 'all';
});
Route::get('/user/all/desc', function () {
    return 'all desc';
});
Route::get('/user/{name}/{id?}', function ($name, $id = null) {
    return 'name id';
});
// группировка маршрутов в ларавел 24 страница
Route::get('/blog/post/all', function () {
    return 'all';
});
Route::get('/blog/post/{id}', function ($id) {
    return $id;
});
Route::prefix('blog')->group(function () {
    Route::get('/post/all', function () {
        return 'all';
    });
    Route::get('/post/{id}', function ($id) {
        return $id;
    });
});
Route::prefix('blog')->group(function () {
    Route::prefix('post')->group(function () {
        Route::get('/all', function () {
            return 'all';
        });
        Route::get('/{id}', function ($id) {
            return $id;
        });
    });
});
Route::prefix('admin')->group(function () {
    Route::get('/users', function () {
        return 'all';
    });
    Route::get('/user/{id}', function ($id) {
        return $id;
    });
});
Route::prefix('shop')->group(function () {
    Route::get('/product/all', function () {
        return 'all';
    });
    Route::get('/product/{id}', function ($id) {
        return $id;
    });
    Route::get('/category/{id}', function ($id) {
        return $id;
    });
});
Route::get('/post/all', function () {
    return 'all';
});
Route::get('/post/all', function () {
    return 'all';
})->name('posts');
Route::get('/post/{id}', function ($id) {
    return 'post ' . $id;
})->name('post');
Route::get('/user/profile', function () {
    return 'profile';
})->name('user.profile');

Route::get('/user/{id}', function ($id) {
    return $id;
})->name('user.show');
Route::get('/about', function () {
    return 'about';
})->name('about');

Route::get('/user', [UserController::class, 'index']);
Route::get('/user/all', [UserController::class, 'all']);
Route::get('/user/{surname}/{name}', [UserController::class, 'showFull']);
Route::get('/user/{name}', [UserController::class, 'show']);

Route::get('/about', [PageController::class, 'about']);
Route::get('/contacts', [PageController::class, 'contacts']);
Route::get('/page1', [PageController::class, 'show1']);
Route::get('/page2', [PageController::class, 'show2']);
Route::get('/page3', [PageController::class, 'show3']);

Route::get('/article', [ArticleController::class, 'show']);

Route::get('/posts', [PostController::class, 'all']);
Route::get('/post/{id}', [PostController::class, 'show'])->whereNumber('id');

Route::get('/city/{name}', [CityController::class, 'show']);
Route::get('/', function () {
    return 'home page';
});

Route::get('/about', function () {
    return 'about page';
});

Route::get('/posts', function () {
    return 'posts list';
});

Route::get('/posts/page/{page?}', function ($page = 1) {
    return 'page number ' . $page;
});

Route::get('/post/all', function () {
    return 'all';
});

Route::get('/post/{slug}/{id}', function ($slug, $id) {
    return 'post ' . $slug . ' ' . $id;
})->where([
    'slug' => '[a-z0-9_-]+',
    'id'   => '[0-9]+',
]);

Route::get('/post/{id}', function ($id) {
    return 'post ' . $id;
})->whereNumber('id');

Route::get('/users/{order}', function ($order) {
    return 'sort: ' . $order;
})->whereIn('order', ['name', 'surname', 'age']);
