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
            <div>
                <h2 class="font-bold text-2xl text-gray-900 leading-tight">
                    <?php echo e(__('Project Layout Map')); ?>

                </h2>
                <p class="text-sm text-gray-500 mt-1">Interactive master layout with real-time plot status & booking management</p>
            </div>
            <div class="flex items-center space-x-3">
                <a href="<?php echo e(route('plots.index')); ?>" 
                   class="inline-flex items-center px-4 py-2 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-sm font-semibold rounded-lg border border-indigo-200 transition">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                    </svg>
                    Browse All Plots Table
                </a>
            </div>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="py-4 sm:py-6" 
         x-data="{
            activePlot: null,
            plotDetails: {},
            tooltipX: 0,
            tooltipY: 0,
            showTooltip: false,

            setTooltip(e, plot) {
                this.plotDetails = plot;
                this.showTooltip = true;
                const container = this.$refs.mapContainer;
                const rect = container.getBoundingClientRect();
                this.tooltipX = e.clientX - rect.left;
                this.tooltipY = e.clientY - rect.top;
            },

            hideTooltip() {
                this.showTooltip = false;
            }
         }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">

            <!-- Summary KPI Cards -->
            <div class="grid grid-cols-2 md:grid-cols-5 gap-3 sm:gap-4">
                <!-- Total Plots -->
                <div class="bg-white rounded-xl p-3.5 border border-gray-200 shadow-xs flex items-center space-x-3">
                    <div class="p-2.5 bg-blue-50 text-blue-600 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                    </div>
                    <div>
                        <div class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Total Plots</div>
                        <div class="text-xl font-extrabold text-gray-900"><?php echo e($totalPlots); ?></div>
                    </div>
                </div>

                <!-- Available -->
                <div class="bg-white rounded-xl p-3.5 border border-gray-200 shadow-xs flex items-center space-x-3">
                    <div class="p-2.5 bg-emerald-50 text-emerald-600 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <div class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Available</div>
                        <div class="text-xl font-extrabold text-emerald-600"><?php echo e($availablePlots); ?></div>
                    </div>
                </div>

                <!-- Booked -->
                <div class="bg-white rounded-xl p-3.5 border border-gray-200 shadow-xs flex items-center space-x-3">
                    <div class="p-2.5 bg-amber-50 text-amber-600 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <div class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Booked</div>
                        <div class="text-xl font-extrabold text-amber-600"><?php echo e($bookedPlots); ?></div>
                    </div>
                </div>

                <!-- Sold -->
                <div class="bg-white rounded-xl p-3.5 border border-gray-200 shadow-xs flex items-center space-x-3">
                    <div class="p-2.5 bg-rose-50 text-rose-600 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <div>
                        <div class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Sold</div>
                        <div class="text-xl font-extrabold text-rose-600"><?php echo e($soldPlots); ?></div>
                    </div>
                </div>

                <!-- Total Booked Value -->
                <div class="col-span-2 md:col-span-1 bg-white rounded-xl p-3.5 border border-gray-200 shadow-xs flex items-center space-x-3">
                    <div class="p-2.5 bg-purple-50 text-purple-600 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <div>
                        <div class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Booked Value</div>
                        <div class="text-base font-extrabold text-purple-700 truncate" title="<?php echo e($formattedBookedValue); ?>"><?php echo e($formattedBookedValue); ?></div>
                    </div>
                </div>
            </div>

            <!-- Master Plan Card -->
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                
                <!-- Toolbar: Title + Legends -->
                <div class="p-3.5 sm:px-6 sm:py-4 border-b border-gray-200 bg-gray-50/90 flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center space-x-2">
                        <h3 class="font-bold text-gray-900 text-sm sm:text-base flex items-center">
                            <span>Master Site Layout Map</span>
                        </h3>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200">
                            Landscape Direction
                        </span>
                    </div>

                    <!-- Status Color Legends -->
                    <div class="flex items-center space-x-2 text-xs">
                        <div class="flex items-center space-x-1.5 bg-white px-3 py-1 rounded-full border border-gray-200 shadow-2xs">
                            <span class="w-3 h-3 rounded-full bg-emerald-500 inline-block"></span>
                            <span class="text-gray-700 font-medium">Available</span>
                        </div>
                        <div class="flex items-center space-x-1.5 bg-white px-3 py-1 rounded-full border border-gray-200 shadow-2xs">
                            <span class="w-3 h-3 rounded-full bg-amber-500 inline-block"></span>
                            <span class="text-gray-700 font-medium">Booked</span>
                        </div>
                        <div class="flex items-center space-x-1.5 bg-white px-3 py-1 rounded-full border border-gray-200 shadow-2xs">
                            <span class="w-3 h-3 rounded-full bg-rose-500 inline-block"></span>
                            <span class="text-gray-700 font-medium">Sold</span>
                        </div>
                    </div>
                </div>

                <!-- Full Layout Display Viewport (Full width, full height, NO cut-off, NO black borders) -->
                <div x-ref="mapContainer"
                     class="relative w-full bg-white select-none overflow-x-auto p-2 sm:p-4">
                    
                    <div class="w-full relative mx-auto" 
                         style="aspect-ratio: 1024 / 980; width: 100%;">
                        
                        <svg viewBox="0 0 1024 980" 
                             class="w-full h-full block select-none bg-white rounded-lg">
                            
                            <!-- Master Plan Layout Image in Exact User Direction (1024 x 980) -->
                            <image href="<?php echo e(asset('images/layout.jpeg')); ?>" 
                                   x="0" 
                                   y="0" 
                                   width="1024" 
                                   height="980" 
                                   preserveAspectRatio="none" />

                            <!-- All 83 Plots Vector Overlays Exactly Mapped to Current Direction -->
                            <?php $__currentLoopData = $plots; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $plot): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $coords = $plot->map_coords;
                                    $pointsStr = $coords['points_str'] ?? '';
                                    $center = $coords['center'] ?? [0, 0];
                                    $cx = ($center[0] / 100) * 1024;
                                    $cy = ($center[1] / 100) * 980;
                                    $statusColor = $plot->status_color;
                                ?>

                                <?php if($pointsStr): ?>
                                    <a href="<?php echo e(route('plots.show', $plot)); ?>"
                                       class="plot-region group cursor-pointer"
                                       @mouseenter="setTooltip($event, {
                                           plot_no: '<?php echo e($plot->plot_no); ?>',
                                           phase: '<?php echo e($plot->phase); ?>',
                                           status: '<?php echo e($plot->status); ?>',
                                           price: '<?php echo e($plot->formatted_price); ?>',
                                           area_sqft: '<?php echo e($plot->area_sqft); ?>',
                                           area_sqyd: '<?php echo e($plot->area_sqyd); ?>',
                                           buyer: '<?php echo e(addslashes($plot->buyer_name ?? '')); ?>'
                                       })"
                                       @mouseleave="hideTooltip()">
                                        
                                        <!-- Polygon Hitbox & Highlight Tint -->
                                        <polygon points="<?php echo e($pointsStr); ?>"
                                                 class="transition-all duration-150 fill-opacity-25 group-hover:fill-opacity-70 stroke-1 group-hover:stroke-2"
                                                 style="fill: <?php echo e($statusColor); ?>; stroke: <?php echo e($plot->status === 'available' ? '#059669' : ($plot->status === 'booked' ? '#d97706' : '#dc2626')); ?>; stroke-width: 1.25;" />

                                        <!-- Centered Plot Number Label -->
                                        <g class="pointer-events-none select-none">
                                            <rect x="<?php echo e($cx - 16); ?>" y="<?php echo e($cy - 9); ?>" width="32" height="18" rx="4"
                                                  class="fill-white/85 group-hover:fill-white stroke-black/25 group-hover:stroke-indigo-600 transition" />
                                            <text x="<?php echo e($cx); ?>" y="<?php echo e($cy + 4.5); ?>" 
                                                  text-anchor="middle" 
                                                  class="text-[10px] font-bold fill-gray-900 group-hover:fill-indigo-700 pointer-events-none">
                                                <?php echo e($plot->plot_no); ?>

                                            </text>
                                        </g>
                                    </a>
                                <?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </svg>

                        <!-- Floating Live Tooltip -->
                        <div x-show="showTooltip" 
                             x-cloak
                             :style="`top: ${tooltipY - 110}px; left: ${Math.min(Math.max(tooltipX - 90, 15), 750)}px;`"
                             class="absolute z-30 pointer-events-none transition-transform duration-75 ease-out shadow-2xl rounded-xl bg-gray-900/95 backdrop-blur-md text-white p-3.5 border border-gray-700 w-52">
                            <div class="flex items-center justify-between mb-1.5">
                                <span class="font-extrabold text-base text-white">Plot #<span x-text="plotDetails.plot_no"></span></span>
                                <span class="text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-full"
                                      :class="{
                                          'bg-emerald-500/20 text-emerald-400 border border-emerald-500/30': plotDetails.status === 'available',
                                          'bg-amber-500/20 text-amber-400 border border-amber-500/30': plotDetails.status === 'booked',
                                          'bg-rose-500/20 text-rose-400 border border-rose-500/30': plotDetails.status === 'sold'
                                      }"
                                      x-text="plotDetails.status">
                                </span>
                            </div>
                            <div class="text-xs text-gray-300 space-y-1">
                                <div class="flex justify-between">
                                    <span class="text-gray-400">Phase:</span>
                                    <span class="font-medium text-white" x-text="plotDetails.phase"></span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-400">Area:</span>
                                    <span class="font-medium text-white"><span x-text="plotDetails.area_sqft"></span> sq.ft</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-400">Price:</span>
                                    <span class="font-bold text-amber-300" x-text="plotDetails.price"></span>
                                </div>
                                <template x-if="plotDetails.buyer">
                                    <div class="flex justify-between pt-1 border-t border-gray-800 text-[11px]">
                                        <span class="text-gray-400">Buyer:</span>
                                        <span class="text-white font-medium truncate" x-text="plotDetails.buyer"></span>
                                    </div>
                                </template>
                            </div>
                            <div class="mt-2 text-[10px] text-center text-indigo-300 font-semibold tracking-wide border-t border-gray-800/80 pt-1">
                                Click plot to open details →
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer Status Bar -->
                <div class="p-3 bg-gray-50 border-t border-gray-200 text-xs text-gray-500 flex flex-col sm:flex-row items-center justify-between gap-2">
                    <div class="flex items-center space-x-2">
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                        <span>Full landscape master layout • All 83 plots completely visible & clickable</span>
                    </div>
                    <div class="flex items-center space-x-3 text-gray-500">
                        <span>💡 Tip: Click any plot number to edit or mark status</span>
                        <span>•</span>
                        <a href="<?php echo e(route('plots.index')); ?>" class="font-semibold text-indigo-600 hover:text-indigo-800">
                            View All Plots Directory →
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
<?php /**PATH D:\OneDrive\Desktop\BoyCharactor3D\WebsiteUpdated\resources\views\dashboard.blade.php ENDPATH**/ ?>