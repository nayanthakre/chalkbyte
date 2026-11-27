<?php

namespace App\Http\Controllers;

use App\Models\Plot;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Show the application dashboard with the interactive layout image.
     */
    public function index()
    {
        $plots = Plot::all()->keyBy('plot_no');

        $totalPlots = $plots->count();
        $availablePlots = $plots->where('status', 'available')->count();
        $bookedPlots = $plots->where('status', 'booked')->count();
        $soldPlots = $plots->where('status', 'sold')->count();

        // Total value of booked plots
        $bookedValue = $plots->where('status', 'booked')->sum('price');
        $formattedBookedValue = Plot::formatIndianCurrency($bookedValue);

        // Total value of all plots
        $totalValue = $plots->sum('price');
        $formattedTotalValue = Plot::formatIndianCurrency($totalValue);

        return view('dashboard', compact(
            'plots',
            'totalPlots',
            'availablePlots',
            'bookedPlots',
            'soldPlots',
            'bookedValue',
            'formattedBookedValue',
            'formattedTotalValue'
        ));
    }
}

