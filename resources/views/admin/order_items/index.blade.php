@extends('main')

@section('content')
<div class="container">
    <h1>Order items</h1>
    @include('partials.admin_nav')
    <a href="/admin/order-items/create" class="btn btn-primary mb-2">Create new</a>
    @include('partials.search')
    <table class="table">
        <thead><tr><th>ID</th><th>Order</th><th>Product</th><th>Qty</th><th>Price</th><th></th></tr></thead>
        <tbody>
            @foreach($items as $item)
                <tr id="row-{{ $item->id }}">
                    <td>{{ $item->id }}</td>
                    <td>#{{ $item->order_id }}</td>
                    <td>{{ $item->product->name ?? '-' }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>{{ number_format($item->unit_price, 2) }}</td>
                    <td>
                        <a href="/admin/order-items/edit/{{ $item->id }}" class="btn btn-sm btn-primary">Edit</a>
                        <button class="btn btn-sm btn-danger delete-button" data-id="{{ $item->id }}" data-url="/admin/order-items/delete/">Delete</button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    {{ $items->links() }}
</div>
@include('partials.delete_script')
@endsection
