@extends('main')

@section('content')
<div class="container">
    <h1>Users</h1>
    @include('partials.admin_nav')
    @include('partials.search')
    <table class="table">
        <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Active</th><th></th></tr></thead>
        <tbody>
            @foreach($users as $user)
                <tr id="row-{{ $user->id }}">
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->role }}</td>
                    <td>{{ $user->is_active ? 'yes' : 'no' }}</td>
                    <td>
                        <a href="/admin/users/edit/{{ $user->id }}" class="btn btn-sm btn-primary">Edit</a>
                        <button class="btn btn-sm btn-danger delete-button" data-id="{{ $user->id }}" data-url="/admin/users/delete/">Delete</button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    {{ $users->links() }}
</div>
@include('partials.delete_script')
@endsection
