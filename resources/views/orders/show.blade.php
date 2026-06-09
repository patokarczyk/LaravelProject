@extends('main')

@section('content')
<div class="container">
    <h1>Order #{{ $order->id }}</h1>
    <p>Status: {{ $order->status }}</p>
    <p>Total: {{ number_format($order->total, 2) }} PLN</p>
    <p>Address: {{ $order->shipping_address }}</p>
    @if($order->notes)<p>Notes: {{ $order->notes }}</p>@endif

    <h3>Items</h3>
    <ul>
        @foreach($order->orderItems as $item)
            @if($item->is_active)
                <li>{{ $item->product->name }} × {{ $item->quantity }} @ {{ number_format($item->unit_price, 2) }}</li>
            @endif
        @endforeach
    </ul>
    <a href="/orders" class="btn btn-secondary">Back</a>
</div>
@endsection
