<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\Hotel;
use App\Models\Admin\Destination;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class HotelController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $query = Hotel::with('destination');

        // Search
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('resort_name', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%");
            });
        }

        // Filter by destination
        if ($request->has('destination') && $request->destination != '') {
            $query->where('destination_id', $request->destination);
        }

        // Filter by featured
        if ($request->has('featured') && $request->featured != '') {
            $query->where('is_featured', $request->featured === '1');
        }

        $hotels = $query->latest()->paginate(10);
        $destinations = Destination::all();

        return view('admin.hotels.index', compact('hotels', 'destinations'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $destinations = Destination::all();
        return view('admin.hotels.create', compact('destinations'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'destination_id' => 'required|exists:destinations,id',
            'name' => 'required|string|max:255',
            'resort_name' => 'nullable|string|max:255',
            'address' => 'required|string',
            'description' => 'nullable|string',
            'amenities' => 'nullable|array',
            'amenities.*' => 'required|string|max:255',
            'photos.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'photo_urls' => 'nullable|string',
            'price_per_night' => 'nullable|numeric|min:0',
            'contact_email' => 'nullable|email|max:255',
            'contact_phone' => 'nullable|string|max:255',
            'website' => 'nullable|url|max:255',
            'is_featured' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Process photos
        $photos = [];

        // Process photos from file uploads
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                $path = $photo->store('hotels', 'public');
                $photos[] = Storage::url($path);
            }
        }

        // Process photos from URLs if no files uploaded
        if (empty($photos) && !empty($request->photo_urls)) {
            $urls = explode("\n", $request->photo_urls);
            $urls = array_map('trim', $urls);
            $urls = array_filter($urls);
            $photos = $urls;
        }

        // Create hotel
        $hotel = Hotel::create([
            'destination_id' => $request->destination_id,
            'name' => $request->name,
            'resort_name' => $request->resort_name,
            'address' => $request->address,
            'description' => $request->description,
            'amenities' => json_encode($request->amenities ?? []),
            'photos' => json_encode($photos),
            'price_per_night' => $request->price_per_night,
            'contact_email' => $request->contact_email,
            'contact_phone' => $request->contact_phone,
            'website' => $request->website,
            'is_featured' => $request->is_featured ?? false,
        ]);

        return redirect()
            ->route('admin.hotels.index')
            ->with('success', 'Hotel created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Admin\Hotel  $hotel
     * @return \Illuminate\Http\Response
     */
    public function show(Hotel $hotel)
    {
        return redirect()->route('admin.hotels.edit', $hotel);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Admin\Hotel  $hotel
     * @return \Illuminate\Http\Response
     */
    public function edit(Hotel $hotel)
    {
        $destinations = Destination::all();
        return view('admin.hotels.edit', compact('hotel', 'destinations'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Admin\Hotel  $hotel
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Hotel $hotel)
    {
        $validator = Validator::make($request->all(), [
            'destination_id' => 'required|exists:destinations,id',
            'name' => 'required|string|max:255',
            'resort_name' => 'nullable|string|max:255',
            'address' => 'required|string',
            'description' => 'nullable|string',
            'amenities' => 'nullable|array',
            'amenities.*' => 'required|string|max:255',
            'photos' => 'nullable|array',
            'photos.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'photo_urls' => 'nullable|string',
            'price_per_night' => 'nullable|numeric|min:0',
            'contact_email' => 'nullable|email|max:255',
            'contact_phone' => 'nullable|string|max:255',
            'website' => 'nullable|url|max:255',
            'is_featured' => 'nullable|boolean',
            'remove_photos' => 'nullable|array',
            'remove_photos.*' => 'nullable|integer',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Handle photos
        $photos = is_array($hotel->photos) ? $hotel->photos : (is_string($hotel->photos) ? json_decode($hotel->photos, true) : []);
        $photos = $photos ?? [];

        // Remove selected photos
        if ($request->has('remove_photos')) {
            foreach ($request->remove_photos as $index) {
                if (isset($photos[$index])) {
                    // Delete file if it's a local file
                    if (strpos($photos[$index], '/storage/') === 0) {
                        $oldPath = str_replace('/storage/', 'public/', $photos[$index]);
                        Storage::delete($oldPath);
                    }

                    unset($photos[$index]);
                }
            }
            $photos = array_values($photos); // Re-index array
        }

        // Add new photos from file upload
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                if ($photo->isValid()) {
                    $path = $photo->store('hotels', 'public');
                    $photos[] = Storage::url($path);
                }
            }
        }

        // Add new photos from URLs
        if ($request->filled('photo_urls')) {
            $urls = explode("\n", $request->photo_urls);
            $urls = array_map('trim', $urls);
            $urls = array_filter($urls);

            foreach ($urls as $url) {
                $photos[] = $url;
            }
        }

        // Update hotel
        $hotel->update([
            'destination_id' => $request->destination_id,
            'name' => $request->name,
            'resort_name' => $request->resort_name,
            'address' => $request->address,
            'description' => $request->description,
            'amenities' => json_encode($request->amenities ?? []),
            'photos' => json_encode($photos),
            'price_per_night' => $request->price_per_night,
            'contact_email' => $request->contact_email,
            'contact_phone' => $request->contact_phone,
            'website' => $request->website,
            'is_featured' => $request->is_featured ?? false,
        ]);

        return redirect()
            ->route('admin.hotels.index')
            ->with('success', 'Hotel updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Admin\Hotel  $hotel
     * @return \Illuminate\Http\Response
     */
    public function destroy(Hotel $hotel)
    {
        // Delete associated photos if they're local files
        $photos = json_decode($hotel->photos, true) ?? [];
        foreach ($photos as $photo) {
            if (strpos($photo, '/storage/') === 0) {
                $path = str_replace('/storage/', 'public/', $photo);
                Storage::delete($path);
            }
        }

        $hotel->delete();

        return redirect()
            ->route('admin.hotels.index')
            ->with('success', 'Hotel deleted successfully.');
    }
}