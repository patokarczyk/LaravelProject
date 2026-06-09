<?php

namespace App\Http\Controllers;

use App\Services\UserService;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $service = new UserService();

        return view('admin.users.index', [
            'users' => $service->search(request()->query('search')),
        ]);
    }

    public function edit(int $id)
    {
        $service = new UserService();
        $user = $service->getById($id);

        if (! $user) {
            abort(404);
        }

        return view('admin.users.edit', ['user' => $user]);
    }

    public function update(Request $request, int $id)
    {
        $service = new UserService();
        $service->update($request, $id);

        return redirect('/admin/users')->with('success', 'User updated.');
    }

    public function delete(int $id)
    {
        $service = new UserService();
        $service->delete($id);

        return response()->json(['ok' => true]);
    }
}
