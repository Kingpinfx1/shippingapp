<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreShipmentRequest;
use App\Http\Requests\UpdateShipmentRequest;
use App\Models\Shipment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ShipmentController extends Controller
{
    public function dashboard()
    {
        $counts = Shipment::query()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $stats = [
            'total'      => Shipment::count(),
            'pending'    => $counts->get('pending', 0),
            'in_transit' => $counts->get('in_transit', 0),
            'delivered'  => $counts->get('delivered', 0),
            'cancelled'  => $counts->get('cancelled', 0),
        ];

        $recent = Shipment::latest()->limit(5)->get();

        return view('dashboard.index', compact('stats', 'recent'));
    }

    public function index(Request $request)
    {
        $query = Shipment::query();

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('tracking_number', 'like', "%{$search}%")
                  ->orWhere('recipient_name', 'like', "%{$search}%");
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $shipments = $query->latest()->paginate(15)->withQueryString();

        return view('shipments.index', [
            'shipments' => $shipments,
            'statuses'  => Shipment::statuses(),
            'filters'   => $request->only('search', 'status'),
        ]);
    }

    public function create()
    {
        return view('shipments.create', ['statuses' => Shipment::statuses()]);
    }

    public function store(StoreShipmentRequest $request)
    {
        $data = $request->validated();
        $data['created_by'] = Auth::id();

        Shipment::create($data);

        return redirect()->route('shipments.index')
            ->with('success', 'Shipment created successfully.');
    }

    public function show(Shipment $shipment)
    {
        return view('shipments.show', compact('shipment'));
    }

    public function edit(Shipment $shipment)
    {
        $shipment->load('events');

        return view('shipments.edit', [
            'shipment' => $shipment,
            'statuses' => Shipment::statuses(),
        ]);
    }

    public function update(UpdateShipmentRequest $request, Shipment $shipment)
    {
        $shipment->update($request->validated());

        return redirect()->route('shipments.index')
            ->with('success', 'Shipment updated successfully.');
    }

    public function destroy(Shipment $shipment)
    {
        $shipment->delete();

        return redirect()->route('shipments.index')
            ->with('success', 'Shipment deleted.');
    }

    public function updateStatus(Request $request, Shipment $shipment)
    {
        $request->validate([
            'status' => ['required', 'in:' . implode(',', Shipment::statuses())],
        ]);

        $shipment->update(['status' => $request->input('status')]);

        return back()->with('success', 'Status updated.');
    }
}
