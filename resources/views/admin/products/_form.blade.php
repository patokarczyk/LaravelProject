@php $product = $product ?? null; @endphp
<div class="mb-3">
    <label class="form-label">Name</label>
    <input type="text" name="name" class="form-control" value="{{ old('name', $product->name ?? '') }}" required>
</div>
<div class="mb-3">
    <label class="form-label">SKU</label>
    <input type="text" name="sku" class="form-control" value="{{ old('sku', $product->sku ?? '') }}" required>
</div>
<div class="mb-3">
    <label class="form-label">Price</label>
    <input type="number" step="0.01" name="price" class="form-control" value="{{ old('price', $product->price ?? '') }}" required>
</div>
<div class="mb-3">
    <label class="form-label">Stock quantity</label>
    <input type="number" name="stock_quantity" class="form-control" value="{{ old('stock_quantity', $product->stock_quantity ?? 0) }}" required>
</div>
<div class="mb-3">
    <label class="form-label">Description</label>
    <textarea name="description" class="form-control" rows="4">{{ old('description', $product->description ?? '') }}</textarea>
</div>
<div class="mb-3">
    <label class="form-label">Categories</label>
    <select name="categories[]" class="form-select" multiple>
        @foreach($categories as $category)
            <option value="{{ $category->id }}"
                @selected(collect(old('categories', $product ? $product->categories->pluck('id')->all() : []))->contains($category->id))>
                {{ $category->name }}
            </option>
        @endforeach
    </select>
</div>
