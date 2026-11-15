<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class AdminProductController extends Controller
{
    /**
     * Muestra la lista de todos los productos de todos los productores.
     */
    public function index()
    {
        $products = Product::with('producer')->paginate(10);
        return view('admin.products.index', compact('products'));
    }

    /**
     * Muestra el formulario para crear un nuevo producto desde el panel de admin.
     */
    public function create()
    {
        // Obtenemos los usuarios que son productores para poder asignarle el producto a uno de ellos
        $producers = User::where('role', 'producer')->get();
        return view('admin.products.create', compact('producers'));
    }

    /**
     * Almacena un nuevo producto en la base de datos.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'user_id' => 'required|exists:users,id',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|numeric|min:0',
            'unit_type' => 'required|string|max:50',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $imagePath = null;

        // Gestión de la subida de la imagen a public/images/productos/
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images/productos'), $filename);
            $imagePath = 'images/productos/' . $filename;
        }

        Product::create([
            'name' => $request->name,
            'user_id' => $request->user_id,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
            'unit_type' => $request->unit_type,
            'image' => $imagePath,
        ]);

        return redirect()->route('admin.products.index')->with('status', '¡Producto creado correctamente!');
    }

    /**
     * Muestra los detalles de un producto específico.
     */
    public function show(Product $product)
    {
        return view('admin.products.show', compact('product'));
    }

    /**
     * Muestra el formulario para editar un producto existente.
     */
    public function edit(Product $product)
    {
        $producers = User::where('role', 'producer')->get();
        return view('admin.products.edit', compact('product', 'producers'));
    }

    /**
     * Actualiza el producto en la base de datos.
     */
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'user_id' => 'required|exists:users,id',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|numeric|min:0',
            'unit_type' => 'required|string|max:50',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $imagePath = $product->image;

        // Si se sube una nueva imagen, borramos la antigua y guardamos la nueva
        if ($request->hasFile('image')) {
            if ($product->image && file_exists(public_path($product->image))) {
                File::delete(public_path($product->image));
            }

            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images/productos'), $filename);
            $imagePath = 'images/productos/' . $filename;
        }

        $product->update([
            'name' => $request->name,
            'user_id' => $request->user_id,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
            'unit_type' => $request->unit_type,
            'image' => $imagePath,
        ]);

        return redirect()->route('admin.products.index')->with('status', '¡Producto actualizado correctamente!');
    }

    /**
     * Elimina un producto y su imagen física del servidor.
     */
    public function destroy(Product $product)
    {
        if ($product->image && file_exists(public_path($product->image))) {
            File::delete(public_path($product->image));
        }

        $product->delete();

        return back()->with('status', '¡Producto eliminado correctamente!');
    }
}