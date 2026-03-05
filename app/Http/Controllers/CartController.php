<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $cart = Auth::user()->cart()->with('items.product')->first();

        if (!$cart) {
            return response()->json(['message' => 'Panier vide'], 200);
        }

        $total = $cart->items->sum(function ($item) {
            return $item->quantity * $item->product->price;
        });

        return response()->json([
            'cart' => $cart,
            'total' => $total
        ]);
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $product = Product::findOrFail($request->product_id);

        if ($product->stock < $request->quantity) {
            return response()->json([
                'message' => 'Stock insuffisant'
            ], 400);
        }

        $cart = Auth::user()->cart()->firstOrCreate([]);

        $item = $cart->items()->where('product_id', $product->id)->first();

        if ($item) {
            $item->quantity += $request->quantity;
            $item->save();
        } else {
            $cart->items()->create([
                'product_id' => $product->id,
                'quantity' => $request->quantity
            ]);
        }

        return response()->json(['message' => 'Produit ajouté au panier']);
    }

    public function update(Request $request, $itemId)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        $item = CartItem::where('id', $itemId)
            ->whereHas('cart', function ($q) {
                $q->where('user_id', Auth::id());
            })
            ->firstOrFail();

        if ($item->product->stock < $request->quantity) {
            return response()->json([
                'message' => 'Stock insuffisant'
            ], 400);
        }

        $item->update(['quantity' => $request->quantity]);

        return response()->json(['message' => 'Quantité mise à jour']);
    }

    public function remove($itemId)
    {
        $item = CartItem::where('id', $itemId)
            ->whereHas('cart', function ($q) {
                $q->where('user_id', Auth::id());
            })
            ->firstOrFail();

        $item->delete();

        return response()->json(['message' => 'Produit supprimé du panier']);
    }
}
