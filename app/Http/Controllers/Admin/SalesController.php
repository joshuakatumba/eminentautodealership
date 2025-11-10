<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use App\Models\Customer;
use App\Models\Vehicle;
use App\Models\User;
use App\Services\ActivityService;
use Illuminate\Http\Request;
use Mpdf\Mpdf;
use Mpdf\Output\Destination;

class SalesController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $sales = Sale::with(['customer', 'vehicle.brand', 'salesperson'])
            ->orderBy('sale_date', 'desc')
            ->paginate(15);

        return view('admin.sales.index', compact('sales'));
    }

    public function create()
    {
        $customers = Customer::all();
        $vehicles = Vehicle::where('status', 'available')->get();
        $salespeople = User::whereHas('role', function($query) {
            $query->whereIn('name', ['super_admin', 'sales_manager']);
        })->get();

        return view('admin.sales.create', compact('customers', 'vehicles', 'salespeople'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'vehicle_id' => 'required|exists:vehicles,id',
            'salesperson_id' => 'required|exists:users,id',
            'sale_date' => 'required|date',
            'sale_price' => 'required|numeric|min:0',
            'down_payment' => 'nullable|numeric|min:0',
            'financing_amount' => 'nullable|numeric|min:0',
            'trade_in_value' => 'nullable|numeric|min:0',
            'tax_amount' => 'nullable|numeric|min:0',
            'total_amount' => 'required|numeric|min:0',
            'payment_method' => 'required|in:cash,financing,lease',
            'status' => 'required|in:completed,pending,cancelled',
            'notes' => 'nullable|string',
        ]);

        // Normalize optional numeric fields to 0 to satisfy NOT NULL constraints
        $data = $request->all();
        foreach (['down_payment', 'financing_amount', 'trade_in_value', 'tax_amount'] as $field) {
            $data[$field] = $request->filled($field) ? (float) $request->input($field) : 0;
        }
        if (!isset($data['notes'])) {
            $data['notes'] = '';
        }

        $sale = Sale::create($data);

        // Update vehicle status to sold
        $sale->vehicle->update(['status' => 'sold']);

        // Log the sale creation
        ActivityService::logCreate($sale, "Recorded new sale: UGX " . number_format($sale->total_amount, 0) . " for {$sale->vehicle->brand->name} {$sale->vehicle->model}");

        return redirect()->route('admin.sales.index')
            ->with('success', 'Sale recorded successfully!');
    }

    public function show(Sale $sale)
    {
        $sale->load(['customer', 'vehicle.brand', 'salesperson']);
        
        return view('admin.sales.show', compact('sale'));
    }

    public function edit(Sale $sale)
    {
        $customers = Customer::all();
        $vehicles = Vehicle::all();
        $salespeople = User::whereHas('role', function($query) {
            $query->whereIn('name', ['super_admin', 'sales_manager']);
        })->get();

        return view('admin.sales.edit', compact('sale', 'customers', 'vehicles', 'salespeople'));
    }

    public function update(Request $request, Sale $sale)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'vehicle_id' => 'required|exists:vehicles,id',
            'salesperson_id' => 'required|exists:users,id',
            'sale_date' => 'required|date',
            'sale_price' => 'required|numeric|min:0',
            'down_payment' => 'nullable|numeric|min:0',
            'financing_amount' => 'nullable|numeric|min:0',
            'trade_in_value' => 'nullable|numeric|min:0',
            'tax_amount' => 'nullable|numeric|min:0',
            'total_amount' => 'required|numeric|min:0',
            'payment_method' => 'required|in:cash,financing,lease',
            'status' => 'required|in:completed,pending,cancelled',
            'notes' => 'nullable|string',
        ]);

        // Normalize optional numeric fields for update as well
        $updateData = $request->all();
        foreach (['down_payment', 'financing_amount', 'trade_in_value', 'tax_amount'] as $field) {
            $updateData[$field] = $request->filled($field) ? (float) $request->input($field) : 0;
        }
        if (!isset($updateData['notes'])) {
            $updateData['notes'] = '';
        }

        $sale->update($updateData);

        // Log the sale update
        ActivityService::logUpdate($sale, "Updated sale: UGX " . number_format($sale->total_amount, 0) . " for {$sale->vehicle->brand->name} {$sale->vehicle->model}");

        return redirect()->route('admin.sales.index')
            ->with('success', 'Sale updated successfully!');
    }

    public function destroy(Sale $sale)
    {
        // Log the sale deletion before deleting
        ActivityService::logDelete($sale, "Deleted sale: UGX " . number_format($sale->total_amount, 0) . " for {$sale->vehicle->brand->name} {$sale->vehicle->model}");

        // Update vehicle status back to available if sale is cancelled
        if ($sale->status === 'cancelled') {
            $sale->vehicle->update(['status' => 'available']);
        }

        $sale->delete();

        return redirect()->route('admin.sales.index')
            ->with('success', 'Sale deleted successfully!');
    }

    public function exportPdf(Sale $sale)
    {
        $sale->load(['customer', 'vehicle', 'salesperson']);
        $html = view('admin.sales.pdf', compact('sale'))->render();

        $mpdf = new Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'margin_left' => 12,
            'margin_right' => 12,
            'margin_top' => 12,
            'margin_bottom' => 12,
        ]);
        $mpdf->SetTitle('Sale #' . $sale->id . ' - Invoice');
        $mpdf->WriteHTML($html);

        return response($mpdf->Output('sale-' . $sale->id . '.pdf', Destination::STRING_RETURN), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="sale-' . $sale->id . '.pdf"'
        ]);
    }
}
