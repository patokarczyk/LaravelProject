@extends('main')

@section('content')
<div class="container col-md-8">
    <h1>Edit order #{{ $order->id }}</h1>
    @include('partials.admin_nav')
    <form method="POST" action="/admin/orders/edit/{{ $order->id }}">
        @csrf
        @method('PUT')
        @include('admin.orders._form', ['order' => $order])
        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
