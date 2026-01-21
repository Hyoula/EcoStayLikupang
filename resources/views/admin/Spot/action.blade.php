@foreach ($data as $spot)
<a href="{{ route('admin.spot.edit', $spot) }}" class="btn btn-warning btn-sm">Edit</a>
<button data-href="{{ route('admin.spot.destroy', $spot) }}" class="btn btn-danger btn-sm delete-button">Delete</button>
@endforeach
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    $(document).on('click', '.delete-button', function(e) {
        e.preventDefault();
        var href = $(this).data('href');
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('deleteForm').action = href;
                document.getElementById('deleteForm').submit();
                Swal.fire(
                    'Deleted!',
                    'Your file has been deleted.',
                    'success'
                )
            }
        });
    });
</script>
