<?php

namespace App\Services;

use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderService
{
    public function search(?string $search = null, ?int $userId = null): LengthAwarePaginator
    {
        $query = Order::with(['user', 'orderItems.product'])->where('is_active', true);

        if ($userId) {
            $query->where('user_id', $userId);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('status', 'like', '%'.$search.'%')
                    ->orWhere('shipping_address', 'like', '%'.$search.'%')
                    ->orWhere('notes', 'like', '%'.$search.'%');
            });
        }

        return $query->orderByDesc('created_at')->paginate(10)->withQueryString();
    }

    public function searchAll(?string $search = null): LengthAwarePaginator
    {
        $query = Order::with('user');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('status', 'like', '%'.$search.'%')
                    ->orWhere('shipping_address', 'like', '%'.$search.'%');
            });
        }

        return $query->orderByDesc('created_at')->paginate(10)->withQueryString();
    }

    public function getById(int $id): ?Order
    {
        return Order::with(['user', 'orderItems.product'])->find($id);
    }

    public function checkout(Request $request, int $userId): Order
    {
        $request->validate([
            'shipping_address' => 'required|string|min:10|max:255',
            'notes' => 'nullable|string|max:1000',
        ]);

        $cartItems = CartItem::with('product')
            ->where('user_id', $userId)
            ->where('is_active', true)
            ->get();

        if ($cartItems->isEmpty()) {
            throw new \RuntimeException('Cart is empty.');
        }

        return DB::transaction(function () use ($request, $userId, $cartItems) {
            $total = 0;
            $order = Order::create([
                'user_id' => $userId,
                'status' => 'completed',
                'total' => 0,
                'shipping_address' => $request->input('shipping_address'),
                'notes' => $request->input('notes'),
                'is_active' => true,
            ]);

            foreach ($cartItems as $cartItem) {
                $product = $cartItem->product;

                if (! $product || ! $product->is_active || $product->stock_quantity < $cartItem->quantity) {
                    throw new \RuntimeException('Insufficient stock for '.$product->name);
                }

                $total += $product->price * $cartItem->quantity;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $cartItem->quantity,
                    'unit_price' => $product->price,
                    'is_active' => true,
                ]);

                $product->stock_quantity -= $cartItem->quantity;
                $product->save();

                $cartItem->is_active = false;
                $cartItem->save();
            }

            $order->total = $total;
            $order->save();

            return $order;
        });
    }

    public function addToDB(Request $request): void
    {
        $request->validate([
            'user_id' => 'required|integer|exists:users,id',
            'status' => 'required|in:pending,completed,cancelled',
            'shipping_address' => 'required|string|min:10|max:255',
            'total' => 'required|numeric|min:0',
            'notes' => 'nullable|string|max:1000',
        ]);

        Order::create([
            'user_id' => $request->input('user_id'),
            'status' => $request->input('status'),
            'shipping_address' => $request->input('shipping_address'),
            'total' => $request->input('total'),
            'notes' => $request->input('notes'),
            'is_active' => true,
        ]);
    }

    public function update(Request $request, int $id): void
    {
        $request->validate([
            'status' => 'required|in:pending,completed,cancelled',
            'shipping_address' => 'required|string|min:10|max:255',
            'total' => 'required|numeric|min:0',
            'notes' => 'nullable|string|max:1000',
        ]);

        $model = Order::findOrFail($id);
        $model->status = $request->input('status');
        $model->shipping_address = $request->input('shipping_address');
        $model->total = $request->input('total');
        $model->notes = $request->input('notes');
        $model->save();
    }

    public function delete(int $id): void
    {
        $model = Order::findOrFail($id);
        $model->is_active = false;
        $model->save();
    }
}
