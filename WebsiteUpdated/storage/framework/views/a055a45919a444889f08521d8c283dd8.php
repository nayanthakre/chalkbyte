<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('header', null, []); ?> 
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center space-x-3">
                <a href="<?php echo e(route('dashboard')); ?>" 
                   class="inline-flex items-center p-2 rounded-lg text-gray-500 hover:text-gray-700 hover:bg-gray-100 transition"
                   title="Back to layout">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                </a>
                <div>
                    <h2 class="font-bold text-2xl text-gray-900 leading-tight flex items-center space-x-3">
                        <span>Plot #<?php echo e($plot->plot_no); ?></span>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold border <?php echo e($plot->status_badge_class); ?>">
                            <span class="w-1.5 h-1.5 rounded-full mr-1.5" style="background-color: <?php echo e($plot->status_color); ?>;"></span>
                            <?php echo e(ucfirst($plot->status)); ?>

                        </span>
                    </h2>
                    <p class="text-sm text-gray-500 mt-0.5"><?php echo e($plot->phase ?? 'Unassigned Phase'); ?> • Site Layout Overview</p>
                </div>
            </div>

            <!-- Header Action Buttons -->
            <div class="flex items-center space-x-2 sm:space-x-3">
                <!-- Back to Layout Link -->
                <a href="<?php echo e(route('dashboard')); ?>" 
                   class="inline-flex items-center px-3.5 py-2 border border-gray-300 text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 shadow-sm transition">
                    <svg class="w-4 h-4 mr-1.5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
                    </svg>
                    Back to Layout
                </a>

                <!-- Edit Button -->
                <a href="<?php echo e(route('plots.edit', $plot)); ?>" 
                   class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-lg shadow-sm transition">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    Edit Plot
                </a>
            </div>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="py-6 sm:py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Quick Status Change Bar -->
            <div class="bg-white rounded-xl p-4 border border-gray-200 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="flex items-center space-x-2">
                    <span class="text-sm text-gray-500 font-medium">Quick Status Action:</span>
                    <span class="text-sm font-bold text-gray-800">Current is <span class="capitalize"><?php echo e($plot->status); ?></span></span>
                </div>

                <div class="flex items-center space-x-2">
                    <?php if($plot->status !== 'available'): ?>
                        <form method="POST" action="<?php echo e(route('plots.update-status', $plot)); ?>" onsubmit="return confirm('Change status of Plot #<?php echo e($plot->plot_no); ?> to Available?');">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('PATCH'); ?>
                            <input type="hidden" name="status" value="available">
                            <button type="submit" 
                                    class="inline-flex items-center px-3.5 py-1.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-sm font-semibold rounded-lg border border-emerald-300 transition">
                                <svg class="w-4 h-4 mr-1 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                Mark as Available
                            </button>
                        </form>
                    <?php endif; ?>

                    <?php if($plot->status !== 'booked'): ?>
                        <form method="POST" action="<?php echo e(route('plots.update-status', $plot)); ?>" onsubmit="return confirm('Change status of Plot #<?php echo e($plot->plot_no); ?> to Booked?');">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('PATCH'); ?>
                            <input type="hidden" name="status" value="booked">
                            <button type="submit" 
                                    class="inline-flex items-center px-3.5 py-1.5 bg-amber-50 hover:bg-amber-100 text-amber-700 text-sm font-semibold rounded-lg border border-amber-300 transition">
                                <svg class="w-4 h-4 mr-1 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Mark as Booked
                            </button>
                        </form>
                    <?php endif; ?>

                    <?php if($plot->status !== 'sold'): ?>
                        <form method="POST" action="<?php echo e(route('plots.update-status', $plot)); ?>" onsubmit="return confirm('Change status of Plot #<?php echo e($plot->plot_no); ?> to Sold?');">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('PATCH'); ?>
                            <input type="hidden" name="status" value="sold">
                            <button type="submit" 
                                    class="inline-flex items-center px-3.5 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-700 text-sm font-semibold rounded-lg border border-rose-300 transition">
                                <svg class="w-4 h-4 mr-1 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Mark as Sold
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Primary Plot Card -->
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                <!-- Card Header -->
                <div class="px-6 py-5 bg-gradient-to-r from-gray-50 to-white border-b border-gray-200 flex flex-wrap items-center justify-between gap-4">
                    <div class="flex items-center space-x-3">
                        <div class="w-12 h-12 rounded-xl bg-indigo-50 border border-indigo-200 flex items-center justify-center text-indigo-700 font-extrabold text-xl shadow-xs">
                            <?php echo e($plot->plot_no); ?>

                        </div>
                        <div>
                            <div class="text-xs font-semibold uppercase tracking-wider text-gray-500">Property Details</div>
                            <h3 class="text-xl font-bold text-gray-900">Plot <?php echo e($plot->plot_no); ?></h3>
                        </div>
                    </div>

                    <div class="flex items-center space-x-4">
                        <div class="text-right">
                            <div class="text-xs text-gray-500 uppercase font-medium">Estimated Price</div>
                            <div class="text-2xl font-extrabold text-emerald-600"><?php echo e($plot->formatted_price); ?></div>
                        </div>
                    </div>
                </div>

                <!-- Card Body -->
                <div class="p-6 sm:p-8 space-y-8">
                    <!-- Dimension & Valuation Section -->
                    <div>
                        <h4 class="text-xs font-bold uppercase tracking-wider text-gray-400 mb-4 flex items-center">
                            <span class="mr-2">📐</span> Specifications & Pricing
                        </h4>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                            <div class="p-4 rounded-xl bg-gray-50 border border-gray-200">
                                <div class="text-xs text-gray-500 font-medium">Phase</div>
                                <div class="text-base font-bold text-gray-900 mt-1"><?php echo e($plot->phase ?? 'N/A'); ?></div>
                            </div>

                            <div class="p-4 rounded-xl bg-gray-50 border border-gray-200">
                                <div class="text-xs text-gray-500 font-medium">Area (Sq. Ft.)</div>
                                <div class="text-base font-bold text-gray-900 mt-1">
                                    <?php echo e($plot->area_sqft ? number_format($plot->area_sqft, 2) . ' sq.ft' : '—'); ?>

                                </div>
                            </div>

                            <div class="p-4 rounded-xl bg-gray-50 border border-gray-200">
                                <div class="text-xs text-gray-500 font-medium">Area (Sq. Yd.)</div>
                                <div class="text-base font-bold text-gray-900 mt-1">
                                    <?php echo e($plot->area_sqyd ? number_format($plot->area_sqyd, 2) . ' sq.yd' : '—'); ?>

                                </div>
                            </div>

                            <div class="p-4 rounded-xl bg-gray-50 border border-gray-200">
                                <div class="text-xs text-gray-500 font-medium">Status</div>
                                <div class="mt-1">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold border <?php echo e($plot->status_badge_class); ?>">
                                        <?php echo e(ucfirst($plot->status)); ?>

                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Buyer & Allocation Details -->
                    <div class="border-t border-gray-200 pt-6">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-gray-400 mb-4 flex items-center">
                            <span class="mr-2">👤</span> Buyer & Allocation Information
                        </h4>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-xs font-medium text-gray-500 uppercase">Owner / Buyer Name</label>
                                    <div class="mt-1 text-sm font-semibold text-gray-900 bg-gray-50 p-3 rounded-lg border border-gray-200">
                                        <?php echo e($plot->buyer_name ?: 'No buyer assigned yet'); ?>

                                    </div>
                                </div>

                                <div>
                                    <label class="block text-xs font-medium text-gray-500 uppercase">Booking / Registration Date</label>
                                    <div class="mt-1 text-sm font-semibold text-gray-900 bg-gray-50 p-3 rounded-lg border border-gray-200">
                                        <?php echo e($plot->booking_date ? $plot->booking_date->format('d M, Y') : 'No booking date recorded'); ?>

                                    </div>
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-gray-500 uppercase">Address / Contact Details</label>
                                <div class="mt-1 text-sm text-gray-800 bg-gray-50 p-3 rounded-lg border border-gray-200 min-h-[96px] whitespace-pre-line">
                                    <?php echo e($plot->address ?: 'No address specified'); ?>

                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Notes Section -->
                    <div class="border-t border-gray-200 pt-6">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-gray-400 mb-3 flex items-center">
                            <span class="mr-2">📝</span> Administrative Notes & Remarks
                        </h4>
                        <div class="p-4 rounded-xl bg-amber-50/50 border border-amber-200 text-sm text-gray-800 whitespace-pre-line min-h-[72px]">
                            <?php echo e($plot->notes ?: 'No special administrative notes recorded for this plot.'); ?>

                        </div>
                    </div>

                    <!-- Layout Location Map Spotlight -->
                    <?php if(!empty($plot->map_coords['center'])): ?>
                        <div class="border-t border-gray-200 pt-6">
                            <div class="flex items-center justify-between mb-3">
                                <h4 class="text-xs font-bold uppercase tracking-wider text-gray-400 flex items-center">
                                    <span class="mr-2">📍</span> Layout Location Spotlight
                                </h4>
                                <a href="<?php echo e(route('dashboard')); ?>" class="text-xs text-indigo-600 hover:text-indigo-800 font-semibold">
                                    Open Full Layout Map →
                                </a>
                            </div>

                            <div class="relative rounded-xl overflow-hidden border border-gray-200 shadow-inner bg-gray-50" style="max-height: 280px;">
                                <div class="relative w-full" style="aspect-ratio: 1024 / 980;">
                                    <img src="<?php echo e(asset('images/layout.jpeg')); ?>" class="w-full h-full object-cover select-none pointer-events-none" alt="Map Spotlight" />
                                    <svg viewBox="0 0 1024 980" preserveAspectRatio="none" class="absolute inset-0 w-full h-full pointer-events-none">
                                        <?php if(!empty($plot->map_coords['points_str'])): ?>
                                            <polygon points="<?php echo e($plot->map_coords['points_str']); ?>"
                                                     style="fill: <?php echo e($plot->status_color); ?>; fill-opacity: 0.8; stroke: #ffffff; stroke-width: 3;" />
                                        <?php endif; ?>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                </div>

                <!-- Card Footer -->
                <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex flex-wrap items-center justify-between text-xs text-gray-500 gap-3">
                    <div>
                        <span>Last updated: <?php echo e($plot->updated_at ? $plot->updated_at->diffForHumans() : 'Recently'); ?></span>
                    </div>
                    <div class="flex items-center space-x-4">
                        <a href="<?php echo e(route('plots.edit', $plot)); ?>" class="font-semibold text-indigo-600 hover:text-indigo-800">
                            Edit All Details
                        </a>
                        <span>•</span>
                        <a href="<?php echo e(route('dashboard')); ?>" class="font-semibold text-gray-600 hover:text-gray-900">
                            Return to Layout Dashboard
                        </a>
                    </div>
                </div>

            </div>

        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>

<?php /**PATH D:\OneDrive\Desktop\BoyCharactor3D\WebsiteUpdated\resources\views/plots/show.blade.php ENDPATH**/ ?>