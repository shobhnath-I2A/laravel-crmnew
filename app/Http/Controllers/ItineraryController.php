<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Itinerary;
use App\Models\Media;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use App\Models\PackageDayItem;
use App\Models\Package;
use App\Models\Query;
use App\Models\AppSetting;
use App\Models\PackageComment;
use App\Services\ItineraryPricingService;
use App\Services\PackageService;
use Illuminate\Validation\ValidationException;
use App\Models\Hotel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Services\MediaService;

use Exception;

class ItineraryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {

            $itineraryBuilder = Itinerary::with('addedBy')->where('queryId', 0);

            if ($request->filled('keyword')) {
                $itineraryBuilder->where('name', 'like', '%' . $request->keyword . '%');
            }

            $itineraryCount = (clone $itineraryBuilder)->count();

            $itinerary = $itineraryBuilder
                ->latest()
                ->paginate(20);

            $itinerary->appends($request->all());

            return view('itinerary.index', compact(
                'itinerary',
                'itineraryCount'
            ));
        } catch (\Exception $e) {

            Log::error('Error fetching Itinerary: ' . $e->getMessage());

            return view('itinerary.index');
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $queryId = $request->query('queryId');

        return view('itinerary.add-itinerary', compact('queryId'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            // dd($request->all());
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'start_date' => 'required|date',
                'end_date' => 'required|date|after_or_equal:start_date',
                'adult' => 'required|integer|min:1',
                'child' => 'nullable|integer|min:0',
                'destination_id' => 'required|array',
                'destination_id.*' => 'exists:destinations,id',
                'notes' => 'nullable|string',
                'package_theme_id' => 'nullable|integer',
                'show_website' => 'nullable|integer',
                'website_cost' => 'required|numeric',
                'website_validity' => 'required|date',
                'show_in_popular' => 'nullable|integer',
                'show_in_special' => 'nullable|integer',
                'about_package' => 'nullable|string',
                'queryId' => 'nullable|integer',
            ]);

            // Extract destination IDs
            $destinationIds = $validated['destination_id'];
            unset($validated['destination_id']);
            //  Format Dates
            $start = Carbon::parse($request->start_date);
            $end = Carbon::parse($request->end_date);

            $validated['start_date'] = $start->format('Y-m-d');
            $validated['end_date'] = $end->format('Y-m-d');
            $validated['website_validity'] = Carbon::parse($request->website_validity)->format('Y-m-d');

            //  Calculate Days
            $validated['total_days'] = (int) ceil($start->floatDiffInDays($end)) + 1;

            $validated['child'] = $validated['child'] ?? 0;
            $validated['queryId'] = $request->queryId ?? 0;
            $validated['created_by'] = auth()->id();

            $itinerary = Itinerary::create($validated);

            $itinerary->destinations()->sync($destinationIds);

            return response()->json([
                'status' => true,
                'message' => 'Itinerary Created Successfully',
                'data' => $itinerary
            ]);
        } catch (ValidationException $ve) {
            return response()->json([
                'status' => false,
                'message' => 'Validation Failed',
                'errors' => $ve->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, string $id)
    {
        try {
            $itinerary = Itinerary::with('destinations')->findOrFail($id);

            // create package
            $package = app(PackageService::class)->createFromItinerary($id);

            $dayItems = PackageDayItem::with('destination')
                ->where('package_id', $package->id)
                ->get()
                ->keyBy('day');

            $tab = $request->query('tab', 'proposals');
            $images = $this->availableItineraryImages($itinerary);

            $startDate = Carbon::parse($itinerary->start_date);
            $endDate   = Carbon::parse($itinerary->end_date);

            return view('itinerary.view-itinerary', compact(
                'itinerary',
                'startDate',
                'endDate',
                'tab',
                'package',
                'dayItems',
                'images'
            ));
        } catch (\Exception $e) {
            Log::error('Error fetching itinerary: ' . $e->getMessage());

            return redirect()->route('itineraries.index')
                ->with('error', 'Itinerary not found.');
        }
    }

    public function uploadImages(Request $request, Itinerary $itinerary, MediaService $mediaService)
    {
        $validated = $request->validate([
            'images' => ['required', 'array', 'min:1', 'max:10'],
            'images.*' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:50'],
            'day_item_id' => ['nullable', 'integer'],
        ]);

        $dayItem = null;
        if (!empty($validated['day_item_id'])) {
            $dayItem = PackageDayItem::query()
                ->whereKey($validated['day_item_id'])
                ->whereIn('package_id', Package::query()
                    ->select('id')
                    ->where('itinerary_id', $itinerary->id))
                ->firstOrFail();
        }
        $destination = $dayItem?->destination
            ?? $itinerary->destinations()->orderBy('destinations.id')->first();
        $locationFolder = $destination
            ? 'destinations/'.$destination->id.'-'.\Illuminate\Support\Str::slug($destination->name)
            : 'destinations/unassigned';

        $storedPaths = [];
        $uploadedImages = [];

        try {
            DB::transaction(function () use ($validated, $itinerary, $dayItem, $locationFolder, $mediaService, &$storedPaths, &$uploadedImages) {
                foreach ($validated['images'] as $index => $file) {
                    $path = $mediaService->upload($file, $locationFolder, 'public');
                    $storedPaths[] = $path;

                    $image = $itinerary->media()->create([
                        'collection' => 'itinerary_images',
                        'disk' => 'public',
                        'path' => $path,
                        'original_name' => $file->getClientOriginalName(),
                        'file_name' => basename($path),
                        'mime_type' => $file->getMimeType(),
                        'size' => $file->getSize(),
                        'uploaded_by' => auth()->id(),
                    ]);

                    if ($index === 0 && !$dayItem) {
                        $this->markCoverImage($itinerary, $image);
                    }

                    $uploadedImages[] = [
                        'id' => $image->id,
                        'name' => $image->original_name,
                        'url' => '/storage/' . ltrim($image->path, '/'),
                    ];
                }
            });
        } catch (\Throwable $exception) {
            foreach ($storedPaths as $path) {
                Storage::disk('public')->delete($path);
            }

            throw $exception;
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => count($uploadedImages) . ' image(s) uploaded successfully.',
                'images' => $uploadedImages,
            ], 201);
        }

        return redirect()
            ->route('itineraries.show', $itinerary->id)
            ->with('success', count($uploadedImages) . ' image(s) uploaded successfully.');
    }

    public function selectCoverImage(Itinerary $itinerary, string $mediaId)
    {
        $sourceImage = $this->availableItineraryImages($itinerary)->firstWhere('id', (int) $mediaId);
        abort_unless($sourceImage, 404);
        $image = $this->referenceItineraryImage($itinerary, $sourceImage);

        $this->markCoverImage($itinerary, $image);

        return response()->json(['message' => 'Cover image selected.']);
    }

    public function selectDayItemImage(Request $request, Itinerary $itinerary, int $packageDayItemId)
    {
        $validated = $request->validate([
            'media_id' => ['required', 'integer'],
        ]);

        $dayItem = PackageDayItem::query()
            ->whereKey($packageDayItemId)
            ->whereIn('package_id', Package::query()
                ->select('id')
                ->where('itinerary_id', $itinerary->id))
            ->firstOrFail();

        $image = $this->availableItineraryImages($itinerary)->firstWhere('id', (int) $validated['media_id']);
        abort_unless($image, 404);

        $dayItem->image = $image->path;
        $dayItem->save();

        return response()->json([
            'message' => 'Day item image selected.',
            'url' => '/storage/' . ltrim($image->path, '/'),
        ]);
    }

    private function availableItineraryImages(Itinerary $itinerary)
    {
        $destinations = $itinerary->destinations;
        $destinationIds = $destinations->pluck('id');
        $relatedItineraryIds = DB::table('itinerary_destination')
            ->whereIn('destination_id', $destinationIds)
            ->pluck('itinerary_id')
            ->push($itinerary->id)
            ->unique()
            ->values();
        $sharedPathPrefixes = $destinations->flatMap(function ($destination) {
            $slug = \Illuminate\Support\Str::slug($destination->name);

            return [
                'crm/destinations/'.$destination->id.'-'.$slug.'/',
                'crm/destinations/'.$slug.'/itineraries/',
            ];
        });

        $itineraryImages = Media::query()
            ->where('model_type', $itinerary->getMorphClass())
            ->whereIn('model_id', $relatedItineraryIds)
            ->where('collection', 'itinerary_images')
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->get()
            ->filter(function (Media $image) use ($itinerary, $sharedPathPrefixes) {
                if (data_get($image->custom_properties, 'shared_media_id')) {
                    return false;
                }

                if ((int) $image->model_id === (int) $itinerary->id) {
                    return true;
                }

                return $sharedPathPrefixes->contains(
                    fn (string $prefix) => \Illuminate\Support\Str::startsWith($image->path, $prefix)
                );
            });

        $currentCoverIds = $itinerary->media()
            ->where('collection', 'itinerary_images')
            ->get()
            ->filter(fn (Media $image) => data_get($image->custom_properties, 'is_cover'))
            ->map(fn (Media $image) => (int) (data_get($image->custom_properties, 'shared_media_id') ?? $image->id))
            ->all();

        return $itineraryImages
            ->each(function (Media $image) use ($currentCoverIds) {
                $properties = $image->custom_properties ?? [];
                if (in_array((int) $image->id, $currentCoverIds, true)) {
                    $properties['is_cover'] = true;
                } else {
                    unset($properties['is_cover']);
                }
                $image->custom_properties = $properties ?: null;
            })
            ->sortByDesc(fn (Media $image) => (bool) data_get($image->custom_properties, 'is_cover'))
            ->values();
    }

    private function referenceItineraryImage(Itinerary $itinerary, Media $sourceImage): Media
    {
        if ((int) $sourceImage->model_id === (int) $itinerary->id) {
            return $sourceImage;
        }

        $existingReference = $itinerary->media()
            ->where('collection', 'itinerary_images')
            ->get()
            ->first(fn (Media $image) => (int) data_get($image->custom_properties, 'shared_media_id') === (int) $sourceImage->id);
        if ($existingReference) {
            return $existingReference;
        }

        return $itinerary->media()->create([
            'collection' => $sourceImage->collection,
            'disk' => $sourceImage->disk,
            'path' => $sourceImage->path,
            'original_name' => $sourceImage->original_name,
            'file_name' => $sourceImage->file_name,
            'mime_type' => $sourceImage->mime_type,
            'size' => $sourceImage->size,
            'custom_properties' => ['shared_media_id' => $sourceImage->id],
            'uploaded_by' => $sourceImage->uploaded_by,
        ]);
    }

    private function markCoverImage(Itinerary $itinerary, Media $coverImage): void
    {
        $itinerary->media()
            ->where('collection', 'itinerary_images')
            ->get()
            ->each(function (Media $image) use ($coverImage) {
                $properties = $image->custom_properties ?? [];
                if ($image->is($coverImage)) {
                    $properties['is_cover'] = true;
                } else {
                    unset($properties['is_cover']);
                }

                $image->custom_properties = $properties ?: null;
                $image->save();
            });
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        try {
            $itinerary = Itinerary::findOrFail($id);
            return view('itinerary.edit-itinerary', compact('itinerary'));
        } catch (\Exception $e) {
            Log::error('Error fetching Itinerary: ' . $e->getMessage());
            return redirect()->route('itineraries.index')
                ->with('error', 'Itinerary not found.');
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'start_date' => 'required|date',
                'end_date' => 'required|date|after_or_equal:start_date',
                'adult' => 'required|integer|min:1',
                'child' => 'nullable|integer|min:0',
                'destination_id' => 'required|array',
                'destination_id.*' => 'exists:destinations,id',
                'notes' => 'nullable|string',
                'package_theme_id' => 'nullable|integer',
                'show_website' => 'nullable|integer',
                'website_cost' => 'required|numeric',
                'website_validity' => 'required|date',
                'show_in_popular' => 'nullable|integer',
                'show_in_special' => 'nullable|integer',
                'about_package' => 'nullable|string',
                // 'queryId' => 'nullable|integer',

            ]);

            $itinerary = Itinerary::findOrFail($id);
            // Extract destinations
            $destinationIds = $validated['destination_id'];
            unset($validated['destination_id']);

            //  Format Dates
            $start = Carbon::parse($request->start_date);
            $end = Carbon::parse($request->end_date);

            $validated['start_date'] = $start->format('Y-m-d');
            $validated['end_date'] = $end->format('Y-m-d');
            $validated['website_validity'] = Carbon::parse($request->website_validity)->format('Y-m-d');

            //  Calculate Days
            $validated['total_days'] = (int) ceil($start->floatDiffInDays($end)) + 1;

            $validated['child'] = $validated['child'] ?? 0;
            // $validated['queryId'] = $request->queryId ?? 0;
            $validated['created_by'] = auth()->id();
            $itinerary->update($validated);

            // VERY IMPORTANT: update pivot table
            $itinerary->destinations()->sync($destinationIds);
            // dd($itinerary);

            // Update package
            $package = Package::where('itinerary_id', $id)->first();
            if ($package) {
                app(\App\Services\PackageService::class)
                    ->syncWithItinerary($package, $itinerary);
            }
            return response()->json([
                'status' => true,
                'message' => 'Itinerary updated Successfully',
                'data' => $itinerary
            ]);
        } catch (\Illuminate\Validation\ValidationException $ve) {
            return response()->json([
                'status' => false,
                'message' => 'Validation Failed',
                'errors' => $ve->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        DB::beginTransaction();
        try {
            $itinerary = Itinerary::with([
                'packages.dayItems.hotelDetail',
                'packages.dayItems.flightDetail',
                'destinations'
            ])->findOrFail($id);

            // Remove destination pivot records
            $itinerary->destinations()->detach();
            foreach ($itinerary->packages as $package) {
                foreach ($package->dayItems as $dayItem) {
                    // Delete hotel detail
                    if ($dayItem->hotelDetail) {
                        $dayItem->hotelDetail()->delete();
                    }
                    // Delete flight detail
                    if ($dayItem->flightDetail) {
                        $dayItem->flightDetail()->delete();
                    }
                    // Delete day item
                    $dayItem->delete();
                }
                // Delete package
                $package->delete();
            }

            // Delete itinerary
            $itinerary->delete();
            DB::commit();
            return response()->json([
                'status' => true,
                'message' => 'Itinerary deleted successfully.'
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Delete itinerary failed', [
                'id' => $id,
                'message' => $e->getMessage(),
            ]);

            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    // public function getDayDetails(Request $request)
    // {
    //     try {
    //         $package = Package::where('itinerary_id', $request->itinerary_id)->firstOrFail();
    //         // UPDATE destination if passed
    //         if ($request->filled('destination_id')) {
    //             PackageDayItem::where('package_id', $package->id)
    //                 ->where('day', $request->day)
    //                 ->update([
    //                     'destination_id' => $request->destination_id
    //                 ]);
    //         }

    //         // $PackageDayItem = PackageDayItem::where('package_id', $package->id)
    //         //     ->where('day', $request->day)
    //         //     ->first();
    //         $packageDayItems = PackageDayItem::with('destination')
    //             ->where('package_id', $package->id)
    //             ->where('day', $request->day)
    //             ->get()
    //             ->groupBy('type');
    //         // dd($items);
    //         $day = $request->day;
    //         $destinationId = $request->destination_id;
    //         $itineryId = $request->itinerary_id;
    //         $date = Carbon::parse($request->date)->format('d M - D');

    //         return view('itinerary.itinerary-days-details', compact('packageDayItems', 'day', 'destinationId', 'date', 'itineryId'));
    //     } catch (\Exception $e) {

    //         Log::error('Unable to get day detail', [
    //             'message' => $e->getMessage()
    //         ]);

    //         return response()->json(['error' => true], 500);
    //     }
    // }
    public function getDayDetails(Request $request)
    {
        try {
            $package = Package::where('itinerary_id', $request->itinerary_id)->firstOrFail();

            if ($request->filled('destination_id')) {
                PackageDayItem::where('package_id', $package->id)
                    ->where('day', $request->day)
                    ->update([
                        'destination_id' => $request->destination_id
                    ]);
            }

            $packageDayItems = PackageDayItem::with([
                'destination',
                'flightDetail',
                'hotelDetail',
            ])
                ->where('package_id', $package->id)
                ->where('day', $request->day)
                ->orderBy('day_order')
                ->get()
                ->groupBy('type');

            $day = $request->day;
            $destinationId = $request->destination_id;
            $itineryId = $request->itinerary_id;
            $date = Carbon::parse($request->date)->format('d M - D');

            return view('itinerary.itinerary-days-details', compact(
                'packageDayItems',
                'day',
                'destinationId',
                'date',
                'itineryId'
            ));
        } catch (\Exception $e) {
            Log::error('Unable to get day detail', [
                'message' => $e->getMessage()
            ]);

            return response()->json(['error' => true], 500);
        }
    }

    public function createAccomodation()
    {
        return view('itinerary.popups.accommodation');
    }

    public function storeAccomodation(Request $request)
    {
        dd($request);
    }
    public function loadHotels(Request $request)
    {
        $destinationId = $request->destination_id;

        $hotels = Hotel::where('destination_id', $destinationId)
            ->orderBy('name')
            ->get();

        $html = '<option value="">Select Hotel</option>';

        foreach ($hotels as $hotel) {
            $html .= '<option value="' . $hotel->id . '">' . $hotel->name . '</option>';
        }

        return response($html);
    }
    public function loadHotelData(Request $request)
    {
        $hotel = Hotel::with('roomTypes')->findOrFail($request->hotel_id);

        return response()->json([
            'hotel' => $hotel,
            'roomTypes' => $hotel->roomTypes->map(function ($room) {
                return [
                    'id' => $room->id,
                    'name' => $room->name,
                ];
            }),
        ]);
    }
    public function duplicate($id)
    {
        DB::beginTransaction();

        try {

            $oldItinerary = Itinerary::with('destinations')->findOrFail($id);

            // 1. Duplicate itinerary
            $newItinerary = $oldItinerary->replicate();
            $newItinerary->name = $oldItinerary->name . ' Copy';
            $newItinerary->created_at = now();
            $newItinerary->updated_at = now();
            $newItinerary->save();

            // 2. Duplicate itinerary destinations
            $newItinerary->destinations()->sync(
                $oldItinerary->destinations->pluck('id')->toArray()
            );

            // 3. Find old package
            $oldPackage = Package::where('itinerary_id', $oldItinerary->id)->first();

            if ($oldPackage) {

                // 4. Duplicate package
                $newPackage = $oldPackage->replicate();

                $newPackage->itinerary_id = $newItinerary->id;

                // If your package table has this spelling also
                if (isset($newPackage->itinery_id)) {
                    $newPackage->itinery_id = $newItinerary->id;
                }

                $newPackage->created_at = now();
                $newPackage->updated_at = now();
                $newPackage->save();

                // 5. Duplicate package day items
                $oldDayItems = PackageDayItem::where('package_id', $oldPackage->id)->get();

                foreach ($oldDayItems as $oldItem) {
                    $newItem = $oldItem->replicate();
                    $newItem->package_id = $newPackage->id;
                    $newItem->created_at = now();
                    $newItem->updated_at = now();
                    $newItem->save();
                }
            }

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Itinerary duplicated successfully',
                'id' => $newItinerary->id
            ]);
        } catch (\Exception $e) {

            DB::rollBack();

            Log::error('Duplicate itinerary failed: ' . $e->getMessage());

            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
    public function archive($id)
    {
        try {

            $itinerary = Itinerary::findOrFail($id);

            $itinerary->update([
                'status' => 3
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Itinerary archived successfully'
            ]);
        } catch (\Exception $e) {

            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
    public function unarchive($id)
    {
        try {

            $itinerary = Itinerary::findOrFail($id);

            $itinerary->update([
                'status' => 0
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Itinerary restored successfully'
            ]);
        } catch (\Exception $e) {

            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
    public function markAccepted(Request $request, $id)
    {
        $itinerary = Itinerary::findOrFail($id);
        $package = Package::where('itinerary_id', $itinerary->id)->firstOrFail();
        $availableOptions = DB::table('package_day_item_hotels')
            ->join('package_day_items', 'package_day_items.id', '=', 'package_day_item_hotels.package_day_item_id')
            ->where('package_day_items.package_id', $package->id)
            ->whereNotNull('package_day_item_hotels.hotel_options')
            ->distinct()
            ->pluck('package_day_item_hotels.hotel_options')
            ->map(fn ($option) => (int) $option)
            ->filter(fn ($option) => $option >= 1 && $option <= 255)
            ->unique()
            ->values()
            ->all();

        if (empty($availableOptions)) {
            $availableOptions = [1];
        }

        $request->validate([
            'hotel_options' => ['required', 'integer', 'in:' . implode(',', $availableOptions)],
        ]);

        $confirmedOption = (int) $request->hotel_options;
        DB::beginTransaction();

        try {
            $queryId = $itinerary->queryId;

            $alternativeItemIds = DB::table('package_day_items')
                ->join('package_day_item_hotels', 'package_day_item_hotels.package_day_item_id', '=', 'package_day_items.id')
                ->where('package_day_items.package_id', $package->id)
                ->whereRaw('LOWER(package_day_items.type) = ?', ['accommodation'])
                ->whereNotNull('package_day_item_hotels.hotel_options')
                ->where('package_day_item_hotels.hotel_options', '!=', (string) $confirmedOption)
                ->distinct()
                ->pluck('package_day_items.id');

            if ($alternativeItemIds->isNotEmpty()) {
                DB::table('package_day_item_hotels')
                    ->whereIn('package_day_item_id', $alternativeItemIds)
                    ->delete();

                PackageDayItem::whereIn('id', $alternativeItemIds)->delete();
            }

            /* Reset all itineraries of this query */
            Itinerary::where('queryId', $queryId)
            ->where('status', '!=', 3)
            ->update([
                'status' => 0,
            ]);

            /* Mark selected itinerary accepted */
            $itinerary->update([
                'status' => 1,
            'accepted_hotel_option' => $confirmedOption,
        ]);

            Query::where('id', $queryId)->update([
                'statusId' => 5,
            ]);

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Itinerary confirmed successfully',
                'redirect_url' => route('itineraries.show', $itinerary->id),
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function finalItinerary(String $id)
    {
        $itinerary = Itinerary::with([
            'queryData',
            'packageTheme',
            'packages',
        ])->findOrFail($id);
        $itineraryCoverImage = $itinerary->media()
            ->where('collection', 'itinerary_images')
            ->get()
            ->first(fn (Media $image) => (bool) data_get($image->custom_properties, 'is_cover'))
            ?->path;

        $package = $itinerary->packages->sortByDesc('id')->first();
        $pricingItems = PackageDayItem::with(['hotels', 'hotelDetail', 'price'])
            ->whereIn('package_id', $itinerary->packages->pluck('id'))
            ->whereNotIn('type', ['daydetail', 'null', ''])
            ->whereNotNull('type')
            ->get();
        $priceTotals = app(ItineraryPricingService::class)->calculateHotelOptionTotals(
            $pricingItems,
            9,
            10,
            0,
            10,
            74,
            0
        )['optionTotals'];
        $selectedPriceOption = $itinerary->accepted_hotel_option
            ?? array_key_first($priceTotals);
        $packageTotal = $selectedPriceOption !== null
            ? ($priceTotals[$selectedPriceOption] ?? null)
            : null;

        $dayItems = $package
            ? $package->dayItems()
                ->with([
                    'destination',
                    'activity',
                    'hotelDetail.hotel',
                    'flightDetail',
                    'transportationMaster',
                ])
                ->where('status', 1)
                ->selectedForAcceptance($itinerary->accepted_hotel_option)
                ->orderBy('day')
                ->orderBy('day_order')
                ->get()
                ->groupBy('day')
            : collect();
        $countryCode = auth()->user()?->user_country ?? config('crm.default_country_code');
        $packageSettings = AppSetting::where('country_code', $countryCode)
            ->where('group_name', 'package_inclusions')
            ->pluck('value', 'key_name');
        $organisationSettings = AppSetting::where('country_code', $countryCode)
            ->where('group_name', 'organisation')
            ->pluck('value', 'key_name');
        $packageComments = $package
            ? PackageComment::where('packageid', $package->id)->latest()->get()
            : collect();

        return view('itinerary.final-itinerary', compact(
            'itinerary',
            'package',
            'dayItems',
            'packageSettings',
            'organisationSettings',
            'packageComments',
            'selectedPriceOption',
            'packageTotal',
            'itineraryCoverImage'
        ));
    }

    public function insertItinerary(Request $request)
    {
        $queryId = $request->query('queryId');

        $itineraries = Itinerary::with(['destinations', 'addedBy'])
            ->where('queryId', 0)
            ->latest()
            ->paginate(20);

        return view('itinerary.popups.insert-itinerary', compact('itineraries', 'queryId'));
    }

    public function insertToQuery(Request $request, Itinerary $itinerary)
    {
        try {

            $validated = $request->validate([
                'queryId' => 'required|exists:queries,id',
            ]);
            // dd( $validated);
            DB::beginTransaction();

            $userId = auth()->id();
            $queryId = (int) $validated['queryId'];
            // dd($queryId);
            $itinerary->load([
                'destinations',
                'packages.dayItems.hotelDetail',
                'packages.dayItems.flightDetail',
            ]);

            $newItinerary = $itinerary->replicate();
            $newItinerary->queryId = $queryId;
            $newItinerary->name = $itinerary->name;
            $newItinerary->status = 0;
            $newItinerary->created_by = $userId;
            $newItinerary->created_at = now();
            $newItinerary->updated_at = now();
            $newItinerary->save();

            $destinationIds = $itinerary->destinations->pluck('id')->toArray();
            $newItinerary->destinations()->sync($destinationIds);

            foreach ($itinerary->packages as $package) {

                $newPackage = $package->replicate();
                $newPackage->itinerary_id = $newItinerary->id;
                $newPackage->created_by = $userId;
                $newPackage->created_at = now();
                $newPackage->updated_at = now();

                if (isset($newPackage->itinery_id)) {
                    $newPackage->itinery_id = $newItinerary->id;
                }

                $newPackage->save();

                foreach ($package->dayItems as $dayItem) {

                    $newItem = $dayItem->replicate();
                    $newItem->package_id = $newPackage->id;
                    $newItem->created_by = $userId;
                    $newItem->created_at = now();
                    $newItem->updated_at = now();
                    $newItem->save();

                    if ($dayItem->hotelDetail) {
                        $newHotelDetail = $dayItem->hotelDetail->replicate();
                        $newHotelDetail->package_day_item_id = $newItem->id;
                        // $newHotelDetail->created_by = $userId;
                        $newHotelDetail->created_at = now();
                        $newHotelDetail->updated_at = now();
                        $newHotelDetail->save();
                    }

                    if ($dayItem->flightDetail) {
                        $newFlightDetail = $dayItem->flightDetail->replicate();
                        $newFlightDetail->package_day_item_id = $newItem->id;
                        // $newFlightDetail->created_by = $userId;
                        $newFlightDetail->created_at = now();
                        $newFlightDetail->updated_at = now();
                        $newFlightDetail->save();
                    }
                }
            }

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Itinerary inserted successfully.',
                'redirect' => url('queries/' . $queryId . '?tab=proposals')
            ]);
        } catch (\Exception $e) {

            DB::rollBack();

            Log::error('Insert itinerary failed', [
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
            ]);

            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
