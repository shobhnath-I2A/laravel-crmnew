<div id="load_build_day_details">
    <div style="padding: 8px 20px; border-bottom: 1px solid #ecf0f2; font-size: 18px;">
        <strong>Package Terms</strong>
    </div>
    @forelse($packageTips as $tip)
        <div class="daydetailsbox">
            <table width="100%" border="0" cellpadding="0" cellspacing="0">
                <tbody>
                    <tr>
                        <td width="2%" colspan="2" valign="top" style="padding-right:20px;">
                            <img src="{{ asset('package_image/' . ($tip->image ?? '')) }}" style="width:80px;">
                        </td>
                        <td>
                            <h6 style="margin-top:0px;">
                                {{ $tip->title }}
                            </h6>
                            <div class="tip-description">
                                {!! $tip->description !!}
                            </div>
                            <button type="button" class="btn btn-secondary btn-sm waves-effect" style="float:right; font-size:12px;"onclick="openPopup('Edit Package Terms', '{{ route('package-tips.edit', ['id' => $tip->id ]) }}')"  >
                                Edit
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    @empty
        <div class="alert alert-info">
            No package terms found.
        </div>
    @endforelse
    <input id="loadp" type="hidden" value="{{ $itinerary->id }}">

</div>

{{--
<!-- EDIT PACKAGE TIP MODAL -->

<div class="modal fade bs-example-modal-center" id="editPackageTipModal" tabindex="-1" role="dialog">

    <div class="modal-dialog modal-lg" role="document">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title">Add Tips</h5>

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">

                    <span>&times;</span>

                </button>

            </div>

            <form id="packageTipForm">

                @csrf

                <input type="hidden" id="tip_id" name="id">

                <div class="modal-body">

                    <div class="form-group">

                        <label>Title<span class="text-danger">*</span></label>

                        <input type="text" class="form-control" name="title" id="tip_title" required>

                    </div>

                    <div class="form-group">

                        <label>Description<span class="text-danger">*</span></label>

                        <textarea class="form-control" name="description" id="tip_description" rows="12"></textarea>

                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button" class="btn btn-danger" onclick="deletePackageTip()">

                        Delete

                    </button>

                    <button type="button" class="btn btn-primary" onclick="savePackageTip()">

                        Save

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>


<script>
//     function editPackageTip(id) {

//         $.ajax({

//             url: "{{ url('/package-terms') }}/" + id + "/edit",

//             type: "GET",

//             success: function(response) {

//                 $('#tip_id').val(response.id);

//                 $('#tip_title').val(response.title);

//                 $('#tip_description').val(response.description);

//                 $('#editPackageTipModal').modal('show');

//                 if (typeof tinymce !== 'undefined') {

//                     if (tinymce.get('tip_description')) {
//                         tinymce.get('tip_description').remove();
//                     }

//                     tinymce.init({
//                         selector: '#tip_description',
//                         height: 250,
//                         menubar: true,
//                         plugins: 'lists link image table code',
//                         toolbar: 'undo redo | formatselect | bold italic | alignleft aligncenter alignright | bullist numlist | link image'
//                     });

//                 }

//             },

//             error: function() {
//                 alert('Unable to load package terms.');
//             }

//         });

//     }


//    function savePackageTip() {

//     let id = $('#tip_id').val();

//     if (typeof tinymce !== 'undefined' && tinymce.get('tip_description')) {
//         tinymce.get('tip_description').save();
//     }

//     $.ajax({

//         url: "{{ url('/package-terms') }}/" + id,

//         type: "PUT",

//         data: $('#packageTipForm').serialize(),

//         success: function(response) {

//             $('#editPackageTipModal').modal('hide');

//             location.reload();

//         },

//         error: function(xhr) {

//             console.log(xhr.responseText);

//             alert(xhr.responseJSON?.message || 'Unable to update package terms.');

//         }

//     });

// }


    function deletePackageTip() {

        let id = $('#tip_id').val();

        if (!confirm('Are you sure you want to delete this package term?')) {
            return;
        }

        $.ajax({

            url: "{{ url('/package-terms') }}/" + id,

            type: "POST",

            data: {
                _token: "{{ csrf_token() }}",
                _method: "DELETE"
            },

            success: function(response) {

                $('#editPackageTipModal').modal('hide');

                location.reload();

            },

            error: function() {

                alert('Unable to delete package terms.');

            }

        });

    }
</script> --}}
