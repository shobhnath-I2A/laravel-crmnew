<?php

namespace App\Http\Controllers;

use App\Models\Itinerary;
use App\Models\PackageTip;
use Illuminate\Http\Request;

class PackageTipsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $request->validate([
            'itinerary_id' => 'required|integer',
        ]);

        // Get itinerary
        $itinerary = Itinerary::findOrFail(
            $request->query('itinerary_id')
        );

        // Get package terms using itinerary ID
        $packageTips = PackageTip::where(
            'package_id',
            $itinerary->id
        )->get();

        return view(
            'itinerary.package-terms',
            compact('itinerary', 'packageTips')
        );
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
        //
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
        $tip = PackageTip::findOrFail($id);
        return view('itinerary.popups.add-edit-package-terms', compact('tip'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $tip = PackageTip::findOrFail($id);

        $tip->title = $data['title'];
        $tip->description = $data['description'];

        $tip->save();

         return redirect()
            ->route('itinerary.package-terms')
            ->with('success', 'Package terms updated successfully!');

        // return response()->json([
        //     'status' => true,
        //     'message' => 'Package terms updated successfully!'
        // ], 201);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
       $tip = PackageTip::findOrFail($id);

        $tip->delete();

        return response()->json([
            'status' => true,
            'message' => 'Package terms deleted successfully.'
        ]);
    }
}
