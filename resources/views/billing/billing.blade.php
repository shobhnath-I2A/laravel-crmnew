<div class="card-body">
    <div style="padding:10px;">
        <style>
            .statusbox {
                margin-right: 5px;
                padding: 10px;
                text-align: center;
                background-color: #000000;
                font-size: 13px;
                color: #fff;
                border-radius: 4px;
                text-transform: uppercase;
            }
            .conf {
                width: 100px;
                border: 1px solid #ddd;
                border-radius: 3px;
                padding: 5px;
                text-align: center;
            }
        </style>
          @php
            $invoice = $query->invoice ?? null;
            $payments = $invoice?->payments ?? collect();
            $totalMinor = $invoice?->amount_minor ?? (int) round((float) ($billingPrice ?? 0) * 100);
            $receivedMinor = $payments->whereNull('voided_at')->sum('amount_minor');
            $pendingMinor = max($totalMinor - $receivedMinor, 0);
            $currency = $invoice->currency ?? ($billingCurrency ?? 'INR');
            $paymentSchedules = collect($paymentSchedules ?? []);
            $scheduledMinor = $paymentSchedules->where('status', 'pending')->sum('amount_minor');
            $notScheduledMinor = max($pendingMinor - $scheduledMinor, 0);
            $currencyLabel = fn ($code) => $code === 'INR' ? '₹' : $code;
            $supplierSummary = collect($supplierTotals ?? [])
                ->map(fn ($totals, $code) => $currencyLabel($code) . ' ' . number_format($totals['amount'] / 100, 2))
                ->implode(' / ');
            $supplierReceivedSummary = collect($supplierTotals ?? [])
                ->map(fn ($totals, $code) => $currencyLabel($code) . ' ' . number_format($totals['paid'] / 100, 2))
                ->implode(' / ');
            $supplierPendingSummary = collect($supplierTotals ?? [])
                ->map(fn ($totals, $code) => $currencyLabel($code) . ' ' . number_format(max($totals['amount'] - $totals['paid'], 0) / 100, 2))
                ->implode(' / ');
            $scheduledPaymentIds = $paymentSchedules->pluck('query_payment_id')->filter()->all();
            $displayPayments = $payments->reject(fn ($payment) => in_array($payment->id, $scheduledPaymentIds, true));
            $supplierAmountInInvoiceCurrency = ($supplierTotals[$currency]['amount'] ?? 0);
            $grossProfitMinor = $totalMinor - $supplierAmountInInvoiceCurrency;
        @endphp
        <div class=" ">
            <div class=" ">
                <div style="margin-bottom:10px;">
                    <table width="100%" border="0" cellpadding="0" cellspacing="0">
                        <tbody>
                            <tr>
                                <td width="14%" align="left" valign="top">
                                    <div class="statusbox" style="background-color:#655be6;">
                                        <div style="margin-bottom: 0px; font-size: 30px; line-height: 38px;">
                                            {{ $currencyLabel($currency) }} {{ number_format($totalMinor / 100, 2) }}
                                        </div>
                                        Total&nbsp;Amount
                                    </div>
                                </td>
                                <td width="14%" align="left" valign="top">
                                    <div class="statusbox" style="background-color:#0cb5b5;">
                                        <div style="margin-bottom: 0px; font-size: 30px; line-height: 38px;"> {{ $currencyLabel($currency) }} {{ number_format($receivedMinor / 100, 2) }}</div>
                                        Received
                                    </div>
                                </td>
                                <td width="14%" align="left" valign="top">
                                    <div class="statusbox" style="background-color:#e45555;">
                                        <div style="margin-bottom: 0px; font-size: 30px; line-height: 38px;">{{ $currencyLabel($currency) }} {{ number_format($pendingMinor / 100, 2) }}</div>
                                        Pending
                                    </div>
                                </td>
                                <td width="16%" align="left" valign="top">
                                    <div class="statusbox"
                                        style="background-color: #ffffff; color: #000000; font-weight: 600;">
                                        <div style="margin-bottom: 0px; font-size: 30px; line-height: 38px;">0
                                        </div>Gross Profit
                                    </div>
                                </td>
                                <td width="14%" align="left" valign="top">
                                    <div class="statusbox" style="background-color:#e69f5b;">
                                        <div style="margin-bottom: 0px; font-size: 30px; line-height: 38px;">
                                            ₹ 0
                                        </div>
                                        Supplier&nbsp;Amount
                                    </div>
                                </td>
                                <td width="14%" align="left" valign="top">
                                    <div class="statusbox" style="background-color:#71b183;">
                                        <div style="margin-bottom: 0px; font-size: 30px; line-height: 38px;">{{ $currencyLabel($currency) }} {{ number_format($receivedMinor / 100, 2) }}</div>
                                        Supplier&nbsp;Received
                                    </div>
                                </td>
                                <td width="14%" align="left" valign="top">
                                    <div class="statusbox" style="background-color:#ae8393;">
                                        <div style="margin-bottom: 0px; font-size: 30px; line-height: 38px;">{{ $currencyLabel($currency) }} {{ number_format($pendingMinor / 100, 2) }}</div>
                                        Supplier&nbsp;Pending
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="col-lg-12" style=" padding: 0px; ">
                    <h4 class="mt-0 header-title" style="border-bottom:0px; position:relative;">Payments (4)
                     <a onclick="openPopup('Send Payment Details', '{{ route('payment-link.send', ['id' => $query->id]) }}')" style="position: absolute; font-size: 12px; font-weight: 600; right: 5px; top:2px; background-color: #005ee2; color: #fff; padding: 2px 10px; border-radius: 3px; cursor: pointer;">Send Payment Plan To Mail</a>
                    </h4>
                    <div class="card">
                        <div class="card-body" style="padding:10px !important;">
                            <table width="100%" border="1" cellpadding="5" cellspacing="0" bordercolor="#CCCCCC" style=" font-size:12px;">
                                <thead>
                                    <tr>
                                        <th>Payment&nbsp;ID</th>
                                        <th>Trans.&nbsp;ID</th>
                                        <th>Type</th>
                                        <th>Amount</th>
                                        <th>Payment&nbsp;Date</th>
                                        <th>Status</th>
                                        <th align="center">&nbsp;</th>
                                        <th align="center" style="display:none;">&nbsp;</th>
                                        <th align="center">Convenience Fee</th>
                                        <th>Receipt</th>
                                        <th><div align="right">Action</div></th>
                                    </tr>
                                </thead>
                                <tbody>

                                    {{-- Actual payments --}}
                                    @foreach($displayPayments as $payment)
                                    <tr style="{{ $payment->voided_at ? '' : 'background-color:#e4fff9;' }}">
                                        <td align="left" valign="top">PAY-{{ $payment->id }}</td>
                                        <td align="left" valign="top" style="text-transform:uppercase;">{{ $payment->reference }}</td>
                                        <td align="left" valign="top">{{ $payment->method }}</td>
                                        <td align="left" valign="top">{{ $currencyLabel($currency) }} {{ number_format($payment->amount_minor / 100, 2) }}</td>
                                        <td align="left" valign="top">{{ $payment->paid_on->format('d/m/Y') }}</td>
                                        <td align="left" valign="top">
                                            @if($payment->voided_at)
                                                <span class="badge badge-danger" title="{{ $payment->void_reason }}">Voided</span>
                                            @else
                                                <span class="badge badge-success">Paid</span>
                                            @endif
                                        </td>
                                        <td align="center" valign="top">
                                        </td>
                                        <td align="center" valign="top" style="display:none;">
                                        </td>
                                        <td align="center" valign="top">-</td>
                                        <td align="left" valign="top">
                                            @if($payment->receipt_path)
                                                <a href="{{ route('query-workflow.payment.receipt', ['query_id' => $query->id, 'payment_id' => $payment->id]) }}">Download</a>
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td align="left" valign="top">
                                            @if(!in_array($payment->id, $scheduledPaymentIds, true) && auth()->user()?->canEdit('Query'))
                                                <button type="button" class="btn btn-danger btn-sm waves-effect waves-light"
                                                    data-toggle="modal" data-target="#deletePaymentModal"
                                                    data-action="{{ route('query-workflow.payment.delete', ['query_id' => $query->id, 'payment_id' => $payment->id]) }}"
                                                    data-payment-id="PAY-{{ $payment->id }}"
                                                    style="margin-bottom:0px; float:right; margin-right:3px;">Delete</button>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                    @foreach($paymentSchedules as $schedule)
                                        @php
                                            $isPaidSchedule = $schedule->status === 'paid';
                                            $isOverdueSchedule = !$isPaidSchedule && $schedule->due_on->isPast() && !$schedule->due_on->isToday();
                                        @endphp
                                        <tr title="{{ $schedule->remarks ?? '' }}">
                                            <td align="left" valign="top">{{ $isPaidSchedule ? 'PAY-'.$schedule->payment?->id : '-' }}</td>
                                            <td align="left" valign="top">{{ $schedule->payment?->reference ?? '-' }}</td>
                                            <td align="left" valign="top">{{ $schedule->payment?->method ?? '-' }}</td>
                                            <td align="left" valign="top">{{ $currencyLabel($currency) }} {{ number_format($schedule->amount_minor / 100, 2) }}</td>
                                            <td align="left" valign="top">{{ $isPaidSchedule ? $schedule->payment?->paid_on?->format('d/m/Y') : $schedule->due_on->format('d/m/Y') }}</td>
                                            <td align="left" valign="top">
                                                @if($isPaidSchedule)
                                                    <span class="badge badge-success">Paid</span>
                                                @elseif($isOverdueSchedule)
                                                    <span class="badge badge-danger">Overdue</span>
                                                @else
                                                    <span class="badge badge-secondary">Scheduled</span>
                                                @endif
                                            </td>
                                            <td align="center" valign="top">
                                                @if(!$isPaidSchedule && auth()->user()?->canEdit('Query'))
                                                    @if($schedule->razorpay_order_id)
                                                        <span class="badge badge-info">Link Sent</span>
                                                    @elseif(in_array($schedule->id, $paymentGatewayScheduleIds ?? [], true))
                                                        <form method="POST" action="{{ route('query-workflow.payment-schedule.link', ['query_id' => $query->id, 'schedule_id' => $schedule->id]) }}">
                                                            @csrf
                                                            <button type="submit" class="btn btn-info btn-sm waves-effect waves-light" style="width:100%;">Send Link</button>
                                                        </form>
                                                    @else
                                                        <span title="Configure Razorpay API credentials to send a payment link">Gateway unavailable</span>
                                                    @endif
                                                @endif
                                            </td>
                                            <td align="center" valign="top" style="display:none;"></td>
                                            <td align="center" valign="top">{{ $currencyLabel($currency) }} {{ number_format($schedule->convenience_fee_minor / 100, 2) }}</td>
                                            <td align="left" valign="top">
                                                @if($schedule->payment?->receipt_path)
                                                    <a href="{{ route('query-workflow.payment.receipt', ['query_id' => $query->id, 'payment_id' => $schedule->payment->id]) }}">Download</a>
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td align="left" valign="top">
                                                @if(!$isPaidSchedule && auth()->user()?->canEdit('Query'))
                                                    @if(!$schedule->razorpay_order_id)
                                                        <div class="d-flex justify-content-end" style="gap:3px; flex-wrap:wrap;">
                                                            <button type="button" class="btn btn-primary btn-sm"
                                                                data-toggle="modal" data-target="#editPaymentScheduleModal"
                                                                data-action="{{ route('query-workflow.payment-schedule.update', ['query_id' => $query->id, 'schedule_id' => $schedule->id]) }}"
                                                                data-amount="{{ number_format($schedule->amount_minor / 100, 2, '.', '') }}"
                                                                data-due-on="{{ $schedule->due_on->format('Y-m-d') }}"
                                                                data-fee="{{ number_format($schedule->convenience_fee_minor / 100, 2, '.', '') }}"
                                                                data-remarks="{{ $schedule->remarks }}">Edit</button>
                                                            <button type="button" class="btn btn-success btn-sm"
                                                                data-toggle="modal" data-target="#recordScheduledPaymentModal"
                                                                data-action="{{ route('query-workflow.payment-schedule.pay', ['query_id' => $query->id, 'schedule_id' => $schedule->id]) }}"
                                                                data-amount="{{ number_format($schedule->amount_minor / 100, 2, '.', '') }}"
                                                                data-request-key="{{ (string) \Illuminate\Support\Str::uuid() }}">Make Payment</button>
                                                            <form method="POST" action="{{ route('query-workflow.payment-schedule.delete', ['query_id' => $query->id, 'schedule_id' => $schedule->id]) }}"
                                                                onsubmit="return confirm('Delete this scheduled payment?');">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                                            </form>
                                                        </div>
                                                    @else
                                                        <span class="text-muted">Complete using the payment link</span>
                                                    @endif
                                                @else
                                                    -
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                    @if($displayPayments->isEmpty() && $paymentSchedules->isEmpty())
                                        <tr>
                                            <td colspan="11" class="text-center">No payments received or scheduled yet.</td>
                                        </tr>
                                    @endif
                                    {{-- <tr style="  background-color: #e4fff9;">
                                        <td align="left" valign="top">100595</td>
                                        <td align="left" valign="top" style="text-transform:uppercase;">-</td>
                                        <td align="left" valign="top"></td>
                                        <td align="left" valign="top">₹ 22.1</td>
                                        <td align="left" valign="top">20/05/2026 - 12:00 AM </td>
                                        <td align="left" valign="top"><span class="badge badge-success">Paid</span> </td>
                                        <td align="center" valign="top">

                                        </td>
                                        <td align="center" valign="top" style="display:none;">
                                            <button type="button" class="btn btn-info btn-sm waves-effect waves-light" onclick="openPopup('Send Payment Details', '{{ route('payment-link.send', ['id' => $query->id]) }}')" style="margin-bottom:0px; float:right;">Send Payment Details</button>
                                            <br>
                                        </td>
                                        <td align="center" valign="top"></td>
                                        <td align="left" valign="top"></td>
                                        <td align="left" valign="top">
                                            <div style=" width: 100px; float:right;">&nbsp;
                                               <button type="button" class="btn btn-danger btn-sm waves-effect waves-light" onclick="deletebill('100595');" style="margin-bottom:0px; float:right; margin-right: 3px;">Delete</button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr style=" ">
                                        <td align="left" valign="top">-</td>
                                        <td align="left" valign="top" style="text-transform:uppercase;">-</td>
                                        <td align="left" valign="top"></td>
                                        <td align="left" valign="top">₹ 100</td>
                                        <td align="left" valign="top">20/05/2026 </td>
                                        <td align="left" valign="top"> <span class="badge badge-danger">Overdue</span> </td>
                                        <td align="center" valign="top">
                                           <button type="button" class="btn btn-info btn-sm waves-effect waves-light" onclick="loadpop('Send Payment Link',this,'400px')" data-toggle="modal" data-target=".bs-example-modal-center" popaction="action=sendpaymentlink&amp;pid=109153&amp;qid=127841&amp;id=100596&amp;amt=100&amp;sendlink=1" style="margin-bottom:0px; float:right; width: 100%;">Send Link</button>
                                            <br>
                                        </td>
                                        <td align="center" valign="top" style="display:none;">
                                            <button type="button" class="btn btn-info btn-sm waves-effect waves-light" onclick="loadpop('Send Without Link',this,'400px')" data-toggle="modal" data-target=".bs-example-modal-center" popaction="action=sendpaymentWithoutLink&amp;pid=109153&amp;qid=127841&amp;id=100596&amp;amt=100" style="margin-bottom:0px; float:right;">Send Payment Details</button>
                                            <br>
                                        </td>
                                        <td align="center" valign="top">
                                            <input type="number" min="0" name="conFee" id="conFee100596" class="conf" placeholder="Convenience Fee" value="0" onkeyup="confeefun('100596');">
                                        </td>
                                        <td align="left" valign="top"></td>
                                        <td align="left" valign="top">
                                            <div style=" width: 100px; float:right;">
                                                <div align="right">
                                                    <button type="button" class="btn btn-info btn-sm waves-effect waves-light" onclick="openPopup('Send Payment Details', '{{ route('schedule-payment.edit', ['id' => $query->id]) }}')" style="margin-bottom:0px; float:right;">Edit</button>
                                                </div>&nbsp;<button type="button" class="btn btn-danger btn-sm waves-effect waves-light" onclick="deletebill('100596');" style="margin-bottom:0px; float:right; margin-right: 3px;">Delete</button> </div>
                                        </td>
                                    </tr>
                                    <tr style="  background-color: #e4fff9;">
                                        <td align="left" valign="top">100594</td>
                                        <td align="left" valign="top" style="text-transform:uppercase;">-</td>
                                        <td align="left" valign="top"></td>
                                        <td align="left" valign="top">₹ 20</td>
                                        <td align="left" valign="top">20/05/2026 - 02:38 PM </td>
                                        <td align="left" valign="top"><span class="badge badge-success">Paid</span> </td>
                                        <td align="center" valign="top">
                                        </td>
                                        <td align="center" valign="top" style="display:none;">
                                            <button type="button" class="btn btn-info btn-sm waves-effect waves-light" onclick="openPopup('Send Payment Details', '{{ route('schedule-payment.edit', ['id' => $query->id]) }}')" style="margin-bottom:0px; float:right;">Send Payment Details</button>
                                            <br>
                                        </td>
                                        <td align="center" valign="top"></td>
                                        <td align="left" valign="top">
                                           <a href="http://localhost:8081/project/I2ACrm/staging/package_image/17792681115337117971778058511.png"target="_blank">Download</a>
                                        </td>
                                        <td align="left" valign="top">
                                            <div style=" width: 100px; float:right;">&nbsp;
                                                <button type="button" class="btn btn-danger btn-sm waves-effect waves-light" onclick="deletebill('100594');" style="margin-bottom:0px; float:right; margin-right: 3px;">Delete</button>
                                            </div>
                                        </td>
                                    </tr> --}}
                                    <tr style=" ">
                                        <td colspan="3" align="right" valign="top"><strong>Not Scheduled Amount: </strong></td>
                                        <td align="left" valign="top"><strong>{{ $currencyLabel($currency) }} {{ number_format($notScheduledMinor / 100, 2) }}</strong></td>
                                        <td colspan="7" align="right" valign="top">
                                           <button type="button" class="btn btn-pink btn-sm waves-effect waves-light"
                                                data-toggle="modal" data-target="#createPaymentPlanModal"
                                                {{ !$invoice || $notScheduledMinor <= 0 || !auth()->user()?->canEdit('Query') ? 'disabled' : '' }}
                                                style="margin-bottom:0px; float:right;">Schedule Payment</button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div style="overflow: hidden; width: 100%; margin-top: 10px; display:none;">
                        <table border="0" cellspacing="0" cellpadding="5">
                            <tbody>
                                <tr>
                                    <td>

                                    </td>
                                    <td>&nbsp;&nbsp;
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div>
                    <h4 class="mt-0 header-title" style="border-bottom:0px; overflow:hidden;">&nbsp;</h4>
                    @if($invoice)
                        <div class="card-body" style="padding:10px !important;">
                            <table width="100%" border="0" cellpadding="0" cellspacing="0">
                                <tbody>
                                    <tr>
                                        <td width="5%" align="center"><i class="fa fa-file-text" aria-hidden="true" style="font-size:40px; color:#0066CC;"></i></td>
                                        <td colspan="2" align="left" style="padding-left:10px;">
                                            <div style="color:#666666; margin-bottom:0px;">Invoice - {{ $invoice->created_at->format('d M Y') }}</div>
                                            <div style="color:#000; font-size:20px;">{{ $invoice->invoice_id ?? 'INV-'.$invoice->id }}</div>
                                        </td>
                                        <td align="right">
                                            <button onclick="openPopup('View Invoice', '{{ route('invoice.show', ['id' => $query->id]) }}')" type="button" class="btn btn-primary waves-effect waves-light">View Invoice</button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    @elseif(is_numeric($billingPrice ?? null) && (float) $billingPrice > 0)
                        <form method="POST" action="{{ route('query-workflow.invoice', ['query_id' => $query->id]) }}" style="text-align:center; padding:10px;">
                            @csrf
                            <div style="margin-bottom:10px;">No Invoice Found</div>
                            <input type="hidden" name="amount" value="{{ number_format((float) $billingPrice, 2, '.', '') }}">
                            <input type="hidden" name="currency" value="{{ $billingCurrency ?? 'INR' }}">
                            <input type="hidden" name="description" value="Invoice for query #{{ $query->id }}">
                            <button type="submit" class="btn btn-primary waves-effect waves-light">Generate Invoice</button>
                        </form>
                    @else
                        <div style="text-align:center; padding:10px;">
                            <div style="margin-bottom:10px;">No Invoice Found</div>
                            <div>Accept a proposal with a valid price before generating an invoice.</div>
                        </div>
                    @endif
                </div>
            </div>
            <div class="modal fade" id="createPaymentPlanModal" tabindex="-1" role="dialog" aria-labelledby="createPaymentPlanModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <form id="paymentPlanForm" method="POST" enctype="multipart/form-data"
                            action="{{ route('query-workflow.payment-schedule.create', ['query_id' => $query->id]) }}"
                            data-payment-url="{{ route('query-workflow.payment', ['query_id' => $query->id]) }}"
                            data-schedule-url="{{ route('query-workflow.payment-schedule.create', ['query_id' => $query->id]) }}">
                            @csrf
                            <input type="hidden" name="convenience_fee" value="0.00">
                            <input type="hidden" name="request_key" value="{{ old('request_key', (string) \Illuminate\Support\Str::uuid()) }}">
                            <input type="hidden" id="paymentPaidOn" name="paid_on" value="{{ old('paid_on', now()->toDateString()) }}">
                            <div class="modal-header">
                                <h5 class="modal-title" id="createPaymentPlanModalLabel">Create Payment Plan</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="form-group">
                                    <label for="scheduleAmount">Amount*</label>
                                    <input id="scheduleAmount" type="number" name="amount" class="form-control"
                                        min="0.01" max="{{ number_format($notScheduledMinor / 100, 2, '.', '') }}" step="0.01"
                                        value="{{ old('amount', number_format($notScheduledMinor / 100, 2, '.', '')) }}" required>
                                    @if(isset($errors))
                                        @error('amount')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    @endif
                                </div>
                                <div class="form-group">
                                    <label for="paymentPlanDate">Date*</label>
                                    <input id="paymentPlanDate" type="date" class="form-control"
                                        value="{{ old('due_on', old('paid_on', now()->toDateString())) }}" required>
                                    <input type="hidden" id="paymentDueOn" name="due_on" value="{{ old('due_on', now()->toDateString()) }}">
                                    @if(isset($errors))
                                        @error('due_on')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                        @error('paid_on')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    @endif
                                </div>
                                <div class="form-group">
                                    <label for="paymentPlanStatus">Status*</label>
                                    <select id="paymentPlanStatus" name="status" class="form-control" required>
                                        <option value="paid" {{ old('status') === 'paid' ? 'selected' : '' }}>Paid</option>
                                        <option value="pending" {{ old('status', 'pending') === 'pending' ? 'selected' : '' }}>Scheduled</option>
                                    </select>
                                    @if(isset($errors))
                                        @error('status')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    @endif
                                </div>
                                <div id="paidPaymentFields" class="d-none">
                                    <div class="form-group">
                                        <label for="paymentMethod">Payment Type*</label>
                                        <select id="paymentMethod" name="method" class="form-control" disabled>
                                            @foreach(['Cash', 'Cheque', 'NEFT', 'Mobile Payment', 'Payzapp', 'Razorpay', 'Paypal', 'Payu', 'UPI', 'IMPS', 'Bank', 'Card', 'Other'] as $method)
                                                <option value="{{ $method }}" {{ old('method', 'Cash') === $method ? 'selected' : '' }}>{{ $method }}</option>
                                            @endforeach
                                        </select>
                                        @if(isset($errors))
                                            @error('method')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        @endif
                                    </div>
                                    <div id="paymentReferenceField" class="form-group">
                                        <label for="paymentReference">Transaction ID*</label>
                                        <input id="paymentReference" name="reference" type="text" class="form-control"
                                            value="{{ old('reference') }}" maxlength="150" disabled>
                                        @if(isset($errors))
                                            @error('reference')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        @endif
                                    </div>
                                    <div id="paymentReceiptField" class="form-group">
                                        <label for="paymentReceipt">Receipt</label>
                                        <input id="paymentReceipt" type="file" name="receipt" class="form-control"
                                            accept=".pdf,.jpg,.jpeg,.png" disabled>
                                        @if(isset($errors))
                                            @error('receipt')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        @endif
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="paymentPlanRemarks">Remark</label>
                                    <textarea id="paymentPlanRemarks" name="remarks" rows="2" class="form-control" maxlength="5000">{{ old('remarks') }}</textarea>
                                    @if(isset($errors))
                                        @error('remarks')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    @endif
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                <button id="paymentPlanSubmit" type="submit" class="btn btn-primary">Save</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="editPaymentScheduleModal" tabindex="-1" role="dialog" aria-labelledby="editPaymentScheduleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <form id="editPaymentScheduleForm" method="POST" action="">
                            @csrf
                            @method('PUT')
                            <div class="modal-header">
                                <h5 class="modal-title" id="editPaymentScheduleModalLabel">Edit Scheduled Payment</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="form-group">
                                    <label for="editScheduleAmount">Amount*</label>
                                    <input id="editScheduleAmount" type="number" name="amount" class="form-control" min="0.01" step="0.01" required>
                                    @if(isset($errors))
                                        @error('amount')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    @endif
                                </div>
                                <div class="form-group">
                                    <label for="editScheduleDueOn">Date*</label>
                                    <input id="editScheduleDueOn" type="date" name="due_on" class="form-control" required>
                                    @if(isset($errors))
                                        @error('due_on')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    @endif
                                </div>
                                <div class="form-group">
                                    <label for="editScheduleFee">Convenience Fee</label>
                                    <input id="editScheduleFee" type="number" name="convenience_fee" class="form-control" min="0" step="0.01" required>
                                    @if(isset($errors))
                                        @error('convenience_fee')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    @endif
                                </div>
                                <div class="form-group">
                                    <label for="editScheduleRemarks">Remark</label>
                                    <textarea id="editScheduleRemarks" name="remarks" rows="2" class="form-control" maxlength="5000"></textarea>
                                    @if(isset($errors))
                                        @error('remarks')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    @endif
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-primary">Save Changes</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="recordScheduledPaymentModal" tabindex="-1" role="dialog" aria-labelledby="recordScheduledPaymentModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <form id="recordScheduledPaymentForm" method="POST" enctype="multipart/form-data" action="">
                            @csrf
                            <input id="scheduledPaymentRequestKey" type="hidden" name="request_key" value="{{ (string) \Illuminate\Support\Str::uuid() }}">
                            <div class="modal-header">
                                <h5 class="modal-title" id="recordScheduledPaymentModalLabel">Record Scheduled Payment</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="form-group">
                                    <label for="scheduledPaymentAmount">Amount*</label>
                                    <input id="scheduledPaymentAmount" type="number" name="amount" class="form-control" min="0.01" step="0.01" readonly required>
                                    @if(isset($errors))
                                        @error('amount')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    @endif
                                </div>
                                <div class="form-group">
                                    <label for="scheduledPaymentDate">Date*</label>
                                    <input id="scheduledPaymentDate" type="date" name="paid_on" class="form-control" value="{{ now()->toDateString() }}" max="{{ now()->toDateString() }}" required>
                                    @if(isset($errors))
                                        @error('paid_on')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    @endif
                                </div>
                                <div class="form-group">
                                    <label for="scheduledPaymentMethod">Payment Type*</label>
                                    <select id="scheduledPaymentMethod" name="method" class="form-control" required>
                                        @foreach(['Cash', 'Cheque', 'NEFT', 'Mobile Payment', 'Payzapp', 'Razorpay', 'Paypal', 'Payu', 'UPI', 'IMPS', 'Bank', 'Card', 'Other'] as $method)
                                            <option value="{{ $method }}">{{ $method }}</option>
                                        @endforeach
                                    </select>
                                    @if(isset($errors))
                                        @error('method')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    @endif
                                </div>
                                <div id="scheduledPaymentReferenceField" class="form-group">
                                    <label for="scheduledPaymentReference">Transaction ID*</label>
                                    <input id="scheduledPaymentReference" type="text" name="reference" class="form-control" maxlength="150" disabled>
                                    @if(isset($errors))
                                        @error('reference')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    @endif
                                </div>
                                <div id="scheduledPaymentReceiptField" class="form-group">
                                    <label for="scheduledPaymentReceipt">Receipt</label>
                                    <input id="scheduledPaymentReceipt" type="file" name="receipt" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                                    @if(isset($errors))
                                        @error('receipt')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    @endif
                                </div>
                                <div class="form-group">
                                    <label for="scheduledPaymentRemarks">Remark</label>
                                    <textarea id="scheduledPaymentRemarks" name="remarks" rows="2" class="form-control" maxlength="5000"></textarea>
                                    @if(isset($errors))
                                        @error('remarks')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    @endif
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-success">Record Payment</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="deletePaymentModal" tabindex="-1" role="dialog" aria-labelledby="deletePaymentModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <form id="deletePaymentForm" method="POST" action="">
                            @csrf
                            @method('DELETE')
                            <div class="modal-header">
                                <h5 class="modal-title" id="deletePaymentModalLabel">Delete payment record</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <p>This permanently deletes the payment record. This action cannot be undone.</p>
                                <label for="deletePaymentReason">Reason for deleting this payment</label>
                                <textarea id="deletePaymentReason" name="reason" class="form-control" rows="3" maxlength="500" required></textarea>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-danger">Delete permanently</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div id="saveconfee" style="display:none;"></div>
            <script>
                function confeefun(id) {
                    var conFee = $('#conFee' + id).val();
                    $('#saveconfee').load('actionpage.php?action=saveconfee&id=' + id + '&conFee=' + conFee + '&queryId=127841');
                }
            </script>
            @push('scripts')
                <script>
                    $('#deletePaymentModal').on('show.bs.modal', function (event) {
                        var button = $(event.relatedTarget);
                        var modal = $(this);
                        modal.find('#deletePaymentForm').attr('action', button.data('action'));
                        modal.find('#deletePaymentModalLabel').text('Delete payment ' + button.data('payment-id'));
                        modal.find('#deletePaymentReason').val('');
                    });

                    $('#editPaymentScheduleModal').on('show.bs.modal', function (event) {
                        var button = $(event.relatedTarget);
                        var modal = $(this);
                        modal.find('#editPaymentScheduleForm').attr('action', button.data('action'));
                        modal.find('#editScheduleAmount').val(button.data('amount'));
                        modal.find('#editScheduleDueOn').val(button.attr('data-due-on'));
                        modal.find('#editScheduleFee').val(button.data('fee'));
                        modal.find('#editScheduleRemarks').val(button.data('remarks') || '');
                    });

                    $('#recordScheduledPaymentModal').on('show.bs.modal', function (event) {
                        var button = $(event.relatedTarget);
                        var modal = $(this);
                        modal.find('#recordScheduledPaymentForm').attr('action', button.data('action'));
                        modal.find('#scheduledPaymentAmount').val(button.data('amount'));
                        modal.find('#scheduledPaymentRequestKey').val(button.attr('data-request-key'));
                        modal.find('#scheduledPaymentDate').val('{{ now()->toDateString() }}');
                        modal.find('#scheduledPaymentMethod').val('Cash').trigger('change');
                        modal.find('#scheduledPaymentReference').val('');
                        modal.find('#scheduledPaymentReceipt').val('');
                        modal.find('#scheduledPaymentRemarks').val('');
                    });

                    $('#scheduledPaymentMethod').on('change', function () {
                        var isCash = $(this).val() === 'Cash';
                        $('#scheduledPaymentReferenceField').toggleClass('d-none', isCash);
                        $('#scheduledPaymentReference').prop('disabled', isCash).prop('required', !isCash);
                        $('#scheduledPaymentReceiptField').toggleClass('d-none', !isCash);
                        $('#scheduledPaymentReceipt').prop('disabled', !isCash);
                    });

                    (function () {
                        var form = document.getElementById('paymentPlanForm');
                        if (!form) return;

                        var status = document.getElementById('paymentPlanStatus');
                        var paymentMethod = document.getElementById('paymentMethod');
                        var date = document.getElementById('paymentPlanDate');
                        var paidOn = document.getElementById('paymentPaidOn');
                        var dueOn = document.getElementById('paymentDueOn');
                        var paidFields = document.getElementById('paidPaymentFields');
                        var referenceField = document.getElementById('paymentReferenceField');
                        var reference = document.getElementById('paymentReference');
                        var receiptField = document.getElementById('paymentReceiptField');
                        var receipt = document.getElementById('paymentReceipt');
                        var submit = document.getElementById('paymentPlanSubmit');
                        var today = '{{ now()->toDateString() }}';

                        function updatePaymentPlanFields() {
                            var isPaid = status.value === 'paid';
                            var isCash = paymentMethod.value === 'Cash';

                            form.action = isPaid ? form.dataset.paymentUrl : form.dataset.scheduleUrl;
                            paidFields.classList.toggle('d-none', !isPaid);
                            paymentMethod.disabled = !isPaid;
                            referenceField.classList.toggle('d-none', !isPaid || isCash);
                            reference.disabled = !isPaid || isCash;
                            reference.required = isPaid && !isCash;
                            receiptField.classList.toggle('d-none', !isPaid || !isCash);
                            receipt.disabled = !isPaid || !isCash;
                            date.min = isPaid ? '' : today;
                            date.max = isPaid ? today : '';
                            submit.textContent = isPaid ? 'Save Payment' : 'Save Schedule';
                        }

                        status.addEventListener('change', updatePaymentPlanFields);
                        paymentMethod.addEventListener('change', updatePaymentPlanFields);
                        form.addEventListener('submit', function () {
                            paidOn.value = date.value;
                            dueOn.value = date.value;
                        });
                        updatePaymentPlanFields();
                    })();
                </script>
            @endpush
        </div>
    </div>
</div>
