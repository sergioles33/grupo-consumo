<?php

namespace App\Http\Controllers\Producer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        // Solo muestra los productos del productor logueado actualmente
        $products = Product::where('user_id', Auth::id())->get();
        return view('producer.products.index', compact('products'));
    }

    public function create()
    {
        return view('producer.products.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|numeric|min:0',
            'unit_type' => 'required|string|in:kg,unidad,docena,litro',
            'image' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048'
        ]);

        $imagePath = null;

        // --- PROCESAR LA IMAGEN AL CREAR ---
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = Str::uuid() . '_' . $file->getClientOriginalName();

            // Movemos la imagen a public/images/productos/
            $file->move(public_path('images/productos'), $filename);

            // Guardamos la ruta relativa
            $imagePath = 'images/productos/' . $filename;
        }

        Product::create([
            'user_id' => Auth::id(),
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
            'unit_type' => $request->unit_type,
            'image' => $imagePath,
        ]);

        return redirect()->route('producer.products.index')->with('success', 'Producto creado exitosamente.');
    }

    public function edit(Product $product)
    {
        // Seguridad: Asegurar que el producto pertenece al productor actual
        if ($product->user_id !== Auth::id()) {
            abort(403);
        }

        return view('producer.products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        if ($product->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|numeric|min:0',
            'unit_type' => 'required|string|in:kg,unidad,docena,litro',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

        $data = $request->only(['name', 'description', 'price', 'stock', 'unit_type']);

        // --- PROCESAR LA IMAGEN AL ACTUALIZAR ---
        if ($request->hasFile('image')) {
            // 1. Borrar la imagen anterior del disco si existe
            if ($product->image && File::exists(public_path($product->image))) {
                File::delete(public_path($product->image));
            }

            // 2. Subir la nueva imagen
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images/productos'), $filename);

            // 3. Añadir la nueva ruta a los datos a actualizar
            $data['image'] = 'images/productos/' . $filename;
        }

        $product->update($data);

        return redirect()->route('producer.products.index')->with('success', 'Producto actualizado exitosamente.');
    }

    public function destroy(Product $product)
    {
        if ($product->user_id !== Auth::id()) {
            abort(403);
        }

        // --- BORRAR LA IMAGEN FÍSICA AL ELIMINAR EL PRODUCTO ---
        if ($product->image && File::exists(public_path($product->image))) {
            File::delete(public_path($product->image));
        }

        $product->delete();

        return redirect()->route('producer.products.index')->with('success', 'Producto eliminado exitosamente.');
    }

    public function orders()
    {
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
            ->paginate(10);

        return view('producer.orders.index', compact('orders'));
    }

    public function markAsPaid(Order $order)
    {
        $producerId = Auth::id();

       // Obtener los IDs de productos de este productor dentro de este pedido
        
        $producerProductIds = $order->products()
            ->where('products.user_id', $producerId)
            ->pluck('products.id');

        if ($producerProductIds->isEmpty()) {
            abort(403, 'No tienes permiso para modificar este pedido.');
        }

        // Marcar como pagadas únicamente las líneas de este productor
        $order->products()->updateExistingPivot($producerProductIds->all(), [
            'is_paid' => true,
        ]);

        // Si ya no queda ningún producto sin pagar en el pedido, marcar el pedido completo como pagado
        $hasUnpaidProducts = $order->products()
            ->wherePivot('is_paid', false)
            ->exists();

        if (! $hasUnpaidProducts && $order->status !== 'paid') {
            $order->update(['status' => 'paid']);
        }

        return redirect()->route('producer.dashboard')
            ->with('success', "Tu parte del Pedido #{$order->id} marcado como pagado.");
    }
}
