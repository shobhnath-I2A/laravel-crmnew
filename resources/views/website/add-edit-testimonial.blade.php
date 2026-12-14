<form class="custom-validation" action="frmaction.html" target="actoinfrm" novalidate="novalidate" method="post" enctype="multipart/form-data">
    <div class="modal-body">
        <div class="row">
            <div class="col-md-12">
                <div class="form-group">
                    <label for="validationCustom02">Name </label>
                    <input name="name" type="text" class="form-control reqfield" id="name" value="test" required="" aria-required="true">
                </div>
            </div>
            <div class="col-md-12">
                <div class="form-group">
                    <label for="validationCustom02">Destination </label>
                    <input name="destinationName" type="text" class="form-control reqfield" id="destinationName" value="test" required="" aria-required="true">
                </div>
            </div>
            <div class="col-md-12">
                <div class="form-group">
                    <label for="validationCustom02">Testimonial </label>
                    <textarea name="description" rows="5" class="form-control reqfield" id="description" required="" aria-required="true">sdfsdfdsf</textarea>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label for="validationCustom02">Photo
                    </label>
                    <input name="image" type="file" id="changeprofilepic" class="form-control">
                    <input name="oldlogo" type="hidden" id="oldlogo" value="">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label for="validationCustom02">Status*
                    </label>
                    <select name="status" class="form-control" autocomplete="off">
                        <option value="1" selected="selected">Active</option>
                        <option value="0">Inactive</option>
                    </select>
                </div>
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <input name="Cancel" type="submit" value="Cancel" data-dismiss="modal" aria-label="Close"
            class="btn btn-secondary btn-lg waves-effect waves-light btn-primary-gray">
        <input name="Save" type="submit" value="Save" id="savingbutton" class="btn btn-primary"
            onclick="this.form.submit(); this.disabled=true; this.value='Saving...';">
    </div>
    <input name="action" type="hidden" id="action" value="addwebsitetestimonial">
    <input name="editId" type="hidden" id="editId" value="100004">
</form>
