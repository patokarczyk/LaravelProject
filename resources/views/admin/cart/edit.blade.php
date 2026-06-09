@extends('main')

@section('content')
<div class="container col-md-6">
    <h1>Edit cart item #{{ $item->id }}</h1>
    @include('partials.admin_nav')
    <form method="POST" action="/admin/cart-items/edit/{{ $item->id }}">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label">Quantity</label>
            <input type="number" name="quantity" class="form-control" value="{{ old('quantity', $item->quantity) }}" min="1" required>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
