<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DigitalStock;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class AdminDigitalStockController extends Controller
{
    /**
     * Display a listing of the digital stock.
     */
    public function index(Request $request)
    {
        $query = DigitalStock::with(['variant.product']);

        // Filter by product
        if ($request->filled('product')) {
            $query->whereHas('variant', function($q) use ($request) {
                $q->where('product_id', $request->product);
            });
        }

        // Filter by variant
        if ($request->filled('variant')) {
            $query->where('product_variant_id', $request->variant);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Search by content value
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('content_value', 'like', "%{$search}%");
        }

        // Pagination
        $stocks = $query->orderBy('created_at', 'desc')->paginate(20);

        // Get products for filter dropdown
        $products = Product::with('variants')->where('status', true)->orderBy('name')->get();

        return view('admin.stock.index', compact('stocks', 'products'));
    }

    /**
     * Show the form for creating a new digital stock.
     */
    public function create()
    {
        $products = Product::with('variants')->where('status', true)->orderBy('name')->get();
        return view('admin.stock.create', compact('products'));
    }

    /**
     * Store a newly created digital stock in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_variant_id' => 'required|exists:product_variants,id',
            'content_type' => 'required|in:voucher_code,license_key,download_link',
            'content_value' => 'required|string|max:1000',
        ]);

        try {
            $validated['status'] = 'available';

            DigitalStock::create($validated);

            return redirect()->route('admin.stock.index')
                ->with('success', 'Digital stock created successfully!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to create digital stock: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for bulk uploading digital stock.
     */
    public function bulk()
    {
        $products = Product::with('variants')->where('status', true)->orderBy('name')->get();
        return view('admin.stock.bulk', compact('products'));
    }

    /**
     * Store bulk digital stock from CSV upload.
     */
    public function bulkStore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'csv_file' => 'required|file|mimes:csv,txt|max:10240', // 10MB max
            'product_variant_id' => 'required|exists:product_variants,id',
            'content_type' => 'required|in:voucher_code,license_key,download_link',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Validation failed. Please check your input.');
        }

        try {
            $file = $request->file('csv_file');
            $handle = fopen($file->getRealPath(), 'r');
            
            if (!$handle) {
                throw new \Exception('Could not open CSV file.');
            }

            DB::beginTransaction();

            $imported = 0;
            $errors = [];
            $row = 0;

            // Skip header row if exists
            $header = fgetcsv($handle);
            
            while (($data = fgetcsv($handle)) !== false) {
                $row++;
                
                // Skip empty rows
                if (empty($data[0])) {
                    continue;
                }

                $contentValue = trim($data[0]);

                // Validate content value
                if (empty($contentValue)) {
                    $errors[] = "Row {$row}: Content value is empty";
                    continue;
                }

                // Create digital stock
                DigitalStock::create([
                    'product_variant_id' => $request->product_variant_id,
                    'content_type' => $request->content_type,
                    'content_value' => $contentValue,
                    'status' => 'available',
                ]);

                $imported++;
            }

            fclose($handle);
            DB::commit();

            $message = "Successfully imported {$imported} digital stock items.";
            if (!empty($errors)) {
                $message .= " " . count($errors) . " rows had errors.";
            }

            return redirect()->route('admin.stock.index')
                ->with('success', $message)
                ->with('import_errors', $errors);

        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to import CSV: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified digital stock.
     */
    public function edit(DigitalStock $stock)
    {
        // Prevent editing of sold or reserved stock
        if (in_array($stock->status, ['sold', 'reserved'])) {
            return redirect()->route('admin.stock.index')
                ->with('error', 'Cannot edit stock with status "' . $stock->status . '".');
        }

        $products = Product::with('variants')->where('status', true)->orderBy('name')->get();
        return view('admin.stock.edit', compact('stock', 'products'));
    }

    /**
     * Update the specified digital stock in storage.
     */
    public function update(Request $request, DigitalStock $stock)
    {
        // Prevent editing of sold or reserved stock
        if (in_array($stock->status, ['sold', 'reserved'])) {
            return redirect()->route('admin.stock.index')
                ->with('error', 'Cannot edit stock with status "' . $stock->status . '".');
        }

        $validated = $request->validate([
            'product_variant_id' => 'required|exists:product_variants,id',
            'content_type' => 'required|in:voucher_code,license_key,download_link',
            'content_value' => 'required|string|max:1000',
        ]);

        try {
            $stock->update($validated);

            return redirect()->route('admin.stock.index')
                ->with('success', 'Digital stock updated successfully!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to update digital stock: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified digital stock from storage.
     */
    public function destroy(DigitalStock $stock)
    {
        // Prevent deletion of sold or reserved stock
        if (in_array($stock->status, ['sold', 'reserved'])) {
            return redirect()->route('admin.stock.index')
                ->with('error', 'Cannot delete stock with status "' . $stock->status . '". Only available stock can be deleted.');
        }

        try {
            $stock->delete();

            return redirect()->route('admin.stock.index')
                ->with('success', 'Digital stock deleted successfully!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to delete digital stock: ' . $e->getMessage());
        }
    }
}
