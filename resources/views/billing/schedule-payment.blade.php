<style>
     .popup-box { max-width: 30%; }
</style>
{{ $queryPayment ?? ''}}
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
        @php
            $isEdit = isset($queryPayment) && $queryPayment->exists;
        @endphp
        <form method="POST"$ action="{{ $isEdit ? route('billing.payments.update', $queryPayment->id) : route('billing.payments.store') }}">
            @csrf
            @if($isEdit)
                @method('PUT')
            @endif
            <input type="hidden" name="query_id" value="{{ $queryPayment->id }}">
            <div class="form-group">
                <label>Amount *</label>
                <input type="number" name="amount" step="0.01" min="0.01" class="form-control" value="{{ old('amount', $isEdit ? $queryPayment->invoice->amount_minor / 100 : '') }}" required>
            </div>
            <div class="form-group">
                <label>Payment Date *</label>
                <input type="date" name="paid_on" class="form-control" value="{{ old('paid_on', $isEdit ? $queryPayment->paid_on?->format('Y-m-d') : date('Y-m-d')) }}" required>
            </div>
            <div class="form-group">
                <label>Payment Type *</label>
                <select name="method" class="form-control" required>
                    @foreach(['Cash', 'Bank', 'Cheque', 'NEFT', 'UPI', 'Razorpay', 'PayPal', 'IMPS'] as $method)
                        <option value="{{ $method }}"
                            @selected(old('method', $queryPayment->method ?? 'Cash') == $method)>
                            {{ $method }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label>Transaction ID</label>
                <input type="text" name="reference" class="form-control" value="{{ old('reference', $queryPayment->reference ?? '') }}">
            </div>
            <button type="submit" class="btn btn-primary">
                {{ $isEdit ? 'Update Payment' : 'Save Payment' }}
            </button>
        </form>
        <script>
            $(function() {
                $("#startDate").datepicker({
                    dateFormat: 'dd-mm-yy'
                });
                $("#endDate").datepicker({
                    dateFormat: 'dd-mm-yy',
                    minDate: 0,
                });
            });
        </script>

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
