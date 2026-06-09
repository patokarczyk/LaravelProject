@extends('main')

@section('content')
<div class="container">
    <h1>Cart items</h1>
    @include('partials.admin_nav')
    <a href="/admin/cart-items/create" class="btn btn-primary mb-2">Create new</a>
    @include('partials.search')
    <table class="table">
        <thead><tr><th>User</th><th>Product</th><th>Qty</th><th>Active</th><th></th></tr></thead>
        <tbody>
            @foreach($items as $item)
                <tr id="row-{{ $item->id }}">
                    <td>{{ $item->user->name ?? '-' }}</td>
                    <td>{{ $item->product->name ?? '-' }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>{{ $item->is_active ? 'yes' : 'no' }}</td>
                    <td>
                        <a href="/admin/cart-items/edit/{{ $item->id }}" class="btn btn-sm btn-primary">Edit</a>
                        <button class="btn btn-sm btn-danger delete-button" data-id="{{ $item->id }}" data-url="/admin/cart-items/delete/">Delete</button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    {{ $items->links() }}
</div>
@include('partials.delete_script')
@endsection
