@extends('main')

@section('content')
<div class="container col-md-8">
    <h1>Edit product #{{ $product->id }}</h1>
    @include('partials.admin_nav')
    <form method="POST" action="/admin/products/edit/{{ $product->id }}">
        @csrf
        @method('PUT')
        @include('admin.products._form', ['product' => $product])
        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
