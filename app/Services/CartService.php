<?php

namespace App\Services;

use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;

class CartService
{
    public function searchForUser(int $userId, ?string $search = null): LengthAwarePaginator
    {
        $query = CartItem::with('product')
            ->where('user_id', $userId)
            ->where('is_active', true);

        if ($search) {
            $query->whereHas('product', function ($q) use ($search) {
                $q->where('name', 'like', '%'.$search.'%');
            });
        }

        return $query->paginate(10)->withQueryString();
    }

    public function searchAll(?string $search = null): LengthAwarePaginator
    {
        $query = CartItem::with(['user', 'product']);

        if ($search) {
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', '%'.$search.'%')
                    ->orWhere('email', 'like', '%'.$search.'%');
            });
        }

        return $query->paginate(10)->withQueryString();
    }

    public function getById(int $id): ?CartItem
    {
        return CartItem::with(['user', 'product'])->find($id);
    }

    public function addToCart(Request $request, int $userId): void
    {
        $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'quantity' => 'required|integer|min:1|max:100',
        ]);

        $product = Product::where('id', $request->input('product_id'))
            ->where('is_active', true)
            ->firstOrFail();

        if ($product->stock_quantity < $request->input('quantity')) {
            throw new \RuntimeException('Not enough stock available.');
        }

        $cartItem = CartItem::where('user_id', $userId)
            ->where('product_id', $product->id)
            ->first();

        if ($cartItem) {
            if (! $cartItem->is_active) {
                $cartItem->is_active = true;
                $cartItem->quantity = 0;
            }
            $cartItem->quantity += (int) $request->input('quantity');
            $cartItem->save();
        } else {
            CartItem::create([
                'user_id' => $userId,
                'product_id' => $product->id,
                'quantity' => $request->input('quantity'),
                'is_active' => true,
            ]);
        }
    }

    public function update(Request $request, int $id, int $userId): void
    {
        $request->validate([
            'quantity' => 'required|integer|min:1|max:100',
        ]);

        $model = CartItem::where('id', $id)->where('user_id', $userId)->firstOrFail();
        $product = Product::findOrFail($model->product_id);

        if ($product->stock_quantity < $request->input('quantity')) {
            throw new \RuntimeException('Not enough stock available.');
        }

        $model->quantity = $request->input('quantity');
        $model->save();
    }

    public function addToDB(Request $request): void
    {
        $request->validate([
            'user_id' => 'required|integer|exists:users,id',
            'product_id' => 'required|integer|exists:products,id',
            'quantity' => 'required|integer|min:1|max:100',
        ]);

        CartItem::updateOrCreate(
            [
                'user_id' => $request->input('user_id'),
                'product_id' => $request->input('product_id'),
            ],
            [
                'quantity' => $request->input('quantity'),
                'is_active' => true,
            ]
        );
    }

    public function adminUpdate(Request $request, int $id): void
    {
        $request->validate([
            'quantity' => 'required|integer|min:1|max:100',
        ]);

        $model = CartItem::findOrFail($id);
        $model->quantity = $request->input('quantity');
        $model->save();
    }

    public function delete(int $id, ?int $userId = null): void
    {
        $query = CartItem::where('id', $id);
        if ($userId) {
            $query->where('user_id', $userId);
        }
        $model = $query->firstOrFail();
        $model->is_active = false;
        $model->save();
    }

    public function cartTotal(int $userId): float
    {
        return CartItem::with('product')
            ->where('user_id', $userId)
            ->where('is_active', true)
            ->get()
            ->sum(fn ($item) => $item->product->price * $item->quantity);
    }
}
