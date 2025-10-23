<!DOCTYPE html>
<html>
<head>
    <title>Laravel CRUD with Ajax & DataTables</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">

</head>
<body>
<div class="container mt-5">
    <h2 class="mb-4">Laravel CRUD Example</h2>
    <button class="btn btn-success mb-2" id="createNewItem">Add Item</button>
    <table class="table data-table">
    <thead>
        <tr>
            <th>No</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Gender</th>
            <th>Status</th>
            <th>Role</th>
            <th>Profile Image</th>
            <th>Action</th>
        </tr>
    </thead>
</table>
</div>

<!-- Modal -->
<div class="modal fade" id="ajaxItemModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="itemForm" name="itemForm" enctype="multipart/form-data">

      <div class="modal-header">
        <h5 class="modal-title" id="ajaxItemModalLabel">Add Item</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
          <input type="hidden" name="item_id" id="item_id">
          <input type="hidden" name="hidden_image" id="hidden_image">

          <div class="mb-3">
              <label>Name</label>
              <input type="text" name="name" id="name" class="form-control">
          </div>
          <div class="mb-3">
              <label>Email</label>
              <input type="email" name="email" id="email" class="form-control">
          </div>
          <div class="mb-3">
              <label>Phone</label>
              <input type="text" name="phone" id="phone" class="form-control">
          </div>
          <div class="mb-3">
              <label>Gender</label><br>
              <input type="radio" name="gender" value="Male"> Male
              <input type="radio" name="gender" value="Female"> Female
          </div>
          <div class="mb-3">
              <label>Status</label>
              <select name="status" id="status" class="form-control">
                  <option value="Active">Active</option>
                  <option value="Inactive">Inactive</option>
              </select>
          </div>
          <div class="mb-3">
              <label>Role</label><br>
              <input type="checkbox" name="role[]" value="Admin"> Admin
              <input type="checkbox" name="role[]" value="User"> User
          </div>
          <div class="mb-3">
              <label>Profile Image</label>
              <input type="file" name="profile_image" id="profile_image" class="form-control">
              <img id="preview-image" src="" style="max-width: 100px; margin-top:10px;">
          </div>
      </div>
      <div class="modal-footer">
        <button type="submit" id="saveBtn" class="btn btn-primary">Save Changes</button>
      </div>
      </form>
      
    </div>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script type="text/javascript">
$(function () {
    $.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});


    var table = $('.data-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('items.index') }}",
        columns: [
            {data: 'DT_RowIndex', name:'DT_RowIndex'},
            {data:'name',name:'name'},
            {data:'email',name:'email'},
            {data:'phone',name:'phone'},
            {data:'gender',name:'gender'},
            {data:'status',name:'status'},
            {data:'role',name:'role'},
            {data:'profile_image',name:'profile_image', orderable:false, searchable:false},
            {data:'action',name:'action', orderable:false, searchable:false},
        ]
    });


    $('#createNewItem').click(function () {
        $('#itemForm').trigger("reset");
        $('#item_id').val('');
        $('#hidden_image').val('');
        $('#preview-image').attr('src','');
        $('#ajaxItemModalLabel').html("Add Item");
        $('#ajaxItemModal').modal('show');
    });

    $('body').on('click', '.edit', function () {
        var item_id = $(this).data('id');
        $.get("items/"+item_id+"/edit", function (data) {
            $('#ajaxItemModalLabel').html("Edit Item");
            $('#item_id').val(data.id);
            $('#name').val(data.name);
            $('#email').val(data.email);
            $('#phone').val(data.phone);
            $('input[name="gender"][value="'+data.gender+'"]').prop('checked', true);
            $('#status').val(data.status);
            $('input[name="role[]"]').each(function(){
                $(this).prop('checked', data.role.includes($(this).val()));
            });
            $('#hidden_image').val(data.profile_image);
            if(data.profile_image){
                $('#preview-image').attr('src','/storage/images/'+data.profile_image);
            } else { $('#preview-image').attr('src',''); }
            $('#ajaxItemModal').modal('show');
        })
    });

    $('#itemForm').submit(function(e){
    e.preventDefault(); // prevent page reload

    var formData = new FormData(this);

    $.ajax({
        url: "{{ route('items.store') }}",
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        success: function(data){
            $('#ajaxItemModal').modal('hide');
            $('#itemForm').trigger("reset");
            table.draw(); // refresh DataTable
            alert(data.success);
        },
        error: function(xhr){
            console.log(xhr.responseText);
            alert("Error saving data. Check console for details.");
        }
    });
});


    $('body').on('click', '.delete', function () {
        var item_id = $(this).data("id");
        if(confirm("Are you sure want to delete?")){
            $.ajax({
                type: "DELETE",
                url: "items/"+item_id,
                success: function (data) {
                    table.draw();
                },
                error: function (data) {
                    console.log('Error:', data);
                }
            });
        }
    });
});
</script>
</body>
</html>
