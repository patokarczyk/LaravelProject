<?php

namespace App\Http\Controllers;

use App\Services\CartService;
use App\Services\OrderService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cartService = new CartService();

        return view('cart.index', [
            'items' => $cartService->searchForUser(auth()->id(), request()->query('search')),
            'total' => $cartService->cartTotal(auth()->id()),
        ]);
    }

    public function add(Request $request)
    {
        try {
            $cartService = new CartService();
            $cartService->addToCart($request, auth()->id());
        } catch (\RuntimeException $e) {
            return back()->withErrors(['cart' => $e->getMessage()]);
        }

        return back()->with('success', 'Added to cart.');
    }

    public function update(Request $request, int $id)
    {
        try {
            $cartService = new CartService();
            $cartService->update($request, $id, auth()->id());
        } catch (\RuntimeException $e) {
            return back()->withErrors(['cart' => $e->getMessage()]);
        }

        return redirect('/cart')->with('success', 'Cart updated.');
    }

    public function checkoutForm()
    {
        $cartService = new CartService();

        return view('cart.checkout', [
            'total' => $cartService->cartTotal(auth()->id()),
        ]);
    }

    public function checkout(Request $request)
    {
        try {
            $orderService = new OrderService();
            $order = $orderService->checkout($request, auth()->id());
        } catch (\RuntimeException $e) {
            return back()->withErrors(['checkout' => $e->getMessage()]);
        }

        return redirect('/orders/'.$order->id)->with('success', 'Order placed.');
    }

    public function delete(int $id)
    {
        $cartService = new CartService();
        $cartService->delete($id, auth()->id());

        return response()->json(['ok' => true]);
    }

    public function adminIndex()
    {
        $cartService = new CartService();

        return view('admin.cart.index', [
            'items' => $cartService->searchAll(request()->query('search')),
        ]);
    }

    public function adminCreate()
    {
        return view('admin.cart.create', [
            'users' => \App\Models\User::where('is_active', true)->orderBy('name')->get(),
            'products' => \App\Models\Product::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function adminStore(Request $request)
    {
        $cartService = new CartService();
        $cartService->addToDB($request);

        return redirect('/admin/cart-items')->with('success', 'Cart item saved.');
    }

    public function adminEdit(int $id)
    {
        $cartService = new CartService();
        $item = $cartService->getById($id);

        if (! $item) {
            abort(404);
        }

        return view('admin.cart.edit', ['item' => $item]);
    }

    public function adminUpdate(Request $request, int $id)
    {
        $cartService = new CartService();
        $cartService->adminUpdate($request, $id);

        return redirect('/admin/cart-items')->with('success', 'Cart item updated.');
    }

    public function adminDelete(int $id)
    {
        $cartService = new CartService();
        $cartService->delete($id);

        return response()->json(['ok' => true]);
    }
}
