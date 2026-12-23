@extends('layouts.app')
@section('title', $service->name)
@section('subtitle', "Service — {$service->service_code}")

@section('actions')
    <a href="{{ route('services.edit', $service) }}" class="btn-secondary btn-sm"><i class="bi bi-pencil"></i> Edit</a>
    <form action="{{ route('services.destroy', $service) }}" method="POST" onsubmit="return confirm('Delete?')">
        @csrf @method('DELETE')
        <button class="btn-danger btn-sm"><i class="bi bi-trash"></i> Delete</button>
    </form>
@endsection

@section('content')
<div class="mx-auto max-w-3xl">
    <div class="card">
        <div class="card-body space-y-3 text-sm">
            <div class="flex justify-between"><span class="text-slate-500">Code</span>
                <code class="rounded bg-slate-100 px-1.5 py-0.5 text-xs">{{ $service->service_code }}</code></div>
            <div class="flex justify-between"><span class="text-slate-500">Name</span><span class="font-semibold">{{ $service->name }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">Category</span><span>{{ $service->category ?? '—' }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">Standard Price</span><span>TZS {{ number_format($service->standard_price, 0) }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">Estimated Cost</span><span>TZS {{ number_format($service->estimated_cost, 0) }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">Status</span>
                <span class="{{ $service->status === 'active' ? 'badge-success' : 'badge-muted' }}">{{ ucfirst($service->status) }}</span></div>
            @if($service->description)
                <hr><p class="text-slate-600">{{ $service->description }}</p>
            @endif
            @if($service->notes)
                <p class="text-xs text-slate-500">{{ $service->notes }}</p>
            @endif
        </div>
    </div>
</div>
@endsection