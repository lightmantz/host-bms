@extends('layouts.app')
@section('title', $package->name)
@section('subtitle', "Package details & subscribers")

@section('actions')
    <a href="{{ route('hosting-packages.edit', $package) }}" class="btn-secondary btn-sm">
        <i class="bi bi-pencil"></i> Edit
    </a>
    <form action="{{ route('hosting-packages.destroy', $package) }}" method="POST"
          onsubmit="return confirm('Delete this package?')">
        @csrf @method('DELETE')
        <button class="btn-danger btn-sm"><i class="bi bi-trash"></i> Delete</button>
    </form>
@endsection

@section('content')
<div class="grid grid-cols-1 gap-4 lg:grid-cols-3">

    {{-- Details card --}}
    <div class="card lg:col-span-1">
        <div class="card-header">Details</div>
        <div class="card-body space-y-2 text-sm">
            <div class="flex justify-between">
                <span class="text-slate-500">Code</span>
                <code class="rounded bg-slate-100 px-1.5 py-0.5 text-xs">{{ $package->code }}</code>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-500">Price</span>
                <span class="font-semibold">TZS {{ number_format($package->price, 0) }} / {{ $package->billing_cycle }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-500">Status</span>
                <span class="{{ $package->status === 'active' ? 'badge-success' : 'badge-muted' }}">
                    {{ ucfirst($package->status) }}
                </span>
            </div>
            <hr class="my-2">
            <div class="flex justify-between"><span class="text-slate-500">Disk</span><span>{{ $package->disk_space ?? '—' }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">Bandwidth</span><span>{{ $package->bandwidth ?? '—' }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">Websites</span><span>{{ $package->websites }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">Email Accounts</span><span>{{ $package->email_accounts }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">Databases</span><span>{{ $package->databases }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">SSL</span><span>{{ $package->ssl_available ? 'Yes' : 'No' }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">Backup</span><span>{{ $package->backup_available ? 'Yes' : 'No' }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">Control Panel</span><span>{{ $package->control_panel_available ? 'Yes' : 'No' }}</span></div>
            @if($package->description)
                <hr class="my-2">
                <p class="text-slate-600">{{ $package->description }}</p>
            @endif
        </div>
    </div>

    {{-- Subscribers card --}}
    <div class="card lg:col-span-2">
        <div class="card-header flex items-center justify-between">
            <span>Subscribers ({{ $subscribers->count() }})</span>
            <span class="text-xs font-normal text-slate-500">
                Active revenue: <strong class="text-slate-700">TZS {{ number_format($revenue, 0) }}</strong>
            </span>
        </div>
        <div class="card-body p-0">
            <table class="table-base w-full">
                <thead class="bg-slate-50">
                    <tr>
                        <th>Reference</th><th>Customer</th><th>Domain</th>
                        <th>Expiry</th><th class="text-right">Price</th><th>Status</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($subscribers as $s)
                    <tr>
                        <td>
                            <a href="{{ route('subscriptions.show', $s) }}" class="font-medium text-brand-600 hover:underline">
                                {{ $s->reference }}
                            </a>
                        </td>
                        <td class="text-slate-600">{{ $s->customer?->name ?? '—' }}</td>
                        <td class="text-slate-600">{{ $s->domain?->full_name ?? '—' }}</td>
                        <td>{{ $s->expiry_date?->format('d/m/Y') ?? '—' }}</td>
                        <td class="text-right">TZS {{ number_format($s->agreed_price, 0) }}</td>
                        <td>
                            <span class="{{ match($s->status) {
                                'active' => 'badge-success',
                                'expiring_soon' => 'badge-warn',
                                'expired','suspended' => 'badge-danger',
                                'cancelled' => 'badge-muted',
                                default => 'badge-info',
                            } }}">{{ ucfirst(str_replace('_',' ', $s->status)) }}</span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-10 text-center text-slate-400">No subscribers yet.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection