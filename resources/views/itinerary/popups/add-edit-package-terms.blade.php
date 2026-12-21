<style>
   .popup-box { max-width: 35%; }
</style>
<div class="modal-body" id="popcontent">
    <form class="custom-validation" action="{{ route('package-tips.update', $tip->id ) }}" method="POST" target="actoinfrm" novalidate="novalidate" enctype="multipart/form-data">
        @csrf
        @method('put')
        <div class=" ">
            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        <label for="validationCustom02">Title ddd<span class="redmtext">*</span> </label>
                        <input type="text" class="form-control" required name="title" value="{{ old('title', $tip->title) }}">
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="form-group">
                        <label for="validationCustom02">Description<span class="redmtext">*</span> </label>
                        <textarea name="description" id="description" rows="6" class="form-control" required>{{ old('description', $tip->description) }}</textarea>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-footer" style="padding-right:0px;">
            <input name="Save" type="submit" value="Save" id="savingbutton" class="btn btn-primary" onclick="this.form.submit(); this.disabled=true; this.value='Saving...';"
                style="margin-right: 0px;">
            <button type="button" class="btn btn-danger waves-effect waves-light" style="position: absolute; left: 10px;" onclick=" dlt('136587','109190');">
                <i class="fa fa-trash-o" aria-hidden="true"></i> Delete</button>
        </div>
    </form>
    <script src="tinymce/tinymce.min.js"></script>
    <script type="text/javascript">
        tinymce.init({
            selector: "#description",
            themes: "modern",
            plugins: [
                "advlist autolink lists link image charmap print preview anchor",
                "searchreplace visualblocks code fullscreen"
            ],
            toolbar: "insertfile undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image"
        });
    </script>
</div>
