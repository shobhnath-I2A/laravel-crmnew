<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use App\Models\EmailLog;
use App\Models\Query;
use App\Models\Supplier;
use App\Services\MailService;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

class QueryMailController extends Controller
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
    public function create(Request $request)
    {
        $query = Query::findOrFail($request->query_id);

        return view('mails.compose-mail', [
            'queryId' => $query->id,
            'email' => $query->email,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'query_id' => 'required|exists:queries,id',
            'to' => 'required|email',
            'cc' => 'nullable|string',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
            'attachment' => 'nullable|file|max:10240',
        ]);


        // dd($request);
        $attachmentPath = null;

        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')
                ->store('email-attachments', 'public');
        }

        $emailLog = EmailLog::create([
            'query_id' => $request->query_id,
            'from_email' => config('mail.from.address'),
            'to_email' => $request->to,
            'cc' => $request->cc,
            'subject' => $request->subject,
            'message' => $request->message,
            'attachment' => $attachmentPath,
            'status' => 'pending',
            'created_by' => auth()->id(),
        ]);

        try {
            $sent = \App\Services\MailService::sendMail(
                $request->to,
                $request->subject,
                $request->message,
                $request->cc,
                $attachmentPath ? storage_path('app/public/' . $attachmentPath) : null
            );

            if (!$sent) {
                $emailLog->update([
                    'status' => 'failed',
                    'error_message' => 'MailService returned false',
                ]);

                return back()->with('error', 'Mail sending failed.');
            }

            $emailLog->update([
                'from_email' => config('mail.from.address'),
                'status' => 'sent',
            ]);

            return back()->with('success', 'Mail sent successfully.');
        } catch (\Exception $e) {
            $emailLog->update([
                'status' => 'failed',
                'error_message' => $e->getMessage(),
            ]);

            return back()->with('error', $e->getMessage());
        }
    }

    public function sendSupplierCommunication(Request $request, int $queryId): RedirectResponse
    {
        $validated = $request->validate([
            'supplier_ids' => ['required', 'array', 'min:1'],
            'supplier_ids.*' => ['required', 'integer', 'distinct', 'exists:suppliers,id'],
            'ccmail' => ['nullable', 'string', 'max:2048'],
            'subject' => ['required', 'string', 'max:255'],
            'EmailDetails' => ['required', 'string', 'max:200000'],
        ]);

        $query = Query::findOrFail($queryId);
        $supplierIds = array_map('intval', $validated['supplier_ids']);
        $suppliers = Supplier::query()
            ->where('status', 1)
            ->whereIn('id', $supplierIds)
            ->get();

        if ($suppliers->count() !== count($supplierIds)) {
            throw ValidationException::withMessages([
                'supplier_ids' => 'Select active suppliers only.',
            ]);
        }

        if ($suppliers->contains(fn (Supplier $supplier) => ! filter_var($supplier->email, FILTER_VALIDATE_EMAIL))) {
            throw ValidationException::withMessages([
                'supplier_ids' => 'Every selected supplier must have a valid email address.',
            ]);
        }

        $ccEmails = collect(explode(',', $validated['ccmail'] ?? ''))
            ->map(fn (string $email) => trim($email))
            ->filter()
            ->values();

        if ($ccEmails->contains(fn (string $email) => ! filter_var($email, FILTER_VALIDATE_EMAIL))) {
            throw ValidationException::withMessages([
                'ccmail' => 'Enter valid CC email addresses separated by commas.',
            ]);
        }

        $cc = $ccEmails->isNotEmpty() ? $ccEmails->implode(',') : null;
        $sentCount = 0;
        $failedCount = 0;

        foreach ($suppliers as $supplier) {
            $emailLog = EmailLog::create([
                'query_id' => $query->id,
                'from_email' => config('mail.from.address'),
                'to_email' => $supplier->email,
                'cc' => $cc,
                'subject' => $validated['subject'],
                'message' => $validated['EmailDetails'],
                'status' => 'pending',
                'created_by' => auth()->id(),
            ]);

            if (! MailService::sendMail(
                $supplier->email,
                $validated['subject'],
                $validated['EmailDetails'],
                $cc
            )) {
                $emailLog->update([
                    'status' => 'failed',
                    'error_message' => 'MailService returned false.',
                ]);
                $failedCount++;
                continue;
            }

            $emailLog->update([
                'from_email' => config('mail.from.address'),
                'status' => 'sent',
            ]);
            $sentCount++;
        }

        $redirect = redirect()->route('queries.show', [
            'id' => $query->id,
            'tab' => 'suppliers-communication',
        ]);

        if ($sentCount > 0) {
            $redirect->with('success', "Supplier email sent to {$sentCount} supplier(s).");
        }

        if ($failedCount > 0) {
            $redirect->with('error', "Email sending failed for {$failedCount} supplier(s).");
        }

        return $redirect;
    }

    // public function store(Request $request)
    // {
    //     // dd($request->all());
    //     $request->validate([
    //         'query_id' => 'required|exists:queries,id',
    //         'to' => 'required|email',
    //         'cc' => 'nullable|string',
    //         'subject' => 'required|string|max:255',
    //         'message' => 'required|string',
    //         'attachment' => 'nullable|file|max:10240',
    //     ]);

    //     if (!MailService::configure()) {
    //         return back()->with('error', 'SMTP configuration failed.');
    //     }

    //     $attachmentPath = null;

    //     if ($request->hasFile('attachment')) {
    //         $attachmentPath = $request->file('attachment')
    //             ->store('email-attachments', 'public');
    //     }

    //     $emailLog = EmailLog::create([
    //         'query_id' => $request->query_id,
    //         'from_email' => config('mail.from.address'),
    //         'to_email' => $request->to,
    //         'cc' => $request->cc,
    //         'subject' => $request->subject,
    //         'message' => $request->message,
    //         'attachment' => $attachmentPath,
    //         'status' => 'pending',
    //         'created_by' => auth()->id(),
    //     ]);

    //     try {
    //         Mail::send([], [], function ($mail) use ($request, $attachmentPath) {
    //             $mail->from(config('mail.from.address'), config('mail.from.name'))
    //                 ->to($request->to)
    //                 ->subject($request->subject)
    //                 ->html($request->message);

    //             if ($request->filled('cc')) {
    //                 $ccEmails = array_filter(array_map('trim', explode(',', $request->cc)));
    //                 $mail->cc($ccEmails);
    //             }

    //             if ($attachmentPath) {
    //                 $mail->attach(storage_path('app/public/' . $attachmentPath));
    //             }
    //         });

    //         $emailLog->update([
    //             'status' => 'sent',
    //         ]);

    //         return back()->with('success', 'Mail sent successfully.');
    //     } catch (\Exception $e) {
    //         $emailLog->update([
    //             'status' => 'failed',
    //             'error_message' => $e->getMessage(),
    //         ]);

    //         return back()->with('error', $e->getMessage());
    //     }
    // }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
