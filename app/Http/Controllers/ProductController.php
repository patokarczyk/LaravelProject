<?php

namespace App\Http\Controllers;

use App\Services\CategoryService;
use App\Services\ProductService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function show(int $id)
    {
        $productService = new ProductService();
        $product = $productService->getById($id);

        if (! $product || ! $product->is_active) {
            abort(404);
        }

        return view('products.show', ['product' => $product]);
    }

    public function index()
    {
        $productService = new ProductService();

        return view('admin.products.index', [
            'products' => $productService->searchAll(request()->query('search')),
        ]);
    }

    public function create()
    {
        $categoryService = new CategoryService();

        return view('admin.products.create', [
            'categories' => $categoryService->getActiveList(),
        ]);
    }

    public function store(Request $request)
    {
        $productService = new ProductService();
        $productService->addToDB($request);

        return redirect('/admin/products')->with('success', 'Product created.');
    }

    public function edit(int $id)
    {
        $productService = new ProductService();
        $categoryService = new CategoryService();
        $product = $productService->getById($id);

        if (! $product) {
            abort(404);
        }

        return view('admin.products.edit', [
            'product' => $product,
            'categories' => $categoryService->getActiveList(),
        ]);
    }

    public function update(Request $request, int $id)
    {
        $productService = new ProductService();
        $productService->update($request, $id);

        return redirect('/admin/products')->with('success', 'Product updated.');
    }

    public function restockForm(int $id)
    {
        $productService = new ProductService();
        $product = $productService->getById($id);

        if (! $product) {
            abort(404);
        }

        return view('admin.products.restock', ['product' => $product]);
    }

    public function restock(Request $request, int $id)
    {
        $productService = new ProductService();
        $productService->restock($request, $id);

        return redirect('/admin/products')->with('success', 'Stock updated.');
    }

    public function delete(int $id)
    {
        $productService = new ProductService();
        $productService->delete($id);

        return response()->json(['ok' => true]);
    }
}
