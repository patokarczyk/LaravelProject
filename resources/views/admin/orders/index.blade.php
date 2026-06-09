@extends('main')

@section('content')
<div class="container">
    <h1>Orders</h1>
    @include('partials.admin_nav')
    <a href="/admin/orders/create" class="btn btn-primary mb-2">Create new</a>
    @include('partials.search')
    <table class="table">
        <thead><tr><th>ID</th><th>User</th><th>Status</th><th>Total</th><th>Active</th><th></th></tr></thead>
        <tbody>
            @foreach($orders as $order)
                <tr id="row-{{ $order->id }}">
                    <td>{{ $order->id }}</td>
                    <td>{{ $order->user->name ?? '-' }}</td>
                    <td>{{ $order->status }}</td>
                    <td>{{ number_format($order->total, 2) }}</td>
                    <td>{{ $order->is_active ? 'yes' : 'no' }}</td>
                    <td>
                        <a href="/admin/orders/edit/{{ $order->id }}" class="btn btn-sm btn-primary">Edit</a>
                        <button class="btn btn-sm btn-danger delete-button" data-id="{{ $order->id }}" data-url="/admin/orders/delete/">Delete</button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    {{ $orders->links() }}
</div>
@include('partials.delete_script')
@endsection
