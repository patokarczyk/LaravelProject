@extends('main')

@section('content')
<div class="container col-md-6">
    <h1>New category</h1>
    @include('partials.admin_nav')
    <form method="POST" action="/admin/categories/create">
        @csrf
        @include('admin.categories._form')
        <button type="submit" class="btn btn-primary">Save</button>
    </form>
</div>
@endsection
