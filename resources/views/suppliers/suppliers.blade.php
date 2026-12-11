@php
    $supplierDayItems = $supplierDayItems ?? collect();
    $destinationName = $query->destinationCity?->name
        ?? (is_numeric($query->destination) ? 'Not specified' : ($query->destination ?: 'Not specified'));
    $customerName = trim(($query->submitName ? $query->submitName . ' ' : '') . ($query->name ?? ''));
    $startDate = filled($query->startDate)
        ? \Illuminate\Support\Carbon::parse($query->startDate)
        : null;
    $endDate = filled($query->endDate)
        ? \Illuminate\Support\Carbon::parse($query->endDate)
        : null;
    $nights = $startDate && $endDate && $endDate->greaterThanOrEqualTo($startDate)
        ? $startDate->diffInDays($endDate)
        : 'Not specified';
    $serviceNames = [
        1 => 'Full package',
        2 => 'Hotel only',
        3 => 'Flight only',
        4 => 'Visa only',
        5 => 'Activities only',
        6 => 'Transport only',
        7 => 'Hotel + Flight',
        8 => 'Hotel + Transport',
    ];
    $enquiryFor = $serviceNames[$query->serviceId] ?? 'Not specified';
    $emailSubject = sprintf(
        'Travel Enquiry for %s from %s (Query Id- %s)',
        $destinationName,
        config('mail.from.name') ?: config('app.name'),
        $query->id
    );
    $hotelItems = $supplierDayItems->where('type', 'accommodation');
    $otherItems = $supplierDayItems->reject(fn ($item) => $item->type === 'accommodation');
@endphp

