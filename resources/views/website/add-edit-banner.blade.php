<div class="modal-content">
    <div class="modal-body" id="popcontent2">
        <form class="custom-validation" action="frmaction.html" target="actoinfrm" novalidate="novalidate" method="post" enctype="multipart/form-data">
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="validationCustom02">Banner Name
                            </label>
                            <input name="name" type="text" class="form-control reqfield" id="name"
                                value="" required="" aria-required="true">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="validationCustom02">Photo (1600 x 600)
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
                                <option value="1">Active</option>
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
            <input name="action" type="hidden" id="action" value="addwebsitebanner">
            <input name="editId" type="hidden" id="editId" value="">
        </form>
    </div>
</div>
