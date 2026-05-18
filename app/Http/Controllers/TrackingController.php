<?php

namespace App\Http\Controllers;

use App\Models\Shipment;

class TrackingController extends Controller
{
    public function index()
    {
        return view('tracking.index');
    }

    public function show(string $tracking_number)
    {
        $shipment = Shipment::where('tracking_number', strtoupper($tracking_number))
            ->with('events')
            ->firstOrFail();

        return view('tracking.show', compact('shipment'));
    }
}
