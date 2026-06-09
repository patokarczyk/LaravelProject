@extends('main')

@section('content')
<div class="container">
    <h1>My orders</h1>
    @include('partials.search')

    @foreach($orders as $order)
        <div class="card mb-2">
            <div class="card-body">
                <h5>Order #{{ $order->id }} — {{ $order->status }}</h5>
                <p>Total: {{ number_format($order->total, 2) }} PLN · {{ $order->created_at }}</p>
                <a href="/orders/{{ $order->id }}" class="btn btn-sm btn-primary">Details</a>
            </div>
        </div>
    @endforeach

    {{ $orders->links() }}
</div>
@endsection
