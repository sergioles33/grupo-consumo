<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['products.producer'])
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('client.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        $order->load(['products.producer']);

        return view('client.orders.show', compact('order'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'delivery_date' => ['nullable', 'date'],
            'observations'  => ['nullable', 'string', 'max:1000'],
        ]);

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('client.cart.index')
                ->with('error', 'Tu carrito está vacío.');
        }

        try {
            $order = DB::transaction(function () use ($request, $cart) {
                $total = 0;
                $itemsToAttach = [];

                foreach ($cart as $productId => $details) {
                    $product = Product::lockForUpdate()->findOrFail($productId);
                    $quantity = (float) $details['quantity'];

                    if ($quantity <= 0 || $product->stock < $quantity) {
                        throw new \RuntimeException(
                            "Stock insuficiente para \"{$product->name}\" (disponible: {$product->stock} {$product->unit_type})."
                        );
                    }

                    $unitPrice = (float) $product->price;
                    $total += $unitPrice * $quantity;

                    $itemsToAttach[$product->id] = [
                        'quantity' => $quantity,
                        'price'    => $unitPrice,
                    ];

                    $product->decrement('stock', $quantity);
                }

                $order = Order::create([
                    'user_id'       => Auth::id(),
                    'status'        => 'pending',
                    'total'         => $total,
                    'delivery_date' => $request->delivery_date,
                    'observations'  => $request->observations,
                ]);

                $order->products()->attach($itemsToAttach);

                return $order;
            });

            session()->forget('cart');

            return redirect()->route('client.cart.index')
                ->with('success', "¡Pedido #{$order->id} registrado correctamente por un total de " . number_format($order->total, 2) . "!");
        } catch (\RuntimeException $e) {
            return redirect()->route('client.cart.index')
                ->with('error', $e->getMessage());
        }
    }
}
