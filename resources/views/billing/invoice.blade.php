<style>
    .popup-box {
        max-width: 50%;
    }
</style>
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

        <div id="invoiceBody" class="html-content">
            <div style="width:800px; border:2px solid #000; margin: auto; padding:0px;">
                <table width="100%" border="0" cellpadding="10" cellspacing="0" style="font-size:13px;">
                    <tbody>
                        <tr>
                            <td width="50%" rowspan="3" align="left" valign="top" style="border-bottom:1px solid #000;">
                                <img src="{{ asset('assets/images/profilepic/16942404066793789211693635606.jpg') }}" style="max-width:200px; height:auto;"><br><br>
                                <strong>{{ $organisation['organisation_name'] ?? config('app.name') }}</strong><br>
                                Address: {{ $organisation['address'] ?? '' }}<br>
                                GSTN: {{ $organisation['gstn'] ?? '' }}<br>
                                State Name : {{ $organisation['state'] ?? '' }} {{ $organisation['state_code'] ?? '' }}<br>
                                E-Mail : {{ $organisation['invoice_email'] ?? config('mail.from.address', '') }}
                            </td>
                            <td width="25%" align="left" valign="top"
                                style="border-left:1px solid #000; border-bottom:1px solid #000;">Invoice No. <br>
                                <strong>{{ $invoiceNumber }}</strong>
                            </td>
                            <td width="25%" align="left" valign="top"
                                style="border-left:1px solid #000; border-bottom:1px solid #000;">Dated <br>
                                <strong>{{ $invoice->created_at->format('d M Y') }}</strong>
                            </td>
                        </tr>
                        <tr>
                            <td width="25%" align="left" valign="top" style="border-left:1px solid #000; border-bottom:1px solid #000;">Delivery Note: </td>
                            <td width="25%" align="left" valign="top" style="border-left:1px solid #000; border-bottom:1px solid #000;">Mode/Terms of Payment:
                            </td>
                        </tr>
                        <tr>
                            <td width="25%" align="left" valign="top" style="border-left:1px solid #000; border-bottom:1px solid #000;">Supplier’s Ref. </td>
                            <td width="25%" align="left" valign="top" style="border-left:1px solid #000; border-bottom:1px solid #000;">Other Reference(s)
                            </td>
                        </tr>
                        <tr>
                            <td rowspan="4" align="left" valign="top" style="  border-bottom:1px solid #000;">
                                <strong>Buyer </strong><br>
                                {{ $queryPayment->name }}<br><br>
                                <strong>Email:</strong>
                                {{ $queryPayment->email }}<br>
                                <strong>Address:</strong>
                                <!--<strong>State Name:</strong> </td>-->
                            </td>
                            <td width="25%" align="left" valign="top" style="border-left:1px solid #000; border-bottom:1px solid #000;">Buyer’s Order No.<br>{{ $queryPayment->id }}</td>
                            <td width="25%" align="left" valign="top" style="border-left:1px solid #000; border-bottom:1px solid #000;">Dated</td>
                        </tr>
                        <tr>
                            <td width="25%" align="left" valign="top" style="border-left:1px solid #000; border-bottom:1px solid #000;">Despatch Document No.
                            </td>
                            <td width="25%" align="left" valign="top" style="border-left:1px solid #000; border-bottom:1px solid #000;">Delivery Note Date
                                <br> {{ \Illuminate\Support\Carbon::parse($queryPayment->startDate)->format('d M Y') }}
                            </td>
                        </tr>
                        <tr>
                            <td width="25%" align="left" valign="top" style="border-left:1px solid #000; border-bottom:1px solid #000;">Despatched through
                            </td>
                            <td width="25%" align="left" valign="top" style="border-left:1px solid #000; border-bottom:1px solid #000;"> Destination : {{ $queryPayment->destinationCity->name ?? '' }}</td>
                        </tr>
                        <tr>
                            <td colspan="2" align="left" valign="top" style="border-left:1px solid #000; border-bottom:1px solid #000;">Terms of Delivery</td>
                        </tr>
                    </tbody>
                </table>
                <table width="100%" border="0" cellpadding="10" cellspacing="0" style="font-size:13px;">
                    <tbody>
                        <tr>
                            <td width="4%" align="left" valign="top" style=" border-bottom:1px solid #000;">
                                <strong>Sr.</strong>
                            </td>
                            <td width="30%" align="left" valign="top" style="border-left:1px solid #000; border-bottom:1px solid #000;">
                                <strong>Particulars</strong>
                            </td>
                            <td width="15%" align="left" valign="top" style="border-left:1px solid #000; border-bottom:1px solid #000;">
                                <strong>HSN/SAC</strong>
                            </td>
                            <td width="15%" align="left" valign="top" style="border-left:1px solid #000; border-bottom:1px solid #000;">
                                <strong>Quantity</strong>
                            </td>
                            <td width="15%" align="right" valign="top" style="border-left:1px solid #000; border-bottom:1px solid #000;"><strong>Rate</strong>
                            </td>
                            <td width="2%" align="center" valign="top" style="border-left:1px solid #000; border-bottom:1px solid #000;"><strong>per</strong>
                            </td>
                            <td width="19%" align="right" valign="top" style="border-left:1px solid #000; border-bottom:1px solid #000;">
                                <strong>Amount</strong>
                            </td>
                        </tr>
                        <tr>
                            <td align="left" valign="top" style=" ">1.</td>
                            <td align="left" valign="top" style="border-left:1px solid #000; ">{{ $invoice->description }}</td>
                            <td align="left" valign="top" style="border-left:1px solid #000; ">&nbsp;</td>
                            <td align="left" valign="top" style="border-left:1px solid #000; ">&nbsp;</td>
                            <td align="right" valign="top" style="border-left:1px solid #000; ">{{ $invoice->currency }} {{ number_format($invoice->amount_minor / 100, 2) }}</td>
                            <td width="2%" align="center" valign="top" style="border-left:1px solid #000; ">Trip</td>
                            <td align="right" valign="top" style="border-left:1px solid #000; ">{{ $invoice->currency }} {{ number_format($invoice->amount_minor / 100, 2) }}</td>
                        </tr>
                        <tr>
                            <td align="left" valign="top" style=" border-bottom:1px solid #000;">&nbsp;</td>
                            <td width="30%" align="left" valign="top" style="border-left:1px solid #000; border-bottom:1px solid #000;">&nbsp;</td>
                            <td align="left" valign="top" style="border-left:1px solid #000; border-bottom:1px solid #000;">&nbsp;</td>
                            <td align="left" valign="top" style="border-left:1px solid #000; border-bottom:1px solid #000;">&nbsp;</td>
                            <td align="right" valign="top" style="border-left:1px solid #000; border-bottom:1px solid #000;">&nbsp;</td>
                            <td width="2%" align="right" valign="top" style="border-left:1px solid #000; border-bottom:1px solid #000;">Total </td>
                            <td align="right" valign="top" style="border-left:1px solid #000; border-bottom:1px solid #000;">
                                <span>{{ $invoice->currency }} {{ number_format($invoice->amount_minor / 100, 2) }}</span>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="6" align="left" valign="top" style=" border-bottom:1px solid #000;">
                                Amount Chargeable (in words)<br>
                                <strong>{{ numberToIndianWords($invoice->amount_minor / 100) }} </strong>
                            </td>
                            <td align="right" valign="top" style="border-left:1px solid #000; border-bottom:1px solid #000;"><em>E. &amp; O.E</em>
                            </td>
                        </tr>
                    </tbody>
                </table>
                <table width="100%" border="0" cellpadding="10" cellspacing="0" style="font-size:13px;">
                    <tbody>
                        <tr>
                            <td width="60%" align="left" valign="top" style=" border-top:1px solid #000; ">
                                <p>Thanks and Regards</p>
                            </td>
                            <td width="48%" align="right" valign="bottom" style="border-left:1px solid #000; border-top:1px solid #000; "> <strong>for {{ $organisation['organisation_name'] ?? config('app.name') }}</strong><br>
                                <br>
                                <br>
                                <br>
                                Authorised Signatory
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2" align="center" valign="top" style=" border-top:1px solid #000; text-transform:uppercase; ">
                                This is a Computer Generated Invoice</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="modal-footer">
            <input name="Save" type="submit" value="Print" id="savingbutton" class="btn btn-primary" onclick="printDiv();">
            <a href="mailto:{{ rawurlencode($queryPayment->email) }}?subject={{ rawurlencode('Invoice '.$invoiceNumber) }}&amp;body={{ rawurlencode($invoice->description.' - '.$invoice->currency.' '.number_format($invoice->amount_minor / 100, 2)) }}"
                id="savingbutton" class="btn btn-primary">Send Mail</a>
        </div>

        <script>
            function printDiv() {
                var divToPrint = document.getElementById('invoiceBody');
                var newWin = window.open('', 'Print-Window');
                newWin.document.open();
                newWin.document.write('<html><body onload="window.print()">' + divToPrint.innerHTML + '</body></html>');
                newWin.document.close();
                setTimeout(function() {
                    newWin.close();
                }, 10);

            }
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
