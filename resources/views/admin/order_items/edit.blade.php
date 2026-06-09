@extends('main')

@section('content')
<div class="container col-md-6">
    <h1>Edit order item #{{ $item->id }}</h1>
    @include('partials.admin_nav')
    <form method="POST" action="/admin/order-items/edit/{{ $item->id }}">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label">Quantity</label>
            <input type="number" name="quantity" class="form-control" value="{{ old('quantity', $item->quantity) }}" min="1" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Unit price</label>
            <input type="number" step="0.01" name="unit_price" class="form-control" value="{{ old('unit_price', $item->unit_price) }}" min="0" required>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
