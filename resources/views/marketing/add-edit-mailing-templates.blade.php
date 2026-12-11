<div class="page-content">
    <div class=" ">
        <div class="col-md-12 col-xl-12">
            <div class="card" style="min-height:500px;">
                <div class="card-body">
                    <div class=" ">
                        <form action="frmaction.html" method="post" enctype="multipart/form-data" name="addeditfrm" target="actoinfrm" id="addeditfrm">
                            <div class=" ">
                                <div class="col-lg-12">
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <h4 class="card-title" style=" margin-top:0px; overflow:hidden;">Edit Email Template<div class="float-right">
                                                    <a href="display.html?ga=mailing-templates">
                                                        <button type="button" class="btn btn-primary btn-lg waves-effect waves-light" style="margin-bottom:10px;">Back</button>
                                                    </a>
                                                </div>
                                            </h4>
                                            <div class="row" style="padding: 5px; margin: 5px; border: 1px solid #ddd; padding-top: 12px; border-radius: 4px;">
                                                <div class="col-lg-6">
                                                    <div class="form-group">
                                                        <label for="validationCustom02">Template Name</label>
                                                        <input type="text" class="form-control redborder" id="name" name="name" value="test">
                                                    </div>
                                                </div>
                                                <div class="col-lg-6">
                                                    <div class="form-group">
                                                        <label for="validationCustom02">Email Subject</label>
                                                        <input type="text" class="form-control redborder" id="subject" name="subject" value="test">
                                                    </div>
                                                </div>
                                                <div class="col-lg-12">
                                                    <div class="form-group">
                                                        <label for="validationCustom02">Email Body</label>
                                                        <textarea name="details" class="editorclass" id="details" style="height: 350px; visibility: hidden; display: none;">&lt;p&gt;updated&lt;/p&gt;
                                                        </textarea>
                                                        <script type="text/javascript">
                                                            var editor = CKEDITOR.replace('details');
                                                            CKFinder.setupCKEditor(editor, 'ckeditor/ckfinder/');
                                                        </script>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group mb-0" style="padding: 20px 20px; border-top: 1px solid #e6e6e6; overflow:hidden; margin-top:20px;">
                                                <button type="submit" id="savingbutton" class="btn btn-secondary" onclick="this.form.submit(); this.disabled=true; this.value='Saving...';" style="float:right;">
                                                    Save Template
                                                </button>
                                                <input autocomplete="false" name="action" type="hidden" id="action" value="addemailtemplate">
                                                <input autocomplete="false" name="editid" type="hidden" id="editid" value="100001">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
