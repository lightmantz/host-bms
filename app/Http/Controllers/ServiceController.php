<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        $query = Service::query();

        if ($q = $request->string('q')->toString()) {
            $query->where(fn($qr) => $qr
                ->where('name', 'like', "%{$q}%")
                ->orWhere('service_code', 'like', "%{$q}%")
                ->orWhere('category', 'like', "%{$q}%"));
        }
        if ($status = $request->string('status')->toString()) {
            $query->where('status', $status);
        }
        if ($category = $request->string('category')->toString()) {
            $query->where('category', $category);
        }

        $services   = $query->orderBy('category')->orderBy('name')->paginate(15)->withQueryString();
        $categories = Service::select('category')->whereNotNull('category')->distinct()->orderBy('category')->pluck('category');

        return view('services.index', compact('services', 'categories'));
    }

    public function create()
    {
        return view('services.create', [
            'service' => new Service(['status' => 'active', 'standard_price' => 0, 'estimated_cost' => 0]),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        if (empty($data['service_code'])) {
            $data['service_code'] = $this->generateCode();
        }
        $service = Service::create($data);

        return redirect()->route('services.show', $service)
            ->with('success', "Service '{$service->name}' created.");
    }

    public function show(Service $service)
    {
        return view('services.show', compact('service'));
    }

    public function edit(Service $service)
    {
        return view('services.edit', compact('service'));
    }

    public function update(Request $request, Service $service)
    {
        $data = $this->validated($request, $service->id);
        $service->update($data);

        return redirect()->route('services.show', $service)->with('success', 'Service updated.');
    }

    public function destroy(Service $service)
    {
        $service->delete();
        return redirect()->route('services.index')->with('success', 'Service deleted.');
    }

    private function validated(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'service_code'   => ['nullable', 'string', 'max:50', Rule::unique('services', 'service_code')->ignore($ignoreId)],
            'name'           => ['required', 'string', 'max:255'],
            'category'       => ['nullable', 'string', 'max:100'],
            'description'    => ['nullable', 'string'],
            'standard_price' => ['required', 'numeric', 'min:0'],
            'estimated_cost' => ['nullable', 'numeric', 'min:0'],
            'status'         => ['required', Rule::in(['active', 'inactive'])],
            'notes'          => ['nullable', 'string'],
        ]);
    }

    private function generateCode(): string
    {
        $last = Service::withTrashed()->max('id') + 1;
        return 'SRV-' . str_pad($last, 4, '0', STR_PAD_LEFT);
    }
}