@php $order = $order ?? null; @endphp
@if(!$order)
<div class="mb-3">
    <label class="form-label">User</label>
    <select name="user_id" class="form-select" required>
        @foreach($users as $user)
            <option value="{{ $user->id }}" @selected(old('user_id') == $user->id)>{{ $user->name }} ({{ $user->email }})</option>
        @endforeach
    </select>
</div>
@endif
<div class="mb-3">
    <label class="form-label">Status</label>
    <select name="status" class="form-select" required>
        @foreach(['pending','completed','cancelled'] as $status)
            <option value="{{ $status }}" @selected(old('status', $order->status ?? '') === $status)>{{ $status }}</option>
        @endforeach
    </select>
</div>
<div class="mb-3">
    <label class="form-label">Total</label>
    <input type="number" step="0.01" name="total" class="form-control" value="{{ old('total', $order->total ?? 0) }}" required>
</div>
<div class="mb-3">
    <label class="form-label">Shipping address</label>
    <textarea name="shipping_address" class="form-control" rows="2" required>{{ old('shipping_address', $order->shipping_address ?? '') }}</textarea>
</div>
<div class="mb-3">
    <label class="form-label">Notes</label>
    <textarea name="notes" class="form-control" rows="2">{{ old('notes', $order->notes ?? '') }}</textarea>
</div>
