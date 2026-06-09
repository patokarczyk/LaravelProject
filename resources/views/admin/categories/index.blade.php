@extends('main')

@section('content')
<div class="container">
    <h1>Categories</h1>
    @include('partials.admin_nav')
    <a href="/admin/categories/create" class="btn btn-primary mb-2">Create new</a>
    @include('partials.search')
    <table class="table">
        <thead><tr><th>Name</th><th>Description</th><th>Active</th><th></th></tr></thead>
        <tbody>
            @foreach($categories as $category)
                <tr id="row-{{ $category->id }}">
                    <td>{{ $category->name }}</td>
                    <td>{{ Str::limit($category->description, 80) }}</td>
                    <td>{{ $category->is_active ? 'yes' : 'no' }}</td>
                    <td>
                        <a href="/admin/categories/edit/{{ $category->id }}" class="btn btn-sm btn-primary">Edit</a>
                        <button class="btn btn-sm btn-danger delete-button" data-id="{{ $category->id }}" data-url="/admin/categories/delete/">Delete</button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    {{ $categories->links() }}
</div>
@include('partials.delete_script')
@endsection
