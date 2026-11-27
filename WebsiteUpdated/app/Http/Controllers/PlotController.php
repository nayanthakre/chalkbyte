<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdatePlotRequest;
use App\Models\Plot;
use Illuminate\Http\Request;

class PlotController extends Controller
{
    /**
     * Display a listing of plots with search, filter, and pagination.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');
        $phase = $request->input('phase');

        $query = Plot::query();

        if ($search) {
            $query->search($search);
        }

        if ($status) {
            $query->filterStatus($status);
        }

        if ($phase) {
            $query->where('phase', $phase);
        }

        $plots = $query->orderBy('id', 'asc')->paginate(15)->withQueryString();

        $phases = Plot::select('phase')->distinct()->whereNotNull('phase')->pluck('phase');

        $counts = [
            'total' => Plot::count(),
            'available' => Plot::where('status', 'available')->count(),
            'booked' => Plot::where('status', 'booked')->count(),
            'sold' => Plot::where('status', 'sold')->count(),
        ];

        return view('plots.index', compact('plots', 'search', 'status', 'phase', 'phases', 'counts'));
    }

    /**
     * Display the specified plot detail card.
     */
    public function show(Plot $plot)
    {
        return view('plots.show', compact('plot'));
    }

    /**
     * Show the form for editing the specified plot.
     */
    public function edit(Plot $plot)
    {
        return view('plots.edit', compact('plot'));
    }

    /**
     * Update the specified plot in storage.
     */
    public function update(UpdatePlotRequest $request, Plot $plot)
    {
        $data = $request->validated();

        // If status changed to available, clear buyer info if not provided
        if ($data['status'] === 'available' && empty($data['buyer_name'])) {
            $data['buyer_name'] = null;
            $data['address'] = null;
            $data['booking_date'] = null;
        }

        $plot->update($data);

        return redirect()->route('plots.show', $plot)
            ->with('status', "Plot {$plot->plot_no} details updated successfully.");
    }

    /**
     * Quick status transition (Mark as Booked / Mark as Available).
     */
    public function updateStatus(Request $request, Plot $plot)
    {
        $request->validate([
            'status' => ['required', 'in:available,booked,sold'],
        ]);

        $newStatus = $request->input('status');
        $updateData = ['status' => $newStatus];

        if ($newStatus === 'available') {
            $updateData['buyer_name'] = null;
            $updateData['address'] = null;
            $updateData['booking_date'] = null;
        } elseif ($newStatus === 'booked' && empty($plot->booking_date)) {
            $updateData['booking_date'] = now()->toDateString();
        }

        $plot->update($updateData);

        return redirect()->route('plots.show', $plot)
            ->with('status', "Plot {$plot->plot_no} marked as " . ucfirst($newStatus) . ".");
    }
}

