<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use App\Models\Query;
use App\Models\QueryPayment;
use App\Services\AppSettingService;
class BillController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $queryPayment = Query::with(['invoice.payments', 'destinationCity'])->findOrFail($id);
        abort_unless($queryPayment->invoice, 404);
        $organisation = app(AppSettingService::class)->getGroup('organisation');

        return view('billing.invoice', [
            'id' => $id,
            'queryPayment' => $queryPayment,
            'invoice' => $queryPayment->invoice,
            'invoiceNumber' => $queryPayment->invoice->invoice_id ?: 'INV-'.$queryPayment->invoice->id,
            'organisation' => $organisation,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $queryPayment = Query::with('invoice.schedules')->findOrFail($id);
        return view('billing.schedule-payment', [
            'id' => $id,
            'queryPayment' => $queryPayment
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'query_id' => 'required|integer|exists:queries,id',
            'amount'   => 'required|numeric|min:0.01',
            'paid_on'  => 'required|date_format:Y-m-d',
            'method'   => 'required|in:Cash,Bank,Cheque,NEFT,UPI,Razorpay,PayPal,IMPS',
            'reference' => 'nullable|string|max:255',
        ]);
        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::transaction(function () use ($request) {

                $query = Query::with('invoice')->findOrFail($request->query_id);

                if (!$query->invoice) {
                    throw new \Exception('Please generate an invoice before adding payment.');
                }

                QueryPayment::create([
                    'query_id'         => $query->id,
                    'query_invoice_id' => $query->invoice->id,
                    'request_key'      => (string) Str::uuid(),
                    'amount_minor'     => (int) round($request->amount * 100),
                    'reference'        => $request->reference,
                    'method'           => $request->method,
                    'paid_on'          => $request->paid_on,
                    'created_by'       => auth()->id(),
                ]);
            });

            return back()->with('success', 'Payment added successfully.');

        } catch (\Exception $e) {

            return back()
                ->withInput()
                ->with('error', 'Payment failed: ' . $e->getMessage());
        }
    }

    /**
     * Update existing payment.
     *
     * $id = QueryPayment ID
     */
    public function update(Request $request, string $id)
    {
        $validator = Validator::make($request->all(), [
            'amount'    => 'required|numeric|min:0.01',
            'paid_on'   => 'required|date_format:Y-m-d',
            'method'    => 'required|in:Cash,Bank,Cheque,NEFT,UPI,Razorpay,PayPal,IMPS',
            'reference' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $payment = QueryPayment::findOrFail($id);

            $payment->update([
                'amount_minor' => (int) round($request->amount * 100),
                'reference'    => $request->reference,
                'method'       => $request->method,
                'paid_on'      => $request->paid_on,
            ]);

            return back()->with('success', 'Payment updated successfully.');

        } catch (\Exception $e) {

            return back()
                ->withInput()
                ->with('error', 'Payment update failed: ' . $e->getMessage());
        }
    }

    /**
     * Delete payment.
     */
    public function destroy(string $id)
    {
        $payment = QueryPayment::findOrFail($id);

        // Soft void instead of permanently deleting payment history.
        $payment->update([
            'voided_at' => now(),
            'voided_by' => auth()->id(),
            'void_reason' => 'Voided by user',
        ]);

        return back()->with('success', 'Payment voided successfully.');
    }

    public function send_payment_link_to_mail(string $id){
        return view('billing.payment-link-email', ['id' => $id]);
    }
}
