<?php

namespace App\Http\Controllers;

use App\Services\CategoryService;
use App\Services\ProductService;

class HomeController extends Controller
{
    public function index()
    {
        $productService = new ProductService();
        $categoryService = new CategoryService();

        $products = $productService->searchForShop(
            request()->query('search'),
            request()->query('category_id') ? (int) request()->query('category_id') : null
        );

        return view('home.index', [
            'products' => $products,
            'categories' => $categoryService->getActiveList(),
        ]);
    }
}
