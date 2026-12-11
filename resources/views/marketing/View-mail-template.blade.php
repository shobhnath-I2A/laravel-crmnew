<div class="modal-content">
    <div class="modal-body" id="popcontent">
        <script src="tinymce/tinymce.min.js"></script>
        <script type="text/javascript">
            tinymce.init({
                selector: ".editorclass",
                themes: "modern",
                plugins: [
                    "advlist autolink lists link image charmap print preview anchor",
                    "searchreplace visualblocks code fullscreen"
                ],
                toolbar: "insertfile undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image"
            });
        </script>
        <div style="padding:10px 0px; border-bottom:1px solid #ddd; font-size:16px;"><strong>Name:</strong> test</div>
        <div style="padding:10px 0px; border-bottom:1px solid #ddd; font-size:16px; margin-bottom:30px;"><strong>Email Subject: </strong>test</div>

        <p>updated</p>
        <script>
            $(document).ready(function() {
                $('.custom-validation').validate({
                    submitHandler: function(form) {
                        // Form submission logic here, e.g., AJAX call
                        $('.custom-validation #savingbutton').prop('disabled', true).val('Saving...');
                        form.submit();
                    }
                });
            });
        </script>
    </div>
</div>