<div class="card-body">
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif
    <script>
        tinymce.init({
            selector: '#EmailDetails',
            themes: 'modern',
            plugins: 'advlist autolink lists link image charmap print preview anchor searchreplace visualblocks code fullscreen',
            toolbar: 'insertfile undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image'
        });
    </script>
    <div style="padding:10px;">
        <form action="{{ route('queries.supplier-communication.send', ['queryId' => $query->id]) }}"
            method="POST" id="supplierCommunicationForm">
            @csrf
            <div class="row">
                <div class="col-lg-8" style="padding-left:15px;">
                    <h4 class="mt-0 header-title">Supplier Communication</h4>
                    <div class="row" style="padding-left:5px;">
                        <div class="col-lg-12">
                            <label for="supplierSubject" style="margin-bottom:2px; font-size:12px;">Subject</label>
                            <input id="supplierSubject" name="subject" type="text" class="form-control"
                                style="width:100%; margin-bottom:20px;" value="{{ old('subject', $emailSubject) }}"
                                autocomplete="off" required maxlength="255">
                            <label for="supplierCc" style="margin-bottom:2px; font-size:12px;">CC Email</label>
                            <input id="supplierCc" name="ccmail" type="text" class="form-control"
                                value="{{ old('ccmail') }}" autocomplete="off"
                                style="width:100%; margin-bottom:20px;" placeholder="Separate multiple addresses with commas">
                            <textarea class="form-control editorclass" id="EmailDetails" name="EmailDetails"
                                rows="15" required>Dear Sir,<br>Kindly provide the best rates for below enquiry for {{ e($destinationName) }} at the earliest<br><br>
                            <table width="100%" border="1" cellpadding="5" cellspacing="0" bordercolor="#CCCCCC">
                                <tr>
                                    <td colspan="6" bgcolor="#F8F8F8"><strong>Enquiry Detail</strong></td>
                                </tr>
                                <tr>
                                    <td><strong>Customer Name</strong></td>
                                    <td>{{ e($customerName ?: 'Not specified') }}</td>
                                    <td><strong>Enquiry ID</strong></td>
                                    <td>{{ e((string) $query->id) }}</td>
                                    <td><strong>Enquiry For</strong></td>
                                    <td>{{ e($enquiryFor) }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Check-In</strong></td>
                                    <td>{{ e($startDate?->format('d-m-Y') ?? 'Not specified') }}</td>
                                    <td><strong>Check-Out</strong></td>
                                    <td>{{ e($endDate?->format('d-m-Y') ?? 'Not specified') }}</td>
                                    <td><strong>Nights</strong></td>
                                    <td>{{ e((string) $nights) }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Destination</strong></td>
                                    <td>{{ e($destinationName) }}</td>
                                    <td><strong>Total Pax</strong></td>
                                    <td colspan="3">{{ (int) ($query->adult ?? 0) }} Adult - {{ (int) ($query->child ?? 0) }} Child - {{ (int) ($query->infant ?? 0) }} Infant</td>
                                </tr>
                                <tr>
                                    <td><strong>Remarks</strong></td>
                                    <td colspan="5">{{ e($query->details ?: 'Not specified') }}</td>
                                </tr>
                            </table>
                            <div style="pointer-events:none;">
                                <div style="margin-top:20px; font-size:15px; padding:10px; margin-bottom:20px; font-weight:700; background-color:#F2F2F2;">Hotel</div>
                                @if ($hotelItems->isNotEmpty())
                                    <table width="100%" border="1" cellpadding="5" cellspacing="0" bordercolor="#CCCCCC" style="margin-bottom:10px;">
                                        <tr>
                                            <td width="50%" bgcolor="#F8F8F8"><strong>Name</strong></td>
                                            <td width="25%" bgcolor="#F8F8F8"><strong>Date</strong></td>
                                            <td width="25%" bgcolor="#F8F8F8"><strong>Type</strong></td>
                                        </tr>
                                        @foreach ($hotelItems as $item)
                                            <tr>
                                                <td>{{ e($item->display_name ?: $item->name ?: 'Hotel') }}</td>
                                                <td>{{ e($item->start_date?->format('d-m-Y') ?? 'Not specified') }}</td>
                                                <td>Hotel</td>
                                            </tr>
                                        @endforeach
                                    </table>
                                @else
                                    <p>No hotel details are linked to this enquiry.</p>
                                @endif

                                <div style="margin-top:20px; font-size:15px; padding:10px; margin-bottom:20px; font-weight:700; background-color:#F2F2F2;">Transfers / Activity</div>
                                @if ($otherItems->isNotEmpty())
                                    <table width="100%" border="1" cellpadding="5" cellspacing="0" bordercolor="#CCCCCC" style="margin-bottom:10px;">
                                        <tr>
                                            <td width="50%" bgcolor="#F8F8F8"><strong>Name</strong></td>
                                            <td width="25%" bgcolor="#F8F8F8"><strong>Date</strong></td>
                                            <td width="25%" bgcolor="#F8F8F8"><strong>Type</strong></td>
                                        </tr>
                                        @foreach ($otherItems as $item)
                                            @php
                                                $itemDate = $item->start_date?->format('d-m-Y');
                                                if (!$itemDate && $startDate && $item->day) {
                                                    $itemDate = $startDate->copy()->addDays((int) $item->day - 1)->format('d-m-Y');
                                                }
                                                $itemName = $item->display_name ?: $item->name ?: \Illuminate\Support\Str::headline($item->type);
                                            @endphp
                                            <tr>
                                                <td>{{ e($itemName) }}</td>
                                                <td>{{ e($itemDate ?? 'Not specified') }}</td>
                                                <td>{{ e(\Illuminate\Support\Str::headline($item->type)) }}</td>
                                            </tr>
                                        @endforeach
                                    </table>
                                @else
                                    <p>No transfers or activities are linked to this enquiry.</p>
                                @endif
                            </div>
                            <br><strong>Thanks &amp; Regards,</strong><br><strong>{{ e(config('mail.from.name') ?: config('app.name')) }}</strong></textarea>
                        </div>
                        <div class="form-group" style="overflow:hidden; padding-right:10px; margin-right:0; margin-top:10px; width:100%;">
                            @if (auth()->user()?->canAdd('Supplier'))
                                <button type="submit" id="savingbutton" class="btn btn-primary" style="float:right;">
                                    <i class="fa fa-paper-plane" aria-hidden="true"></i>&nbsp;Send Mail To Selected Suppliers
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="col-lg-4" style="padding-left:15px;">
                    <h4 class="mt-0 header-title" style="margin-bottom:0;">
                        <i class="fa fa-check-square-o" aria-hidden="true"></i> Select Supplier
                    </h4>
                    <div class="row" style="padding:5px; padding-top:15px;">
                        <div class="col-lg-12">
                            <div class="form-group mb-3">
                                <div class="suplistingouter" style="height:600px; overflow:auto;">
                                    @foreach ($suppliers as $supplier)
                                        @php
                                            $hasValidEmail = filter_var($supplier->email, FILTER_VALIDATE_EMAIL) !== false;
                                        @endphp
                                        <div class="card">
                                            <div class="card-body">
                                                <table width="100%" border="0" cellpadding="0" cellspacing="0">
                                                    <tbody>
                                                        <tr>
                                                            <td colspan="2" align="left" valign="top" style="padding-right:10px;">
                                                                <input type="checkbox" name="supplier_ids[]"
                                                                    value="{{ $supplier->id }}"
                                                                    {{ in_array($supplier->id, old('supplier_ids', [])) ? 'checked' : '' }}
                                                                    {{ $hasValidEmail ? '' : 'disabled' }}
                                                                    aria-label="Select {{ $supplier->company_name ?: $supplier->email }}">
                                                            </td>
                                                            <td width="99%" align="left" valign="top">
                                                                <div style="margin-bottom:2px; font-weight:800;">
                                                                    {{ $supplier->company_name }}
                                                                </div>
                                                                {{ trim(($supplier->submit_name ? $supplier->submit_name . ' ' : '') . ($supplier->first_name ?? '') . ' ' . ($supplier->last_name ?? '')) }}
                                                                <i class="fa fa-circle" aria-hidden="true" style="color:#b2bad066; margin:0 10px; font-size:8px;"></i>
                                                                {{ $supplier->email ?: 'No email address' }}
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    @endforeach
                                    @if ($suppliers->isEmpty())
                                        <p>No active suppliers are available.</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
