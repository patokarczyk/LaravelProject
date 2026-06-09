<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserService
{
    public function search(?string $search = null): LengthAwarePaginator
    {
        $query = User::query();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%'.$search.'%')
                    ->orWhere('email', 'like', '%'.$search.'%')
                    ->orWhere('role', 'like', '%'.$search.'%');
            });
        }

        return $query->orderBy('name')->paginate(10)->withQueryString();
    }

    public function getById(int $id): ?User
    {
        return User::find($id);
    }

    public function register(Request $request): User
    {
        $request->validate([
            'name' => 'required|string|min:2|max:100',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed|regex:/[A-Za-z]/|regex:/[0-9]/',
            'role' => 'required|in:customer,admin',
        ]);

        return User::create([
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'password' => Hash::make($request->input('password')),
            'role' => $request->input('role'),
            'is_active' => true,
        ]);
    }

    public function login(Request $request): bool
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if (! $user || ! $user->is_active || ! Hash::check($credentials['password'], $user->password)) {
            return false;
        }

        auth()->login($user, $request->boolean('remember'));

        return true;
    }

    public function update(Request $request, int $id): void
    {
        $request->validate([
            'name' => 'required|string|min:2|max:100',
            'email' => 'required|email|max:255|unique:users,email,'.$id,
            'role' => 'required|in:customer,admin',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $model = User::findOrFail($id);
        $model->name = $request->input('name');
        $model->email = $request->input('email');
        $model->role = $request->input('role');

        if ($request->filled('password')) {
            $model->password = Hash::make($request->input('password'));
        }

        $model->save();
    }

    public function delete(int $id): void
    {
        $model = User::findOrFail($id);
        $model->is_active = false;
        $model->save();
    }
}
