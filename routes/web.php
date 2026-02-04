<?php

use App\Http\Controllers\ConsultarpostController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CreatePostController;
use App\Http\Controllers\UpdatepostController;
use App\Http\Controllers\Admin\AdminHomeController; 
use App\Http\Controllers\Admin\loginController;
use App\Http\Controllers\Admin\registerController;
use App\Http\Controllers\Admin\logoutController;
use App\Http\Controllers\Admin\ProductsController;
use App\Http\Controllers\Clients\CatalogoController;
use App\Http\Controllers\clients\loginclientController;
use App\Http\Controllers\clients\registerclientController;
use App\Http\Controllers\clients\cartController;

use Illuminate\View\View;

// Route::get('/', function () {
//     return view('home');
// })->name('home');


Route::get('/', [CatalogoController::class, 'productDestacados'])
    ->name('home');





// Route::get('/', function (): View {
//     return view('home-test');
// });


Route::prefix('admin')->group(function () {

    Route::get('/', [AdminHomeController::class, 'index'])
        ->name('admin.homeAdmin');

    Route::get('/auth/login', [loginController::class, 'showLoginForm'])
        ->name('admin.auth.login');

    Route::post('/login', [loginController::class, 'login'])
        ->name('admin.login.submit');

    Route::get('/auth/register', [registerController::class, 'showRegisterForm'])
        ->name('admin.auth.register');

    Route::post('/register', [registerController::class, 'register'])
        ->name('admin.register.submit');

    Route::get('/panel', function () {
        return view('admin.auth.panelAdmin');
    })->name('admin.panelAdmin');

    Route::get('/products', [ProductsController::class, 'index'])
        ->name('admin.products');

    
    Route::get('/admin/products/search-navbar', [ProductsController::class, 'searchNavbar'])
        ->name('admin.products.searchNavbar');

    
    Route::get('/utilidades', [ProductsController::class, 'profits'])
        ->name('admin.profits');


    Route::get('/products/productsSearch', [ProductsController::class, 'productsSearch'])
        ->name('admin.products.productsSearch');

    Route::get('/products/search', [ProductsController::class, 'search'])
        ->name('admin.products.search');


    Route::get('/products/create', [ProductsController::class, 'create'])
        ->name('admin.products.create');

    Route::post('/products', [ProductsController::class, 'store'])
        ->name('admin.products.store');

    Route::get('/products/{id}/edit', [ProductsController::class, 'edit'])
        ->name('admin.products.edit');

    Route::put('/products/{id}', [ProductsController::class, 'update'])
        ->name('admin.products.update');

    Route::delete('/products/{id}', [ProductsController::class, 'destroy'])
        ->name('admin.products.destroy');

    Route::post('/auth/logout', [LogoutController::class, 'logout'])
        ->name('admin.auth.logout'); 
  

});


  // Rutas para el panel principal de clientes 
Route::prefix('clients')->group(function () {


     Route::get('/loginshow', [loginclientController::class, 'showLoginForm'])
        ->name('clients.login');

    Route::post('/login', [loginclientController::class, 'login'])
        ->name('clients.login.submit');

    Route::get('/registershow', [registerclientController::class, 'showRegisterForm'])
        ->name('clients.register');

    Route::post('/register', [registerclientController::class, 'register'])
        ->name('clients.register.submit');


    Route::get('/catalogo', [CatalogoController::class, 'index'])
        ->name('clients.catalogo.index');

    Route::get('/consultproduct', [CatalogoController::class, 'consultproduct'])
        ->name('clients.consultproduct');


    Route::post('/cart/add/{product}', [CartController::class, 'add'])
        ->name('cart.add');

    Route::get('/cart', [CartController::class, 'index'])
        ->name('cart.index');


});




        
// Route::get("/consultarpost/{Id}", [ConsultarpostController::class ,"consultarpost"]);
// Route::post('/createpost', [CreatePostController::class ,'createpost']);
// route::get("/updatepost", [UpdatepostController::class, "updatepost"]);


//Cuando el controlador tiene un solo metodo se puede usar __invoke y se llama directamente al controlador
// route::get('/', HomeController::class);  

// Cuando el controlador tiene varios metodos se llama por el nombre del metodo
// route::get('/post',        [PostController::class, 'index']); 
// route::get('/post/create', [PostController::class, 'create']);
// route::get('/post/{post}', [PostController::class, 'show']);     



// Agregar variables a la rutas y a los parametros de la funcion para que
//  los valores de entrada puedan variar.
// route::get('/posts/{post}', function ($post) {
//     return "este es el precio {$post}";
// });

// route::get('/posts/{post}/{categoria ?', function ($post, $categoria = null ) {
//     return "Esta es el lenguaje  {$post} de la categoria {$categoria}";

//     if ($categoria) {
//         return "Esta es el lenguaje {$post} de la categoria {$categoria}";
//     }
//     return "Esta es el lenguaje  {$post} sin categoria";
// });
