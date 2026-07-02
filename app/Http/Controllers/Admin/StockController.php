<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\BulkImportRequest;
use App\Http\Requests\StoreStockRequest;
use App\Http\Requests\UpdateStockRequest;
use App\Models\DigitalStock;
use App\Models\ProductVariant;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class StockController extends Controller
{
    /**
     * Menampilkan daftar semua varian produk untuk manajemen stok digital.
     */
    public function index(Request $request)
    {
        $search = $request->query('search');

        $variants = ProductVariant::query()
            ->with([
                'product.category',
            ])
            ->withCount([
                'digitalStocks as total_stock',
                'digitalStocks as available_stock' => function ($query) {
                    $query->where('status', 'available');
                },
                'digitalStocks as reserved_stock' => function ($query) {
                    $query->where('status', 'reserved');
                },
                'digitalStocks as sold_stock' => function ($query) {
                    $query->where('status', 'sold');
                },
            ])
            ->when($search, function ($query) use ($search) {
                $query->where(function ($innerQuery) use ($search) {
                    $innerQuery
                        ->where('variant_name', 'like', '%' . $search . '%')
                        ->orWhereHas('product', function ($productQuery) use ($search) {
                            $productQuery->where('name', 'like', '%' . $search . '%');
                        })
                        ->orWhereHas('product.category', function ($categoryQuery) use ($search) {
                            $categoryQuery->where('name', 'like', '%' . $search . '%');
                        });
                });
            })
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.stock.index', compact('variants', 'search'));
    }

    /**
     * Menampilkan halaman edit stok digital berdasarkan varian produk.
     */
    public function edit($variantId)
    {
        $variant = ProductVariant::query()
            ->with([
                'product.category',
                'digitalStocks' => function ($query) {
                    $query->orderBy('status')
                        ->orderByDesc('id');
                },
            ])
            ->withCount([
                'digitalStocks as total_stock',
                'digitalStocks as available_stock' => function ($query) {
                    $query->where('status', 'available');
                },
                'digitalStocks as reserved_stock' => function ($query) {
                    $query->where('status', 'reserved');
                },
                'digitalStocks as sold_stock' => function ($query) {
                    $query->where('status', 'sold');
                },
            ])
            ->findOrFail($variantId);

        return view('admin.stock.edit', compact('variant'));
    }

    /**
     * Sinkronisasi stok dari textarea.
     * Format credentials: email|password atau username|password
     * Format license: LICENSE-CODE
     */
    public function sync(Request $request, $variantId)
    {
        $request->validate([
            'stock_data' => ['nullable', 'string'],
        ]);

        try {
            $variant = ProductVariant::findOrFail($variantId);

            DB::beginTransaction();

            DigitalStock::where('product_variant_id', $variant->id)
                ->where('status', 'available')
                ->delete();

            $stockData = trim((string) $request->input('stock_data', ''));

            $imported = 0;
            $failed = 0;
            $errors = [];

            if ($stockData !== '') {
                $lines = preg_split('/\r\n|\r|\n/', $stockData);

                foreach ($lines as $index => $line) {
                    $line = trim($line);

                    if ($line === '') {
                        continue;
                    }

                    try {
                        $parsed = $this->parseStockLineAuto($line);

                        if (!$parsed) {
                            $failed++;
                            $errors[] = 'Baris ' . ($index + 1) . ': format stok tidak valid.';
                            continue;
                        }

                        DigitalStock::create([
                            'product_variant_id' => $variant->id,
                            'account_type' => $parsed['account_type'],
                            'email' => $parsed['email'] ?? null,
                            'username' => $parsed['username'] ?? null,
                            'password' => $parsed['password'] ?? null,
                            'license_code' => $parsed['license_code'] ?? null,
                            'notes' => $parsed['notes'] ?? null,
                            'status' => 'available',
                            'order_item_id' => null,
                        ]);

                        $imported++;
                    } catch (\Exception $e) {
                        $failed++;
                        $errors[] = 'Baris ' . ($index + 1) . ': ' . $e->getMessage();
                    }
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => "{$imported} stok berhasil disimpan.",
                'imported' => $imported,
                'failed' => $failed,
                'errors' => $errors,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Failed to sync digital stocks', [
                'variant_id' => $variantId,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'error' => 'Gagal menyimpan stok digital: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * API: mengambil stok digital berdasarkan varian.
     */
    public function getStocks(Request $request, $variantId)
    {
        try {
            $this->authorizeVariant($variantId);

            $stocks = DigitalStock::query()
                ->where('product_variant_id', $variantId)
                ->when($request->filled('search'), function ($query) use ($request) {
                    $search = $request->query('search');

                    $query->where(function ($innerQuery) use ($search) {
                        $innerQuery
                            ->where('email', 'like', '%' . $search . '%')
                            ->orWhere('username', 'like', '%' . $search . '%')
                            ->orWhere('license_code', 'like', '%' . $search . '%')
                            ->orWhere('notes', 'like', '%' . $search . '%');
                    });
                })
                ->when($request->filled('status'), function ($query) use ($request) {
                    $query->where('status', $request->query('status'));
                })
                ->orderByDesc('id')
                ->paginate((int) $request->query('per_page', 20))
                ->withQueryString();

            $meta = [
                'total' => DigitalStock::where('product_variant_id', $variantId)->count(),
                'available' => DigitalStock::where('product_variant_id', $variantId)->where('status', 'available')->count(),
                'reserved' => DigitalStock::where('product_variant_id', $variantId)->where('status', 'reserved')->count(),
                'sold' => DigitalStock::where('product_variant_id', $variantId)->where('status', 'sold')->count(),
                'current_page' => $stocks->currentPage(),
                'last_page' => $stocks->lastPage(),
                'per_page' => $stocks->perPage(),
            ];

            return response()->json([
                'data' => $stocks->items(),
                'meta' => $meta,
            ]);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'error' => 'Varian produk tidak ditemukan.',
            ], 404);
        } catch (\Exception $e) {
            Log::error('Failed to load digital stocks', [
                'variant_id' => $variantId,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'error' => 'Gagal memuat stok digital: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * API: tambah satu stok digital.
     */
    public function store(StoreStockRequest $request, $variantId)
    {
        try {
            $variant = $this->authorizeVariant($variantId);

            $validated = $request->validated();

            $stock = DigitalStock::create([
                'product_variant_id' => $variant->id,
                'account_type' => $validated['account_type'],
                'username' => $validated['username'] ?? null,
                'email' => $validated['email'] ?? null,
                'password' => $validated['password'] ?? null,
                'license_code' => $validated['license_code'] ?? null,
                'notes' => $validated['notes'] ?? null,
                'status' => 'available',
                'order_item_id' => null,
            ]);

            return response()->json([
                'message' => 'Stok berhasil ditambahkan.',
                'stock' => $stock,
            ], 201);
        } catch (\Exception $e) {
            Log::error('Failed to create digital stock', [
                'variant_id' => $variantId,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'error' => 'Gagal menambahkan stok: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * API: update stok digital.
     */
    public function update(UpdateStockRequest $request, $stockId)
    {
        try {
            $stock = DigitalStock::findOrFail($stockId);

            if ($stock->status !== 'available') {
                return response()->json([
                    'error' => 'Stok yang sudah reserved atau sold tidak bisa diedit.',
                ], 422);
            }

            $validated = $request->validated();

            $stock->update([
                'account_type' => $validated['account_type'],
                'username' => $validated['username'] ?? null,
                'email' => $validated['email'] ?? null,
                'password' => $validated['password'] ?? null,
                'license_code' => $validated['license_code'] ?? null,
                'notes' => $validated['notes'] ?? null,
            ]);

            return response()->json([
                'message' => 'Stok berhasil diperbarui.',
                'stock' => $stock,
            ]);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'error' => 'Stok tidak ditemukan.',
            ], 404);
        } catch (\Exception $e) {
            Log::error('Failed to update digital stock', [
                'stock_id' => $stockId,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'error' => 'Gagal memperbarui stok: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * API: hapus stok digital.
     */
    public function destroy($stockId)
    {
        try {
            $stock = DigitalStock::findOrFail($stockId);

            if ($stock->status !== 'available') {
                return response()->json([
                    'error' => 'Stok yang sudah reserved atau sold tidak bisa dihapus.',
                ], 422);
            }

            $stock->delete();

            return response()->json([
                'message' => 'Stok berhasil dihapus.',
            ]);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'error' => 'Stok tidak ditemukan.',
            ], 404);
        } catch (\Exception $e) {
            Log::error('Failed to delete digital stock', [
                'stock_id' => $stockId,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'error' => 'Gagal menghapus stok: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * API: bulk import stok.
     */
    public function bulkImport(BulkImportRequest $request, $variantId)
    {
        try {
            $variant = $this->authorizeVariant($variantId);

            $validated = $request->validated();
            $accountType = $validated['account_type'];
            $data = trim((string) $validated['data']);

            $lines = preg_split('/\r\n|\r|\n/', $data);

            $imported = 0;
            $failed = 0;
            $errors = [];

            DB::beginTransaction();

            foreach ($lines as $index => $line) {
                $line = trim($line);

                if ($line === '') {
                    continue;
                }

                $parsed = $this->parseStockLine($line, $accountType);

                if (!$parsed) {
                    $failed++;
                    $errors[] = 'Baris ' . ($index + 1) . ': format tidak valid.';
                    continue;
                }

                DigitalStock::create([
                    'product_variant_id' => $variant->id,
                    'account_type' => $accountType,
                    'username' => $parsed['username'] ?? null,
                    'email' => $parsed['email'] ?? null,
                    'password' => $parsed['password'] ?? null,
                    'license_code' => $parsed['license_code'] ?? null,
                    'notes' => $parsed['notes'] ?? null,
                    'status' => 'available',
                    'order_item_id' => null,
                ]);

                $imported++;
            }

            DB::commit();

            return response()->json([
                'message' => "{$imported} stok berhasil diimport.",
                'imported' => $imported,
                'failed' => $failed,
                'errors' => $errors,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Failed to bulk import digital stocks', [
                'variant_id' => $variantId,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'error' => 'Gagal import stok: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * API: preview parsing stok.
     */
    public function parsePreview(Request $request)
    {
        try {
            $request->validate([
                'data' => ['required', 'string'],
                'account_type' => ['required', 'in:credentials,license'],
            ]);

            $lines = preg_split('/\r\n|\r|\n/', trim((string) $request->input('data')));
            $preview = [];
            $valid = 0;
            $invalid = 0;

            foreach ($lines as $index => $line) {
                $line = trim($line);

                if ($line === '') {
                    continue;
                }

                $parsed = $this->parseStockLine($line, $request->input('account_type'));

                if ($parsed) {
                    $preview[] = [
                        'line' => $index + 1,
                        'status' => 'valid',
                        'data' => $parsed,
                    ];
                    $valid++;
                } else {
                    $preview[] = [
                        'line' => $index + 1,
                        'status' => 'invalid',
                        'data' => null,
                        'error' => 'Format tidak valid.',
                    ];
                    $invalid++;
                }
            }

            return response()->json([
                'preview' => $preview,
                'summary' => [
                    'total' => count($lines),
                    'valid' => $valid,
                    'invalid' => $invalid,
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to parse stock preview', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'error' => 'Gagal membaca data stok: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Memastikan varian produk ada.
     */
    private function authorizeVariant($variantId): ProductVariant
    {
        return ProductVariant::findOrFail($variantId);
    }

    /**
     * Parse otomatis untuk fitur textarea sync.
     */
    private function parseStockLineAuto(string $line): ?array
    {
        if (str_contains($line, '|')) {
            return $this->parseStockLine($line, 'credentials');
        }

        return $this->parseStockLine($line, 'license');
    }

    /**
     * Parse satu baris stok.
     *
     * Credentials:
     * email@example.com|password
     * username|password
     *
     * License:
     * LICENSE-CODE-123
     */
    private function parseStockLine(string $line, string $accountType): ?array
    {
        $line = trim($line);

        if ($line === '') {
            return null;
        }

        if ($accountType === 'credentials') {
            $parts = explode('|', $line);

            if (count($parts) !== 2) {
                return null;
            }

            $identifier = trim($parts[0]);
            $password = trim($parts[1]);

            if ($identifier === '' || $password === '') {
                return null;
            }

            $isEmail = filter_var($identifier, FILTER_VALIDATE_EMAIL);

            return [
                'account_type' => 'credentials',
                'email' => $isEmail ? $identifier : null,
                'username' => $isEmail ? null : $identifier,
                'password' => $password,
                'license_code' => null,
                'notes' => null,
            ];
        }

        if ($accountType === 'license') {
            return [
                'account_type' => 'license',
                'email' => null,
                'username' => null,
                'password' => null,
                'license_code' => $line,
                'notes' => null,
            ];
        }

        return null;
    }
}