<?php

namespace App\Http\Controllers\Client;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;


//añaddir faboritos al cliente
class FavoriteProductController extends Controller
{
    public function toggle(Request $request, Product $product): RedirectResponse
    {
        $request->user()->favoriteProducts()->toggle($product->id);

        return back();
    }
}
