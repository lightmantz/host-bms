@extends('layouts.app')
@section('title', $repairJob->job_number)
@section('subtitle', "{$repairJob->device_type} · {$repairJob->brand} {$repairJob->model}")

@section('actions')
    <a href="{{ route('repair-jobs.card', $repairJob) }}" class="btn-secondary btn-sm">
        <i class="bi bi-printer"></i> Job Card PDF
    </a>
    <a href="{{ route('repair-jobs.edit', $repairJob) }}" class="btn-secondary btn-sm">
        <i class="bi bi-pencil"></i> Edit
    </a>
    @if($repairJob->status !== 'cancelled')
        <form action="{{ route('repair-jobs.invoice', $repairJob) }}" method="POST" class="inline">
            @csrf <button class="btn-primary btn-sm"><i class="bi bi-receipt"></i> Generate Invoice</button>
        </form>
    @endif
@endsection

@section('content')
<div class="grid grid-cols-1 gap-4 lg:grid-cols-3">

    {{-- Details --}}
    <div class="card lg:col-span-1">
        <div class="card-header flex items-center justify-between">
            <span>Details</span>
            <span class="badge-info">{{ str_replace('_', ' ', $repairJob->status) }}</span>
        </div>
        <div class="card-body space-y-2 text-sm">
            <div class="flex justify-between"><span class="text-slate-500">Customer</span>
                <a href="{{ route('customers.show', $repairJob->customer) }}" class="text-brand-600">{{ $repairJob->customer->name }}</a>
            </div>
            <div class="flex justify-between"><span class="text-slate-500">Received</span><span>{{ $repairJob->date_received->format('d/m/Y') }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">Technician</span><span>{{ $repairJob->technician?->name ?? '—' }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">Est. completion</span><span>{{ $repairJob->estimated_completion_date?->format('d/m/Y') ?? '—' }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">Serial</span><span class="font-mono text-xs">{{ $repairJob->serial_number ?? '—' }}</span></div>
            <hr class="my-2">
            <p class="text-xs text-slate-500">Reported Problem</p>
            <p>{{ $repairJob->reported_problem }}</p>
            @if($repairJob->diagnosis_notes)
                <hr class="my-2">
                <p class="text-xs text-slate-500">Diagnosis</p>
                <p>{{ $repairJob->diagnosis_notes }}</p>
            @endif
            @if($repairJob->repair_notes)
                <p class="text-xs text-slate-500">Repair Notes</p>
                <p>{{ $repairJob->repair_notes }}</p>
            @endif
        </div>
    </div>

    {{-- Right column --}}
    <div class="lg:col-span-2 space-y-4">

        {{-- Status --}}
        <div class="card">
            <div class="card-header">Update Status</div>
            <div class="card-body">
                <form method="POST" action="{{ route('repair-jobs.status', $repairJob) }}" class="flex gap-2">
                    @csrf
                    <select name="status" class="form-select flex-1">
                        @foreach(['received','under_diagnosis','awaiting_customer_approval','awaiting_parts','in_progress','completed','ready_for_collection','delivered','cancelled'] as $s)
                            <option value="{{ $s }}" @selected($repairJob->status === $s)>{{ ucfirst(str_replace('_',' ', $s)) }}</option>
                        @endforeach
                    </select>
                    <button class="btn-primary btn-sm"><i class="bi bi-check-lg"></i> Update</button>
                </form>
            </div>
        </div>

        {{-- Parts --}}
        <div class="card">
            <div class="card-header">Parts Used ({{ $repairJob->parts->count() }})</div>
            <div class="card-body">
                <table class="table-base w-full mb-3">
                    <thead class="bg-slate-50">
                        <tr><th>Part</th><th class="text-right">Qty</th><th class="text-right">Unit</th><th class="text-right">Total</th><th></th></tr>
                    </thead>
                    <tbody>
                    @forelse($repairJob->parts as $p)
                        <tr>
                            <td>{{ $p->part_name }}</td>
                            <td class="text-right">{{ $p->quantity }}</td>
                            <td class="text-right">TZS {{ number_format($p->unit_price, 0) }}</td>
                            <td class="text-right font-semibold">TZS {{ number_format($p->total, 0) }}</td>
                            <td class="text-right">
                                <form action="{{ route('repair-jobs.parts.destroy', [$repairJob, $p]) }}" method="POST"
                                      onsubmit="return confirm('Remove part & restore stock?')">
                                    @csrf @method('DELETE')
                                    <button class="btn-danger btn-sm"><i class="bi bi-x-lg"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-4 text-center text-slate-400">No parts added.</td></tr>
                    @endforelse
                    </tbody>
                </table>

                <p class="mb-2 text-sm font-semibold text-slate-700">Add Part</p>
                <form method="POST" action="{{ route('repair-jobs.parts.store', $repairJob) }}" class="grid grid-cols-12 gap-2">
                    @csrf
                    <select name="product_id" id="part-product" class="form-select col-span-4">
                        <option value="">— Manual —</option>
                        @foreach($products as $p)
                            <option value="{{ $p->id }}" data-name="{{ $p->name }}" data-price="{{ $p->selling_price }}">
                                {{ $p->name }} ({{ $p->quantity_in_stock }} in stock)
                            </option>
                        @endforeach
                    </select>
                    <input type="text" name="part_name" id="part-name" class="form-input col-span-3" placeholder="Part name" required>
                    <input type="number" name="quantity" id="part-qty" class="form-input col-span-1" placeholder="Qty" value="1" min="1" required>
                    <input type="number" step="0.01" name="unit_price" id="part-price" class="form-input col-span-2" placeholder="Unit Price" required>
                    <button class="btn-primary btn-sm col-span-2"><i class="bi bi-plus-lg"></i> Add</button>
                </form>
            </div>
        </div>

        {{-- Totals --}}
        <div class="card">
            <div class="card-header">Costing</div>
            <div class="card-body">
                <table class="w-full text-sm">
                    <tr><td class="text-slate-500">Labour</td><td class="text-right">TZS {{ number_format($repairJob->labor_cost, 0) }}</td></tr>
                    <tr><td class="text-slate-500">Parts</td><td class="text-right">TZS {{ number_format($repairJob->parts_cost, 0) }}</td></tr>
                    <tr class="border-t border-slate-200"><td class="pt-2 font-semibold">Total</td>
                        <td class="pt-2 text-right font-bold">TZS {{ number_format($total, 0) }}</td></tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const select = document.getElementById('part-product');
    if (select) {
        select.addEventListener('change', () => {
            const opt = select.options[select.selectedIndex];
            if (opt.dataset.name) {
                document.getElementById('part-name').value = opt.dataset.name;
                document.getElementById('part-price').value = opt.dataset.price;
            }
        });
    }
</script>
@endpush