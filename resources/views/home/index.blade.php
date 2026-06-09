@extends('main')

@section('header')
<div class="container">
    <h1>Internet Store</h1>
    <p class="text-muted">Browse products and add them to your cart.</p>
</div>
@endsection

@section('content')
<div class="container">
    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-5">
            <input type="text" name="search" class="form-control" placeholder="Search products..." value="{{ request('search') }}">
        </div>
        <div class="col-md-4">
            <select name="category_id" class="form-select">
                <option value="">All categories</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <button type="submit" class="btn btn-primary">Filter</button>
            <a href="/" class="btn btn-secondary">Clear</a>
        </div>
    </form>

    <div class="row g-3">
        @forelse($products as $product)
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title">{{ $product->name }}</h5>
                        <p>{{ Str::limit($product->description, 120) }}</p>
                        <p><strong>{{ number_format($product->price, 2) }} PLN</strong> · Stock: {{ $product->stock_quantity }}</p>
                        @foreach($product->categories as $cat)
                            <span class="badge bg-secondary">{{ $cat->name }}</span>
                        @endforeach
                    </div>
                    <div class="card-footer">
                        <a href="/products/{{ $product->id }}" class="btn btn-primary btn-sm">Details</a>
                    </div>
                </div>
            </div>
        @empty
            <p>No products found.</p>
        @endforelse
    </div>

    <div class="mt-3">{{ $products->links() }}</div>
</div>
@endsection
