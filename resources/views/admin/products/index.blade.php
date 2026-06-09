@extends('main')

@section('content')
<div class="container">
    <h1>Products (admin)</h1>
    @include('partials.admin_nav')
    <a href="/admin/products/create" class="btn btn-primary mb-2">Create new</a>
    @include('partials.search')

    <table class="table">
        <thead><tr><th>Name</th><th>SKU</th><th>Price</th><th>Stock</th><th>Active</th><th></th></tr></thead>
        <tbody>
            @foreach($products as $product)
                <tr id="row-{{ $product->id }}">
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->sku }}</td>
                    <td>{{ number_format($product->price, 2) }}</td>
                    <td>{{ $product->stock_quantity }}</td>
                    <td>{{ $product->is_active ? 'yes' : 'no' }}</td>
                    <td>
                        <a href="/admin/products/edit/{{ $product->id }}" class="btn btn-sm btn-primary">Edit</a>
                        <a href="/admin/products/restock/{{ $product->id }}" class="btn btn-sm btn-warning">Restock</a>
                        <button class="btn btn-sm btn-danger delete-button" data-id="{{ $product->id }}" data-url="/admin/products/delete/">Delete</button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    {{ $products->links() }}
</div>
@include('partials.delete_script')
@endsection
