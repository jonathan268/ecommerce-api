<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function checkout()
    {
        $user = Auth::user();
        $cart = $user->cart()->with('items.product')->first();

        if (!$cart || $cart->items->isEmpty()) {
            return response()->json([
                'message' => 'Panier vide'
            ], 400);
        }

        return DB::transaction(function () use ($cart, $user) {

            $total = 0;

            foreach ($cart->items as $item) {
                if ($item->product->stock < $item->quantity) {
                    return response()->json([
                        'message' => 'Stock insuffisant pour ' . $item->product->name
                    ], 400);
                }

                $total += $item->quantity * $item->product->price;
            }

            $order = Order::create([
                'user_id' => $user->id,
                'total' => $total,
                'status' => 'pending'
            ]);

            foreach ($cart->items as $item) {

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product->id,
                    'quantity' => $item->quantity,
                    'price' => $item->product->price
                ]);

                $item->product->decrement('stock', $item->quantity);
            }

            $cart->items()->delete();

            return response()->json([
                'message' => 'Commande créée avec succès',
                'order' => $order
            ]);
        });
    }
}
