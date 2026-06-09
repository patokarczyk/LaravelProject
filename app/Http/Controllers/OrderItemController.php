<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Services\OrderItemService;
use Illuminate\Http\Request;

class OrderItemController extends Controller
{
    public function index()
    {
        $service = new OrderItemService();

        return view('admin.order_items.index', [
            'items' => $service->searchAll(request()->query('search')),
        ]);
    }

    public function create()
    {
        return view('admin.order_items.create', [
            'orders' => Order::orderByDesc('id')->get(),
            'products' => Product::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $service = new OrderItemService();
        $service->addToDB($request);

        return redirect('/admin/order-items')->with('success', 'Order item created.');
    }

    public function edit(int $id)
    {
        $service = new OrderItemService();
        $item = $service->getById($id);

        if (! $item) {
            abort(404);
        }

        return view('admin.order_items.edit', ['item' => $item]);
    }

    public function update(Request $request, int $id)
    {
        $service = new OrderItemService();
        $service->update($request, $id);

        return redirect('/admin/order-items')->with('success', 'Order item updated.');
    }

    public function delete(int $id)
    {
        $service = new OrderItemService();
        $service->delete($id);

        return response()->json(['ok' => true]);
    }
}
