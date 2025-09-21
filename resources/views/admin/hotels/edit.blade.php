@extends('layouts.admin')

@section('title', 'Edit Hotel')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Edit Hotel</h1>
        <a href="{{ route('admin.hotels.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-medium py-2 px-4 rounded-lg flex items-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Back to List
        </a>
    </div>

    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <form method="POST" action="{{ route('admin.hotels.update', $hotel->id) }}" enctype="multipart/form-data" class="p-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="col-span-2">
                    <h2 class="text-xl font-semibold text-gray-800 mb-4">Basic Information</h2>
                </div>

                <!-- Destination -->
                <div>
                    <label for="destination_id" class="block text-sm font-medium text-gray-700 mb-1">Destination <span class="text-red-500">*</span></label>
                    <select name="destination_id" id="destination_id" required class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                        <option value="">Select Destination</option>
                        @foreach($destinations as $destination)
                            <option value="{{ $destination->id }}" {{ old('destination_id', $hotel->destination_id) == $destination->id ? 'selected' : '' }}>{{ $destination->name }}</option>
                        @endforeach
                    </select>
                    @error('destination_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Name -->
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Hotel Name <span class="text-red-500">*</span></label>
                    <input type="text" name="name" id="name" value="{{ old('name', $hotel->name) }}" required class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Resort Name -->
                <div>
                    <label for="resort_name" class="block text-sm font-medium text-gray-700 mb-1">Resort Name</label>
                    <input type="text" name="resort_name" id="resort_name" value="{{ old('resort_name', $hotel->resort_name) }}" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                    @error('resort_name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Address -->
                <div class="col-span-2">
                    <label for="address" class="block text-sm font-medium text-gray-700 mb-1">Address <span class="text-red-500">*</span></label>
                    <textarea name="address" id="address" rows="3" required class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50">{{ old('address', $hotel->address) }}</textarea>
                    @error('address')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Description -->
                <div class="col-span-2">
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                    <textarea name="description" id="description" rows="4" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50">{{ old('description', $hotel->description) }}</textarea>
                    @error('description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="col-span-2">
                    <h2 class="text-xl font-semibold text-gray-800 mb-4 mt-4">Amenities</h2>
                </div>

                <!-- Amenities -->
                <div class="col-span-2" id="amenities-container">
                    <label for="amenities" class="block text-sm font-medium text-gray-700 mb-1">Amenities</label>

                    <div class="space-y-2" id="amenities-list">
                        @php
                            $amenities = is_array($hotel->amenities)
                                ? $hotel->amenities
                                : json_decode($hotel->amenities ?? '[]');
                        @endphp

                        @foreach($amenities as $index => $amenity)
                            <div class="amenity-item flex items-center">
                                <input type="text" name="amenities[]" value="{{ $amenity }}" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                                <button type="button" class="remove-amenity ml-2 text-red-500 hover:text-red-700" {{ count($amenities) > 1 ? '' : 'style=display:none' }}>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </div>
                        @endforeach
                    </div>

                    <button type="button" id="add-amenity" class="mt-2 inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded-md text-blue-700 bg-blue-100 hover:bg-blue-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                        </svg>
                        Add Amenity
                    </button>

                    @error('amenities')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    @error('amenities.*')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="col-span-2">
                    <h2 class="text-xl font-semibold text-gray-800 mb-4 mt-4">Photos</h2>
                </div>

                <!-- Current Photos -->
                <div class="col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Current Photos</label>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-1 mb-3">
                        @php
                            $hotelPhotos = is_array($hotel->photos)
                                ? $hotel->photos
                                : json_decode($hotel->photos ?? '[]');
                        @endphp

                        @foreach($hotelPhotos as $index => $photo)
                            <div class="relative group">
                                <img src="{{ $photo }}" alt="Hotel photo {{ $index + 1 }}" class="h-32 w-full object-cover rounded-lg border border-gray-200">
                                <div class="absolute inset-0 bg-black bg-opacity-40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 rounded-lg flex items-center justify-center">
                                    <input type="checkbox" name="remove_photos[]" value="{{ $index }}" id="remove_photos_{{ $index }}" class="mr-2">
                                    <label for="remove_photos_{{ $index }}" class="text-white text-sm cursor-pointer">Remove</label>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Photos Update -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="photos" class="block text-sm font-medium text-gray-700 mb-1">Upload New Photos</label>
                            <input type="file" name="photos[]" id="photos" accept="image/*" multiple class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                        </div>
                        <div>
                            <label for="photo_urls" class="block text-sm font-medium text-gray-700 mb-1">Or Enter Photo URLs (one per line)</label>
                            <textarea name="photo_urls" id="photo_urls" rows="3" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50" placeholder="Enter photo URLs, one per line">{{ old('photo_urls') }}</textarea>
                        </div>
                    </div>
                    <p class="mt-1 text-xs text-gray-500">You can either upload files or provide photo URLs</p>
                    @error('photos')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    @error('photos.*')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    @error('photo_urls')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="col-span-2">
                    <h2 class="text-xl font-semibold text-gray-800 mb-4 mt-4">Pricing & Contact</h2>
                </div>

                <!-- Price per night -->
                <div>
                    <label for="price_per_night" class="block text-sm font-medium text-gray-700 mb-1">Price per Night ($)</label>
                    <input type="number" name="price_per_night" id="price_per_night" value="{{ old('price_per_night', $hotel->price_per_night) }}" step="0.01" min="0" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                    @error('price_per_night')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Contact Email -->
                <div>
                    <label for="contact_email" class="block text-sm font-medium text-gray-700 mb-1">Contact Email</label>
                    <input type="email" name="contact_email" id="contact_email" value="{{ old('contact_email', $hotel->contact_email) }}" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                    @error('contact_email')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Contact Phone -->
                <div>
                    <label for="contact_phone" class="block text-sm font-medium text-gray-700 mb-1">Contact Phone</label>
                    <input type="text" name="contact_phone" id="contact_phone" value="{{ old('contact_phone', $hotel->contact_phone) }}" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                    @error('contact_phone')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Website -->
                <div>
                    <label for="website" class="block text-sm font-medium text-gray-700 mb-1">Website</label>
                    <input type="url" name="website" id="website" value="{{ old('website', $hotel->website) }}" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                    @error('website')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Featured -->
                <div class="col-span-2">
                    <div class="flex items-center">
                        <input type="checkbox" name="is_featured" id="is_featured" value="1" {{ old('is_featured', $hotel->is_featured) ? 'checked' : '' }} class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                        <label for="is_featured" class="ml-2 block text-sm text-gray-900">
                            Mark as featured hotel
                        </label>
                    </div>
                    @error('is_featured')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="col-span-2 border-t border-gray-200 pt-6 mt-4">
                    <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        Update Hotel
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Amenities dynamic fields
        const addAmenityButton = document.getElementById('add-amenity');
        const amenitiesList = document.getElementById('amenities-list');

        // Add event listeners to existing remove buttons
        document.querySelectorAll('.remove-amenity').forEach(button => {
            button.addEventListener('click', function() {
                this.closest('.amenity-item').remove();

                // Hide remove buttons if there's only one amenity left
                const remainingAmenities = document.querySelectorAll('.amenity-item');
                if (remainingAmenities.length === 1) {
                    document.querySelector('.remove-amenity').style.display = 'none';
                }
            });
        });

        addAmenityButton.addEventListener('click', function() {
            const amenityInputs = document.querySelectorAll('.amenity-item');

            // Show remove buttons if there's more than one amenity
            if (amenityInputs.length > 0) {
                document.querySelectorAll('.remove-amenity').forEach(button => {
                    button.style.display = 'block';
                });
            }

            // Create new amenity input
            const newAmenity = document.createElement('div');
            newAmenity.className = 'amenity-item flex items-center';
            newAmenity.innerHTML = `
                <input type="text" name="amenities[]" placeholder="Enter an amenity (e.g., WiFi, Pool, Spa)" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                <button type="button" class="remove-amenity ml-2 text-red-500 hover:text-red-700">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                </button>
            `;

            amenitiesList.appendChild(newAmenity);

            // Add event listener to the new remove button
            newAmenity.querySelector('.remove-amenity').addEventListener('click', function() {
                newAmenity.remove();

                // Hide remove buttons if there's only one amenity left
                const remainingAmenities = document.querySelectorAll('.amenity-item');
                if (remainingAmenities.length === 1) {
                    document.querySelector('.remove-amenity').style.display = 'none';
                }
            });
        });
    });
</script>
@endpush