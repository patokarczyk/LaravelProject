@extends('main')

@section('content')
<div class="container col-md-6">
    <h1>Edit category</h1>
    @include('partials.admin_nav')
    <form method="POST" action="/admin/categories/edit/{{ $category->id }}">
        @csrf
        @method('PUT')
        @include('admin.categories._form', ['category' => $category])
        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
