<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use App\Models\QueryGuest;
use App\Services\QueryAccess;
use Carbon\Carbon;

class QueryGuestController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $queryId = request()->query('query_id');
        $query = QueryAccess::find($queryId);
        $guest = request()->query('guest_id')
            ? $query->guests()->findOrFail(request()->query('guest_id'))
            : null;

        return view('guest-documents.add-guest', compact('queryId', 'guest'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'query_id'   => 'required|integer',
            'edit_id'    => 'nullable|integer',
            'title'      => 'required|string|max:10',
            'first_name' => 'required|string|max:100',
            'last_name'  => 'required|string|max:100',
            'gender'     => 'required|string|in:Male,Female,Other',
            'dob'        => 'required|date_format:d-m-Y'
        ]);

        $query = QueryAccess::find($validated['query_id']);
        $validated['dob'] = Carbon::createFromFormat('d-m-Y', $validated['dob'])
            ->format('Y-m-d');
        $editId = $validated['edit_id'] ?? null;
        unset($validated['query_id'], $validated['edit_id']);

        try {
            $guest = $editId
                ? $query->guests()->findOrFail($editId)
                : $query->guests()->make();
            $guest->fill($validated);
            $guest->save();

            return response()->json([
                'status'  => 'success',
                'message' => 'Guest saved successfully',
                'data' => $guest
            ], 201);
        } catch (ModelNotFoundException $e) {
            abort(404);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Unable to save guest.'
            ], 500);
        }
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
        try {
            QueryGuest::findOrFail($id)->delete();

            return back()
                ->with('success', 'Guest removed');
        } catch (\Exception $e) {
            return back()
                ->with('error', 'Guest not found');
        }
    }
}
