<?php

namespace App\Http\Controllers;

use App\Models\HostingPackage;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class HostingPackageController extends Controller
{
    public function index(Request $request)
    {
        $query = HostingPackage::query();

        if ($q = $request->string('q')->toString()) {
            $query->where(fn($qr) => $qr
                ->where('name', 'like', "%{$q}%")
                ->orWhere('code', 'like', "%{$q}%"));
        }
        if ($status = $request->string('status')->toString()) {
            $query->where('status', $status);
        }

        $packages = $query->withCount(['subscriptions' => fn($q) => $q->where('status', 'active')])
            ->orderBy('price')->paginate(15)->withQueryString();

        return view('hosting_packages.index', compact('packages'));
    }

    public function create()
    {
        return view('hosting_packages.create', [
            'package' => new HostingPackage([
                'billing_cycle' => 'annually',
                'status' => 'active',
                'websites' => 1,
                'email_accounts' => 0,
                'databases' => 0,
            ])
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $package = HostingPackage::create($data);
        return redirect()->route('hosting-packages.show', $package)
            ->with('success', "Package '{$package->name}' created.");
    }

    public function show(HostingPackage $hostingPackage)
    {
        $hostingPackage->load(['features', 'subscriptions' => fn($q) => $q->with('customer')->latest()]);
        $subscribers = $hostingPackage->subscriptions;
        $revenue = $subscribers->where('status', 'active')->sum('agreed_price');

        return view('hosting_packages.show', [
            'package' => $hostingPackage,
            'subscribers' => $subscribers,
            'revenue' => $revenue,
        ]);
    }

    public function edit(HostingPackage $hostingPackage)
    {
        return view('hosting_packages.edit', ['package' => $hostingPackage]);
    }

    public function update(Request $request, HostingPackage $hostingPackage)
    {
        $hostingPackage->update($this->validated($request, $hostingPackage->id));
        return redirect()->route('hosting-packages.show', $hostingPackage)
            ->with('success', 'Package updated.');
    }

    public function destroy(HostingPackage $hostingPackage)
    {
        if ($hostingPackage->subscriptions()->where('status', 'active')->exists()) {
            return back()->with('error', 'Cannot delete: package has active subscriptions.');
        }
        $hostingPackage->delete();
        return redirect()->route('hosting-packages.index')->with('success', 'Package deleted.');
    }

    private function validated(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'name'                     => ['required', 'string', 'max:255'],
            'code'                     => ['required', 'string', 'max:50', Rule::unique('hosting_packages', 'code')->ignore($ignoreId)],
            'description'              => ['nullable', 'string'],
            'price'                    => ['required', 'numeric', 'min:0'],
            'billing_cycle'            => ['required', Rule::in(['monthly', 'quarterly', 'annually'])],
            'disk_space'               => ['nullable', 'string', 'max:100'],
            'bandwidth'                => ['nullable', 'string', 'max:100'],
            'websites'                 => ['nullable', 'integer', 'min:0'],
            'email_accounts'           => ['nullable', 'integer', 'min:0'],
            'databases'                => ['nullable', 'integer', 'min:0'],
            'ssl_available'            => ['nullable', 'boolean'],
            'backup_available'         => ['nullable', 'boolean'],
            'control_panel_available'  => ['nullable', 'boolean'],
            'additional_features'      => ['nullable', 'string'],
            'status'                   => ['required', Rule::in(['active', 'inactive'])],
        ]);
    }
}