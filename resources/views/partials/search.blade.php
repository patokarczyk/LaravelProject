<form method="GET" class="row g-2 mb-3">
    @foreach(request()->except('search', 'page') as $key => $value)
        @if(is_array($value))
            @foreach($value as $v)
                <input type="hidden" name="{{ $key }}[]" value="{{ $v }}">
            @endforeach
        @else
            <input type="hidden" name="{{ $key }}" value="{{ $value }}">
        @endif
    @endforeach
    <div class="col-md-8">
        <input type="text" name="search" class="form-control" placeholder="Search..." value="{{ request('search') }}">
    </div>
    <div class="col-md-4">
        <button type="submit" class="btn btn-primary">Search</button>
        <a href="{{ url()->current() }}" class="btn btn-secondary">Clear</a>
    </div>
</form>
