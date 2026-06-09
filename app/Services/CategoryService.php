<?php

namespace App\Services;

use App\Models\Category;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;

class CategoryService
{
    public function search(?string $search = null): LengthAwarePaginator
    {
        $query = Category::query()->where('is_active', true);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%'.$search.'%')
                    ->orWhere('description', 'like', '%'.$search.'%');
            });
        }

        return $query->orderBy('name')->paginate(10)->withQueryString();
    }

    public function searchAll(?string $search = null): LengthAwarePaginator
    {
        $query = Category::query();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%'.$search.'%')
                    ->orWhere('description', 'like', '%'.$search.'%');
            });
        }

        return $query->orderBy('name')->paginate(10)->withQueryString();
    }

    public function getActiveList()
    {
        return Category::where('is_active', true)->orderBy('name')->get();
    }

    public function getById(int $id): ?Category
    {
        return Category::find($id);
    }

    public function addToDB(Request $request): void
    {
        $request->validate([
            'name' => 'required|string|min:2|max:100',
            'description' => 'nullable|string|max:2000',
        ]);

        Category::create([
            'name' => $request->input('name'),
            'description' => $request->input('description'),
            'is_active' => true,
        ]);
    }

    public function update(Request $request, int $id): void
    {
        $request->validate([
            'name' => 'required|string|min:2|max:100',
            'description' => 'nullable|string|max:2000',
        ]);

        $model = Category::findOrFail($id);
        $model->name = $request->input('name');
        $model->description = $request->input('description');
        $model->save();
    }

    public function delete(int $id): void
    {
        $model = Category::findOrFail($id);
        $model->is_active = false;
        $model->save();
    }
}
