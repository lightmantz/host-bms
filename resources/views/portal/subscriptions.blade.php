@extends('portal.layout')
@section('title', 'My Hosting Subscriptions')
@section('subtitle', $subs->count() . ' subscription(s)')

@section('content')
    <div class="card">
        <div class="card-body p-0">
            <table class="table-base w-full">
                <thead class="bg-slate-50">
                    <tr>
                        <th>Reference</th><th>Package</th><th>Domain</th>
                        <th>Cycle</th><th>Start</th><th>Expiry</th>
                        <th class="text-right">Price</th><th>Status</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($subs as $s)
                    <tr>
                        <td><code class="text-xs">{{ $s->reference }}</code></td>
                        <td>{{ $s->package?->name ?? '—' }}</td>
                        <td>{{ $s->domain?->full_name ?? '—' }}</td>
                        <td class="capitalize">{{ $s->billing_cycle }}</td>
                        <td>{{ $s->start_date?->format('d/m/Y') }}</td>
                        <td>{{ $s->expiry_date?->format('d/m/Y') }}</td>
                        <td class="text-right">TZS {{ number_format($s->agreed_price, 0) }}</td>
                        <td>
                            <span class="{{ match($s->status) {
                                'active' => 'badge-success',
                                'expiring_soon' => 'badge-warn',
                                'expired','suspended' => 'badge-danger',
                                default => 'badge-muted',
                            } }}">{{ ucfirst(str_replace('_',' ', $s->status)) }}</span>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="py-10 text-center text-slate-400">No subscriptions yet.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection