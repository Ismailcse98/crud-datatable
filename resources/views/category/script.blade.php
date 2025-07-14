<script type="text/javascript">
$(document).ready(function(){

    var table = $('.categoryDataTable').DataTable({
         processing: true,
        serverSide: true,
        "paging": true,
        "autoWidth": false,
        "scrollX": true,
        "serverSide": true,
        "lengthMenu": [10, 25, 50, 75, 100, "All"],

        ajax: "{{ route('category-data') }}",
        columnDefs: [{
                    className: 'text-center',
                    targets: '_all'
                    }
                ],
        columns: [
            {
            data: 'DT_RowIndex',
            name: 'DT_RowIndex',
            orderable: false,
            searchable: false
            },
            {data: 'title', name: 'title'},
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ]
    });

})

function addCategory(){
    $.ajax({
        url: "{{route('add-category')}}",
        type: "GET",
        data: {"_token": "{{ csrf_token() }}"},
        enctype: "multipart/form-data",
        processData: false,
        contentType: false,
        success: function(res) {
            $('#categoryModal').modal('show');
            $(".category-load").html(res);
        },
    });
}

function saveCategory(){
    var fd = new FormData();
    var title = $("#title").val();

    if (title == "") {
        toastr.error('Title field is required', 'Event');
        $("#title").focus();
        return false;
    }
    
    fd.append("title", title);

    $.ajax({
        url: "{{ route('save-category') }}",
        headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
        type: "POST",
        data: fd,
        enctype: "multipart/form-data",
        processData: false,
        contentType: false,
        success: function (res) {
            if (res.status == true) {
                toastr.success(res.message, res.title);
                $('#categoryModal').modal('hide');
                $('#addCategoryFrm').trigger("reset");
                $('.categoryDataTable').DataTable().draw();
            } else {
                toastr.error(res.message, res.title);
                $('#categoryModal').modal('hide');
                $('#addCategoryFrm').trigger("reset");
                $('.categoryDataTable').DataTable().draw();
            }
        },
    });
}

function categoryEdit(categoryId) {
    var fd = new FormData();
    var editmode_url = $("#edit-" + categoryId).attr('data-edit-route');
    var update_url = $("#edit-" + categoryId).attr('data-update-route');
    

    $.ajax({
        url: editmode_url,
        type: "GET",
        enctype: "multipart/form-data",
        processData: false,
        contentType: false,
        success: function(res) {
            $('#categoryModal').modal('show');
            $(".category-load").html(res);
            $("#editCategoryFrm").attr("action", update_url);
        },
    });
}


function updateCategory() {
    var fd = new FormData();
    var submit_action = $("#editCategoryFrm").attr("action");
    var title = $("#edit_title").val();

    fd.append("title", title);
    fd.append("_method", "PUT");

    $.ajax({
        url: submit_action,
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type: "POST",
        data: fd,
        cache: false,
        enctype: "multipart/form-data",
        processData: false,
        contentType: false,
        success: function(res) {
            if (res.status == true) {
                toastr.success(res.message, res.title);
            } else {
                toastr.erro (res.message, res.title);
            }
            $('#categoryModal').modal('hide');
            $('#editCategoryFrm').trigger("reset");
            $('.categoryDataTable').DataTable().draw();
        },
        error: function (xhr, status, error) {
            console.log(error);
        }
    });
}

function categoryInactive(categoryId){
    var status_url = $("#status-" + categoryId).attr('data-status-route');
    
    Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, inactive it!'
            }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                type: 'get',
                url: status_url,
                data: {"_token": "{{ csrf_token() }}"},
                dataType: 'json',
                success: function (res) {
                    if (res.status == true) {
                        toastr.success(res.message, res.title);
                    } else {
                        toastr.error(res.message, res.title);
                    }
                    $('.categoryDataTable').DataTable().draw();
                },
                error: function (err) {
                    console.log('category inactive err==> ',err);
                    
                }
            });
            }
        })
}

function categoryActive(categoryId){
    var status_url = $("#status-" + categoryId).attr('data-status-route');
    
    Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, active it!'
            }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                type: 'get',
                url: status_url,
                data: {"_token": "{{ csrf_token() }}"},
                dataType: 'json',
                success: function (res) {
                    if (res.status == true) {
                        toastr.success(res.message, res.title);
                    } else {
                        toastr.error(res.message, res.title);
                    }
                    $('.categoryDataTable').DataTable().draw();
                },
                error: function (err) {
                    console.log('category inactive err==> ',err);
                    
                }
            });
            }
        })
}


function categoryDelete(categoryId){
    var delete_url = $("#delt-" + categoryId).attr('data-delete-route');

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
                $.ajax({
                type: 'DELETE',
                url: delete_url,
                data: {"_token": "{{ csrf_token() }}"},
                dataType: 'json',
                success: function (res) {
                    if (res.status == true) {
                        toastr.success(res.message, res.title);
                    } else {
                        toastr.error(res.message, res.title);
                    }
                    $('.categoryDataTable').DataTable().draw();
                },
                error: function (err) {
                    console.log('category delete err==> ',err);
                    
                }
            });
            }
        })

    
}

</script>