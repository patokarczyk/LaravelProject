<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\OrderService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orderService = new OrderService();

        return view('orders.index', [
            'orders' => $orderService->search(request()->query('search'), auth()->id()),
        ]);
    }

    public function show(int $id)
    {
        $orderService = new OrderService();
        $order = $orderService->getById($id);

        if (! $order || $order->user_id !== auth()->id()) {
            abort(404);
        }

        return view('orders.show', ['order' => $order]);
    }

    public function adminIndex()
    {
        $orderService = new OrderService();

        return view('admin.orders.index', [
            'orders' => $orderService->searchAll(request()->query('search')),
        ]);
    }

    public function adminCreate()
    {
        return view('admin.orders.create', [
            'users' => User::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function adminStore(Request $request)
    {
        $orderService = new OrderService();
        $orderService->addToDB($request);

        return redirect('/admin/orders')->with('success', 'Order created.');
    }

    public function adminEdit(int $id)
    {
        $orderService = new OrderService();
        $order = $orderService->getById($id);

        if (! $order) {
            abort(404);
        }

        return view('admin.orders.edit', ['order' => $order]);
    }

    public function adminUpdate(Request $request, int $id)
    {
        $orderService = new OrderService();
        $orderService->update($request, $id);

        return redirect('/admin/orders')->with('success', 'Order updated.');
    }

    public function adminDelete(int $id)
    {
        $orderService = new OrderService();
        $orderService->delete($id);

        return response()->json(['ok' => true]);
    }
}
