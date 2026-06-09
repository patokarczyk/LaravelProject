@extends('main')

@section('content')
<div class="container col-md-8">
    <h1>Checkout</h1>
    <p>Order total: <strong>{{ number_format($total, 2) }} PLN</strong></p>
    <form method="POST" action="/cart/checkout">
        @csrf
        <div class="mb-3">
            <label class="form-label">Shipping address</label>
            <textarea name="shipping_address" class="form-control" rows="3" required>{{ old('shipping_address') }}</textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Notes (optional)</label>
            <textarea name="notes" class="form-control" rows="2">{{ old('notes') }}</textarea>
        </div>
        <button type="submit" class="btn btn-success">Place order</button>
        <a href="/cart" class="btn btn-secondary">Back to cart</a>
    </form>
</div>
@endsection
