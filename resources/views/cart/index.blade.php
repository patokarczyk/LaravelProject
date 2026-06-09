@extends('main')

@section('content')
<div class="container">
    <h1>Shopping cart</h1>
    @include('partials.search')

    <table class="table">
        <thead>
            <tr>
                <th>Product</th>
                <th>Price</th>
                <th>Qty</th>
                <th>Subtotal</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach($items as $item)
                <tr id="row-{{ $item->id }}">
                    <td>{{ $item->product->name }}</td>
                    <td>{{ number_format($item->product->price, 2) }}</td>
                    <td>
                        <form method="POST" action="/cart/{{ $item->id }}">
                            @csrf
                            @method('PUT')
                            <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" class="form-control form-control-sm d-inline-block" style="width:80px">
                            <button class="btn btn-sm btn-secondary">Update</button>
                        </form>
                    </td>
                    <td>{{ number_format($item->product->price * $item->quantity, 2) }}</td>
                    <td>
                        <button class="btn btn-sm btn-danger delete-button" data-id="{{ $item->id }}" data-url="/cart/delete/">Remove</button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p class="h5">Total: {{ number_format($total, 2) }} PLN</p>
    @if($items->count())
        <a href="/cart/checkout" class="btn btn-success">Checkout</a>
    @endif
</div>
@endsection

@include('partials.delete_script')
