<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{AdminController, ProductController, TestimoniController, BlogController, WebSettingsController, CoreController, FileManagerController};
use App\Http\Middleware\AdminAuth;
use Barryvdh\Elfinder\ElfinderController;

Route::get('/', function () {
    return view('index');
})->name('index');

Route::get('/sitemap.xml', function () {
    $path = storage_path('app/private/sitemap.xml');
    if (!file_exists($path)) {
        abort(404, 'Sitemap not found');
    }
    return response()->file($path, [
        'Content-Type' => 'application/xml'
    ]);
})->name('sitemap');


Route::get('/@{username}', function () {

    // check if username is any in the user table
    // if not, return 404
    $name = request()->route('username');
    $user = \App\Models\User::where('name', $name)->first();
    if (!$user) {
        abort(404);
    }
    return view('profile', compact('name'));
})->name('profile');

Route::get('/apihub', function () {
    return view('maintenance');
})->name('apihub');

Route::get('pricing', function () {
    return view('pricing');
})->name('pricing');

Route::post('/uia/upload-image', [CoreController::class, 'imgUpload'])->middleware([AdminAuth::class])->name('contentimg.upload');

/* Route::get('/fiximg/product/{id}', function($id)
    {
        $product = \App\Models\Product::findOrFail($id);
        $original = $product->description;

        $updated = CoreController::convertBase64Images($original);

        $product->description = $updated;
        $product->save();

        return response()->json([
            'message' => 'Images fixed & saved.',
            'preview' => route('products.show', $product), // jika punya route show
        ]);
    })->middleware([AdminAuth::class]);
Route::get('/fiximg/blog/{id}', function($id)
    {
        $blog = \App\Models\Blog::findOrFail($id);
        $original = $blog->content;

        $updated = CoreController::convertBase64Images($original);

        $blog->description = $updated;
        $blog->save();

        return response()->json([
            'message' => 'Images fixed & saved.',
            'preview' => route('blogs.show', $blog), // jika punya route show
        ]);
    })->middleware([AdminAuth::class]);
 */

Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/product/p/{slug}', [ProductController::class, 'show'])->name('products.show');
Route::post('products/countd/{id}', [ProductController::class, 'download_count'])->name('products.countd');

Route::get('/vouches', [TestimoniController::class, 'index'])->name('testimonis.index');
Route::get('/vouches/p/{slug}', [TestimoniController::class, 'show'])->name('testimonis.show');

Route::get('/blogs', [BlogController::class, 'index'])->name('blogs.index');
Route::get('/blogs/t/{timepost?}', [BlogController::class, 'index_b'])->name('blogs.index_b');
Route::get('/blog/p/{slug}', [BlogController::class, 'show'])->name('blogs.show');
Route::post('/blogs/react/{blog}', [BlogController::class, 'react_store'])->name('blogs.react_store');

Route::group(['prefix' => config('app.admin_pfx')], function () {
    Route::get('/login', [AdminController::class, 'login'])->name('admin.login');
    Route::post('/login', [AdminController::class, 'login']);
    Route::get('/logout', [AdminController::class, 'logout'])->name('admin.logout');

    Route::middleware([AdminAuth::class])->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');

        Route::resource('/products', ProductController::class)->except(['show', 'index']);
        Route::get('/products', [ProductController::class, 'admin_index'])->name('products.index');
        Route::resource('/products/testimonis', TestimoniController::class)->except(['show', 'index']);
        Route::get('/products/testimonis', [TestimoniController::class, 'admin_index'])->name('testimonis.index');

        Route::resource('/blogs', BlogController::class)->except(['show', 'index']);
        Route::get('/blogs', [BlogController::class, 'admin_index'])->name('blogs.index');

        Route::get('/profile', [AdminController::class, 'profile'])->name('profile');
        Route::post('/profile', [AdminController::class, 'profile'])->name('profile.update');
        Route::post('/profile/password', [AdminController::class, 'change_password'])->name('profile.password.update');

        Route::get('/websetting', [WebSettingsController::class, 'websetting'])->name('websetting');
        Route::post('/websetting', [WebSettingsController::class, 'websetting'])->name('websetting.update');

        Route::get('/teamate', [AdminController::class, 'addTeamUser'])->name('teamate');
        Route::post('/teamate', [AdminController::class, 'addTeamUser'])->name('teamate.add');
        Route::delete('/teamate/delete/{id}', [AdminController::class, 'deleteTeamUser'])->name('teamate.delete');
        
        Route::group(['prefix' => 'filemanager', 'middleware' => ['web']], function () {
            Route::any('connector', [ElfinderController::class, 'showConnector'])->name('file-manager.connector');
            Route::get('popup', [ElfinderController::class, 'showPopup']);
            Route::get('tinymce5', [ElfinderController::class, 'showTinyMCE5'])->name('file-manager.tinymce5');
            Route::get('ckeditor', [ElfinderController::class, 'showCKEditor']);
        });
        
    });
});
