<?php

namespace App\Http\Controllers;

use App\Models\PurchaseOrder;
use App\Models\Supplier;
use Illuminate\Http\Request;

class PurchaseOrderController extends Controller
{
    public function index()
    {
        $purchaseOrders = PurchaseOrder::with('supplier')->latest()->get();
        return view('purchase_orders.index', compact('purchaseOrders'));
    }
    public function create()
    {
        $suppliers = Supplier::all();
        return view('purchase_orders.create', compact('suppliers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'po_number' => 'required|unique:purchase_orders,po_number',
            'order_date' => 'required|date',
            'item_name' => 'required|string|max:255',
            'quantity' => 'required|integer|min:1',
            'total_amount' => 'required|numeric|min:0',
            'status' => 'required|in:Pending,Approved,Completed',
        ]);

        PurchaseOrder::create($validated);
        return redirect()->route('purchase-orders.index')->with('success', 'Purchase Order berhasil ditambahkan');

        }
        public function edit(PurchaseOrder $purchaseOrder)
    {
        $suppliers = Supplier::all();
        return view('purchase_orders.edit', compact('purchaseOrder', 'suppliers'));
    }

    public function update(Request $request, PurchaseOrder $purchaseOrder)
    {
        $validated = $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'po_number' => 'required|unique:purchase_orders,po_number,' . $purchaseOrder->id,
            'order_date' => 'required|date',
            'item_name' => 'required|string|max:255',
            'quantity' => 'required|integer|min:1',
            'total_amount' => 'required|numeric|min:0',
            'status' => 'required|in:Pending,Approved,Completed',
        ]);

        $purchaseOrder->update($validated);
        return redirect()->route('purchase-orders.index')->with('success', 'Purchase Order berhasil diubah');
    }
    public function destroy(PurchaseOrder $purchaseOrder)
    {
        $purchaseOrder->delete();
        return redirect()->route('purchase-orders.index')->with('success', 'Data berhasil dihapus');
    }
    public function show(PurchaseOrder $purchaseOrder)
    {
        $purchaseOrder->load('supplier');
        return view('purchase_orders.show', compact('purchaseOrder'));
    }

}