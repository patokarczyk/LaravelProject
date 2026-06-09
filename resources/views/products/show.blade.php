@extends('main')

@section('content')
<div class="container">
    <h1>{{ $product->name }}</h1>
    <p>SKU: {{ $product->sku }}</p>
    <p>{{ $product->description }}</p>
    <p><strong>Price: {{ number_format($product->price, 2) }} PLN</strong></p>
    <p>Available: {{ $product->stock_quantity }}</p>

    @auth
        @if($product->stock_quantity > 0)
            <form method="POST" action="/cart/add" class="row g-2 align-items-end">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <div class="col-auto">
                    <label class="form-label">Quantity</label>
                    <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock_quantity }}" class="form-control">
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-success">Add to cart</button>
                </div>
            </form>
        @else
            <p class="text-danger">Out of stock</p>
        @endif
    @else
        <p><a href="/login">Log in</a> to add this product to your cart.</p>
    @endauth

    <a href="/" class="btn btn-link mt-3">Back to shop</a>
</div>
@endsection
