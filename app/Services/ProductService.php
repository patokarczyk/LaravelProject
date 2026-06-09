<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;

class ProductService
{
    public function searchForShop(?string $search = null, ?int $categoryId = null): LengthAwarePaginator
    {
        $query = Product::with('categories')
            ->where('is_active', true)
            ->where('stock_quantity', '>', 0);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%'.$search.'%')
                    ->orWhere('description', 'like', '%'.$search.'%')
                    ->orWhere('sku', 'like', '%'.$search.'%');
            });
        }

        if ($categoryId) {
            $query->whereHas('categories', function ($q) use ($categoryId) {
                $q->where('categories.id', $categoryId)->where('category_product.is_active', true);
            });
        }

        return $query->orderBy('name')->paginate(12)->withQueryString();
    }

    public function searchAll(?string $search = null): LengthAwarePaginator
    {
        $query = Product::with('categories');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%'.$search.'%')
                    ->orWhere('sku', 'like', '%'.$search.'%');
            });
        }

        return $query->orderBy('name')->paginate(10)->withQueryString();
    }

    public function getById(int $id): ?Product
    {
        return Product::with('categories')->find($id);
    }

    public function validateProductRequest(Request $request, ?int $ignoreId = null): array
    {
        $skuRule = 'required|string|min:3|max:50|unique:products,sku';
        if ($ignoreId) {
            $skuRule .= ','.$ignoreId;
        }

        return $request->validate([
            'name' => 'required|string|min:2|max:150',
            'description' => 'nullable|string|max:5000',
            'price' => 'required|numeric|min:0|max:999999.99',
            'stock_quantity' => 'required|integer|min:0|max:1000000',
            'sku' => $skuRule,
            'categories' => 'nullable|array',
            'categories.*' => 'integer|exists:categories,id',
        ]);
    }

    public function addToDB(Request $request): void
    {
        $this->validateProductRequest($request);

        $model = Product::create([
            'name' => $request->input('name'),
            'description' => $request->input('description'),
            'price' => $request->input('price'),
            'stock_quantity' => $request->input('stock_quantity'),
            'sku' => $request->input('sku'),
            'is_active' => true,
        ]);

        $this->syncCategories($model, $request->input('categories', []));
    }

    public function update(Request $request, int $id): void
    {
        $this->validateProductRequest($request, $id);

        $model = Product::findOrFail($id);
        $model->name = $request->input('name');
        $model->description = $request->input('description');
        $model->price = $request->input('price');
        $model->stock_quantity = $request->input('stock_quantity');
        $model->sku = $request->input('sku');
        $model->save();

        $this->syncCategories($model, $request->input('categories', []));
    }

    public function restock(Request $request, int $id): void
    {
        $request->validate([
            'quantity' => 'required|integer|min:1|max:100000',
        ]);

        $model = Product::findOrFail($id);
        $model->stock_quantity += (int) $request->input('quantity');
        $model->save();
    }

    public function delete(int $id): void
    {
        $model = Product::findOrFail($id);
        $model->is_active = false;
        $model->save();
    }

    private function syncCategories(Product $product, array $categoryIds): void
    {
        $sync = [];
        foreach ($categoryIds as $categoryId) {
            $sync[$categoryId] = ['is_active' => true];
        }
        $product->categories()->sync($sync);
    }
}
