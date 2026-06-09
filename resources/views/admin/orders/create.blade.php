@extends('main')

@section('content')
<div class="container col-md-8">
    <h1>New order</h1>
    @include('partials.admin_nav')
    <form method="POST" action="/admin/orders/create">
        @csrf
        @include('admin.orders._form')
        <button type="submit" class="btn btn-primary">Save</button>
    </form>
</div>
@endsection
