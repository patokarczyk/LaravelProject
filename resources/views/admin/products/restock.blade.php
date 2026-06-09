@extends('main')

@section('content')
<div class="container col-md-6">
    <h1>Restock: {{ $product->name }}</h1>
    <p>Current stock: {{ $product->stock_quantity }}</p>
    @include('partials.admin_nav')
    <form method="POST" action="/admin/products/restock/{{ $product->id }}">
        @csrf
        <div class="mb-3">
            <label class="form-label">Quantity to add</label>
            <input type="number" name="quantity" class="form-control" min="1" required>
        </div>
        <button type="submit" class="btn btn-warning">Add stock</button>
    </form>
</div>
@endsection
