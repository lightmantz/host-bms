@extends('portal.layout')
@section('title', 'My Domains')
@section('subtitle', $domains->count() . ' domain(s)')

@section('content')
    <div class="card">
        <div class="card-body p-0">
            <table class="table-base w-full">
                <thead class="bg-slate-50">
                    <tr>
                        <th>Domain</th><th>Registrar</th>
                        <th>Registered</th><th>Expiry</th><th>Status</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($domains as $d)
                    <tr>
                        <td class="font-medium">{{ $d->full_name }}</td>
                        <td class="text-slate-600">{{ $d->registrar ?? '—' }}</td>
                        <td>{{ $d->registration_date?->format('d/m/Y') ?? '—' }}</td>
                        <td>{{ $d->expiry_date?->format('d/m/Y') ?? '—' }}</td>
                        <td>
                            <span class="{{ match($d->status) {
                                'active' => 'badge-success',
                                'expiring_soon' => 'badge-warn',
                                'expired','suspended' => 'badge-danger',
                                default => 'badge-muted',
                            } }}">{{ ucfirst(str_replace('_',' ', $d->status)) }}</span>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-10 text-center text-slate-400">No domains yet.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection