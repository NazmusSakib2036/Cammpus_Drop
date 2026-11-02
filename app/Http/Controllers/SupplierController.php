<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\Shipment;
use App\Models\Supplier;
use App\Models\SupplierQuotation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SupplierController extends Controller
{
    /**
     * Public supplier directory.
     */
    public function index(Request $request)
    {
        $query = Supplier::where('is_verified', true)->with(['user', 'portfolios']);

        if ($request->filled('city')) {
            $query->where('city', $request->city);
        }

        $suppliers = $query->paginate(9);

        return view('suppliers.index', compact('suppliers'));
    }

    /**
     * Public supplier details.
     */
    public function show(string $slug)
    {
        $supplier = Supplier::where('slug', $slug)
            ->with(['user', 'portfolios', 'reviews.user'])
            ->firstOrFail();

        return view('suppliers.show', compact('supplier'));
    }

    /**
     * Supplier Portal Dashboard (For supplier role).
     */
    public function dashboard()
    {
        $user = Auth::user();
        $supplier = $user->supplier;

        if (!$supplier) {
            return redirect()->route('dashboard')->with('error', 'No supplier profile associated with this account.');
        }

        $assignedOrders = Order::where('supplier_id', $supplier->id)
            ->with(['user', 'items.product', 'items.design', 'shipment'])
            ->latest()
            ->get();

        $quotations = SupplierQuotation::where('supplier_id', $supplier->id)
            ->with(['order', 'campaign'])
            ->latest()
            ->get();

        $pendingRequests = Order::whereNull('supplier_id')
            ->whereIn('status', ['payment_confirmed', 'design_approval'])
            ->latest()
            ->take(5)
            ->get();

        $metrics = [
            'total_orders' => $assignedOrders->count(),
            'in_production' => $assignedOrders->whereIn('status', ['production_started', 'quality_check'])->count(),
            'completed' => $assignedOrders->where('status', 'delivered')->count(),
            'revenue_est' => $assignedOrders->where('payment_status', 'paid')->sum('total'),
        ];

        return view('suppliers.dashboard', compact('supplier', 'assignedOrders', 'quotations', 'pendingRequests', 'metrics'));
    }

    /**
     * Supplier submits quotation for an order or campaign.
     */
    public function submitQuotation(Request $request)
    {
        $supplier = Auth::user()->supplier;
        if (!$supplier) {
            abort(403);
        }

        $validated = $request->validate([
            'order_id' => 'nullable|exists:orders,id',
            'group_campaign_id' => 'nullable|exists:group_campaigns,id',
            'unit_price' => 'required|numeric|min:1',
            'total_price' => 'required|numeric|min:1',
            'estimated_days' => 'required|integer|min:1',
            'sample_notes' => 'nullable|string',
        ]);

        SupplierQuotation::create([
            'supplier_id' => $supplier->id,
            'order_id' => $validated['order_id'] ?? null,
            'group_campaign_id' => $validated['group_campaign_id'] ?? null,
            'unit_price' => $validated['unit_price'],
            'total_price' => $validated['total_price'],
            'estimated_days' => $validated['estimated_days'],
            'sample_notes' => $validated['sample_notes'] ?? null,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Quotation submitted successfully to client / campaign manager.');
    }

    /**
     * Update production milestone for an assigned order.
     */
    public function updateProductionStatus(Request $request, Order $order)
    {
        $supplier = Auth::user()->supplier;
        if (!$supplier || $order->supplier_id !== $supplier->id) {
            abort(403, 'Unauthorized.');
        }

        $validated = $request->validate([
            'status' => 'required|in:production_started,quality_check,ready_for_dispatch,shipped,delivered',
            'comment' => 'nullable|string',
            'courier_name' => 'nullable|string',
            'tracking_number' => 'nullable|string',
        ]);

        $order->status = $validated['status'];
        $order->save();

        OrderStatusHistory::create([
            'order_id' => $order->id,
            'status' => $validated['status'],
            'comment' => $validated['comment'] ?? 'Production status updated by supplier ' . $supplier->company_name,
            'changed_by' => Auth::id(),
        ]);

        if ($validated['status'] === 'shipped' || !empty($validated['tracking_number'])) {
            $shipment = $order->shipment ?: new Shipment(['order_id' => $order->id]);
            $shipment->courier_name = $validated['courier_name'] ?? 'Steadfast Courier';
            $shipment->tracking_number = $validated['tracking_number'] ?? 'TRK-' . rand(1000000, 9999999);
            $shipment->status = 'in_transit';
            $shipment->dispatched_at = now();
            $shipment->save();
        }

        return back()->with('success', 'Production milestone updated successfully!');
    }
}

