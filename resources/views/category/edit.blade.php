<form class="" id="editCategoryFrm" method="put" enctype="multipart/form-data">
    @method('PUT')
    @csrf
    <div class="modal-header">
        <h4 class="modal-title">Edit Category </h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <div class="modal-body">

        <div class="form-group row">
            <label for="edit_title" class="col-sm-2 col-form-label font-weight-600">Category</label>
            <div class="col-sm-10">
                <input class="form-control" type="text" name="edit_title" id="edit_title" name="edit_title" value="{{$category->title ?? ''}}">
            </div>
        </div>

    </div>
    <div class="modal-footer justify-content-between">
        <button type="button" class="btn btn-danger btn-sm" data-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary btn-sm" onclick="updateCategory()">Update Category</button>
    </div>
</form>