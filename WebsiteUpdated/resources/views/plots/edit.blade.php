<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-3">
            <a href="{{ route('plots.show', $plot) }}" 
               class="inline-flex items-center p-2 rounded-lg text-gray-500 hover:text-gray-700 hover:bg-gray-100 transition"
               title="Cancel and return">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
            </a>
            <div>
                <h2 class="font-bold text-2xl text-gray-900 leading-tight">
                    Edit Plot #{{ $plot->plot_no }}
                </h2>
                <p class="text-sm text-gray-500 mt-0.5">Update property parameters, pricing, buyer info, and allocation status</p>
            </div>
        </div>
    </x-slot>

    <div class="py-6 sm:py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                <form method="POST" action="{{ route('plots.update', $plot) }}">
                    @csrf
                    @method('PUT')

                    <div class="p-6 sm:p-8 space-y-8">

                        <!-- Error Alert if any -->
                        @if ($errors->any())
                            <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-sm text-red-700">
                                <div class="font-semibold mb-1">Please correct the following errors:</div>
                                <ul class="list-disc list-inside space-y-0.5 text-xs">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <!-- Section 1: Plot Details -->
                        <div>
                            <h3 class="text-base font-bold text-gray-900 mb-4 pb-2 border-b border-gray-100 flex items-center">
                                <span class="mr-2">📐</span> Plot Identification & Specifications
                            </h3>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                                <!-- Plot No (Read-only / Identity) -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Plot Number</label>
                                    <input type="text" 
                                           disabled 
                                           value="{{ $plot->plot_no }}" 
                                           class="w-full rounded-lg bg-gray-100 border-gray-300 text-gray-600 font-bold cursor-not-allowed shadow-xs" />
                                    <p class="text-xs text-gray-400 mt-1">Unique plot identifier</p>
                                </div>

                                <!-- Phase -->
                                <div>
                                    <label for="phase" class="block text-sm font-medium text-gray-700 mb-1">Phase</label>
                                    <select id="phase" name="phase" class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-xs text-sm">
                                        <option value="Phase-1" {{ old('phase', $plot->phase) === 'Phase-1' ? 'selected' : '' }}>Phase-1 (Pink)</option>
                                        <option value="Phase-2" {{ old('phase', $plot->phase) === 'Phase-2' ? 'selected' : '' }}>Phase-2 (Purple)</option>
                                        <option value="Phase-3" {{ old('phase', $plot->phase) === 'Phase-3' ? 'selected' : '' }}>Phase-3 (Beige)</option>
                                        <option value="Phase-3 (Lane)" {{ old('phase', $plot->phase) === 'Phase-3 (Lane)' ? 'selected' : '' }}>Phase-3 (Lane)</option>
                                    </select>
                                    <x-input-error :messages="$errors->get('phase')" class="mt-1" />
                                </div>

                                <!-- Status -->
                                <div>
                                    <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Allocation Status <span class="text-red-500">*</span></label>
                                    <select id="status" name="status" required class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-xs text-sm font-semibold">
                                        <option value="available" {{ old('status', $plot->status) === 'available' ? 'selected' : '' }}>🟢 Available</option>
                                        <option value="booked" {{ old('status', $plot->status) === 'booked' ? 'selected' : '' }}>🟡 Booked</option>
                                        <option value="sold" {{ old('status', $plot->status) === 'sold' ? 'selected' : '' }}>🔴 Sold</option>
                                    </select>
                                    <x-input-error :messages="$errors->get('status')" class="mt-1" />
                                </div>
                            </div>
                        </div>

                        <!-- Section 2: Area & Pricing -->
                        <div>
                            <h3 class="text-base font-bold text-gray-900 mb-4 pb-2 border-b border-gray-100 flex items-center">
                                <span class="mr-2">💰</span> Area & Valuation
                            </h3>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                <!-- Area sqft -->
                                <div>
                                    <label for="area_sqft" class="block text-sm font-medium text-gray-700 mb-1">Area (Square Feet)</label>
                                    <div class="relative rounded-lg shadow-xs">
                                        <input type="number" 
                                               step="0.01" 
                                               min="0"
                                               name="area_sqft" 
                                               id="area_sqft" 
                                               value="{{ old('area_sqft', $plot->area_sqft) }}" 
                                               class="w-full rounded-lg border-gray-300 pr-16 focus:border-indigo-500 focus:ring-indigo-500 text-sm" 
                                               placeholder="1200.00" />
                                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-xs text-gray-400">
                                            sq. ft.
                                        </div>
                                    </div>
                                    <x-input-error :messages="$errors->get('area_sqft')" class="mt-1" />
                                    <p class="text-xs text-gray-400 mt-1">Sq. yards is automatically calculated as (Area / 9)</p>
                                </div>

                                <!-- Price -->
                                <div>
                                    <label for="price" class="block text-sm font-medium text-gray-700 mb-1">Total Price (in INR ₹)</label>
                                    <div class="relative rounded-lg shadow-xs">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-sm text-gray-400">
                                            ₹
                                        </div>
                                        <input type="number" 
                                               step="0.01" 
                                               min="0"
                                               name="price" 
                                               id="price" 
                                               value="{{ old('price', $plot->price) }}" 
                                               class="w-full rounded-lg border-gray-300 pl-8 focus:border-indigo-500 focus:ring-indigo-500 text-sm" 
                                               placeholder="2400000.00" />
                                    </div>
                                    <x-input-error :messages="$errors->get('price')" class="mt-1" />
                                    <p class="text-xs text-gray-400 mt-1">Formatted automatically with Indian numbering format (e.g. ₹ 24,00,000)</p>
                                </div>
                            </div>
                        </div>

                        <!-- Section 3: Buyer & Booking Details -->
                        <div>
                            <h3 class="text-base font-bold text-gray-900 mb-4 pb-2 border-b border-gray-100 flex items-center">
                                <span class="mr-2">👤</span> Buyer & Booking Details
                            </h3>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                <div>
                                    <label for="buyer_name" class="block text-sm font-medium text-gray-700 mb-1">Buyer / Owner Name</label>
                                    <input type="text" 
                                           name="buyer_name" 
                                           id="buyer_name" 
                                           value="{{ old('buyer_name', $plot->buyer_name) }}" 
                                           class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm shadow-xs" 
                                           placeholder="e.g. Rajesh Sharma" />
                                    <x-input-error :messages="$errors->get('buyer_name')" class="mt-1" />
                                </div>

                                <div>
                                    <label for="booking_date" class="block text-sm font-medium text-gray-700 mb-1">Booking Date</label>
                                    <input type="date" 
                                           name="booking_date" 
                                           id="booking_date" 
                                           value="{{ old('booking_date', $plot->booking_date ? $plot->booking_date->format('Y-m-d') : '') }}" 
                                           class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm shadow-xs" />
                                    <x-input-error :messages="$errors->get('booking_date')" class="mt-1" />
                                </div>

                                <div class="sm:col-span-2">
                                    <label for="address" class="block text-sm font-medium text-gray-700 mb-1">Buyer Address & Contact Details</label>
                                    <textarea name="address" 
                                              id="address" 
                                              rows="3" 
                                              class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm shadow-xs" 
                                              placeholder="Street address, City, State, Phone, Email...">{{ old('address', $plot->address) }}</textarea>
                                    <x-input-error :messages="$errors->get('address')" class="mt-1" />
                                </div>
                            </div>
                        </div>

                        <!-- Section 4: Notes -->
                        <div>
                            <h3 class="text-base font-bold text-gray-900 mb-4 pb-2 border-b border-gray-100 flex items-center">
                                <span class="mr-2">📝</span> Internal Notes & Remarks
                            </h3>

                            <div>
                                <textarea name="notes" 
                                          id="notes" 
                                          rows="4" 
                                          class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm shadow-xs" 
                                          placeholder="Enter internal administrative notes, token advance amounts, agreement terms...">{{ old('notes', $plot->notes) }}</textarea>
                                <x-input-error :messages="$errors->get('notes')" class="mt-1" />
                            </div>
                        </div>

                    </div>

                    <!-- Footer Action Buttons -->
                    <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex items-center justify-end space-x-3">
                        <a href="{{ route('plots.show', $plot) }}" 
                           class="px-4 py-2 text-sm font-medium text-gray-700 hover:text-gray-900 bg-white border border-gray-300 rounded-lg shadow-xs hover:bg-gray-50 transition">
                            Cancel
                        </a>
                        <button type="submit" 
                                class="px-6 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-lg shadow-sm hover:shadow transition">
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>

