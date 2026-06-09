<?php

namespace App\Http\Controllers;

use App\Services\CategoryService;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $service = new CategoryService();

        return view('admin.categories.index', [
            'categories' => $service->searchAll(request()->query('search')),
        ]);
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $service = new CategoryService();
        $service->addToDB($request);

        return redirect('/admin/categories')->with('success', 'Category created.');
    }

    public function edit(int $id)
    {
        $service = new CategoryService();
        $category = $service->getById($id);

        if (! $category) {
            abort(404);
        }

        return view('admin.categories.edit', ['category' => $category]);
    }

    public function update(Request $request, int $id)
    {
        $service = new CategoryService();
        $service->update($request, $id);

        return redirect('/admin/categories')->with('success', 'Category updated.');
    }

    public function delete(int $id)
    {
        $service = new CategoryService();
        $service->delete($id);

        return response()->json(['ok' => true]);
    }
}
