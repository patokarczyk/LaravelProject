@push('scripts')
<script>
    $(".delete-button").on("click", function () {
        if (!confirm('Deactivate this record?')) return;
        var button = this;
        $.ajax({
            url: button.dataset.url + button.dataset.id,
            data: { _token: "{{ csrf_token() }}" },
            method: "DELETE",
            success: function () {
                $("#row-" + button.dataset.id).remove();
            }
        });
    });
</script>
@endpush
