<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
     
       // Ver los productos en la página de los clientes
   public function index(Request $request)
{
    // 1. Obtenemos el texto que escribió el cliente en el buscador y si filtró favoritos
    $search = $request->input('search');
    $onlyFavorites = $request->boolean('favorites');

    // 2. Obtenemos los IDs de productos favoritos del usuario autenticado
    $favoriteIds = $request->user()
        ? $request->user()->favoriteProducts()->pluck('products.id')->all()
        : [];

    // 3. Iniciamos la consulta base con productos en stock
    $query = Product::where('stock', '>', 0);

    // 4. Si hay búsqueda, filtramos por nombre o descripción
    if ($search) {
        $query->where(function ($q) use ($search) {
            $q->where('name', 'like', '%' . $search . '%')
              ->orWhere('description', 'like', '%' . $search . '%');
        });
    }

    // 5. Si pidió solo favoritos, filtramos por sus IDs guardados
    if ($onlyFavorites) {
        $query->whereIn('id', $favoriteIds);
    }

    // 6. Obtenemos los resultados
    $products = $query->get();

    // 7. Pasamos los datos a la vista
    return view('client.products.index', compact('products', 'search', 'favoriteIds', 'onlyFavorites'));
}
    

}
