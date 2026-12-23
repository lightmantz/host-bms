<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\StockMovement;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['category', 'supplier']);

        if ($q = $request->string('q')->toString()) {
            $query->where(fn($qr) => $qr
                ->where('name', 'like', "%{$q}%")
                ->orWhere('sku', 'like', "%{$q}%"));
        }
        if ($status = $request->string('status')->toString()) {
            $query->where('status', $status);
        }
        if ($cat = $request->integer('category_id')) {
            $query->where('product_category_id', $cat);
        }
        if ($request->boolean('low_stock')) {
            $query->whereColumn('quantity_in_stock', '<=', 'reorder_level');
        }

        $products   = $query->orderBy('name')->paginate(15)->withQueryString();
        $categories = ProductCategory::orderBy('name')->get();

        $summary = [
            'total_products' => Product::where('status', 'active')->count(),
            'low_stock'      => Product::where('status', 'active')
                                    ->whereColumn('quantity_in_stock', '<=', 'reorder_level')->count(),
            'total_stock'    => Product::sum('quantity_in_stock'),
            'stock_value'    => Product::select(DB::raw('SUM(quantity_in_stock * purchase_price) as val'))->value('val') ?? 0,
        ];

        return view('products.index', compact('products', 'categories', 'summary'));
    }

    public function create()
    {
        return view('products.create', [
            'product'    => new Product(['status' => 'active', 'quantity_in_stock' => 0, 'reorder_level' => 5]),
            'categories' => ProductCategory::orderBy('name')->get(),
            'suppliers'  => Supplier::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        if (empty($data['sku'])) {
            $data['sku'] = $this->generateSku();
        }
        $product = Product::create($data);

        return redirect()->route('products.show', $product)
            ->with('success', "Product '{$product->name}' created.");
    }

    public function show(Product $product)
    {
        $product->load([
            'category', 'supplier',
            'stockMovements' => fn($q) => $q->with('user')->latest()->limit(50),
        ]);
        return view('products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        return view('products.edit', [
            'product'    => $product,
            'categories' => ProductCategory::orderBy('name')->get(),
            'suppliers'  => Supplier::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Product $product)
    {
        $data = $this->validated($request, $product->id);
        unset($data['quantity_in_stock']);   // force stock changes through adjustStock()

        $product->update($data);

        return redirect()->route('products.show', $product)->with('success', 'Product updated.');
    }

    public function destroy(Product $product)
    {
        if ($product->stockMovements()->exists()) {
            return back()->with('error', 'Cannot delete a product with stock history. Deactivate it instead.');
        }
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Product deleted.');
    }

    public function adjustStock(Request $request, Product $product)
    {
        $data = $request->validate([
            'type'      => ['required', Rule::in(['purchase', 'sale', 'return', 'damage', 'adjustment'])],
            'quantity'  => ['required', 'integer', 'min:1'],
            'reason'    => ['nullable', 'string', 'max:255'],
            'reference' => ['nullable', 'string', 'max:255'],
        ]);

        $delta = match ($data['type']) {
            'purchase', 'return' => +$data['quantity'],
            'sale', 'damage'     => -$data['quantity'],
            'adjustment'         => (int) $request->input('signed_quantity', $data['quantity']),
            default              => 0,
        };

        try {
            DB::transaction(function () use ($product, $data, $delta) {
                $fresh  = Product::lockForUpdate()->find($product->id);
                $before = (int) $fresh->quantity_in_stock;
                $after  = $before + $delta;

                if ($after < 0 && ! auth()->user()->hasRole('Super Admin')) {
                    throw new \RuntimeException("Insufficient stock. Current: {$before}, requested: " . abs($delta));
                }

                StockMovement::create([
                    'product_id'     => $fresh->id,
                    'type'           => $data['type'],
                    'quantity'       => abs($delta),
                    'balance_before' => $before,
                    'balance_after'  => $after,
                    'reason'         => $data['reason'] ?? null,
                    'reference'      => $data['reference'] ?? null,
                    'user_id'        => auth()->id(),
                ]);

                $fresh->update(['quantity_in_stock' => $after]);
            });
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Stock updated.');
    }

    private function validated(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'sku'                 => ['nullable', 'string', 'max:100', Rule::unique('products', 'sku')->ignore($ignoreId)],
            'name'                => ['required', 'string', 'max:255'],
            'product_category_id' => ['nullable', 'exists:product_categories,id'],
            'description'         => ['nullable', 'string'],
            'purchase_price'      => ['required', 'numeric', 'min:0'],
            'selling_price'       => ['required', 'numeric', 'min:0'],
            'quantity_in_stock'   => ['nullable', 'integer', 'min:0'],
            'reorder_level'       => ['nullable', 'integer', 'min:0'],
            'supplier_id'         => ['nullable', 'exists:suppliers,id'],
            'status'              => ['required', Rule::in(['active', 'inactive'])],
        ]);
    }

    private function generateSku(): string
    {
        $last = Product::withTrashed()->max('id') + 1;
        return 'SKU-' . str_pad($last, 5, '0', STR_PAD_LEFT);
    }
}