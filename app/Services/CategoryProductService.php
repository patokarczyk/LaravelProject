<?php

namespace App\Services;

use App\Models\Category;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CategoryProductService
{
    public function search(?string $search = null): LengthAwarePaginator
    {
        $query = DB::table('category_product')
            ->join('categories', 'categories.id', '=', 'category_product.category_id')
            ->join('products', 'products.id', '=', 'category_product.product_id')
            ->select(
                'category_product.id',
                'category_product.category_id',
                'category_product.product_id',
                'category_product.is_active',
                'categories.name as category_name',
                'products.name as product_name'
            );

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('categories.name', 'like', '%'.$search.'%')
                    ->orWhere('products.name', 'like', '%'.$search.'%');
            });
        }

        return $query->orderBy('category_product.id')->paginate(10)->withQueryString();
    }

    public function getById(int $id): ?object
    {
        return DB::table('category_product')
            ->join('categories', 'categories.id', '=', 'category_product.category_id')
            ->join('products', 'products.id', '=', 'category_product.product_id')
            ->where('category_product.id', $id)
            ->select(
                'category_product.*',
                'categories.name as category_name',
                'products.name as product_name'
            )
            ->first();
    }

    public function addToDB(Request $request): void
    {
        $request->validate([
            'category_id' => 'required|integer|exists:categories,id',
            'product_id' => 'required|integer|exists:products,id',
        ]);

        $category = Category::findOrFail($request->input('category_id'));
        $category->products()->syncWithoutDetaching([
            $request->input('product_id') => ['is_active' => true],
        ]);
    }

    public function delete(int $id): void
    {
        DB::table('category_product')->where('id', $id)->update(['is_active' => false]);
    }
}
