<?php

use App\Http\Controllers\Admin\AtributosController;
use App\Http\Controllers\Admin\AtributosValuesController;
use App\Http\Controllers\Admin\BannersController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CategoriasController;
use App\Http\Controllers\Admin\HomeController;
use App\Http\Controllers\Admin\PedidosController as AdminPedidosController;
use App\Http\Controllers\Admin\PerfilController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\ProdutosController;
use App\Http\Livewire\Components\Clientes\ClienteEdit;
use App\Http\Livewire\Components\Clientes\ClienteList;
use App\Http\Livewire\Admin\CreateProduct;
use App\Http\Livewire\MyAccount\ClientData;
use App\Http\Livewire\MyAccount\ClientOrders;
use App\Http\Livewire\Site\Blog;
use App\Http\Livewire\Site\Checkout;
use App\Http\Livewire\Site\Home;
use App\Http\Livewire\Site\Post;
use App\Http\Livewire\Site\Contact;
use App\Http\Livewire\Site\About;
use App\Http\Livewire\Site\Exchange;
use App\Http\Livewire\Site\OrderMade;
use App\Http\Livewire\Site\Terms;
use App\Http\Livewire\Site\Privacy;
use App\Http\Livewire\Site\Product;
use App\Http\Livewire\Site\Products;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

//rotas abertas
Route::as('site.')->group(function () {
    Route::get('/', Home::class)->name('index');
    Route::get('/posts/{id}', Post::class)->name('post.show');
    Route::get('/products/{id}', Product::class)->name('product.show');
    Route::get('/products', Products::class)->name('product.list');
    Route::get('/posts', Blog::class)->name('post.list');
    Route::get('/contact', Contact::class)->name('contact');
    Route::get('/about', About::class)->name('about');
    Route::get('/exchange', Exchange::class)->name('exchange');
    Route::get('/terms', Terms::class)->name('terms');
    Route::get('/privacy', Privacy::class)->name('privacy');
    Route::get('/product/category/{categoryId?}', \App\Http\Livewire\Site\Products::class)->name('porcategoria');
});

//Rotas de autenticação
Auth::routes();

//Rotas de autenticação de admin
Route::get('/admin/login', [AuthController::class, 'showFormLogin'])->name('form.login.admin');
Route::post('/admin/login', [AuthController::class, 'login'])->name('login.admin');
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('logout.admin');

//rotas do admin
Route::middleware(['admin', 'auth'])->group(function () {
    Route::as('admin.')->group(function () {
        // Rota da dashboard
        Route::get('/admin', [HomeController::class, 'dashboard'])->name('dashboard');

        // Rota dos produtos
        Route::get('/admin/products', [ProdutosController::class, 'index'])->name('products.index');
        Route::get('/admin/products/create', CreateProduct::class)->name('products.create');
        Route::get('/admin/products/{product}/edit', CreateProduct::class)->name('products.edit');

        // Rotas do perfil do admin
        Route::get('/admin/profile/{user}/edit', [PerfilController::class, 'edit'])->name('profile.edit');
        Route::patch(
            '/admin/profile/{user}',
            [PerfilController::class, 'update']
        )->name('profile.update');

        // Rotas de posts
        Route::resource('/admin/posts', PostController::class);
        
        // Rotas de pedidos
        Route::resource('/admin/orders', AdminPedidosController::class);

        // Rotas atributos
        Route::resource('/admin/attributes', AtributosController::class);
        Route::resource('/admin/attribute-values', AtributosValuesController::class);

        
        // Rotas de categoria
        Route::resource('/admin/categories', CategoriasController::class);
        Route::post('/admin/sub-categories', [CategoriasController::class, 'storeSubCategory'])->name('sub-categories.store');
        Route::delete('/admin/sub-categories/{subCategory}', [CategoriasController::class, 'destroySubCategory'])->name('sub-categories.destroy');
        Route::delete('/admin/categories/multiples/delete', [CategoriasController::class, 'multipleDestroy'])->name('categories.multiple.destroy');
        
        // Rotas de banners
        Route::get('/admin/banners', [BannersController::class, 'index'])->name('banners.index');
        Route::get('/admin/banners/create', [BannersController::class, 'create'])->name('banners.create');
        Route::get('/admin/banners/{id}/edit', [BannersController::class, 'edit'])->name('banners.edit');
        Route::delete('/admin/banners/{id}/delete', [BannersController::class, 'destroy'])->name('banners.destroy');
        Route::post('/admin/banners/store', [BannersController::class, 'store'])->name('banners.store');
        Route::get('/admin/banners/variation', [BannersController::class, 'showVariation'])->name('banners.variation');
        Route::post('/admin/banners/update-variation', [BannersController::class, 'updateVariation'])->name('banners.update.variation');
        Route::post('/admin/banners/ordination', [BannersController::class, 'ordination'])->name('banners.ordination');

        // Rotas de clientes
        Route::get('/admin/clients', ClienteList::class)->name('clients.index');
        Route::get('/admin/clients/{id}', ClienteEdit::class)->name('clients.edit');        
    });
});

//rotas de clientes
Route::middleware('auth')->group(function () {
    Route::get('/profile/address', ClientData::class)->name('profile.data');
    Route::get('/profile/orders', ClientOrders::class)->name('profile.orders');
    Route::get('/checkout', Checkout::class)->name('checkout');
    Route::get('/finish-checkout/{id}', OrderMade::class)->name('finish');
});

Route::get('/teste', function () {
    $p = App\Models\Pedidos::inRandomOrder()->first();
    return view('emails.compra',['name' => 'Luis','email' => 'luis@teste.com', 'phone' => '11-9999999', 'contact' => 'Whats', 'message'=> 'Teste','url' => 'https://google.com','order' => $p]);
});