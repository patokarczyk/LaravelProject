<?php

namespace App\Services;

use App\Models\OrderItem;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;

class OrderItemService
{
    public function search(?string $search = null, ?int $orderId = null): LengthAwarePaginator
    {
        $query = OrderItem::with(['order', 'product'])->where('is_active', true);

        if ($orderId) {
            $query->where('order_id', $orderId);
        }

        if ($search) {
            $query->whereHas('product', function ($q) use ($search) {
                $q->where('name', 'like', '%'.$search.'%')
                    ->orWhere('sku', 'like', '%'.$search.'%');
            });
        }

        return $query->orderByDesc('id')->paginate(10)->withQueryString();
    }

    public function searchAll(?string $search = null): LengthAwarePaginator
    {
        $query = OrderItem::with(['order', 'product']);

        if ($search) {
            $query->whereHas('product', function ($q) use ($search) {
                $q->where('name', 'like', '%'.$search.'%');
            });
        }

        return $query->orderByDesc('id')->paginate(10)->withQueryString();
    }

    public function getById(int $id): ?OrderItem
    {
        return OrderItem::with(['order', 'product'])->find($id);
    }

    public function addToDB(Request $request): void
    {
        $request->validate([
            'order_id' => 'required|integer|exists:orders,id',
            'product_id' => 'required|integer|exists:products,id',
            'quantity' => 'required|integer|min:1|max:10000',
            'unit_price' => 'required|numeric|min:0|max:999999.99',
        ]);

        OrderItem::create([
            'order_id' => $request->input('order_id'),
            'product_id' => $request->input('product_id'),
            'quantity' => $request->input('quantity'),
            'unit_price' => $request->input('unit_price'),
            'is_active' => true,
        ]);
    }

    public function update(Request $request, int $id): void
    {
        $request->validate([
            'quantity' => 'required|integer|min:1|max:10000',
            'unit_price' => 'required|numeric|min:0|max:999999.99',
        ]);

        $model = OrderItem::findOrFail($id);
        $model->quantity = $request->input('quantity');
        $model->unit_price = $request->input('unit_price');
        $model->save();
    }

    public function delete(int $id): void
    {
        $model = OrderItem::findOrFail($id);
        $model->is_active = false;
        $model->save();
    }
}
