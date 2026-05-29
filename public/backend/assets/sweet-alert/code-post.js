$(function(){
    $(document).on('click', '.btn-delete', function(e){
        e.preventDefault();
        var id = $(this).data('id');
        var url = $(this).data('url');  // دریافت داینامیک از دکمه

        Swal.fire({
            title: 'Are you sure?',
            text: "Delete This Data?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                let token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

                fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': token
                    },
                    body: JSON.stringify({
                        _method: 'DELETE',
                        id: id
                    })
                })
                    .then(response => {
                        if (response.ok) {
                            Swal.fire('Deleted!', 'Your item has been deleted.', 'success')
                                .then(() => location.reload());
                        } else {
                            return response.json().then(data => {
                                throw new Error(data.message || 'Delete failed');
                            });
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        Swal.fire('Error!', 'Something went wrong: ' + error.message, 'error');
                    });
            }
        });
    });
});
