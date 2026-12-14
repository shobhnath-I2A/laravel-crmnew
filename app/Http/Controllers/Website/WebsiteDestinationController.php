<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Website\WebsiteDestination;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class WebsiteDestinationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
     public function index()
    {
        $destinations = WebsiteDestination::latest()->get();

        return view('website.about-website-destinations', compact('destinations'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $destinationList = DB::table('destinations')
            ->select('id', 'name')
            ->orderBy('name')
            ->get();

        return view('website.add-edit-about-destination', compact('destinationList'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       $validated = $request->validate([
            'destination_id' => 'required|exists:destinations,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required|in:0,1',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('website/about-destinations', 'public');
        }

        WebsiteDestination::create($validated);

        return redirect()
            ->route('admin.website.destinations.index')
            ->with('success', 'About destination added successfully.');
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
         $destination = WebsiteDestination::findOrFail($id);

        $destinationList = DB::table('destinations')
            ->select('id', 'name')
            ->orderBy('name')
            ->get();

        return view(
            'website.add-edit-about-destination',
            compact('destination', 'destinationList')
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
         $destination = WebsiteDestination::findOrFail($id);

        $validated = $request->validate([
            'destination_id' => 'required|exists:destinations,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required|in:0,1',
        ]);

        if ($request->hasFile('image')) {

            if ($destination->image) {
                Storage::disk('public')->delete($destination->image);
            }

            $validated['image'] = $request->file('image')
                ->store('website/about-destinations', 'public');
        }

        $destination->update($validated);

        return redirect()
            ->route('admin.website.destinations.index')
            ->with('success', 'About destination updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $destination = WebsiteDestination::findOrFail($id);

        if ($destination->image) {
            Storage::disk('public')->delete($destination->image);
        }

        $destination->delete();

        return redirect()
            ->route('admin.website.destinations.index')
            ->with('success', 'About destination deleted successfully.');
    }
}
