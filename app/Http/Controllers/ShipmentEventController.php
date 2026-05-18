<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Models\ShipmentEvent;
use Illuminate\Http\Request;

class ShipmentEventController extends Controller
{
    public function store(Request $request, Shipment $shipment)
    {
        $validated = $request->validate([
            'title'       => ['required', 'string', 'max:120'],
            'location'    => ['nullable', 'string', 'max:80'],
            'occurred_at' => ['required', 'date'],
        ]);

        $shipment->events()->create($validated);

        return back()->with('success', 'Event logged successfully.');
    }

    public function destroy(Shipment $shipment, ShipmentEvent $event)
    {
        $event->delete();

        return back()->with('success', 'Event removed.');
    }
}
