<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Services\CategoryProductService;
use Illuminate\Http\Request;

class CategoryProductController extends Controller
{
    public function index()
    {
        $service = new CategoryProductService();

        return view('admin.category_product.index', [
            'links' => $service->search(request()->query('search')),
        ]);
    }

    public function create()
    {
        return view('admin.category_product.create', [
            'categories' => Category::where('is_active', true)->orderBy('name')->get(),
            'products' => Product::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $service = new CategoryProductService();
        $service->addToDB($request);

        return redirect('/admin/category-product')->with('success', 'Link created.');
    }

    public function delete(int $id)
    {
        $service = new CategoryProductService();
        $service->delete($id);

        return response()->json(['ok' => true]);
    }
}
