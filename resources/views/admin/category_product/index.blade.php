@extends('main')

@section('content')
<div class="container">
    <h1>Category ↔ Product (many-to-many)</h1>
    @include('partials.admin_nav')
    <a href="/admin/category-product/create" class="btn btn-primary mb-2">Link category to product</a>
    @include('partials.search')
    <table class="table">
        <thead><tr><th>Category</th><th>Product</th><th>Active</th><th></th></tr></thead>
        <tbody>
            @foreach($links as $link)
                <tr id="row-{{ $link->id }}">
                    <td>{{ $link->category_name }}</td>
                    <td>{{ $link->product_name }}</td>
                    <td>{{ $link->is_active ? 'yes' : 'no' }}</td>
                    <td>
                        <button class="btn btn-sm btn-danger delete-button" data-id="{{ $link->id }}" data-url="/admin/category-product/delete/">Delete</button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    {{ $links->links() }}
</div>
@include('partials.delete_script')
@endsection
