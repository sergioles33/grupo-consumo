<?php

use App\Http\Controllers\Producer\ProductController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AdminProductController;
use App\Http\Controllers\Client\CartController;
use App\Http\Controllers\Client\FavoriteProductController;
use App\Http\Controllers\Client\ProductController as ClientProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SubscriberController;
use Illuminate\Support\Facades\Route;
use App\Models\Product;
use App\Http\Controllers\Client\OrderController;
use App\Models\Order;
use App\Models\Subscriber;


// Ruta pública inicial (muestra los últimos 6 productos en la portada)
Route::get('/', function () {
    $products = Product::latest()->take(6)->get();
    return view('welcome', compact('products'));
});
Route::post('/subscribe', [SubscriberController::class, 'store'])->name('subscribers.store');

// Redirección del dashboard según el rol del usuario
Route::get('/dashboard', function () {
    $user = Auth::user();

    if (!$user) {
        return redirect()->route('login');
    }

    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    } elseif ($user->role === 'producer') {
        return redirect()->route('producer.dashboard');
    } elseif ($user->role === 'client') {
        return redirect()->route('client.dashboard');
    }

    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


// =========================================================================
// RUTAS PROTEGIDAS POR AUTENTIFICACIÓN
// =========================================================================
Route::middleware(['auth'])->group(function () {

    // --- MODULO ADMINISTRADOR ---
    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
        Route::post('/users/{user}/approve', [AdminController::class, 'approve'])->name('users.approve');

        // Gestión de Usuarios
        Route::get('/users', [AdminController::class, 'usersIndex'])->name('users.index');
        Route::patch('/users/{user}/toggle', [AdminController::class, 'toggleUser'])->name('users.toggle');
        Route::delete('/users/{user}', [AdminController::class, 'destroy'])->name('users.destroy');
        // Rutas para editar usuarios
        Route::get('/users/{user}/edit', [AdminController::class, 'editUser'])->name('users.edit');
        Route::put('/users/{user}', [AdminController::class, 'updateUser'])->name('users.update');

        // Gestión de Productos (CRUD completo para admin productos)
        Route::resource('products', AdminProductController::class);
        //suscripciones
        Route::patch('/subscribers/{subscriber}/approve', [SubscriberController::class, 'approve'])->name('subscribers.approve');
        Route::delete('/subscribers/{subscriber}', [SubscriberController::class, 'destroy'])->name('subscribers.destroy');
    });


    // --- MODULO PRODUCTOR ---

    Route::prefix('producer')->name('producer.')->middleware('role:producer')->group(function () {

        Route::get('/dashboard', function () {
            $producerId = Auth::id();

            $orders = Order::query()
                ->whereHas('products', function ($query) use ($producerId) {
                    $query->where('user_id', $producerId);
                })
                ->with([
                    'user',
                    'products' => function ($query) use ($producerId) {
                        $query->where('user_id', $producerId);
                    },
                ])
                ->latest()
                ->get();

            return view('producer.dashboard', ['orders' => $orders]);
        })->name('dashboard');

        Route::get('/orders', [ProductController::class, 'orders'])->name('orders.index');
        Route::resource('products', ProductController::class);
        //confirmar el pago de pedidos
        Route::patch('/orders/{order}/paid', [ProductController::class, 'markAsPaid'])->name('orders.paid');
    });


    // --- MODULO CLIENTE ---

    Route::prefix('client')->name('client.')->middleware('role:client')->group(function () {
        // Panel principal del cliente con su historial de pedidos
        Route::get('/dashboard', function () {
            $orders = Order::with(['products.producer'])
                ->where('user_id', Auth::id())
                ->latest()
                ->get();

            return view('client.dashboard', compact('orders'));
        })->name('dashboard');
        // Catalogo de productos
        Route::get('/products', [ClientProductController::class, 'index'])->name('products.index');

        // Carrito de compras
        Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
        Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
        Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');

        // finalizar compra
        // pedidos del cliente listar y ver detalle de pedido
        Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
        Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
        //Favoritos
        Route::post('/products/{product}/favorite', [FavoriteProductController::class, 'toggle'])->name('products.favorite');
    });


    // --- RUTAS DE PERFIL ---
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
