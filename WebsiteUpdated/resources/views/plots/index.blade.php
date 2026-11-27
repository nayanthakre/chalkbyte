<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="font-bold text-2xl text-gray-900 leading-tight">
                    {{ __('Plots Directory') }}
                </h2>
                <p class="text-sm text-gray-500 mt-1">Search, filter, inspect and manage all project plots</p>
            </div>
            <div>
                <a href="{{ route('dashboard') }}" 
                   class="inline-flex items-center px-4 py-2 bg-white hover:bg-gray-50 text-gray-700 text-sm font-semibold rounded-lg border border-gray-300 shadow-sm transition">
                    <svg class="w-4 h-4 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
                    </svg>
                    Switch to Layout Map View
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6 sm:py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Filter & Search Card -->
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-4 sm:p-6">
                <form method="GET" action="{{ route('plots.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 items-end">
                    <!-- Search input -->
                    <div>
                        <label for="search" class="block text-xs font-semibold uppercase text-gray-500 mb-1">Search</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </div>
                            <input type="text" 
                                   name="search" 
                                   id="search" 
                                   value="{{ request('search') }}" 
                                   placeholder="Plot #, Buyer, Address..." 
                                   class="w-full pl-9 rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm shadow-xs" />
                        </div>
                    </div>

                    <!-- Status Filter -->
                    <div>
                        <label for="status" class="block text-xs font-semibold uppercase text-gray-500 mb-1">Status</label>
                        <select name="status" id="status" class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm shadow-xs">
                            <option value="">All Statuses</option>
                            <option value="available" {{ request('status') === 'available' ? 'selected' : '' }}>Available ({{ $counts['available'] }})</option>
                            <option value="booked" {{ request('status') === 'booked' ? 'selected' : '' }}>Booked ({{ $counts['booked'] }})</option>
                            <option value="sold" {{ request('status') === 'sold' ? 'selected' : '' }}>Sold ({{ $counts['sold'] }})</option>
                        </select>
                    </div>

                    <!-- Phase Filter -->
                    <div>
                        <label for="phase" class="block text-xs font-semibold uppercase text-gray-500 mb-1">Phase</label>
                        <select name="phase" id="phase" class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm shadow-xs">
                            <option value="">All Phases</option>
                            @foreach ($phases as $p)
                                <option value="{{ $p }}" {{ request('phase') === $p ? 'selected' : '' }}>{{ $p }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Action buttons -->
                    <div class="flex items-center space-x-2">
                        <button type="submit" 
                                class="flex-1 inline-flex justify-center items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-lg shadow-sm transition">
                            Filter
                        </button>
                        @if (request()->hasAny(['search', 'status', 'phase']))
                            <a href="{{ route('plots.index') }}" 
                               class="inline-flex items-center px-3 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium rounded-lg transition"
                               title="Clear Filters">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <!-- Plots Table Card -->
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-200 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                <th class="py-3.5 px-4 sm:px-6">Plot No</th>
                                <th class="py-3.5 px-4">Phase</th>
                                <th class="py-3.5 px-4">Area</th>
                                <th class="py-3.5 px-4">Price (₹)</th>
                                <th class="py-3.5 px-4">Status</th>
                                <th class="py-3.5 px-4">Buyer / Booking</th>
                                <th class="py-3.5 px-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-sm text-gray-700">
                            @forelse ($plots as $plot)
                                <tr class="hover:bg-gray-50/80 transition group">
                                    <td class="py-3.5 px-4 sm:px-6">
                                        <a href="{{ route('plots.show', $plot) }}" class="font-bold text-indigo-600 hover:text-indigo-900 flex items-center space-x-2">
                                            <span class="w-8 h-8 rounded-lg bg-indigo-50 border border-indigo-200 flex items-center justify-center text-xs font-extrabold text-indigo-700 group-hover:bg-indigo-600 group-hover:text-white transition">
                                                {{ $plot->plot_no }}
                                            </span>
                                            <span class="underline decoration-indigo-200 underline-offset-2">Plot #{{ $plot->plot_no }}</span>
                                        </a>
                                    </td>
                                    <td class="py-3.5 px-4 font-medium text-gray-600">
                                        {{ $plot->phase ?? '—' }}
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <div class="font-semibold text-gray-900">{{ $plot->area_sqft ? number_format($plot->area_sqft, 2) : '—' }} sq.ft</div>
                                        <div class="text-xs text-gray-400">{{ $plot->area_sqyd ? number_format($plot->area_sqyd, 2) . ' sq.yd' : '' }}</div>
                                    </td>
                                    <td class="py-3.5 px-4 font-bold text-gray-900">
                                        {{ $plot->formatted_price }}
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold border {{ $plot->status_badge_class }}">
                                            <span class="w-1.5 h-1.5 rounded-full mr-1.5" style="background-color: {{ $plot->status_color }};"></span>
                                            {{ ucfirst($plot->status) }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-4 text-xs">
                                        @if ($plot->buyer_name)
                                            <div class="font-semibold text-gray-900">{{ $plot->buyer_name }}</div>
                                            <div class="text-gray-400">{{ $plot->booking_date ? $plot->booking_date->format('d M, Y') : 'Date not set' }}</div>
                                        @else
                                            <span class="text-gray-400 italic">Available for booking</span>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-4 text-right">
                                        <div class="inline-flex items-center space-x-2">
                                            <a href="{{ route('plots.show', $plot) }}" 
                                               class="p-1.5 text-gray-500 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition"
                                               title="View Plot">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                </svg>
                                            </a>
                                            <a href="{{ route('plots.edit', $plot) }}" 
                                               class="p-1.5 text-gray-500 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition"
                                               title="Edit Plot">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="py-12 text-center text-gray-500">
                                        <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-gray-100 mb-3 text-gray-400">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                        </div>
                                        <div class="font-medium text-base text-gray-700">No plots found</div>
                                        <p class="text-xs text-gray-400 mt-1">Try modifying your search or filter criteria.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if ($plots->hasPages())
                    <div class="p-4 sm:px-6 bg-gray-50 border-t border-gray-200">
                        {{ $plots->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>

