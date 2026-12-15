<style>
    .popup-box {
        max-width: 40%;
    }
</style>

<form class="custom-validation ajax-form" method="POST"
    action="{{ isset($expense) ? route('company-expense.update', $expense->id) : route('company-expense.store') }}">
    @csrf
    @if (isset($expense))
        @method('PUT')
    @endif

    <div class="modal-body">
        <div class="row">

            <div class="col-md-12">
                <div class="form-group">
                    <label for="paymentType">Payment Type <span class="redmtext">*</span></label>
                    <select name="paymentType" id="paymentType" class="form-control" required>
                        <option value="">Select payment type</option>
                        @foreach ($expenseTypes as $typeId => $typeName)
                            <option value="{{ $typeId }}"
                                @selected((string) old('paymentType', $expense->payment_type ?? '') === (string) $typeId)>
                                {{ $typeName }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="col-md-12">
                <div class="form-group">
                    <label for="amount">Amount <span class="redmtext">*</span></label>
                    <input name="amount" type="number" step="0.01" min="0.01"
                        class="form-control" id="amount"
                        value="{{ old('amount', $expense->amount ?? '') }}" required>
                </div>
            </div>

            <div class="col-md-12">
                <div class="form-group">
                    <label for="payment_date">Date <span class="redmtext">*</span></label>
                    <input type="date" class="form-control" name="payment_date"
                        id="payment_date"
                        value="{{ old('payment_date', isset($expense) ? $expense->payment_date->format('Y-m-d') : now()->toDateString()) }}"
                        required>
                </div>
            </div>

            <div class="col-md-12">
                <div class="form-group">
                    <label for="status">Status <span class="redmtext">*</span></label>
                    <select name="status" id="paymentStatus" class="form-control" required>
                        <option value="1" @selected(old('status', $expense->status ?? 2) == 1)>Paid</option>
                        <option value="2" @selected(old('status', $expense->status ?? 2) == 2)>Pending</option>
                    </select>
                </div>
            </div>

            <div class="col-md-12">
                <div class="form-group">
                    <label for="remark">Remark</label>
                    <textarea name="remark" id="remark" rows="2"
                        class="form-control">{{ old('remark', $expense->remark ?? '') }}</textarea>
                </div>
            </div>

        </div>
    </div>

    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary">
            {{ isset($expense) ? 'Update' : 'Save' }}
        </button>
    </div>
</form>
