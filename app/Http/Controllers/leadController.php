<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lead;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Carbon;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use App\Models\Query;
use App\Models\Destination;
use Illuminate\Support\Facades\Auth;
class LeadController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
     {

         try {
            $leadBuilder = Lead::query();
            if ($request->filled('keyword')) {
                $leadBuilder->where('full_name', 'like', '%' . $request->keyword . '%')
                    ->orWhere('phone', 'like', '%' . $request->keyword . '%')
                    ->orWhere('email', 'like', '%' . $request->keyword . '%')
                    ->orWhere('source', 'like', '%' . $request->keyword . '%');
            }
            $leadQuery = $leadBuilder->latest()->paginate(25);
            $leadQueryCount = Lead::count();
            return view('package-query.index', compact('leadQuery', 'leadQueryCount'));
        } catch (\Exception $e) {
            Log::error('Error fetching Lead', [
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users = User::all();
        return view('package-query.create-lead', compact('users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name'    => 'required|string|max:255',
            'portal_id'    => 'nullable|integer',
            'email'        => 'nullable|email|max:255',
            'phone'        => 'required|string|max:20',
            'phone_code'   => 'nullable|string|max:10',
            'from_city'    => 'required|string|max:255',
            'to_city'      => 'required|string|max:255',
            'start_date'   => 'required|date',
            'end_date'     => 'required|date|after_or_equal:start_date',
            'travel_month' => 'nullable|string|max:100',
            'adult'        => 'required|integer|min:1',
            'child'        => 'nullable|integer|min:0',
            'infant'       => 'nullable|integer|min:0',
            'budget'       => 'nullable|numeric|min:0',
            'description'  => 'nullable|string',
            'source'       => 'nullable|string|max:255',
            'campaign'     => 'nullable|string|max:255',
            'priority'     => 'nullable|integer|in:0,1,2,3',
            'company_name' => 'nullable|string|max:255',
            'assign_to'    => 'nullable|string',
        ]);

        $validated['start_date'] = Carbon::parse($validated['start_date']);
        $validated['end_date'] = Carbon::parse($validated['end_date']);
        $adult  = (int) ($validated['adult'] ?? 1);
        $child  = (int) ($validated['child'] ?? 0);
        $infant = (int) ($validated['infant'] ?? 0);
        $totalPax = $adult + $child + $infant;
        $days = (int) $validated['start_date']->diffInDays($validated['end_date']) + 1;

        $portalId = $validated['portal_id'] ?? Auth::user()?->portal_id ?? session('portal_id') ?? session('userCountry');
        $assignedTo = null;

        if (($validated['assign_to'] ?? '') === 'me') {
            $assignedTo = Auth::id();
        }

        $lead = Lead::create([
            'full_name' => $validated['full_name'],
            'portal_id' => $portalId,
            'email' => $validated['email'] ?? null,
            'phone'      => $validated['phone'],
            'phone_code' => $validated['phone_code'] ?? '+91',
            'from_city' => $validated['from_city'],
            'to_city'   => $validated['to_city'],
            'travel_date' => $validated['start_date']->format('Y-m-d'),
            'travel_month' => $validated['travel_month'] ?? $validated['start_date']->format('F Y'),
            'total_pax' => $totalPax,
            'days' => $days,
            'budget' => $validated['budget'] ?? null,
            'description' => $validated['description'] ?? null,
            'source' => $validated['source'] ?? 'Manual',
            'campaign' => $validated['campaign'] ?? null,
            'utm_source' => $request->input( 'utm_source', session('utm_source') ),
            'utm_medium' => $request->input( 'utm_medium', session('utm_medium') ),
            'utm_campaign' => $request->input( 'utm_campaign', session('utm_campaign') ),
            'client_ip' => $request->ip(),
            'reference_url' => url()->previous(),
            'assigned_to' => $assignedTo,
            'created_by' => Auth::id(),
            'status' => 'new',
            'priority' => $validated['priority'] ?? 0,
            'company_name' => $validated['company_name'] ?? null,
            'is_authorized' => 1,
        ]);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Lead created successfully.',
                'lead_id' => $lead->id,
            ]);
        }

        return redirect()
            ->route('leads.create')
            ->with('success', 'Lead created successfully.');
    }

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
    public function convertToQuery(string $id)
    {
        dd(Request);
        try {
            $lead = Lead::findOrFail($id);

            if (!$lead->query_id) {
                $destinationId = static function (string $name): ?string {
                    $destination = Destination::where('name', $name)->where('status', 1)->first();
                    return $destination ? (string) $destination->id : null;
                };

                $origin = $lead->from_city ? $destinationId(trim($lead->from_city)) : null;
                $destination = $lead->to_city ? $destinationId(trim($lead->to_city)) : null;
                $priority = match ($lead->priority) {
                    'low' => 3,
                    'medium' => 2,
                    'high' => 1,
                    1, '1' => 1,
                    2, '2' => 2,
                    3, '3' => 3,
                    default => 0,
                };

                DB::transaction(function () use ($lead, $origin, $destination, $priority) {
                    $startDate = $lead->travel_date ?: now()->format('Y-m-d');
                    $endDate = Carbon::parse($startDate)
                        ->addDays(max((int) ($lead->days ?: 1) - 1, 0))
                        ->format('Y-m-d');

                    $query = Query::create([
                        'mobile' => preg_replace('/\D/', '', (string) $lead->phone) ?: '0000000000',
                        'email' => $lead->email ?: 'lead-' . $lead->id . '@no-email.local',
                        'submitName' => null,
                        'name' => $lead->full_name,
                        'querytype' => 'Domestic',
                        'travelMonth' => $lead->travel_month,
                        'origin' => $origin ?: '',
                        'destination' => $destination ?: '',
                        'startDate' => $startDate,
                        'endDate' => $endDate,
                        'adult' => max((int) ($lead->total_pax ?: 1), 1),
                        'child' => 0,
                        'infant' => 0,
                        'leadSource' => $lead->source ?: 'Website',
                        'priorityStatus' => $priority,
                        'assignTo' => $lead->assigned_to ?: 'me',
                        'serviceId' => null,
                        'details' => $lead->description,
                        'lead_id' => $lead->id,
                        'created_by' => Auth::id(),
                    ]);

                    $lead->query_id = $query->id;
                    $lead->status = 'converted';
                    $lead->save();
                });
            } else {
                Query::findOrFail($lead->query_id);
            }

            return redirect()->route('queries.edit', $lead->fresh()->query_id);
        } catch (\Exception $e) {
            Log::error('Error converting lead to query', [
                'lead_id' => $id,
                'error' => $e->getMessage(),
            ]);

            return redirect()->route('package-query.index')
                ->with('error', 'Unable to convert lead to query.');
        }
    }
}
